<?php
$adminPage = 'subscriptions';
$pageTitle = 'Subscriptions';
require_once __DIR__ . '/includes/layout-top.php';
require_once __DIR__ . '/includes/bulk.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $returnQs = $_POST['return_qs'] ?? '';

    if ($action === 'create') {
        $userId = (int)($_POST['user_id'] ?? 0);
        $packageId = (int)($_POST['package_id'] ?? 0);
        $amount = (float)($_POST['amount'] ?? 0);
        $method = trim($_POST['payment_method'] ?? 'manual');
        $ref = trim($_POST['payment_ref'] ?? '');
        $status = in_array($_POST['payment_status'] ?? '', ['pending','paid','failed','refunded','cancelled'], true) ? $_POST['payment_status'] : 'pending';
        $notes = trim($_POST['notes'] ?? '');
        $pkg = db()->prepare('SELECT * FROM packages WHERE id=?');
        $pkg->execute([$packageId]);
        $package = $pkg->fetch();
        $usr = db()->prepare('SELECT id FROM users WHERE id=?');
        $usr->execute([$userId]);
        if (!$package || !$usr->fetch()) {
            flash('error', 'Invalid user or package.');
            redirect('admin/subscriptions.php?action=add');
        }
        if ($amount <= 0) $amount = (float)$package['price'];
        $starts = date('Y-m-d H:i:s');
        $ends = date('Y-m-d H:i:s', strtotime('+' . (int)$package['duration_days'] . ' days'));
        db()->prepare('INSERT INTO subscriptions (user_id, package_id, amount, payment_method, payment_ref, payment_status, starts_at, ends_at, notes) VALUES (?,?,?,?,?,?,?,?,?)')
           ->execute([$userId, $packageId, $amount, $method, $ref, $status, $status === 'paid' ? $starts : null, $status === 'paid' ? $ends : null, $notes]);
        $subId = (int) db()->lastInsertId();
        if ($status === 'paid') {
            db()->prepare('INSERT INTO payments (subscription_id, user_id, amount, method, reference, status, paid_at) VALUES (?,?,?,?,?,"completed",NOW())')
               ->execute([$subId, $userId, $amount, $method, $ref ?: ('OZ-' . $subId)]);
        }
        flash('success', 'Subscription recorded.');
        redirect('admin/subscriptions.php');
    }

    if ($action === 'status' && empty($_POST['ids'])) {
        mark_subscription_status((int)($_POST['id'] ?? 0), $_POST['payment_status'] ?? 'pending');
        flash('success', 'Subscription updated.');
        redirect('admin/subscriptions.php' . ($returnQs ? '?' . $returnQs : ''));
    }

    if ($action === 'delete' && empty($_POST['ids'])) {
        db()->prepare('DELETE FROM subscriptions WHERE id=?')->execute([(int)($_POST['id'] ?? 0)]);
        flash('success', 'Subscription deleted.');
        redirect('admin/subscriptions.php' . ($returnQs ? '?' . $returnQs : ''));
    }

    $ids = bulk_require_ids();
    if ($ids) {
        if ($action === 'bulk_status' && in_array($_POST['bulk_status'] ?? '', ['pending','paid','failed','refunded','cancelled'], true)) {
            foreach ($ids as $id) mark_subscription_status($id, $_POST['bulk_status']);
            flash('success', count($ids) . ' subscriptions updated.');
        } elseif ($action === 'bulk_delete') {
            $ph = bulk_placeholders($ids);
            db()->prepare("DELETE FROM subscriptions WHERE id IN ($ph)")->execute($ids);
            flash('success', count($ids) . ' subscriptions deleted.');
        }
        bulk_redirect('admin/subscriptions.php');
    }
    redirect('admin/subscriptions.php');
}

