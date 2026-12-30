<?php
/**
 * Razorpay helpers for Ozone package checkout.
 * Credentials live in settings (admin → Settings).
 */

function razorpay_key_id(): string
{
    return trim(setting('razorpay_key_id', ''));
}

function razorpay_key_secret(): string
{
    return trim(setting('razorpay_key_secret', ''));
}

function razorpay_enabled(): bool
{
    return setting('razorpay_enabled', '0') === '1'
        && razorpay_key_id() !== ''
        && razorpay_key_secret() !== '';
}

function razorpay_configured(): bool
{
    return razorpay_key_id() !== '' && razorpay_key_secret() !== '';
}

/** Amount in paise for Razorpay (INR). */
function razorpay_amount_paise(float $rupees): int
{
    return (int) round(max(0, $rupees) * 100);
}

function razorpay_api(string $method, string $path, ?array $body = null): array
{
    $key = razorpay_key_id();
    $secret = razorpay_key_secret();
    if ($key === '' || $secret === '') {
        return ['ok' => false, 'error' => 'Razorpay credentials missing.', 'http' => 0, 'data' => null];
    }

    $url = 'https://api.razorpay.com/v1/' . ltrim($path, '/');
    $ch = curl_init($url);
    $headers = [
        'Content-Type: application/json',
        'Authorization: Basic ' . base64_encode($key . ':' . $secret),
    ];
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => strtoupper($method),
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CONNECTTIMEOUT => 15,
    ]);
    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body, JSON_UNESCAPED_UNICODE));
    }
    $raw = curl_exec($ch);
    $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $cerr = curl_error($ch);
    curl_close($ch);

    if ($raw === false) {
        return ['ok' => false, 'error' => $cerr ?: 'Network error talking to Razorpay.', 'http' => $http, 'data' => null];
    }
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        return ['ok' => false, 'error' => 'Invalid Razorpay response.', 'http' => $http, 'data' => null];
    }
    if ($http < 200 || $http >= 300) {
        $msg = $data['error']['description'] ?? ($data['error']['code'] ?? 'Razorpay request failed.');
        return ['ok' => false, 'error' => (string)$msg, 'http' => $http, 'data' => $data];
    }
    return ['ok' => true, 'error' => '', 'http' => $http, 'data' => $data];
}

function razorpay_verify_signature(string $orderId, string $paymentId, string $signature): bool
{
    $secret = razorpay_key_secret();
    if ($secret === '' || $orderId === '' || $paymentId === '' || $signature === '') {
        return false;
    }
    $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $secret);
    return hash_equals($expected, $signature);
}

function activate_paid_subscription(int $subscriptionId, string $method, string $reference, ?string $meta = null): bool
{
    $stmt = db()->prepare('SELECT s.*, p.duration_days FROM subscriptions s JOIN packages p ON p.id = s.package_id WHERE s.id = ?');
    $stmt->execute([$subscriptionId]);
    $row = $stmt->fetch();
    if (!$row) return false;

    $starts = date('Y-m-d H:i:s');
    $ends = date('Y-m-d H:i:s', strtotime('+' . (int)$row['duration_days'] . ' days'));

    db()->prepare('UPDATE subscriptions SET payment_status="paid", payment_method=?, payment_ref=?, starts_at=?, ends_at=?, notes=CONCAT(COALESCE(notes,""), ?) WHERE id=?')
       ->execute([
           $method,
           $reference,
           $starts,
           $ends,
           $meta ? ("\n" . $meta) : '',
           $subscriptionId,
       ]);

    $exists = db()->prepare('SELECT id FROM payments WHERE subscription_id=? AND status="completed" AND reference=?');
    $exists->execute([$subscriptionId, $reference]);
    if (!$exists->fetch()) {
        db()->prepare('INSERT INTO payments (subscription_id, user_id, amount, currency, method, reference, status, meta, paid_at) VALUES (?,?,?,"INR",?,?,"completed",?,NOW())')
           ->execute([
               $subscriptionId,
               (int)$row['user_id'],
               (float)$row['amount'],
               $method,
               $reference,
               $meta,
           ]);
    }
    return true;
}

function json_response(array $payload, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}
