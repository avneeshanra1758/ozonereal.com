<?php
require_once __DIR__ . '/includes/functions.php';
$slug = trim($_GET['slug'] ?? '');
$stmt = db()->prepare("SELECT * FROM pages WHERE slug=? AND status='published'");
$stmt->execute([$slug]);
$page = $stmt->fetch();
if (!$page) {
    flash('error', 'Page not found.');
    redirect('index.php');
}

$activeNav = '';
$pageTitle = ($page['meta_title'] ?: $page['title']) . ' — Ozone';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <p class="eyebrow">Info</p>
    <h1><?= e($page['title']) ?></h1>
    <?php if ($page['meta_description']): ?><p class="lead"><?= e($page['meta_description']) ?></p><?php endif; ?>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container" style="max-width:800px">
    <div class="panel" style="font-size:1.05rem;line-height:1.75;color:var(--ink-soft)">
      <?= $page['content'] ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
