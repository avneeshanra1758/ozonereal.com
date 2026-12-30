<?php
require_once __DIR__ . '/includes/functions.php';
$slug = trim($_GET['slug'] ?? '');
$stmt = db()->prepare("SELECT b.*, u.name AS author_name FROM blogs b LEFT JOIN users u ON u.id=b.author_id WHERE b.slug=? AND b.status='published'");
$stmt->execute([$slug]);
$post = $stmt->fetch();
if (!$post) {
    flash('error', 'Post not found.');
    redirect('blog.php');
}
db()->prepare('UPDATE blogs SET views = views + 1 WHERE id=?')->execute([$post['id']]);

$activeNav = 'blog';
$pageTitle = $post['title'] . ' — Ozone';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <p class="eyebrow"><?= e($post['category']) ?></p>
    <h1><?= e($post['title']) ?></h1>
    <p class="lead"><?= e($post['excerpt']) ?></p>
    <p style="color:var(--muted);font-size:.9rem;margin-top:.75rem">
      By <?= e($post['author_name'] ?: 'Ozone') ?>
      · <?= e($post['published_at'] ? date('d M Y', strtotime($post['published_at'])) : '') ?>
      · <?= (int)$post['views'] ?> views
    </p>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container" style="max-width:760px">
    <?php if ($post['cover_image']): ?>
      <img src="<?= e(media_url($post['cover_image'])) ?>" alt="" style="width:100%;border-radius:22px;margin-bottom:2rem;aspect-ratio:16/9;object-fit:cover">
    <?php endif; ?>
    <div class="panel" style="font-size:1.05rem;line-height:1.75;color:var(--ink-soft)">
      <?= $post['content'] /* admin-managed HTML */ ?>
    </div>
    <div style="margin-top:1.5rem">
      <a class="btn btn-outline" href="<?= APP_URL ?>/blog.php">← All posts</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
