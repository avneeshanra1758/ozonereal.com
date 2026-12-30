<?php
$dashPage = 'inquiries';
$pageTitle = 'Inquiries';
require_once __DIR__ . '/includes/layout-top.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'status') {
    verify_csrf();
    $inqId = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? 'read';
    if (!in_array($status, ['new','read','replied','closed'], true)) $status = 'read';
    $stmt = db()->prepare('UPDATE inquiries i
      INNER JOIN properties p ON p.id = i.property_id
      SET i.status = ?
      WHERE i.id = ? AND p.user_id = ?');
    $stmt->execute([$status, $inqId, $user['id']]);
    flash('success', 'Inquiry updated.');
    redirect('dashboard/inquiries.php');
}

$stmt = db()->prepare('SELECT i.*, p.title AS property_title, p.slug
  FROM inquiries i
  JOIN properties p ON p.id = i.property_id
  WHERE p.user_id = ?
  ORDER BY i.created_at DESC');
$stmt->execute([$user['id']]);
$rows = $stmt->fetchAll();
?>

<div class="sa-toolbar">
  <div>
    <div class="crumb" style="margin-bottom:.15rem">Leads</div>
    <strong style="font-size:1rem"><?= count($rows) ?> inquir<?= count($rows) === 1 ? 'y' : 'ies' ?></strong>
  </div>
</div>

<div class="sa-card">
  <div class="sa-card-body" style="padding:0">
    <?php if (!$rows): ?>
      <div class="ud-empty">
        <strong>No inquiries yet</strong>
        When buyers message your listings, they will show up here.
      </div>
    <?php else: ?>
      <div class="sa-table-wrap">
        <table class="sa-table">
          <thead>
            <tr><th>Property</th><th>From</th><th>Message</th><th>Status</th><th>Date</th><th>Update</th></tr>
          </thead>
          <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td>
                <a class="title" href="<?= APP_URL ?>/property.php?slug=<?= e($r['slug']) ?>" target="_blank"><?= e($r['property_title']) ?></a>
              </td>
              <td>
                <span class="title"><?= e($r['name']) ?></span>
                <span class="sub"><?= e($r['email']) ?><?= $r['phone'] ? ' · ' . e($r['phone']) : '' ?></span>
              </td>
              <td style="max-width:280px;font-size:.85rem;color:var(--sa-muted)"><?= e($r['message']) ?></td>
              <td>
                <span class="sa-badge <?= $r['status']==='new'?'pending':($r['status']==='closed'?'inactive':'ok') ?>">
                  <?= e($r['status']) ?>
                </span>
              </td>
              <td><?= e(date('d M Y', strtotime($r['created_at']))) ?></td>
              <td>
                <form method="post" class="sa-actions" style="margin:0">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="status">
                  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                  <select name="status" style="padding:.4rem .55rem;border:1px solid var(--sa-border);border-radius:8px;background:#fff;font-size:.78rem">
                    <?php foreach (['new','read','replied','closed'] as $s): ?>
                      <option value="<?= $s ?>" <?= $r['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button class="sa-btn sa-btn-ghost sa-btn-sm" type="submit">Save</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
