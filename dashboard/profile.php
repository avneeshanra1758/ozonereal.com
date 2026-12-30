<?php
$dashPage = 'profile';
$pageTitle = 'Profile';
require_once __DIR__ . '/includes/layout-top.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '') {
        flash('error', 'Name is required.');
        redirect('dashboard/profile.php');
    }

    if ($password !== '') {
        if (strlen($password) < 6) {
            flash('error', 'Password must be at least 6 characters.');
            redirect('dashboard/profile.php');
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        db()->prepare('UPDATE users SET name=?, phone=?, company=?, bio=?, password=? WHERE id=?')
           ->execute([$name, $phone, $company, $bio, $hash, $user['id']]);
    } else {
        db()->prepare('UPDATE users SET name=?, phone=?, company=?, bio=? WHERE id=?')
           ->execute([$name, $phone, $company, $bio, $user['id']]);
    }
    flash('success', 'Profile updated.');
    redirect('dashboard/profile.php');
}
?>

<div class="sa-grid-2" style="align-items:start">
  <div class="sa-card">
    <div class="sa-card-head"><h2>Account details</h2></div>
    <div class="sa-card-body">
      <form method="post" class="sa-form">
        <?= csrf_field() ?>
        <div class="sa-field"><label>Name</label><input type="text" name="name" required value="<?= e($user['name']) ?>"></div>
        <div class="sa-field"><label>Email</label><input type="email" value="<?= e($user['email']) ?>" disabled></div>
        <div class="sa-form-row">
          <div class="sa-field"><label>Phone</label><input type="text" name="phone" value="<?= e($user['phone'] ?? '') ?>"></div>
          <div class="sa-field"><label>Company</label><input type="text" name="company" value="<?= e($user['company'] ?? '') ?>"></div>
        </div>
        <div class="sa-field"><label>Bio</label><textarea name="bio" rows="3"><?= e($user['bio'] ?? '') ?></textarea></div>
        <div class="sa-field"><label>New password (optional)</label><input type="password" name="password" minlength="6" placeholder="Leave blank to keep current"></div>
        <button class="sa-btn sa-btn-primary" type="submit" style="width:fit-content">Save profile</button>
      </form>
    </div>
  </div>

  <div class="sa-card">
    <div class="sa-card-head"><h2>Workspace</h2></div>
    <div class="sa-card-body">
      <div class="ud-quick">
        <a href="<?= APP_URL ?>/packages.php"><?= ud_ico('<path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/>') ?> Manage packages</a>
        <a href="<?= APP_URL ?>/dashboard/properties.php"><?= ud_ico('<path d="M3 21h18"/><path d="M5 21V8l7-4 7 4v13"/>') ?> My properties</a>
        <a href="<?= APP_URL ?>/index.php"><?= ud_ico('<path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><path d="M15 3h6v6"/><path d="M10 14L21 3"/>') ?> Public website</a>
      </div>
      <p class="sa-help" style="margin-top:1rem">Role: <strong><?= e(ucfirst($user['role'] ?? 'customer')) ?></strong></p>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
