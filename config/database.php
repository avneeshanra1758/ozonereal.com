<?php
/**
 * Ozone Real Estate — Database Connection
 * Override via config/local.php (see local.sample.php) or /install.php
 */
$__ozoneLocal = $__ozoneLocal ?? [];
if (!isset($__ozoneLocal['DB_HOST']) && is_file(__DIR__ . '/local.php')) {
    $loaded = require __DIR__ . '/local.php';
    if (is_array($loaded)) $__ozoneLocal = $loaded;
}

define('DB_HOST', (string)($__ozoneLocal['DB_HOST'] ?? 'localhost'));
define('DB_PORT', (string)($__ozoneLocal['DB_PORT'] ?? '8889'));
define('DB_NAME', (string)($__ozoneLocal['DB_NAME'] ?? 'ozone_realestate'));
define('DB_USER', (string)($__ozoneLocal['DB_USER'] ?? 'root'));
define('DB_PASS', (string)($__ozoneLocal['DB_PASS'] ?? 'root'));

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $port = DB_PORT !== '' ? (';port=' . DB_PORT) : '';
        $dsn = 'mysql:host=' . DB_HOST . $port . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;padding:2rem;max-width:560px;margin:4rem auto;border:1px solid #fcc;background:#fff5f5;border-radius:12px;">
                <h2 style="margin:0 0 .5rem">Database connection failed</h2>
                <p>Import <code>install/database_full.sql</code> in phpMyAdmin, then set <code>config/local.php</code> (or open <code>/install.php</code>).</p>
                <p style="color:#666;font-size:.9rem">' . htmlspecialchars($e->getMessage()) . '</p>
            </div>');
        }
    }
    return $pdo;
}
