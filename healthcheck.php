<?php
/**
 * Temporary diagnostics — DELETE after fixing live site.
 * Open: https://yourdomain.com/ozone/healthcheck.php
 */
header('Content-Type: text/plain; charset=utf-8');
echo "Ozone healthcheck\n";
echo "PHP: " . PHP_VERSION . "\n";
echo "Server: " . ($_SERVER['SERVER_SOFTWARE'] ?? '?') . "\n\n";

$need = ['pdo_mysql', 'curl', 'mbstring', 'json'];
foreach ($need as $ext) {
    echo "ext $ext: " . (extension_loaded($ext) ? 'OK' : 'MISSING') . "\n";
}
echo "\n";

$localFile = __DIR__ . '/config/local.php';
echo "config/local.php: " . (is_file($localFile) ? 'FOUND' : 'MISSING') . "\n";
if (is_file($localFile)) {
    $local = require $localFile;
    if (is_array($local)) {
        echo "APP_URL: " . ($local['APP_URL'] ?? '(empty)') . "\n";
        echo "DB_HOST: " . ($local['DB_HOST'] ?? '') . "\n";
        echo "DB_PORT: " . ($local['DB_PORT'] ?? '') . "\n";
        echo "DB_NAME: " . ($local['DB_NAME'] ?? '') . "\n";
        echo "DB_USER: " . ($local['DB_USER'] ?? '') . "\n";
        echo "DB_PASS: " . (isset($local['DB_PASS']) && $local['DB_PASS'] !== '' ? '(set)' : '(empty)') . "\n";
    } else {
        echo "local.php did not return an array\n";
    }
}

echo "\n--- Database ---\n";
try {
    require_once __DIR__ . '/config/app.php';
    require_once __DIR__ . '/config/database.php';
    $pdo = db();
    echo "Connection: OK\n";
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables (" . count($tables) . "): " . implode(', ', $tables) . "\n";
    $needTables = ['users','properties','settings','packages','subscriptions','payments','blogs','pages','testimonials'];
    foreach ($needTables as $t) {
        echo "table `$t`: " . (in_array($t, $tables, true) ? 'OK' : 'MISSING') . "\n";
    }
    if (in_array('settings', $tables, true)) {
        $c = (int)$pdo->query('SELECT COUNT(*) FROM settings')->fetchColumn();
        echo "settings rows: $c\n";
    }
    if (in_array('users', $tables, true)) {
        $c = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
        echo "users rows: $c\n";
    }
    if (in_array('properties', $tables, true)) {
        $c = (int)$pdo->query('SELECT COUNT(*) FROM properties')->fetchColumn();
        echo "properties rows: $c\n";
    }
} catch (Throwable $e) {
    echo "DB ERROR: " . $e->getMessage() . "\n";
}

if (empty($tables)) {
    echo "\n*** ACTION REQUIRED ***\n";
    echo "Database is empty. In phpMyAdmin:\n";
    echo "1) Select database `" . (defined('DB_NAME') ? DB_NAME : 'your_db') . "`\n";
    echo "2) Import file: install/database_import.sql\n";
    echo "3) Refresh this page — tables should show OK\n";
    echo "4) Login: admin@ozone.com / admin123\n";
}

echo "\nDone. Delete healthcheck.php after debugging.\n";
