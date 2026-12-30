<?php
/**
 * Ozone Real Estate — App Configuration
 */
$__ozoneLocal = [];
if (is_file(__DIR__ . '/local.php')) {
    $__ozoneLocal = require __DIR__ . '/local.php';
    if (!is_array($__ozoneLocal)) $__ozoneLocal = [];
}

define('APP_NAME', 'Ozone');
define('APP_TAGLINE', 'Real Estate');
define('APP_FULL_NAME', 'Ozone Real Estate');
define('APP_FOUNDED', 2018);
define('APP_YEARS', max(1, (int)date('Y') - APP_FOUNDED));
define('APP_URL', rtrim((string)($__ozoneLocal['APP_URL'] ?? 'http://localhost:8888/ozone'), '/'));
define('APP_ROOT', dirname(__DIR__));
define('UPLOAD_DIR', APP_ROOT . '/uploads/properties/');
define('UPLOAD_URL', APP_URL . '/uploads/properties/');

define('CURRENCY', '₹');
define('ITEMS_PER_PAGE', 9);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Kolkata');
