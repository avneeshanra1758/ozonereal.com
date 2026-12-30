<?php
$adminPage = 'properties';
$pageTitle = 'Properties';
require_once __DIR__ . '/includes/layout-top.php';
require_once __DIR__ . '/includes/bulk.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $returnQs = $_POST['return_qs'] ?? '';

    // Single-row actions
    if (in_array($action, ['status', 'toggle_featured', 'toggle_urgent', 'delete'], true) && empty($_POST['ids'])) {
        $id = (int)($_POST['id'] ?? 0);
        if ($action === 'status' && in_array($_POST['status'] ?? '', ['pending','approved','rejected','sold','rented'], true)) {
            db()->prepare('UPDATE properties SET status=? WHERE id=?')->execute([$_POST['status'], $id]);
            flash('success', 'Property status updated.');
        } elseif ($action === 'toggle_featured') {
            db()->prepare('UPDATE properties SET featured = IF(featured=1,0,1) WHERE id=?')->execute([$id]);
            flash('success', 'Featured flag updated.');
        } elseif ($action === 'toggle_urgent') {
            db()->prepare('UPDATE properties SET urgent = IF(urgent=1,0,1) WHERE id=?')->execute([$id]);
            flash('success', 'Urgent flag updated.');
        } elseif ($action === 'delete') {
            db()->prepare('DELETE FROM properties WHERE id=?')->execute([$id]);
            flash('success', 'Property deleted.');
        }
        redirect('admin/properties.php' . ($returnQs ? '?' . $returnQs : (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '')));
    }

    // Bulk actions
    $ids = bulk_require_ids();
    if ($ids) {
        $ph = bulk_placeholders($ids);
        if ($action === 'bulk_status' && in_array($_POST['bulk_status'] ?? '', ['pending','approved','rejected','sold','rented'], true)) {
            db()->prepare("UPDATE properties SET status=? WHERE id IN ($ph)")->execute([$_POST['bulk_status'], ...$ids]);
            flash('success', count($ids) . ' properties updated to ' . $_POST['bulk_status'] . '.');
        } elseif ($action === 'bulk_featured') {
            $val = ($_POST['bulk_value'] ?? '1') === '0' ? 0 : 1;
            db()->prepare("UPDATE properties SET featured=? WHERE id IN ($ph)")->execute([$val, ...$ids]);
            flash('success', count($ids) . ' properties featured flag set.');
        } elseif ($action === 'bulk_urgent') {
            $val = ($_POST['bulk_value'] ?? '1') === '0' ? 0 : 1;
            db()->prepare("UPDATE properties SET urgent=? WHERE id IN ($ph)")->execute([$val, ...$ids]);
            flash('success', count($ids) . ' properties urgent flag set.');
        } elseif ($action === 'bulk_delete') {
            db()->prepare("DELETE FROM properties WHERE id IN ($ph)")->execute($ids);
            flash('success', count($ids) . ' properties deleted.');
        }
        bulk_redirect('admin/properties.php');
    }
    redirect('admin/properties.php' . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : ''));
}

$filter = $_GET['status'] ?? '';
$type = $_GET['listing_type'] ?? '';
$ptype = $_GET['property_type'] ?? '';
$city = trim($_GET['city'] ?? '');
$q = trim($_GET['q'] ?? '');
$featured = $_GET['featured'] ?? '';
$urgent = $_GET['urgent'] ?? '';

$sql = "SELECT p.*, u.name AS owner_name, u.email AS owner_email,
  (SELECT image_path FROM property_images WHERE property_id=p.id ORDER BY is_primary DESC LIMIT 1) AS primary_image
  FROM properties p JOIN users u ON u.id=p.user_id WHERE 1=1";
