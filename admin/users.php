<?php
$adminPage = 'users';
$pageTitle = 'Customers';
require_once __DIR__ . '/includes/layout-top.php';
require_once __DIR__ . '/includes/bulk.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $returnQs = $_POST['return_qs'] ?? '';

    if (in_array($action, ['status','role'], true) && empty($_POST['ids'])) {
        $id = (int)($_POST['id'] ?? 0);
        if ($id === (int)$user['id']) {
            flash('error', 'You cannot modify your own admin account here.');
            redirect('admin/users.php' . ($returnQs ? '?' . $returnQs : ''));
        }
        if ($action === 'status' && in_array($_POST['status'] ?? '', ['active','inactive','pending'], true)) {
            db()->prepare('UPDATE users SET status=? WHERE id=?')->execute([$_POST['status'], $id]);
            flash('success', 'Status updated.');
        } elseif ($action === 'role' && in_array($_POST['role'] ?? '', ['customer','agent','admin'], true)) {
            db()->prepare('UPDATE users SET role=? WHERE id=?')->execute([$_POST['role'], $id]);
            flash('success', 'Role updated.');
        }
        redirect('admin/users.php' . ($returnQs ? '?' . $returnQs : ''));
    }

    $ids = bulk_require_ids();
    if ($ids) {
        $ids = array_values(array_filter($ids, fn($id) => $id !== (int)$user['id']));
        if (!$ids) {
            flash('error', 'Cannot bulk-edit your own account. Select others.');
            bulk_redirect('admin/users.php');
        }
        $ph = bulk_placeholders($ids);
        if ($action === 'bulk_status' && in_array($_POST['bulk_status'] ?? '', ['active','inactive','pending'], true)) {
            db()->prepare("UPDATE users SET status=? WHERE id IN ($ph)")->execute([$_POST['bulk_status'], ...$ids]);
            flash('success', count($ids) . ' users status updated.');
        } elseif ($action === 'bulk_role' && in_array($_POST['bulk_role'] ?? '', ['customer','agent','admin'], true)) {
            db()->prepare("UPDATE users SET role=? WHERE id IN ($ph)")->execute([$_POST['bulk_role'], ...$ids]);
            flash('success', count($ids) . ' users role updated.');
        } elseif ($action === 'bulk_delete') {
            db()->prepare("DELETE FROM users WHERE id IN ($ph) AND role != 'admin'")->execute($ids);
            flash('success', 'Selected non-admin users deleted.');
        }
        bulk_redirect('admin/users.php');
    }
    redirect('admin/users.php');
}

$roleFilter = $_GET['role'] ?? '';
$statusFilter = $_GET['status'] ?? '';
$q = trim($_GET['q'] ?? '');

$sql = "SELECT u.*,
  (SELECT COUNT(*) FROM properties WHERE user_id=u.id) AS props,
  (SELECT p.name FROM subscriptions s JOIN packages p ON p.id=s.package_id WHERE s.user_id=u.id AND s.payment_status='paid' AND s.ends_at>=NOW() ORDER BY s.ends_at DESC LIMIT 1) AS plan_name
  FROM users u WHERE 1=1";
$params = [];
if (in_array($roleFilter, ['customer','agent','admin'], true)) { $sql .= ' AND u.role=?'; $params[] = $roleFilter; }
if (in_array($statusFilter, ['active','inactive','pending'], true)) { $sql .= ' AND u.status=?'; $params[] = $statusFilter; }
if ($q !== '') {
    $sql .= ' AND (u.name LIKE ? OR u.email LIKE ? OR u.phone LIKE ? OR u.company LIKE ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like, $like);
}
$sql .= ' ORDER BY u.created_at DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
$returnQs = http_build_query(array_filter($_GET, fn($v) => $v !== '' && $v !== null));
?>

