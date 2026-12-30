<?php
$adminPage = 'testimonials';
$pageTitle = 'Testimonials';
require_once __DIR__ . '/includes/layout-top.php';
require_once __DIR__ . '/includes/bulk.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $returnQs = $_POST['return_qs'] ?? '';

    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $role = trim($_POST['role'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $rating = min(5, max(1, (int)($_POST['rating'] ?? 5)));
        if ($name && $content) {
            db()->prepare('INSERT INTO testimonials (name, role, content, rating, status) VALUES (?,?,?,?,?)')
               ->execute([$name, $role, $content, $rating, 'active']);
            flash('success', 'Testimonial added.');
        } else flash('error', 'Name and content required.');
        redirect('admin/testimonials.php');
    }

    if (in_array($action, ['toggle','delete'], true) && empty($_POST['ids'])) {
        $id = (int)($_POST['id'] ?? 0);
        if ($action === 'toggle') {
            db()->prepare("UPDATE testimonials SET status = IF(status='active','inactive','active') WHERE id=?")->execute([$id]);
            flash('success', 'Toggled.');
        } else {
            db()->prepare('DELETE FROM testimonials WHERE id=?')->execute([$id]);
            flash('success', 'Deleted.');
        }
        redirect('admin/testimonials.php' . ($returnQs ? '?' . $returnQs : ''));
    }

    $ids = bulk_require_ids();
    if ($ids) {
        $ph = bulk_placeholders($ids);
        if ($action === 'bulk_status' && in_array($_POST['bulk_status'] ?? '', ['active','inactive'], true)) {
            db()->prepare("UPDATE testimonials SET status=? WHERE id IN ($ph)")->execute([$_POST['bulk_status'], ...$ids]);
            flash('success', count($ids) . ' testimonials updated.');
        } elseif ($action === 'bulk_delete') {
            db()->prepare("DELETE FROM testimonials WHERE id IN ($ph)")->execute($ids);
            flash('success', count($ids) . ' testimonials deleted.');
        }
        bulk_redirect('admin/testimonials.php');
    }
    redirect('admin/testimonials.php');
}

$status = $_GET['status'] ?? '';
$q = trim($_GET['q'] ?? '');
$sql = 'SELECT * FROM testimonials WHERE 1=1';
$params = [];
if (in_array($status, ['active','inactive'], true)) { $sql .= ' AND status=?'; $params[] = $status; }
if ($q !== '') { $sql .= ' AND (name LIKE ? OR content LIKE ? OR role LIKE ?)'; $like='%'.$q.'%'; array_push($params,$like,$like,$like); }
$sql .= ' ORDER BY id DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
$returnQs = http_build_query(array_filter(['status'=>$status,'q'=>$q], fn($v) => $v !== '' && $v !== null));
?>

<div class="sa-grid-2">
  <div class="sa-card">
    <div class="sa-card-head"><h2>Add testimonial</h2></div>
    <div class="sa-card-body">
      <form method="post" class="sa-form">
        <?= csrf_field() ?><input type="hidden" name="action" value="add">
        <div class="sa-form-row">
          <div class="sa-field"><label>Name</label><input name="name" required></div>
          <div class="sa-field"><label>Role</label><input name="role" placeholder="Home Buyer"></div>
        </div>
        <div class="sa-field"><label>Content</label><textarea name="content" rows="3" required></textarea></div>
        <div class="sa-field"><label>Rating</label><select name="rating"><?php for ($i=5;$i>=1;$i--): ?><option value="<?= $i ?>"><?= $i ?> ★</option><?php endfor; ?></select></div>
        <button class="sa-btn sa-btn-primary" type="submit" style="width:fit-content">Add</button>
      </form>
    </div>
  </div>

  <div>
    <div class="sa-filter-card">
      <form method="get" class="sa-filter-grid">
        <div class="sa-field"><label>Search</label><input type="search" name="q" value="<?= e($q) ?>"></div>
        <div class="sa-field"><label>Status</label>
          <select name="status">
            <option value="">All</option>
            <option value="active" <?= $status==='active'?'selected':'' ?>>Active</option>
            <option value="inactive" <?= $status==='inactive'?'selected':'' ?>>Inactive</option>
          </select>
        </div>
        <div class="sa-field"><label>&nbsp;</label>
          <div class="sa-actions">
            <button class="sa-btn sa-btn-dark sa-btn-sm" type="submit">Filter</button>
            <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/admin/testimonials.php">Reset</a>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<div data-bulk>
  <form method="post" data-bulk-form>
    <?= csrf_field() ?>
    <input type="hidden" name="return_qs" value="<?= e($returnQs) ?>">
    <div data-bulk-id-slot></div>
    <div class="sa-bulk-bar" data-bulk-bar>
      <span><strong data-bulk-count>0</strong> selected</span>
      <select name="bulk_status"><option value="active">Active</option><option value="inactive">Inactive</option></select>
      <button class="sa-btn sa-btn-primary sa-btn-sm" name="action" value="bulk_status" type="submit">Set status</button>
      <button class="sa-btn sa-btn-danger sa-btn-sm" name="action" value="bulk_delete" type="submit" data-bulk-confirm="Delete selected?">Delete</button>
    </div>

    <div class="sa-card">
      <div class="sa-card-head"><h2><?= count($rows) ?> testimonials</h2></div>
      <div class="sa-table-wrap">
        <table class="sa-table">
          <thead>
            <tr>
              <th class="sa-checkcol"><input type="checkbox" data-bulk-master></th>
              <th>Name</th><th>Content</th><th>★</th><th>Status</th><th></th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td class="sa-checkcol"><input type="checkbox" data-bulk-item value="<?= (int)$r['id'] ?>"></td>
              <td><span class="title"><?= e($r['name']) ?></span><span class="sub"><?= e($r['role']) ?></span></td>
              <td style="max-width:320px"><?= e($r['content']) ?></td>
              <td><?= (int)$r['rating'] ?></td>
              <td><span class="sa-badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
              <td class="sa-actions">
                <button form="t-tog-<?= (int)$r['id'] ?>" class="sa-btn sa-btn-ghost sa-btn-sm" type="submit">Toggle</button>
                <button form="t-del-<?= (int)$r['id'] ?>" class="sa-btn sa-btn-danger sa-btn-sm" type="submit" onclick="return confirm('Delete?')">Delete</button>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </form>
  <?php foreach ($rows as $r): ?>
    <form id="t-tog-<?= (int)$r['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="return_qs" value="<?= e($returnQs) ?>"><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"></form>
    <form id="t-del-<?= (int)$r['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="return_qs" value="<?= e($returnQs) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"></form>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
