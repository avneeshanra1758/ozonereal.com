<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/razorpay.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
}

$raw = file_get_contents('php://input');
$input = json_decode($raw ?: '[]', true);
if (!is_array($input)) $input = $_POST;

$token = (string)($input['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''));
if ($token === '' || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
    json_response(['ok' => false, 'error' => 'Invalid security token. Refresh and try again.'], 403);
}

if (!is_logged_in()) {
    json_response(['ok' => false, 'error' => 'Please log in to continue.', 'login' => APP_URL . '/login.php'], 401);
}

$user = current_user();
if (!$user || ($user['role'] ?? '') === 'admin') {
    json_response(['ok' => false, 'error' => 'Admins manage sales from the console.'], 403);
}

$packageId = (int)($input['package_id'] ?? 0);
$stmt = db()->prepare("SELECT * FROM packages WHERE id=? AND status='active'");
$stmt->execute([$packageId]);
$pkg = $stmt->fetch();
if (!$pkg) {
    json_response(['ok' => false, 'error' => 'Invalid package.'], 404);
}

$amount = (float)$pkg['price'];
if ($amount <= 0) {
    // Free plan — activate immediately (no Razorpay needed)
    db()->prepare('INSERT INTO subscriptions (user_id, package_id, amount, payment_method, payment_ref, payment_status, starts_at, ends_at, notes) VALUES (?,?,0,"free","FREE", "paid", NOW(), DATE_ADD(NOW(), INTERVAL ? DAY), ?)')
       ->execute([(int)$user['id'], $packageId, (int)$pkg['duration_days'], 'Free package auto-activated']);
    $subId = (int) db()->lastInsertId();
    flash('success', $pkg['name'] . ' activated on your account.');
    json_response([
        'ok' => true,
        'free' => true,
        'redirect' => APP_URL . '/dashboard/',
        'subscription_id' => $subId,
    ]);
}

if (!razorpay_enabled()) {
    json_response(['ok' => false, 'error' => 'Online payment is not configured yet. Use “Request plan” or contact Ozone.'], 400);
}

$paise = razorpay_amount_paise($amount);
if ($paise < 100) {
    json_response(['ok' => false, 'error' => 'Package amount is too low for online payment.'], 400);
}

db()->prepare('INSERT INTO subscriptions (user_id, package_id, amount, payment_method, payment_status, notes) VALUES (?,?,?,"razorpay","pending",?)')
   ->execute([(int)$user['id'], $packageId, $amount, 'Razorpay checkout started']);
$subId = (int) db()->lastInsertId();

$receipt = 'oz_sub_' . $subId;
$order = razorpay_api('POST', 'orders', [
    'amount' => $paise,
    'currency' => 'INR',
    'receipt' => $receipt,
    'notes' => [
        'subscription_id' => (string)$subId,
        'package_id' => (string)$packageId,
        'user_id' => (string)$user['id'],
        'package' => (string)$pkg['name'],
    ],
]);

if (!$order['ok']) {
    db()->prepare('UPDATE subscriptions SET payment_status="failed", notes=CONCAT(COALESCE(notes,""), ?) WHERE id=?')
       ->execute(["\nOrder create failed: " . $order['error'], $subId]);
    json_response(['ok' => false, 'error' => $order['error']], 502);
}

$orderId = (string)($order['data']['id'] ?? '');
if ($orderId === '') {
    json_response(['ok' => false, 'error' => 'Razorpay did not return an order id.'], 502);
}

db()->prepare('UPDATE subscriptions SET payment_ref=?, notes=CONCAT(COALESCE(notes,""), ?) WHERE id=?')
   ->execute([$orderId, "\nOrder: " . $orderId, $subId]);

json_response([
    'ok' => true,
    'key_id' => razorpay_key_id(),
    'order_id' => $orderId,
    'amount' => $paise,
    'currency' => 'INR',
    'subscription_id' => $subId,
    'package_name' => $pkg['name'],
    'prefill' => [
        'name' => $user['name'] ?? '',
        'email' => $user['email'] ?? '',
        'contact' => $user['phone'] ?? '',
    ],
    'theme' => ['color' => '#1dbf9a'],
]);
