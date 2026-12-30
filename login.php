<?php
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    $u = current_user();
    redirect($u && $u['role'] === 'admin' ? 'admin/' : 'dashboard/');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verify_csrf();
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            if (($user['status'] ?? '') !== 'active') {
                $error = 'Your account is not active. Contact support.';
            } else {
                $_SESSION['user_id'] = (int)$user['id'];
                $_SESSION['user_role'] = $user['role'] ?? 'customer';
                flash('success', 'Welcome back, ' . ($user['name'] ?? 'User') . '!');
                redirect(($user['role'] ?? '') === 'admin' ? 'admin/' : 'dashboard/');
            }
        } else {
            $error = 'Invalid email or password.';
        }
    } catch (Throwable $e) {
        $error = 'Login failed due to a server/database issue. Open healthcheck.php or re-import install/database_full.sql. (' . $e->getMessage() . ')';
    }
}

$pageTitle = 'Login — Ozone';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#0b1612">
  <title><?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body class="auth-body">
<div class="auth-shell">
  <aside class="auth-visual" aria-hidden="false">
    <div class="auth-visual-bg"></div>
    <div class="auth-visual-glow"></div>
    <div class="auth-visual-inner">
      <a href="<?= APP_URL ?>/index.php" class="auth-brand">
        <span class="auth-brand-mark">Oz<span>one</span></span>
        <span class="auth-brand-sub">Real Estate · Est. <?= APP_FOUNDED ?></span>
      </a>
      <div class="auth-visual-copy">
        <p class="auth-kicker">Member access</p>
        <h1>Clearer deals.<br>Trusted since <?= APP_FOUNDED ?>.</h1>
        <p class="auth-lead"><?= APP_YEARS ?> years helping buyers, owners, and agents move with confidence across NCR.</p>
        <ul class="auth-points">
          <li>Verified listings</li>
          <li>Advisor-led support</li>
          <li>Packages built to grow</li>
        </ul>
      </div>
    </div>
  </aside>

  <main class="auth-form-wrap">
    <div class="auth-form-panel">
      <a href="<?= APP_URL ?>/index.php" class="auth-mobile-brand">
        <span class="auth-brand-mark">Oz<span>one</span></span>
      </a>

      <header class="auth-form-head">
        <h2>Welcome back</h2>
        <p>Sign in to manage listings, inquiries, and your Ozone plan.</p>
      </header>

      <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
      <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
      <?php if ($msg = flash('error')): ?><div class="alert alert-error"><?= e($msg) ?></div><?php endif; ?>

      <form method="post" class="auth-form" autocomplete="on">
        <?= csrf_field() ?>
        <div class="field">
          <label for="loginEmail">Email</label>
          <input id="loginEmail" type="email" name="email" required placeholder="you@email.com" value="<?= e($_POST['email'] ?? '') ?>" autocomplete="email">
        </div>
        <div class="field">
          <div class="field-label-row">
            <label for="loginPassword">Password</label>
          </div>
          <div class="auth-pass">
            <input id="loginPassword" type="password" name="password" required placeholder="Enter your password" autocomplete="current-password">
            <button type="button" class="auth-pass-toggle" data-toggle-pass aria-label="Show password">Show</button>
          </div>
        </div>
        <button class="btn btn-primary btn-block auth-submit" type="submit">Sign in</button>
      </form>

      <p class="auth-switch">
        New to Ozone? <a href="<?= APP_URL ?>/register.php">Create a free account</a>
      </p>

      <div class="auth-demo">
        <span>Demo access</span>
        <code>admin@ozone.com</code>
        <code>admin123</code>
      </div>

      <a class="auth-back" href="<?= APP_URL ?>/index.php">← Back to website</a>
    </div>
  </main>
</div>
<script>
document.querySelectorAll('[data-toggle-pass]').forEach((btn) => {
  btn.addEventListener('click', () => {
    const input = btn.parentElement.querySelector('input');
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.textContent = show ? 'Hide' : 'Show';
    btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
  });
});
</script>
</body>
</html>
