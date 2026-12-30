<?php
$adminPage = 'inquiries';
$pageTitle = 'Inquiries';
require_once __DIR__ . '/includes/layout-top.php';
require_once __DIR__ . '/includes/bulk.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $returnQs = $_POST['return_qs'] ?? '';

    if (in_array($action, ['status','delete'], true) && empty($_POST['ids'])) {
        $id = (int)($_POST['id'] ?? 0);
        if ($action === 'status' && in_array($_POST['status'] ?? '', ['new','read','replied','closed'], true)) {
            db()->prepare('UPDATE inquiries SET status=? WHERE id=?')->execute([$_POST['status'], $id]);
            flash('success', 'Inquiry updated.');
        } elseif ($action === 'delete') {
            db()->prepare('DELETE FROM inquiries WHERE id=?')->execute([$id]);
            flash('success', 'Deleted.');
        }
        redirect('admin/inquiries.php' . ($returnQs ? '?' . $returnQs : ''));
    }

    $ids = bulk_require_ids();
    if ($ids) {
        $ph = bulk_placeholders($ids);
        if ($action === 'bulk_status' && in_array($_POST['bulk_status'] ?? '', ['new','read','replied','closed'], true)) {
            db()->prepare("UPDATE inquiries SET status=? WHERE id IN ($ph)")->execute([$_POST['bulk_status'], ...$ids]);
            flash('success', count($ids) . ' inquiries updated.');
        } elseif ($action === 'bulk_delete') {
            db()->prepare("DELETE FROM inquiries WHERE id IN ($ph)")->execute($ids);
            flash('success', count($ids) . ' inquiries deleted.');
        }
        bulk_redirect('admin/inquiries.php');
    }
    redirect('admin/inquiries.php');
}

$status = $_GET['status'] ?? '';
$q = trim($_GET['q'] ?? '');
$sql = 'SELECT i.*, p.title AS property_title, p.slug, u.name AS owner_name
  FROM inquiries i
  JOIN properties p ON p.id=i.property_id
  JOIN users u ON u.id=p.user_id WHERE 1=1';
$params = [];
if (in_array($status, ['new','read','replied','closed'], true)) { $sql .= ' AND i.status=?'; $params[] = $status; }
if ($q !== '') {
    $sql .= ' AND (i.name LIKE ? OR i.email LIKE ? OR i.message LIKE ? OR p.title LIKE ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like, $like);
}
$sql .= ' ORDER BY i.created_at DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
$returnQs = http_build_query(array_filter($_GET, fn($v) => $v !== '' && $v !== null));
?>

<div class="sa-filter-card">
  <form method="get" class="sa-filter-grid">
    <div class="sa-field"><label>Search</label><input type="search" name="q" value="<?= e($q) ?>" placeholder="Name, email, property"></div>
    <div class="sa-field"><label>Status</label>
      <select name="status">
        <option value="">All</option>
        <?php foreach (['new','read','replied','closed'] as $s): ?>
          <option value="<?= $s ?>" <?= $status===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="sa-field"><label>&nbsp;</label>
      <div class="sa-actions">
        <button class="sa-btn sa-btn-dark sa-btn-sm" type="submit">Filter</button>
        <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/admin/inquiries.php">Reset</a>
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
        <?php foreach (['new','read','replied','closed'] as $s): ?><option value="<?= $s ?>"><?= ucfirst($s) ?></option><?php endforeach; ?>
      </select>
      <button class="sa-btn sa-btn-primary sa-btn-sm" name="action" value="bulk_status" type="submit">Set status</button>
      <button class="sa-btn sa-btn-danger sa-btn-sm" name="action" value="bulk_delete" type="submit" data-bulk-confirm="Delete selected inquiries?">Delete</button>
    </div>

    <div class="sa-card">
      <div class="sa-card-head"><h2><?= count($rows) ?> inquiries</h2></div>
      <div class="sa-table-wrap">
        <table class="sa-table">
          <thead>
            <tr>
              <th class="sa-checkcol"><input type="checkbox" data-bulk-master></th>
              <th>Property</th><th>Lead</th><th>Message</th><th>Owner</th><th>Status</th><th>Date</th><th></th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td class="sa-checkcol"><input type="checkbox" data-bulk-item value="<?= (int)$r['id'] ?>"></td>
              <td><a class="title" href="<?= APP_URL ?>/property.php?slug=<?= e($r['slug']) ?>" target="_blank"><?= e($r['property_title']) ?></a></td>
              <td><span class="title"><?= e($r['name']) ?></span><span class="sub"><?= e($r['email']) ?> <?= e($r['phone'] ?? '') ?></span></td>
              <td style="max-width:240px"><?= e($r['message']) ?></td>
              <td><?= e($r['owner_name']) ?></td>
              <td>
                <div class="sa-actions">
                  <select form="inq-<?= (int)$r['id'] ?>" name="status" style="padding:.35rem;border-radius:8px;border:1px solid var(--sa-border)">
                    <?php foreach (['new','read','replied','closed'] as $s): ?>
                      <option value="<?= $s ?>" <?= $r['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button form="inq-<?= (int)$r['id'] ?>" class="sa-btn sa-btn-ghost sa-btn-sm" type="submit">Save</button>
                </div>
              </td>
              <td><?= e(date('d M Y', strtotime($r['created_at']))) ?></td>
              <td><button form="inq-del-<?= (int)$r['id'] ?>" class="sa-btn sa-btn-danger sa-btn-sm" type="submit" onclick="return confirm('Delete?')">Delete</button></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$rows): ?><tr><td colspan="8"><div class="sa-empty">No inquiries</div></td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </form>
  <?php foreach ($rows as $r): ?>
    <form id="inq-<?= (int)$r['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="return_qs" value="<?= e($returnQs) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="action" value="status"></form>
    <form id="inq-del-<?= (int)$r['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="return_qs" value="<?= e($returnQs) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="action" value="delete"></form>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
