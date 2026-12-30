<?php
$activeNav = 'blog';
$pageTitle = 'Blog — Ozone Real Estate';
require_once __DIR__ . '/includes/header.php';

$posts = db()->query("SELECT b.*, u.name AS author_name FROM blogs b LEFT JOIN users u ON u.id=b.author_id WHERE b.status='published' ORDER BY b.published_at DESC")->fetchAll();
?>

<section class="page-hero">
  <div class="container">
    <p class="eyebrow">Ozone Journal · Est. <?= APP_FOUNDED ?></p>
    <h1>Insights from <?= APP_YEARS ?> years in the market</h1>
    <p class="lead">Pricing playbooks, neighbourhood notes, and listing advice drawn from real NCR deals — not theory.</p>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="prop-grid">
      <?php foreach ($posts as $post): ?>
      <article class="prop-card reveal">
        <a href="<?= APP_URL ?>/blog-post.php?slug=<?= e($post['slug']) ?>" class="prop-media">
          <img src="<?= e(media_url($post['cover_image']) ?: 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=800&q=80') ?>" alt="<?= e($post['title']) ?>" loading="lazy">
        </a>
        <div class="prop-body">
          <div style="font-size:.75rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--ozone-deep)"><?= e($post['category']) ?></div>
          <a class="prop-title" href="<?= APP_URL ?>/blog-post.php?slug=<?= e($post['slug']) ?>"><?= e($post['title']) ?></a>
          <p style="color:var(--muted);font-size:.92rem"><?= e($post['excerpt']) ?></p>
          <div class="prop-meta">
            <span><?= e($post['author_name'] ?: 'Ozone') ?></span>
            <span><?= e($post['published_at'] ? date('d M Y', strtotime($post['published_at'])) : '') ?></span>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
      <?php if (!$posts): ?>
        <div class="panel" style="grid-column:1/-1;text-align:center">No posts published yet.</div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
