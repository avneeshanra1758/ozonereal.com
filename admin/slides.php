<?php
$adminPage = 'slides';
$pageTitle = 'Hero slides';
require_once __DIR__ . '/includes/layout-top.php';
require_once __DIR__ . '/includes/bulk.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if (in_array($action, ['bulk_status','bulk_delete'], true)) {
        $ids = bulk_require_ids();
        if ($ids) {
            $ph = bulk_placeholders($ids);
            if ($action === 'bulk_status' && in_array($_POST['bulk_status'] ?? '', ['active','inactive'], true)) {
                db()->prepare("UPDATE hero_slides SET status=? WHERE id IN ($ph)")->execute([$_POST['bulk_status'], ...$ids]);
                flash('success', count($ids) . ' slides updated.');
            } elseif ($action === 'bulk_delete') {
                db()->prepare("DELETE FROM hero_slides WHERE id IN ($ph)")->execute($ids);
                flash('success', count($ids) . ' slides deleted.');
            }
            bulk_redirect('admin/slides.php');
        }
    }

    if ($action === 'save') {
        $title = trim($_POST['title'] ?? '');
        $subtitle = trim($_POST['subtitle'] ?? '');
        $image = trim($_POST['image_url'] ?? '');
        $btnText = trim($_POST['button_text'] ?? '');
        $btnLink = trim($_POST['button_link'] ?? '');
        $sort = (int)($_POST['sort_order'] ?? 0);
        $status = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';
        if (!empty($_FILES['image_file']['name'])) {
            $up = upload_media_file($_FILES['image_file'], 'hero', (int)$user['id']);
            if ($up) $image = $up['url'];
        }
        if ($title === '' || $image === '') {
            flash('error', 'Title and image are required.');
            redirect('admin/slides.php');
        }
        if ($id) {
            db()->prepare('UPDATE hero_slides SET title=?, subtitle=?, image_url=?, button_text=?, button_link=?, sort_order=?, status=? WHERE id=?')
               ->execute([$title,$subtitle,$image,$btnText,$btnLink,$sort,$status,$id]);
            flash('success', 'Slide updated.');
        } else {
            db()->prepare('INSERT INTO hero_slides (title,subtitle,image_url,button_text,button_link,sort_order,status) VALUES (?,?,?,?,?,?,?)')
               ->execute([$title,$subtitle,$image,$btnText,$btnLink,$sort,$status]);
            flash('success', 'Slide created.');
        }
        redirect('admin/slides.php');
    }
    if ($action === 'delete' && $id) {
        db()->prepare('DELETE FROM hero_slides WHERE id=?')->execute([$id]);
        flash('success', 'Slide deleted.');
        redirect('admin/slides.php');
    }
}

