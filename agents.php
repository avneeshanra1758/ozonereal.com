<?php
$activeNav = 'agents';
$pageTitle = 'Our Agents — Ozone Real Estate';
require_once __DIR__ . '/includes/header.php';

$agents = db()->query("SELECT u.*,
  (SELECT COUNT(*) FROM properties p WHERE p.user_id = u.id AND p.status = 'approved') AS listing_count
  FROM users u WHERE u.role = 'agent' AND u.status = 'active' ORDER BY u.name")->fetchAll();
?>

<section class="page-hero">
  <div class="container">
    <p class="eyebrow">Ozone advisors</p>
    <h1>People who carry the brand</h1>
    <p class="lead"><?= APP_YEARS ?> years of neighbourhood expertise — transparent guidance, honest pricing, and representation you can trust from shortlist to handover.</p>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="agent-grid">
      <?php foreach ($agents as $agent): ?>
      <article class="agent-card reveal">
        <div class="agent-avatar"><?= e(mb_substr($agent['name'], 0, 1)) ?></div>
        <h3><?= e($agent['name']) ?></h3>
        <div class="role"><?= e($agent['company'] ?: 'Ozone Agent') ?></div>
        <p><?= e($agent['bio'] ?: 'Helping clients buy, sell, and rent with confidence.') ?></p>
        <p style="margin-top:.75rem;font-weight:700;color:var(--forest)"><?= (int)$agent['listing_count'] ?> active listings</p>
        <div style="margin-top:1rem;display:flex;gap:.5rem;justify-content:center;flex-wrap:wrap">
          <?php if ($agent['phone']): ?><a class="btn btn-dark btn-sm" href="tel:<?= e($agent['phone']) ?>">Call</a><?php endif; ?>
          <a class="btn btn-outline btn-sm" href="mailto:<?= e($agent['email']) ?>">Email</a>
          <a class="btn btn-outline btn-sm" href="<?= APP_URL ?>/properties.php?q=<?= urlencode($agent['name']) ?>">Listings</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