function mark_subscription_status(int $id, string $status): void
{
    if (!in_array($status, ['pending','paid','failed','refunded','cancelled'], true)) return;
    $sub = db()->prepare('SELECT s.*, p.duration_days FROM subscriptions s JOIN packages p ON p.id=s.package_id WHERE s.id=?');
    $sub->execute([$id]);
    $row = $sub->fetch();
    if (!$row) return;
    if ($status === 'paid' && $row['payment_status'] !== 'paid') {
        $starts = date('Y-m-d H:i:s');
        $ends = date('Y-m-d H:i:s', strtotime('+' . (int)$row['duration_days'] . ' days'));
        db()->prepare('UPDATE subscriptions SET payment_status=?, starts_at=?, ends_at=? WHERE id=?')->execute([$status, $starts, $ends, $id]);
        $exists = db()->prepare('SELECT id FROM payments WHERE subscription_id=? AND status="completed"');
        $exists->execute([$id]);
        if (!$exists->fetch()) {
            db()->prepare('INSERT INTO payments (subscription_id, user_id, amount, method, reference, status, paid_at) VALUES (?,?,?,?,?,"completed",NOW())')
               ->execute([$id, $row['user_id'], $row['amount'], $row['payment_method'], $row['payment_ref'] ?: ('OZ-' . $id)]);
        }
    } else {
        db()->prepare('UPDATE subscriptions SET payment_status=? WHERE id=?')->execute([$status, $id]);
    }
}

$showForm = ($_GET['action'] ?? '') === 'add';
$status = $_GET['status'] ?? '';
$packageId = (int)($_GET['package_id'] ?? 0);
$q = trim($_GET['q'] ?? '');

$users = db()->query("SELECT id, name, email, role FROM users WHERE role IN ('agent','customer') AND status='active' ORDER BY name")->fetchAll();
$pkgs = db()->query("SELECT * FROM packages WHERE status='active' ORDER BY sort_order")->fetchAll();
$allPkgs = db()->query("SELECT id, name FROM packages ORDER BY sort_order")->fetchAll();

$sql = "SELECT s.*, u.name AS user_name, u.email, p.name AS package_name
  FROM subscriptions s
  JOIN users u ON u.id=s.user_id
  JOIN packages p ON p.id=s.package_id WHERE 1=1";
$params = [];
if (in_array($status, ['pending','paid','failed','refunded','cancelled'], true)) { $sql .= ' AND s.payment_status=?'; $params[] = $status; }
if ($packageId > 0) { $sql .= ' AND s.package_id=?'; $params[] = $packageId; }
if ($q !== '') {
    $sql .= ' AND (u.name LIKE ? OR u.email LIKE ? OR s.payment_ref LIKE ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like);
}
$sql .= ' ORDER BY s.created_at DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
$returnQs = http_build_query(array_filter(['status'=>$status,'package_id'=>$packageId?:null,'q'=>$q], fn($v) => $v !== '' && $v !== null));
?>