$edit = null;
$showSlideForm = isset($_GET['edit']);
if ($showSlideForm && (int)$_GET['edit'] > 0) {
    $stmt = db()->prepare('SELECT * FROM hero_slides WHERE id=?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}
$statusFilter = $_GET['status'] ?? '';
$sql = 'SELECT * FROM hero_slides WHERE 1=1';
$params = [];
if (in_array($statusFilter, ['active','inactive'], true)) { $sql .= ' AND status=?'; $params[] = $statusFilter; }
$sql .= ' ORDER BY sort_order, id';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
$returnQs = http_build_query(array_filter(['status'=>$statusFilter], fn($v) => $v !== '' && $v !== null));
?>

<div class="sa-toolbar">
  <p style="color:var(--sa-muted)">Control homepage hero messaging and imagery.</p>
  <div class="sa-actions">
    <a class="sa-btn sa-btn-sm <?= $statusFilter===''?'sa-btn-dark':'sa-btn-ghost' ?>" href="?">All</a>
    <a class="sa-btn sa-btn-sm <?= $statusFilter==='active'?'sa-btn-dark':'sa-btn-ghost' ?>" href="?status=active">Active</a>
    <a class="sa-btn sa-btn-sm <?= $statusFilter==='inactive'?'sa-btn-dark':'sa-btn-ghost' ?>" href="?status=inactive">Inactive</a>
    <a class="sa-btn sa-btn-primary" href="?edit=0">+ Add slide</a>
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
      <button class="sa-btn sa-btn-danger sa-btn-sm" name="action" value="bulk_delete" type="submit" data-bulk-confirm="Delete selected slides?">Delete</button>
    </div>

    <div class="sa-card">
      <div class="sa-table-wrap">
        <table class="sa-table">
          <thead>
            <tr>
              <th class="sa-checkcol"><input type="checkbox" data-bulk-master></th>
              <th>Preview</th><th>Title</th><th>CTA</th><th>Order</th><th>Status</th><th></th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td class="sa-checkcol"><input type="checkbox" data-bulk-item value="<?= (int)$r['id'] ?>"></td>
              <td><img src="<?= e($r['image_url']) ?>" style="width:88px;height:52px;object-fit:cover;border-radius:8px" alt=""></td>
              <td><span class="title"><?= e($r['title']) ?></span><span class="sub"><?= e($r['subtitle']) ?></span></td>
              <td><?= e($r['button_text'] ?: '—') ?><span class="sub"><?= e($r['button_link']) ?></span></td>
              <td><?= (int)$r['sort_order'] ?></td>
              <td><span class="sa-badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
              <td class="sa-actions">
                <a class="sa-btn sa-btn-ghost sa-btn-sm" href="?edit=<?= (int)$r['id'] ?>">Edit</a>
                <button form="slide-del-<?= (int)$r['id'] ?>" class="sa-btn sa-btn-danger sa-btn-sm" type="submit" onclick="return confirm('Delete?')">Delete</button>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </form>
  <?php foreach ($rows as $r): ?>
    <form id="slide-del-<?= (int)$r['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"></form>
  <?php endforeach; ?>
</div>

<?php if ($showSlideForm):
  $p = $edit ?: ['title'=>'','subtitle'=>'','image_url'=>'','button_text'=>'Explore','button_link'=>'properties.php','sort_order'=>0,'status'=>'active'];
?>
<div class="sa-card">
  <div class="sa-card-head"><h2><?= $edit ? 'Edit slide' : 'New slide' ?></h2><a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/admin/slides.php">Close</a></div>
  <div class="sa-card-body">
    <form method="post" enctype="multipart/form-data" class="sa-form">
      <?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
      <div class="sa-form-row">
        <div class="sa-field"><label>Title *</label><input name="title" required value="<?= e($p['title']) ?>"></div>
        <div class="sa-field"><label>Subtitle</label><input name="subtitle" value="<?= e($p['subtitle'] ?? '') ?>"></div>
      </div>
      <div class="sa-form-row">
        <div class="sa-field"><label>Image URL *</label><input name="image_url" value="<?= e($p['image_url'] ?? '') ?>"></div>
        <div class="sa-field"><label>Or upload</label><input type="file" name="image_file" accept="image/*"></div>
      </div>
      <div class="sa-form-row-3">
        <div class="sa-field"><label>Button text</label><input name="button_text" value="<?= e($p['button_text'] ?? '') ?>"></div>
        <div class="sa-field"><label>Button link</label><input name="button_link" value="<?= e($p['button_link'] ?? '') ?>"></div>
        <div class="sa-field"><label>Sort</label><input type="number" name="sort_order" value="<?= e($p['sort_order'] ?? 0) ?>"></div>
      </div>
      <div class="sa-field"><label>Status</label><select name="status"><option value="active" <?= ($p['status']??'')==='active'?'selected':'' ?>>Active</option><option value="inactive" <?= ($p['status']??'')==='inactive'?'selected':'' ?>>Inactive</option></select></div>
      <button class="sa-btn sa-btn-primary" type="submit" style="width:fit-content">Save slide</button>
    </form>
  </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