<div class="sa-filter-card">
  <form method="get" class="sa-filter-grid">
    <div class="sa-field"><label>Search</label><input type="search" name="q" value="<?= e($q) ?>" placeholder="Name, email, phone"></div>
    <div class="sa-field"><label>Role</label>
      <select name="role">
        <option value="">All roles</option>
        <?php foreach (['customer','agent','admin'] as $r): ?>
          <option value="<?= $r ?>" <?= $roleFilter===$r?'selected':'' ?>><?= ucfirst($r) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="sa-field"><label>Status</label>
      <select name="status">
        <option value="">All status</option>
        <?php foreach (['active','inactive','pending'] as $s): ?>
          <option value="<?= $s ?>" <?= $statusFilter===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="sa-field"><label>&nbsp;</label>
      <div class="sa-actions">
        <button class="sa-btn sa-btn-dark sa-btn-sm" type="submit">Filter</button>
        <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/admin/users.php">Reset</a>
        <a class="sa-btn sa-btn-primary sa-btn-sm" href="<?= APP_URL ?>/admin/subscriptions.php?action=add">Assign package</a>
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
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
        <option value="pending">Pending</option>
      </select>
      <button class="sa-btn sa-btn-primary sa-btn-sm" name="action" value="bulk_status" type="submit">Set status</button>
      <select name="bulk_role">
        <option value="customer">Customer</option>
        <option value="agent">Agent</option>
        <option value="admin">Admin</option>
      </select>
      <button class="sa-btn sa-btn-ghost sa-btn-sm" name="action" value="bulk_role" type="submit">Set role</button>
      <button class="sa-btn sa-btn-danger sa-btn-sm" name="action" value="bulk_delete" type="submit" data-bulk-confirm="Delete selected users? Admins are protected.">Delete</button>
    </div>

    <div class="sa-card">
      <div class="sa-card-head"><h2><?= count($rows) ?> users</h2></div>
      <div class="sa-table-wrap">
        <table class="sa-table">
          <thead>
            <tr>
              <th class="sa-checkcol"><input type="checkbox" data-bulk-master></th>
              <th>User</th><th>Role</th><th>Plan</th><th>Listings</th><th>Status</th><th>Joined</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($rows as $r): $isSelf = (int)$r['id'] === (int)$user['id']; ?>
            <tr>
              <td class="sa-checkcol">
                <?php if (!$isSelf): ?><input type="checkbox" data-bulk-item value="<?= (int)$r['id'] ?>"><?php endif; ?>
              </td>
              <td>
                <div style="display:flex;gap:.65rem;align-items:center">
                  <div class="sa-avatar"><?= e(mb_strtoupper(mb_substr($r['name'],0,1))) ?></div>
                  <div><span class="title"><?= e($r['name']) ?></span><span class="sub"><?= e($r['email']) ?> <?= e($r['phone'] ?? '') ?></span></div>
                </div>
              </td>
              <td>
                <?php if ($isSelf): ?>
                  <?= e($r['role']) ?>
                <?php else: ?>
                  <div class="sa-actions">
                    <select form="u-role-<?= (int)$r['id'] ?>" name="role" style="padding:.35rem;border-radius:8px;border:1px solid var(--sa-border)">
                      <?php foreach (['customer','agent','admin'] as $role): ?>
                        <option value="<?= $role ?>" <?= $r['role']===$role?'selected':'' ?>><?= ucfirst($role) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button form="u-role-<?= (int)$r['id'] ?>" class="sa-btn sa-btn-ghost sa-btn-sm" type="submit">Set</button>
                  </div>
                <?php endif; ?>
              </td>
              <td><?= e($r['plan_name'] ?: 'Free') ?></td>
              <td><?= (int)$r['props'] ?></td>
              <td><span class="sa-badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
              <td><?= e(date('d M Y', strtotime($r['created_at']))) ?></td>
              <td>
                <?php if (!$isSelf): ?>
                  <div class="sa-actions">
                    <select form="u-status-<?= (int)$r['id'] ?>" name="status" style="padding:.35rem;border-radius:8px;border:1px solid var(--sa-border)">
                      <?php foreach (['active','inactive','pending'] as $s): ?>
                        <option value="<?= $s ?>" <?= $r['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button form="u-status-<?= (int)$r['id'] ?>" class="sa-btn sa-btn-ghost sa-btn-sm" type="submit">Save</button>
                  </div>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </form>

  <?php foreach ($rows as $r): if ((int)$r['id'] === (int)$user['id']) continue; ?>
    <form id="u-role-<?= (int)$r['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="return_qs" value="<?= e($returnQs) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="action" value="role"></form>
    <form id="u-status-<?= (int)$r['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="return_qs" value="<?= e($returnQs) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="action" value="status"></form>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
