<?php
$adminPage = 'blogs';
$pageTitle = 'Blog editor';
require_once __DIR__ . '/includes/layout-top.php';

$id = (int)($_GET['id'] ?? 0);
$post = null;
if ($id) {
    $stmt = db()->prepare('SELECT * FROM blogs WHERE id=?');
    $stmt->execute([$id]);
    $post = $stmt->fetch();
    if (!$post) { flash('error','Post not found'); redirect('admin/blogs.php'); }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category = trim($_POST['category'] ?? 'General');
    $tags = trim($_POST['tags'] ?? '');
    $status = in_array($_POST['status'] ?? '', ['draft','published','archived'], true) ? $_POST['status'] : 'draft';
    $cover = trim($_POST['cover_image'] ?? '');
    $slug = unique_table_slug('blogs', $title ?: 'post', $id ?: null);

    if ($title === '' || $content === '') {
        flash('error', 'Title and content are required.');
        redirect($id ? 'admin/blog-form.php?id='.$id : 'admin/blog-form.php');
    }

    if (!empty($_FILES['cover_file']['name'])) {
        $up = upload_media_file($_FILES['cover_file'], 'blog', (int)$user['id']);
        if ($up) $cover = $up['url'];
    }

    $publishedAt = $status === 'published' ? ($post['published_at'] ?? date('Y-m-d H:i:s')) : null;
    if ($status === 'published' && empty($post['published_at'])) $publishedAt = date('Y-m-d H:i:s');

    if ($id) {
        db()->prepare('UPDATE blogs SET title=?, slug=?, excerpt=?, content=?, cover_image=?, category=?, tags=?, status=?, published_at=? WHERE id=?')
           ->execute([$title,$slug,$excerpt,$content,$cover,$category,$tags,$status,$publishedAt,$id]);
        flash('success', 'Post updated.');
    } else {
        db()->prepare('INSERT INTO blogs (author_id,title,slug,excerpt,content,cover_image,category,tags,status,published_at) VALUES (?,?,?,?,?,?,?,?,?,?)')
           ->execute([(int)$user['id'],$title,$slug,$excerpt,$content,$cover,$category,$tags,$status,$publishedAt]);
        flash('success', 'Post created.');
    }
    redirect('admin/blogs.php');
}

$p = $post ?: [];
?>

<div class="sa-card">
  <div class="sa-card-head">
    <h2><?= $id ? 'Edit post' : 'New post' ?></h2>
    <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/admin/blogs.php">Back</a>
  </div>
  <div class="sa-card-body">
    <form method="post" enctype="multipart/form-data" class="sa-form">
      <?= csrf_field() ?>
      <div class="sa-field"><label>Title *</label><input name="title" required value="<?= e($p['title'] ?? '') ?>"></div>
      <div class="sa-field"><label>Excerpt</label><textarea name="excerpt" rows="2"><?= e($p['excerpt'] ?? '') ?></textarea></div>
      <div class="sa-field"><label>Content (HTML allowed) *</label><textarea name="content" rows="12" required><?= e($p['content'] ?? '') ?></textarea></div>
      <div class="sa-form-row-3">
        <div class="sa-field"><label>Category</label><input name="category" value="<?= e($p['category'] ?? 'General') ?>"></div>
        <div class="sa-field"><label>Tags</label><input name="tags" value="<?= e($p['tags'] ?? '') ?>" placeholder="pricing,ncr"></div>
        <div class="sa-field"><label>Status</label>
          <select name="status">
            <?php foreach (['draft','published','archived'] as $s): ?>
              <option value="<?= $s ?>" <?= ($p['status'] ?? 'draft')===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="sa-form-row">
        <div class="sa-field"><label>Cover image URL</label><input name="cover_image" value="<?= e($p['cover_image'] ?? '') ?>" placeholder="https://..."></div>
        <div class="sa-field"><label>Or upload cover</label><input type="file" name="cover_file" accept="image/*"></div>
      </div>
      <button class="sa-btn sa-btn-primary" type="submit" style="width:fit-content">Save post</button>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
