<?php
$adminPage = 'messages';
$pageTitle = 'Messages';
require_once __DIR__ . '/includes/layout-top.php';
require_once __DIR__ . '/includes/bulk.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $returnQs = $_POST['return_qs'] ?? '';

    if (in_array($action, ['status','delete'], true) && empty($_POST['ids'])) {
        $id = (int)($_POST['id'] ?? 0);
        if ($action === 'status' && in_array($_POST['status'] ?? '', ['new','read','replied'], true)) {
            db()->prepare('UPDATE contact_messages SET status=? WHERE id=?')->execute([$_POST['status'], $id]);
            flash('success', 'Updated.');
        } elseif ($action === 'delete') {
            db()->prepare('DELETE FROM contact_messages WHERE id=?')->execute([$id]);
            flash('success', 'Deleted.');
        }
        redirect('admin/messages.php' . ($returnQs ? '?' . $returnQs : ''));
    }

    $ids = bulk_require_ids();
    if ($ids) {
        $ph = bulk_placeholders($ids);
        if ($action === 'bulk_status' && in_array($_POST['bulk_status'] ?? '', ['new','read','replied'], true)) {
            db()->prepare("UPDATE contact_messages SET status=? WHERE id IN ($ph)")->execute([$_POST['bulk_status'], ...$ids]);
            flash('success', count($ids) . ' messages updated.');
        } elseif ($action === 'bulk_delete') {
            db()->prepare("DELETE FROM contact_messages WHERE id IN ($ph)")->execute($ids);
            flash('success', count($ids) . ' messages deleted.');
        }
        bulk_redirect('admin/messages.php');
    }
    redirect('admin/messages.php');
}

$status = $_GET['status'] ?? '';
$q = trim($_GET['q'] ?? '');
$sql = 'SELECT * FROM contact_messages WHERE 1=1';
$params = [];
if (in_array($status, ['new','read','replied'], true)) { $sql .= ' AND status=?'; $params[] = $status; }
if ($q !== '') {
    $sql .= ' AND (name LIKE ? OR email LIKE ? OR subject LIKE ? OR message LIKE ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like, $like);
}
$sql .= ' ORDER BY created_at DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
$returnQs = http_build_query(array_filter($_GET, fn($v) => $v !== '' && $v !== null));
?>

<div class="sa-filter-card">
  <form method="get" class="sa-filter-grid">
    <div class="sa-field"><label>Search</label><input type="search" name="q" value="<?= e($q) ?>" placeholder="Name, email, subject"></div>
    <div class="sa-field"><label>Status</label>
      <select name="status">
        <option value="">All</option>
        <?php foreach (['new','read','replied'] as $s): ?>
          <option value="<?= $s ?>" <?= $status===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="sa-field"><label>&nbsp;</label>
      <div class="sa-actions">
        <button class="sa-btn sa-btn-dark sa-btn-sm" type="submit">Filter</button>
        <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/admin/messages.php">Reset</a>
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
        <?php foreach (['new','read','replied'] as $s): ?><option value="<?= $s ?>"><?= ucfirst($s) ?></option><?php endforeach; ?>
      </select>
      <button class="sa-btn sa-btn-primary sa-btn-sm" name="action" value="bulk_status" type="submit">Set status</button>
      <button class="sa-btn sa-btn-danger sa-btn-sm" name="action" value="bulk_delete" type="submit" data-bulk-confirm="Delete selected messages?">Delete</button>
    </div>

    <div class="sa-card">
      <div class="sa-card-head"><h2><?= count($rows) ?> messages</h2></div>
      <div class="sa-table-wrap">
        <table class="sa-table">
          <thead>
            <tr>
              <th class="sa-checkcol"><input type="checkbox" data-bulk-master></th>
              <th>From</th><th>Subject</th><th>Message</th><th>Status</th><th>Date</th><th></th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td class="sa-checkcol"><input type="checkbox" data-bulk-item value="<?= (int)$r['id'] ?>"></td>
              <td><span class="title"><?= e($r['name']) ?></span><span class="sub"><?= e($r['email']) ?> <?= e($r['phone'] ?? '') ?></span></td>
              <td><?= e($r['subject'] ?: '—') ?></td>
              <td style="max-width:300px"><?= e($r['message']) ?></td>
              <td>
                <div class="sa-actions">
                  <select form="msg-<?= (int)$r['id'] ?>" name="status" style="padding:.35rem;border-radius:8px;border:1px solid var(--sa-border)">
                    <?php foreach (['new','read','replied'] as $s): ?>
                      <option value="<?= $s ?>" <?= $r['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button form="msg-<?= (int)$r['id'] ?>" class="sa-btn sa-btn-ghost sa-btn-sm" type="submit">Save</button>
                </div>
              </td>
              <td><?= e(date('d M Y', strtotime($r['created_at']))) ?></td>
              <td><button form="msg-del-<?= (int)$r['id'] ?>" class="sa-btn sa-btn-danger sa-btn-sm" type="submit" onclick="return confirm('Delete?')">Delete</button></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$rows): ?><tr><td colspan="7"><div class="sa-empty">Inbox empty</div></td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </form>
  <?php foreach ($rows as $r): ?>
    <form id="msg-<?= (int)$r['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="return_qs" value="<?= e($returnQs) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="action" value="status"></form>
    <form id="msg-del-<?= (int)$r['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="return_qs" value="<?= e($returnQs) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="action" value="delete"></form>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