<div class="sa-filter-card">
  <form method="get" class="sa-filter-grid">
    <div class="sa-field"><label>Search</label><input type="search" name="q" value="<?= e($q) ?>" placeholder="Customer or reference"></div>
    <div class="sa-field"><label>Status</label>
      <select name="status">
        <option value="">All</option>
        <?php foreach (['pending','paid','failed','refunded','cancelled'] as $s): ?>
          <option value="<?= $s ?>" <?= $status===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="sa-field"><label>Package</label>
      <select name="package_id">
        <option value="">All packages</option>
        <?php foreach ($allPkgs as $pk): ?>
          <option value="<?= (int)$pk['id'] ?>" <?= $packageId===(int)$pk['id']?'selected':'' ?>><?= e($pk['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="sa-field"><label>&nbsp;</label>
      <div class="sa-actions">
        <button class="sa-btn sa-btn-dark sa-btn-sm" type="submit">Filter</button>
        <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/admin/subscriptions.php">Reset</a>
        <a class="sa-btn sa-btn-primary sa-btn-sm" href="?action=add">+ Record sale</a>
      </div>
    </div>
  </form>
</div>

<?php if ($showForm): ?>
<div class="sa-card">
  <div class="sa-card-head"><h2>Record package sale</h2><a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/admin/subscriptions.php">Cancel</a></div>
  <div class="sa-card-body">
    <form method="post" class="sa-form">
      <?= csrf_field() ?><input type="hidden" name="action" value="create">
      <div class="sa-form-row">
        <div class="sa-field"><label>Customer / Agent *</label>
          <select name="user_id" required>
            <option value="">Select user</option>
            <?php foreach ($users as $u): ?><option value="<?= (int)$u['id'] ?>"><?= e($u['name']) ?> (<?= e($u['role']) ?>) — <?= e($u['email']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="sa-field"><label>Package *</label>
          <select name="package_id" id="pkgSelect" required>
            <?php foreach ($pkgs as $pk): ?><option value="<?= (int)$pk['id'] ?>" data-price="<?= e($pk['price']) ?>"><?= e($pk['name']) ?> — <?= e(money((float)$pk['price'])) ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="sa-form-row-3">
        <div class="sa-field"><label>Amount</label><input type="number" name="amount" id="amountInput" step="1" placeholder="Auto from package"></div>
        <div class="sa-field"><label>Method</label>
          <select name="payment_method"><option value="upi">UPI</option><option value="bank">Bank</option><option value="cash">Cash</option><option value="card">Card</option><option value="manual">Manual</option></select>
        </div>
        <div class="sa-field"><label>Status</label>
          <select name="payment_status"><option value="paid">Paid</option><option value="pending">Pending</option></select>
        </div>
      </div>
      <div class="sa-form-row">
        <div class="sa-field"><label>Payment reference</label><input name="payment_ref" placeholder="UTR / Txn ID"></div>
        <div class="sa-field"><label>Notes</label><input name="notes"></div>
      </div>
      <button class="sa-btn sa-btn-primary" type="submit" style="width:fit-content">Save subscription</button>
    </form>
  </div>
</div>
<script>
const sel=document.getElementById('pkgSelect'); const amt=document.getElementById('amountInput');
sel?.addEventListener('change',()=>{ if(!amt.value) amt.placeholder=sel.selectedOptions[0]?.dataset.price||''; });
</script>
<?php endif; ?>

<div data-bulk>
  <form method="post" data-bulk-form>
    <?= csrf_field() ?>
    <input type="hidden" name="return_qs" value="<?= e($returnQs) ?>">
    <div data-bulk-id-slot></div>
    <div class="sa-bulk-bar" data-bulk-bar>
      <span><strong data-bulk-count>0</strong> selected</span>
      <select name="bulk_status">
        <?php foreach (['paid','pending','failed','refunded','cancelled'] as $s): ?><option value="<?= $s ?>"><?= ucfirst($s) ?></option><?php endforeach; ?>
      </select>
      <button class="sa-btn sa-btn-primary sa-btn-sm" name="action" value="bulk_status" type="submit">Set status</button>
      <button class="sa-btn sa-btn-danger sa-btn-sm" name="action" value="bulk_delete" type="submit" data-bulk-confirm="Delete selected subscriptions?">Delete</button>
    </div>

    <div class="sa-card">
      <div class="sa-card-head"><h2><?= count($rows) ?> subscriptions</h2></div>
      <div class="sa-table-wrap">
        <table class="sa-table">
          <thead>
            <tr>
              <th class="sa-checkcol"><input type="checkbox" data-bulk-master></th>
              <th>Customer</th><th>Package</th><th>Amount</th><th>Period</th><th>Status</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td class="sa-checkcol"><input type="checkbox" data-bulk-item value="<?= (int)$r['id'] ?>"></td>
              <td><span class="title"><?= e($r['user_name']) ?></span><span class="sub"><?= e($r['email']) ?></span></td>
              <td><?= e($r['package_name']) ?><span class="sub"><?= e($r['payment_method']) ?> <?= e($r['payment_ref'] ?: '') ?></span></td>
              <td><strong><?= e(money((float)$r['amount'])) ?></strong></td>
              <td>
                <?php if ($r['starts_at']): ?>
                  <span class="sub"><?= e(date('d M Y', strtotime($r['starts_at']))) ?> → <?= e(date('d M Y', strtotime($r['ends_at']))) ?></span>
                <?php else: ?><span class="sub">Not started</span><?php endif; ?>
              </td>
              <td><span class="sa-badge <?= e($r['payment_status']) ?>"><?= e($r['payment_status']) ?></span></td>
              <td>
                <div class="sa-actions">
                  <select form="sub-<?= (int)$r['id'] ?>" name="payment_status" style="padding:.35rem;border-radius:8px;border:1px solid var(--sa-border)">
                    <?php foreach (['pending','paid','failed','refunded','cancelled'] as $s): ?>
                      <option value="<?= $s ?>" <?= $r['payment_status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button form="sub-<?= (int)$r['id'] ?>" class="sa-btn sa-btn-ghost sa-btn-sm" type="submit">Update</button>
                  <button form="sub-del-<?= (int)$r['id'] ?>" class="sa-btn sa-btn-danger sa-btn-sm" type="submit" onclick="return confirm('Delete?')">Delete</button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </form>
  <?php foreach ($rows as $r): ?>
    <form id="sub-<?= (int)$r['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="return_qs" value="<?= e($returnQs) ?>"><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"></form>
    <form id="sub-del-<?= (int)$r['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="return_qs" value="<?= e($returnQs) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"></form>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