$params = [];
if ($filter && in_array($filter, ['pending','approved','rejected','sold','rented'], true)) {
    $sql .= ' AND p.status=?'; $params[] = $filter;
}
if ($type && in_array($type, ['sale','rent'], true)) {
    $sql .= ' AND p.listing_type=?'; $params[] = $type;
}
if ($ptype && array_key_exists($ptype, property_types())) {
    $sql .= ' AND p.property_type=?'; $params[] = $ptype;
}
if ($city !== '') { $sql .= ' AND p.city LIKE ?'; $params[] = '%' . $city . '%'; }
if ($featured === '1') $sql .= ' AND p.featured=1';
if ($urgent === '1') $sql .= ' AND p.urgent=1';
if ($q !== '') {
    $sql .= ' AND (p.title LIKE ? OR p.city LIKE ? OR u.name LIKE ? OR u.email LIKE ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like, $like);
}
$sql .= ' ORDER BY FIELD(p.status,"pending","approved","rejected","sold","rented"), p.created_at DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
$counts = db()->query("SELECT status, COUNT(*) c FROM properties GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
$returnQs = http_build_query(array_filter($_GET, fn($v) => $v !== '' && $v !== null));
?>

<div class="sa-filter-card">
  <form method="get" class="sa-filter-grid">
    <div class="sa-field"><label>Search</label><input type="search" name="q" value="<?= e($q) ?>" placeholder="Title, city, owner"></div>
    <div class="sa-field"><label>Status</label>
      <select name="status">
        <option value="">All</option>
        <?php foreach (['pending','approved','rejected','sold','rented'] as $s): ?>
          <option value="<?= $s ?>" <?= $filter===$s?'selected':'' ?>><?= ucfirst($s) ?> (<?= (int)($counts[$s] ?? 0) ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="sa-field"><label>Listing</label>
      <select name="listing_type">
        <option value="">Any</option>
        <option value="sale" <?= $type==='sale'?'selected':'' ?>>Sale</option>
        <option value="rent" <?= $type==='rent'?'selected':'' ?>>Rent</option>
      </select>
    </div>
    <div class="sa-field"><label>Type</label>
      <select name="property_type">
        <option value="">Any</option>
        <?php foreach (property_types() as $k=>$v): ?>
          <option value="<?= e($k) ?>" <?= $ptype===$k?'selected':'' ?>><?= e($v) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="sa-field"><label>City</label><input name="city" value="<?= e($city) ?>" placeholder="Gurugram"></div>
    <div class="sa-field"><label>Flags</label>
      <select name="featured">
        <option value="">Featured: any</option>
        <option value="1" <?= $featured==='1'?'selected':'' ?>>Featured only</option>
      </select>
    </div>
    <div class="sa-field"><label>&nbsp;</label>
      <select name="urgent">
        <option value="">Urgent: any</option>
        <option value="1" <?= $urgent==='1'?'selected':'' ?>>Urgent only</option>
      </select>
    </div>
    <div class="sa-field"><label>&nbsp;</label>
      <div class="sa-actions">
        <button class="sa-btn sa-btn-dark sa-btn-sm" type="submit">Apply filters</button>
        <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/admin/properties.php">Reset</a>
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
        <option value="approved">Approve</option>
        <option value="pending">Pending</option>
        <option value="rejected">Reject</option>
        <option value="sold">Sold</option>
        <option value="rented">Rented</option>
      </select>
      <button class="sa-btn sa-btn-primary sa-btn-sm" name="action" value="bulk_status" type="submit">Set status</button>
      <button class="sa-btn sa-btn-ghost sa-btn-sm" name="action" value="bulk_featured" type="submit" onclick="this.form.bulk_value.value='1'">Feature</button>
      <button class="sa-btn sa-btn-ghost sa-btn-sm" name="action" value="bulk_featured" type="submit" onclick="this.form.bulk_value.value='0'">Unfeature</button>
      <button class="sa-btn sa-btn-ghost sa-btn-sm" name="action" value="bulk_urgent" type="submit" onclick="this.form.bulk_value.value='1'">Urgent</button>
      <button class="sa-btn sa-btn-ghost sa-btn-sm" name="action" value="bulk_urgent" type="submit" onclick="this.form.bulk_value.value='0'">Clear urgent</button>
      <input type="hidden" name="bulk_value" value="1">
      <button class="sa-btn sa-btn-danger sa-btn-sm" name="action" value="bulk_delete" type="submit" data-bulk-confirm="Delete selected properties permanently?">Delete</button>
    </div>

    <div class="sa-card">
      <div class="sa-card-head">
        <h2><?= count($rows) ?> properties</h2>
      </div>
      <div class="sa-table-wrap">
        <table class="sa-table">
          <thead>
            <tr>
              <th class="sa-checkcol"><input type="checkbox" data-bulk-master title="Select all"></th>
              <th>Listing</th><th>Owner</th><th>Price</th><th>Boosts</th><th>Status</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php if (!$rows): ?><tr><td colspan="7"><div class="sa-empty"><strong>No properties</strong>Try another filter.</div></td></tr><?php endif; ?>
          <?php foreach ($rows as $p): ?>
            <tr>
              <td class="sa-checkcol"><input type="checkbox" data-bulk-item value="<?= (int)$p['id'] ?>"></td>
              <td>
                <div style="display:flex;gap:.75rem;align-items:center">
                  <img src="<?= e(property_image($p)) ?>" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:8px">
                  <div>
                    <span class="title"><?= e($p['title']) ?></span>
                    <span class="sub"><?= e(ucfirst($p['listing_type'])) ?> · <?= e($p['property_type']) ?> · <?= e($p['city']) ?></span>
                  </div>
                </div>
              </td>
              <td><?= e($p['owner_name']) ?><span class="sub"><?= e($p['owner_email']) ?></span></td>
              <td><strong><?= e(format_price((float)$p['price'], $p['price_period'])) ?></strong><span class="sub"><?= (int)$p['views'] ?> views</span></td>
              <td class="sa-actions">
                <button form="row-<?= (int)$p['id'] ?>-feat" class="sa-btn sa-btn-sm <?= $p['featured']?'sa-btn-primary':'sa-btn-ghost' ?>" type="submit">Featured</button>
                <button form="row-<?= (int)$p['id'] ?>-urg" class="sa-btn sa-btn-sm <?= $p['urgent']?'sa-btn-dark':'sa-btn-ghost' ?>" type="submit">Urgent</button>
              </td>
              <td><span class="sa-badge <?= e($p['status']) ?>"><?= e($p['status']) ?></span></td>
              <td>
                <div class="sa-actions">
                  <select form="row-<?= (int)$p['id'] ?>-status" name="status" style="padding:.35rem;border-radius:8px;border:1px solid var(--sa-border)">
                    <?php foreach (['pending','approved','rejected','sold','rented'] as $s): ?>
                      <option value="<?= $s ?>" <?= $p['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button form="row-<?= (int)$p['id'] ?>-status" class="sa-btn sa-btn-ghost sa-btn-sm" type="submit">Save</button>
                  <?php if ($p['status']==='approved'): ?>
                    <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/property.php?slug=<?= e($p['slug']) ?>" target="_blank">View</a>
                  <?php endif; ?>
                  <button form="row-<?= (int)$p['id'] ?>-del" class="sa-btn sa-btn-danger sa-btn-sm" type="submit" onclick="return confirm('Delete permanently?')">Delete</button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </form>

  <?php foreach ($rows as $p): ?>
    <form id="row-<?= (int)$p['id'] ?>-feat" method="post"><?= csrf_field() ?><input type="hidden" name="return_qs" value="<?= e($returnQs) ?>"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="action" value="toggle_featured"></form>
    <form id="row-<?= (int)$p['id'] ?>-urg" method="post"><?= csrf_field() ?><input type="hidden" name="return_qs" value="<?= e($returnQs) ?>"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="action" value="toggle_urgent"></form>
    <form id="row-<?= (int)$p['id'] ?>-status" method="post"><?= csrf_field() ?><input type="hidden" name="return_qs" value="<?= e($returnQs) ?>"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="action" value="status"></form>
    <form id="row-<?= (int)$p['id'] ?>-del" method="post"><?= csrf_field() ?><input type="hidden" name="return_qs" value="<?= e($returnQs) ?>"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="action" value="delete"></form>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
