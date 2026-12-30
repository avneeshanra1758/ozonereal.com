<?php
$activeNav = 'contact';
$pageTitle = 'Contact — Ozone Real Estate';
require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $message) {
        $ins = db()->prepare('INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?,?,?,?,?)');
        $ins->execute([$name, $email, $phone, $subject, $message]);
        flash('success', 'Message sent. We will get back to you shortly.');
        redirect('contact.php');
    }
    flash('error', 'Please fill required fields correctly.');
}
?>

<section class="page-hero">
  <div class="container">
    <p class="eyebrow">Contact · Est. <?= APP_FOUNDED ?></p>
    <h1>Talk to a team with <?= APP_YEARS ?> years in NCR.</h1>
    <p class="lead">Buying, selling, renting, or partnering with Ozone — reach the same desk that has guided families since <?= APP_FOUNDED ?>.</p>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($msg = flash('error')): ?><div class="alert alert-error"><?= e($msg) ?></div><?php endif; ?>

    <div class="split">
      <div class="panel reveal">
        <h2 style="margin-bottom:1.25rem">Send a message</h2>
        <form method="post" class="form-stack">
          <?= csrf_field() ?>
          <div class="form-row">
            <div class="field"><label>Name *</label><input type="text" name="name" required></div>
            <div class="field"><label>Email *</label><input type="email" name="email" required></div>
          </div>
          <div class="form-row">
            <div class="field"><label>Phone</label><input type="text" name="phone"></div>
            <div class="field"><label>Subject</label><input type="text" name="subject"></div>
          </div>
          <div class="field"><label>Message *</label><textarea name="message" rows="5" required></textarea></div>
          <button class="btn btn-primary" type="submit">Send message</button>
        </form>
      </div>
      <div class="reveal">
        <div class="panel">
          <h2>Visit our office</h2>
          <p style="color:var(--muted);margin-bottom:1rem">Ozone Real Estate — serving NCR since <?= APP_FOUNDED ?>.</p>
          <p style="margin:1rem 0 .5rem;color:var(--muted)">Phone</p>
          <p style="font-weight:700;font-size:1.15rem"><?= e(setting('site_phone')) ?></p>
          <p style="margin:1rem 0 .5rem;color:var(--muted)">Email</p>
          <p style="font-weight:700"><?= e(setting('site_email')) ?></p>
          <p style="margin:1rem 0 .5rem;color:var(--muted)">Office</p>
          <p style="font-weight:700"><?= e(setting('site_address')) ?></p>
          <div class="brand-chips" style="margin-top:1.25rem">
            <span><?= APP_YEARS ?> years</span>
            <span>Advisor-led</span>
            <span>Same-day response</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
