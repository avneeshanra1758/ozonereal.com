<?php
$adminPage = 'blogs';
$pageTitle = 'Blog';
require_once __DIR__ . '/includes/layout-top.php';
require_once __DIR__ . '/includes/bulk.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $returnQs = $_POST['return_qs'] ?? '';

    if ($action === 'delete' && empty($_POST['ids'])) {
        db()->prepare('DELETE FROM blogs WHERE id=?')->execute([(int)($_POST['id'] ?? 0)]);
        flash('success', 'Post deleted.');
        redirect('admin/blogs.php' . ($returnQs ? '?' . $returnQs : ''));
    }

    $ids = bulk_require_ids();
    if ($ids) {
        $ph = bulk_placeholders($ids);
        if ($action === 'bulk_status' && in_array($_POST['bulk_status'] ?? '', ['draft','published','archived'], true)) {
            $status = $_POST['bulk_status'];
            if ($status === 'published') {
                db()->prepare("UPDATE blogs SET status='published', published_at = COALESCE(published_at, NOW()) WHERE id IN ($ph)")->execute($ids);
            } else {
                db()->prepare("UPDATE blogs SET status=? WHERE id IN ($ph)")->execute([$status, ...$ids]);
            }
            flash('success', count($ids) . ' posts set to ' . $status . '.');
        } elseif ($action === 'bulk_delete') {
            db()->prepare("DELETE FROM blogs WHERE id IN ($ph)")->execute($ids);
            flash('success', count($ids) . ' posts deleted.');
        }
        bulk_redirect('admin/blogs.php');
    }
    redirect('admin/blogs.php');
}

$status = $_GET['status'] ?? '';
$category = trim($_GET['category'] ?? '');
$q = trim($_GET['q'] ?? '');
$sql = 'SELECT b.*, u.name AS author_name FROM blogs b LEFT JOIN users u ON u.id=b.author_id WHERE 1=1';
$params = [];
if (in_array($status, ['draft','published','archived'], true)) { $sql .= ' AND b.status=?'; $params[] = $status; }
if ($category !== '') { $sql .= ' AND b.category LIKE ?'; $params[] = '%' . $category . '%'; }
if ($q !== '') {
    $sql .= ' AND (b.title LIKE ? OR b.excerpt LIKE ? OR b.tags LIKE ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like);
}
$sql .= ' ORDER BY b.created_at DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
$cats = db()->query('SELECT DISTINCT category FROM blogs ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);
$returnQs = http_build_query(array_filter($_GET, fn($v) => $v !== '' && $v !== null));
?>

<div class="sa-filter-card">
  <form method="get" class="sa-filter-grid">
    <div class="sa-field"><label>Search</label><input type="search" name="q" value="<?= e($q) ?>" placeholder="Title, tags"></div>
    <div class="sa-field"><label>Status</label>
      <select name="status">
        <option value="">All</option>
        <?php foreach (['draft','published','archived'] as $s): ?>
          <option value="<?= $s ?>" <?= $status===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="sa-field"><label>Category</label>
      <input name="category" list="blog-cats" value="<?= e($category) ?>" placeholder="Any">
      <datalist id="blog-cats"><?php foreach ($cats as $c): ?><option value="<?= e($c) ?>"><?php endforeach; ?></datalist>
    </div>
    <div class="sa-field"><label>&nbsp;</label>
      <div class="sa-actions">
        <button class="sa-btn sa-btn-dark sa-btn-sm" type="submit">Filter</button>
        <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/admin/blogs.php">Reset</a>
        <a class="sa-btn sa-btn-primary sa-btn-sm" href="<?= APP_URL ?>/admin/blog-form.php">+ New post</a>
      </div>
    </div>
  </form>
</div>

<div data-bulk>
  <form method="post" data-bulk-form>
    <?= csrf_field() ?>
    <input type="hidden" name="return_qs" value="<?= e($returnQs) ?>">
    <div data-bulk-id-slot></div>
    <div class="sa-bulk-bar" data-bulk-bar>
      <span><strong data-bulk-count>0</strong> selected</span>
      <select name="bulk_status">
        <option value="published">Publish</option>
        <option value="draft">Draft</option>
        <option value="archived">Archive</option>
      </select>
      <button class="sa-btn sa-btn-primary sa-btn-sm" name="action" value="bulk_status" type="submit">Set status</button>
      <button class="sa-btn sa-btn-danger sa-btn-sm" name="action" value="bulk_delete" type="submit" data-bulk-confirm="Delete selected posts?">Delete</button>
    </div>

    <div class="sa-card">
      <div class="sa-card-head"><h2><?= count($rows) ?> posts</h2></div>
      <div class="sa-table-wrap">
        <table class="sa-table">
          <thead>
            <tr>
              <th class="sa-checkcol"><input type="checkbox" data-bulk-master></th>
              <th>Post</th><th>Category</th><th>Author</th><th>Views</th><th>Status</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td class="sa-checkcol"><input type="checkbox" data-bulk-item value="<?= (int)$r['id'] ?>"></td>
              <td>
                <div style="display:flex;gap:.75rem;align-items:center">
                  <?php if ($r['cover_image']): ?><img src="<?= e(media_url($r['cover_image'])) ?>" style="width:56px;height:40px;object-fit:cover;border-radius:6px" alt=""><?php endif; ?>
                  <div><span class="title"><?= e($r['title']) ?></span><span class="sub"><?= e($r['slug']) ?></span></div>
                </div>
              </td>
              <td><?= e($r['category']) ?></td>
              <td><?= e($r['author_name'] ?: 'Admin') ?></td>
              <td><?= (int)$r['views'] ?></td>
              <td><span class="sa-badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
              <td class="sa-actions">
                <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/admin/blog-form.php?id=<?= (int)$r['id'] ?>">Edit</a>
                <?php if ($r['status']==='published'): ?><a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/blog-post.php?slug=<?= e($r['slug']) ?>" target="_blank">View</a><?php endif; ?>
                <button form="blog-del-<?= (int)$r['id'] ?>" class="sa-btn sa-btn-danger sa-btn-sm" type="submit" onclick="return confirm('Delete post?')">Delete</button>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$rows): ?><tr><td colspan="7"><div class="sa-empty">No posts yet</div></td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </form>
  <?php foreach ($rows as $r): ?>
    <form id="blog-del-<?= (int)$r['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="return_qs" value="<?= e($returnQs) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"></form>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
