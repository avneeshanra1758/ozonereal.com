<?php
/**
 * Ozone one-time installer — creates config/local.php
 * Delete this file after successful install.
 */
$lockFile = __DIR__ . '/config/local.php';
$done = is_file($lockFile);
$error = '';
$ok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$done) {
    $appUrl = rtrim(trim($_POST['APP_URL'] ?? ''), '/');
    $host = trim($_POST['DB_HOST'] ?? 'localhost');
    $port = trim($_POST['DB_PORT'] ?? '3306');
    $name = trim($_POST['DB_NAME'] ?? 'ozone_realestate');
    $user = trim($_POST['DB_USER'] ?? '');
    $pass = (string)($_POST['DB_PASS'] ?? '');

    if ($appUrl === '' || $name === '' || $user === '') {
        $error = 'APP URL, database name, and DB user are required.';
    } else {
        try {
            $portPart = $port !== '' ? (';port=' . $port) : '';
            $pdo = new PDO('mysql:host=' . $host . $portPart . ';dbname=' . $name . ';charset=utf8mb4', $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            $pdo->query('SELECT 1');

            $export = "<?php\nreturn " . var_export([
                'APP_URL' => $appUrl,
                'DB_HOST' => $host,
                'DB_PORT' => $port,
                'DB_NAME' => $name,
                'DB_USER' => $user,
                'DB_PASS' => $pass,
            ], true) . ";\n";

            if (!is_dir(__DIR__ . '/config')) {
                mkdir(__DIR__ . '/config', 0755, true);
            }
            if (file_put_contents($lockFile, $export) === false) {
                throw new RuntimeException('Could not write config/local.php — check folder permissions.');
            }
            @chmod($lockFile, 0640);
            $done = true;
            $ok = 'Installed! Open the site, then delete install.php for security.';
        } catch (Throwable $e) {
            $error = 'Connection failed: ' . $e->getMessage();
        }
    }
}

$guessUrl = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http')
  . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost')
  . rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($guessUrl === 'http://' || str_ends_with($guessUrl, '://')) {
    $guessUrl = 'https://yourdomain.com';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ozone Installer</title>
  <style>
    body{font-family:system-ui,sans-serif;background:#eef2f7;margin:0;padding:2rem;color:#0f172a}
    .box{max-width:520px;margin:0 auto;background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:1.5rem;box-shadow:0 8px 24px rgba(15,23,42,.06)}
    h1{font-size:1.35rem;margin:0 0 .35rem}
    p{color:#64748b;font-size:.92rem;line-height:1.5}
    label{display:block;font-size:.75rem;font-weight:700;color:#64748b;margin:.85rem 0 .35rem;text-transform:uppercase;letter-spacing:.04em}
    input{width:100%;box-sizing:border-box;padding:.7rem .8rem;border:1px solid #e2e8f0;border-radius:10px;font:inherit}
    button{margin-top:1.1rem;width:100%;padding:.85rem;border:0;border-radius:10px;background:#0d9488;color:#fff;font-weight:700;cursor:pointer}
    .err{background:#ffe4e6;color:#9f1239;padding:.75rem 1rem;border-radius:10px;font-weight:600;font-size:.88rem}
    .ok{background:#d1fae5;color:#065f46;padding:.75rem 1rem;border-radius:10px;font-weight:600;font-size:.88rem}
    .steps{font-size:.85rem;background:#f8fafc;border-radius:12px;padding:1rem;margin:1rem 0}
    code{background:#f1f5f9;padding:.1rem .35rem;border-radius:4px;font-size:.8rem}
  </style>
</head>
<body>
  <div class="box">
    <h1>Ozone Real Estate — Install</h1>
    <p>Pehle phpMyAdmin mein apna database select karke <code>install/database_import.sql</code> import karo, phir ye form bharo.</p>

    <div class="steps">
      <strong>Checklist</strong><br>
      1. Upload all files to hosting<br>
      2. Create MySQL database + user (cPanel pe jo name bane, wahi use karo)<br>
      3. phpMyAdmin → <strong>us database ko select</strong> → Import → <code>install/database_import.sql</code><br>
      &nbsp;&nbsp;&nbsp;(is file mein CREATE DATABASE nahi hai — tables seedha selected DB mein banengi)<br>
      4. Fill this form → Save (DB name wahi jo cPanel ne diya)<br>
      5. Login: <code>admin@ozone.com</code> / <code>admin123</code><br>
      6. Delete <code>install.php</code> and <code>healthcheck.php</code>
    </div>

    <?php if ($error): ?><div class="err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($ok): ?><div class="ok"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

    <?php if ($done): ?>
      <p><a href="<?= htmlspecialchars(($ok ? $guessUrl : '') ?: '/') ?>">Open website →</a></p>
      <p style="color:#9f1239;font-weight:700">Security: ab <code>install.php</code> delete kar do.</p>
    <?php else: ?>
      <form method="post">
        <label>Website URL (APP_URL)</label>
        <input name="APP_URL" required value="<?= htmlspecialchars($_POST['APP_URL'] ?? $guessUrl) ?>" placeholder="https://yourdomain.com">
        <label>DB Host</label>
        <input name="DB_HOST" value="<?= htmlspecialchars($_POST['DB_HOST'] ?? 'localhost') ?>">
        <label>DB Port</label>
        <input name="DB_PORT" value="<?= htmlspecialchars($_POST['DB_PORT'] ?? '3306') ?>">
        <label>DB Name</label>
        <input name="DB_NAME" required value="<?= htmlspecialchars($_POST['DB_NAME'] ?? 'ozone_realestate') ?>">
        <label>DB User</label>
        <input name="DB_USER" required value="<?= htmlspecialchars($_POST['DB_USER'] ?? '') ?>">
        <label>DB Password</label>
        <input type="password" name="DB_PASS" value="<?= htmlspecialchars($_POST['DB_PASS'] ?? '') ?>">
        <button type="submit">Save &amp; connect</button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
