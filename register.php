<?php
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) redirect('dashboard/');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $role = ($_POST['role'] ?? 'customer') === 'agent' ? 'agent' : 'customer';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirm'] ?? '';
    $company = trim($_POST['company'] ?? '');

    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = 'Please provide name, valid email, and password (min 6 characters).';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $check = db()->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = 'Email already registered. Please login.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = db()->prepare('INSERT INTO users (name, email, phone, password, role, company, status) VALUES (?,?,?,?,?,?,?)');
            $ins->execute([$name, $email, $phone, $hash, $role, $company ?: null, 'active']);
            $_SESSION['user_id'] = (int) db()->lastInsertId();
            $_SESSION['user_role'] = $role;
            flash('success', 'Account created! You can now list properties.');
            redirect('dashboard/');
        }
    }
}

$pageTitle = 'Register — Ozone';
$roleVal = $_POST['role'] ?? 'customer';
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
<div class="auth-shell auth-shell-register">
  <aside class="auth-visual">
    <div class="auth-visual-bg auth-visual-bg-alt"></div>
    <div class="auth-visual-glow"></div>
    <div class="auth-visual-inner">
      <a href="<?= APP_URL ?>/index.php" class="auth-brand">
        <span class="auth-brand-mark">Oz<span>one</span></span>
        <span class="auth-brand-sub">Real Estate · Est. <?= APP_FOUNDED ?></span>
      </a>
      <div class="auth-visual-copy">
        <p class="auth-kicker">Join Ozone</p>
        <h1>List with a brand NCR already trusts.</h1>
        <p class="auth-lead">Owners and agents get verified reach, advisor support, and packages shaped for serious growth.</p>
        <div class="auth-stat-row">
          <div><strong><?= APP_YEARS ?>+</strong><span>Years</span></div>
          <div><strong><?= location_count() ?></strong><span>Localities</span></div>
          <div><strong>NCR</strong><span>Focus</span></div>
        </div>
      </div>
    </div>
  </aside>

  <main class="auth-form-wrap">
    <div class="auth-form-panel auth-form-panel-wide">
      <a href="<?= APP_URL ?>/index.php" class="auth-mobile-brand">
        <span class="auth-brand-mark">Oz<span>one</span></span>
      </a>

      <header class="auth-form-head">
        <h2>Create your account</h2>
        <p>Free to start — put Ozone behind your next listing.</p>
      </header>

      <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

      <form method="post" class="auth-form" autocomplete="on">
        <?= csrf_field() ?>

        <fieldset class="auth-role">
          <legend>I am a</legend>
          <div class="auth-role-grid">
            <label class="auth-role-card">
              <input type="radio" name="role" value="customer" <?= $roleVal !== 'agent' ? 'checked' : '' ?>>
              <span class="auth-role-ui">
                <strong>Owner / Customer</strong>
                <small>List your property with Ozone</small>
              </span>
            </label>
            <label class="auth-role-card">
              <input type="radio" name="role" value="agent" <?= $roleVal === 'agent' ? 'checked' : '' ?>>
              <span class="auth-role-ui">
                <strong>Real Estate Agent</strong>
                <small>Grow your pipeline & leads</small>
              </span>
            </label>
          </div>
        </fieldset>

        <div class="form-row">
          <div class="field">
            <label for="regName">Full name</label>
            <input id="regName" type="text" name="name" required placeholder="Your full name" value="<?= e($_POST['name'] ?? '') ?>" autocomplete="name">
          </div>
          <div class="field">
            <label for="regPhone">Phone</label>
            <input id="regPhone" type="tel" name="phone" placeholder="95XXXXXXXX" value="<?= e($_POST['phone'] ?? '') ?>" autocomplete="tel">
          </div>
        </div>

        <div class="field">
          <label for="regEmail">Email</label>
          <input id="regEmail" type="email" name="email" required placeholder="you@email.com" value="<?= e($_POST['email'] ?? '') ?>" autocomplete="email">
        </div>

        <div class="field" id="companyField" <?= $roleVal === 'agent' ? '' : 'hidden' ?>>
          <label for="regCompany">Company</label>
          <input id="regCompany" type="text" name="company" placeholder="Agency or brand name" value="<?= e($_POST['company'] ?? '') ?>">
        </div>

        <div class="form-row">
          <div class="field">
            <label for="regPassword">Password</label>
            <div class="auth-pass">
              <input id="regPassword" type="password" name="password" required minlength="6" placeholder="Min. 6 characters" autocomplete="new-password">
              <button type="button" class="auth-pass-toggle" data-toggle-pass aria-label="Show password">Show</button>
            </div>
          </div>
          <div class="field">
            <label for="regConfirm">Confirm</label>
            <div class="auth-pass">
              <input id="regConfirm" type="password" name="password_confirm" required minlength="6" placeholder="Repeat password" autocomplete="new-password">
              <button type="button" class="auth-pass-toggle" data-toggle-pass aria-label="Show password">Show</button>
            </div>
          </div>
        </div>

        <button class="btn btn-primary btn-block auth-submit" type="submit">Create free account</button>
      </form>

      <p class="auth-switch">
        Already with Ozone? <a href="<?= APP_URL ?>/login.php">Sign in</a>
      </p>
      <a class="auth-back" href="<?= APP_URL ?>/index.php">← Back to website</a>
    </div>
  </main>
</div>
<script>
const syncCompany = () => {
  const company = document.getElementById('companyField');
  const role = document.querySelector('input[name="role"]:checked')?.value;
  if (company) company.hidden = role !== 'agent';
};
document.querySelectorAll('input[name="role"]').forEach((radio) => {
  radio.addEventListener('change', syncCompany);
});
syncCompany();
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
