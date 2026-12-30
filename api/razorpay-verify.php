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
    json_response(['ok' => false, 'error' => 'Invalid security token.'], 403);
}

if (!is_logged_in()) {
    json_response(['ok' => false, 'error' => 'Please log in.', 'login' => APP_URL . '/login.php'], 401);
}

$user = current_user();
if (!$user) {
    json_response(['ok' => false, 'error' => 'Session expired.'], 401);
}

if (!razorpay_configured()) {
    json_response(['ok' => false, 'error' => 'Razorpay is not configured.'], 400);
}

$subId = (int)($input['subscription_id'] ?? 0);
$orderId = trim((string)($input['razorpay_order_id'] ?? ''));
$paymentId = trim((string)($input['razorpay_payment_id'] ?? ''));
$signature = trim((string)($input['razorpay_signature'] ?? ''));

if ($subId <= 0 || $orderId === '' || $paymentId === '' || $signature === '') {
    json_response(['ok' => false, 'error' => 'Missing payment details.'], 400);
}

$stmt = db()->prepare('SELECT s.*, p.name AS package_name FROM subscriptions s JOIN packages p ON p.id = s.package_id WHERE s.id=? AND s.user_id=?');
$stmt->execute([$subId, (int)$user['id']]);
$sub = $stmt->fetch();
if (!$sub) {
    json_response(['ok' => false, 'error' => 'Subscription not found.'], 404);
}

if ($sub['payment_status'] === 'paid') {
    flash('success', ($sub['package_name'] ?? 'Package') . ' is already active.');
    json_response(['ok' => true, 'already' => true, 'redirect' => APP_URL . '/dashboard/']);
}

$storedRef = (string)($sub['payment_ref'] ?? '');
if ($storedRef !== '' && $storedRef !== $orderId && !str_contains((string)($sub['notes'] ?? ''), $orderId)) {
    json_response(['ok' => false, 'error' => 'Order mismatch. Contact support with your payment id.'], 400);
}

if (!razorpay_verify_signature($orderId, $paymentId, $signature)) {
    db()->prepare('UPDATE subscriptions SET payment_status="failed", notes=CONCAT(COALESCE(notes,""), ?) WHERE id=?')
       ->execute(["\nSignature failed for payment " . $paymentId, $subId]);
    json_response(['ok' => false, 'error' => 'Payment verification failed.'], 400);
}

$meta = json_encode([
    'razorpay_order_id' => $orderId,
    'razorpay_payment_id' => $paymentId,
    'razorpay_signature' => $signature,
], JSON_UNESCAPED_UNICODE);

activate_paid_subscription($subId, 'razorpay', $paymentId, $meta);
flash('success', 'Payment successful! ' . ($sub['package_name'] ?? 'Your package') . ' is now active.');
json_response([
    'ok' => true,
    'redirect' => APP_URL . '/dashboard/',
    'payment_id' => $paymentId,
]);
