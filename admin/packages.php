<?php
$adminPage = 'packages';
$pageTitle = 'Packages';
require_once __DIR__ . '/includes/layout-top.php';
require_once __DIR__ . '/includes/bulk.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if (in_array($action, ['bulk_status', 'bulk_delete'], true)) {
        $ids = bulk_require_ids();
        if ($ids) {
            $ph = bulk_placeholders($ids);
            if ($action === 'bulk_status' && in_array($_POST['bulk_status'] ?? '', ['active','inactive'], true)) {
                db()->prepare("UPDATE packages SET status=? WHERE id IN ($ph)")->execute([$_POST['bulk_status'], ...$ids]);
                flash('success', count($ids) . ' packages updated.');
            } elseif ($action === 'bulk_delete') {
                $deleted = 0;
                foreach ($ids as $pid) {
                    try {
                        db()->prepare('DELETE FROM packages WHERE id=?')->execute([$pid]);
                        $deleted++;
                    } catch (Throwable $e) { /* keep packages with subscriptions */ }
                }
                flash($deleted ? 'success' : 'error', $deleted ? "$deleted packages deleted." : 'Could not delete — packages may have subscriptions. Mark inactive instead.');
            }
            bulk_redirect('admin/packages.php');
        }
    }

    if ($action === 'save') {
        $name = trim($_POST['name'] ?? '');
        $data = [
            'name' => $name,
            'slug' => unique_table_slug('packages', $name ?: 'package', $id ?: null),
            'tagline' => trim($_POST['tagline'] ?? ''),
            'price' => (float)($_POST['price'] ?? 0),
            'compare_price' => $_POST['compare_price'] !== '' ? (float)$_POST['compare_price'] : null,
            'duration_days' => max(1, (int)($_POST['duration_days'] ?? 30)),
            'listing_limit' => (int)($_POST['listing_limit'] ?? 5),
            'featured_limit' => (int)($_POST['featured_limit'] ?? 0),
            'urgent_limit' => (int)($_POST['urgent_limit'] ?? 0),
            'features' => trim($_POST['features'] ?? ''),
            'badge' => trim($_POST['badge'] ?? ''),
            'is_popular' => !empty($_POST['is_popular']) ? 1 : 0,
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'status' => ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active',
        ];
        if ($name === '') {
            flash('error', 'Package name is required.');
            redirect('admin/packages.php');
        }
        if ($id) {
            db()->prepare('UPDATE packages SET name=?, slug=?, tagline=?, price=?, compare_price=?, duration_days=?, listing_limit=?, featured_limit=?, urgent_limit=?, features=?, badge=?, is_popular=?, sort_order=?, status=? WHERE id=?')
               ->execute([$data['name'],$data['slug'],$data['tagline'],$data['price'],$data['compare_price'],$data['duration_days'],$data['listing_limit'],$data['featured_limit'],$data['urgent_limit'],$data['features'],$data['badge'],$data['is_popular'],$data['sort_order'],$data['status'],$id]);
            flash('success', 'Package updated.');
        } else {
            db()->prepare('INSERT INTO packages (name,slug,tagline,price,compare_price,duration_days,listing_limit,featured_limit,urgent_limit,features,badge,is_popular,sort_order,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
               ->execute([$data['name'],$data['slug'],$data['tagline'],$data['price'],$data['compare_price'],$data['duration_days'],$data['listing_limit'],$data['featured_limit'],$data['urgent_limit'],$data['features'],$data['badge'],$data['is_popular'],$data['sort_order'],$data['status']]);
            flash('success', 'Package created.');
        }
        redirect('admin/packages.php');
    }

    if ($action === 'delete' && $id) {
        try {
            db()->prepare('DELETE FROM packages WHERE id=?')->execute([$id]);
            flash('success', 'Package deleted.');
        } catch (Throwable $e) {
            flash('error', 'Cannot delete — package has subscriptions. Mark inactive instead.');
        }
        redirect('admin/packages.php');
    }
}

$edit = null;
$showPkgForm = isset($_GET['edit']);
if ($showPkgForm && (int)$_GET['edit'] > 0) {
    $stmt = db()->prepare('SELECT * FROM packages WHERE id=?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}

$statusFilter = $_GET['status'] ?? '';
$sql = 'SELECT p.*, (SELECT COUNT(*) FROM subscriptions s WHERE s.package_id=p.id AND s.payment_status="paid") AS sales FROM packages p WHERE 1=1';
$params = [];
if (in_array($statusFilter, ['active','inactive'], true)) { $sql .= ' AND p.status=?'; $params[] = $statusFilter; }
$sql .= ' ORDER BY sort_order, id';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$packages = $stmt->fetchAll();
$returnQs = http_build_query(array_filter(['status'=>$statusFilter], fn($v) => $v !== '' && $v !== null));
?>

<div class="sa-toolbar">
  <p style="color:var(--sa-muted);max-width:40rem">Packages power your earnings. Agents & owners buy plans to unlock listing limits, featured slots, and urgent boosts.</p>
  <div class="sa-actions">
    <a class="sa-btn sa-btn-sm <?= $statusFilter===''?'sa-btn-dark':'sa-btn-ghost' ?>" href="?">All</a>
    <a class="sa-btn sa-btn-sm <?= $statusFilter==='active'?'sa-btn-dark':'sa-btn-ghost' ?>" href="?status=active">Active</a>
    <a class="sa-btn sa-btn-sm <?= $statusFilter==='inactive'?'sa-btn-dark':'sa-btn-ghost' ?>" href="?status=inactive">Inactive</a>
    <a class="sa-btn sa-btn-primary" href="?edit=0">+ New package</a>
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
      <button class="sa-btn sa-btn-danger sa-btn-sm" name="action" value="bulk_delete" type="submit" data-bulk-confirm="Delete selected packages? Ones with subscriptions will be skipped.">Delete</button>
    </div>

    <div class="sa-pkg-grid">
      <?php foreach ($packages as $pkg): ?>
        <div class="sa-pkg <?= $pkg['is_popular'] ? 'popular' : '' ?>">
          <label class="sa-check" style="margin-bottom:.5rem"><input type="checkbox" data-bulk-item value="<?= (int)$pkg['id'] ?>"> Select</label>
          <?php if ($pkg['badge']): ?><span class="sa-badge ok"><?= e($pkg['badge']) ?></span><?php endif; ?>
          <h3 style="margin-top:.5rem;font-size:1.1rem"><?= e($pkg['name']) ?></h3>
          <p style="color:var(--sa-muted);font-size:.85rem"><?= e($pkg['tagline']) ?></p>
          <div class="price"><?= e(money((float)$pkg['price'])) ?> <small>/ <?= (int)$pkg['duration_days'] ?> days</small></div>
          <?php if ($pkg['compare_price']): ?><div style="color:var(--sa-muted);text-decoration:line-through;font-size:.85rem"><?= e(money((float)$pkg['compare_price'])) ?></div><?php endif; ?>
          <ul>
            <li><?= (int)$pkg['listing_limit'] ?> listings</li>
            <li><?= (int)$pkg['featured_limit'] ?> featured</li>
            <li><?= (int)$pkg['urgent_limit'] ?> urgent</li>
            <?php foreach (array_filter(array_map('trim', explode('|', $pkg['features'] ?? ''))) as $f): ?>
              <li><?= e($f) ?></li>
            <?php endforeach; ?>
          </ul>
          <div style="display:flex;justify-content:space-between;align-items:center;gap:.5rem;margin-top:1rem">
            <span class="sa-badge <?= e($pkg['status']) ?>"><?= e($pkg['status']) ?></span>
            <span style="font-size:.8rem;color:var(--sa-muted)"><?= (int)$pkg['sales'] ?> sales</span>
          </div>
          <div class="sa-actions" style="margin-top:.85rem">
            <a class="sa-btn sa-btn-ghost sa-btn-sm" href="?edit=<?= (int)$pkg['id'] ?>">Edit</a>
            <button form="pkg-del-<?= (int)$pkg['id'] ?>" class="sa-btn sa-btn-danger sa-btn-sm" type="submit" onclick="return confirm('Delete package?')">Delete</button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </form>
  <?php foreach ($packages as $pkg): ?>
    <form id="pkg-del-<?= (int)$pkg['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$pkg['id'] ?>"></form>
  <?php endforeach; ?>
</div>

<?php if ($showPkgForm):
  $p = $edit ?: ['name'=>'','tagline'=>'','price'=>'','compare_price'=>'','duration_days'=>30,'listing_limit'=>5,'featured_limit'=>0,'urgent_limit'=>0,'features'=>'','badge'=>'','is_popular'=>0,'sort_order'=>0,'status'=>'active'];
?>
<div class="sa-card" style="margin-top:1rem" id="pkg-form">
  <div class="sa-card-head"><h2><?= $edit ? 'Edit package' : 'Create package' ?></h2>
    <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/admin/packages.php">Close</a>
  </div>
  <div class="sa-card-body">
    <form method="post" class="sa-form">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
      <div class="sa-form-row">
        <div class="sa-field"><label>Name *</label><input name="name" required value="<?= e($p['name']) ?>"></div>
        <div class="sa-field"><label>Tagline</label><input name="tagline" value="<?= e($p['tagline'] ?? '') ?>"></div>
      </div>
      <div class="sa-form-row-3">
        <div class="sa-field"><label>Price (₹)</label><input type="number" step="1" name="price" required value="<?= e($p['price']) ?>"></div>
        <div class="sa-field"><label>Compare price</label><input type="number" step="1" name="compare_price" value="<?= e($p['compare_price'] ?? '') ?>"></div>
        <div class="sa-field"><label>Duration (days)</label><input type="number" name="duration_days" value="<?= e($p['duration_days']) ?>"></div>
      </div>
      <div class="sa-form-row-3">
        <div class="sa-field"><label>Listing limit</label><input type="number" name="listing_limit" value="<?= e($p['listing_limit']) ?>"></div>
        <div class="sa-field"><label>Featured limit</label><input type="number" name="featured_limit" value="<?= e($p['featured_limit']) ?>"></div>
        <div class="sa-field"><label>Urgent limit</label><input type="number" name="urgent_limit" value="<?= e($p['urgent_limit']) ?>"></div>
      </div>
      <div class="sa-field"><label>Features (separate with | )</label><textarea name="features" rows="3" placeholder="Priority support|Lead dashboard"><?= e($p['features'] ?? '') ?></textarea></div>
      <div class="sa-form-row-3">
        <div class="sa-field"><label>Badge</label><input name="badge" value="<?= e($p['badge'] ?? '') ?>" placeholder="Most Popular"></div>
        <div class="sa-field"><label>Sort order</label><input type="number" name="sort_order" value="<?= e($p['sort_order']) ?>"></div>
        <div class="sa-field"><label>Status</label>
          <select name="status"><option value="active" <?= ($p['status']??'')==='active'?'selected':'' ?>>Active</option><option value="inactive" <?= ($p['status']??'')==='inactive'?'selected':'' ?>>Inactive</option></select>
        </div>
      </div>
      <label class="sa-check"><input type="checkbox" name="is_popular" value="1" <?= !empty($p['is_popular'])?'checked':'' ?>> Mark as popular</label>
      <button class="sa-btn sa-btn-primary" type="submit" style="width:fit-content"><?= $edit ? 'Update package' : 'Create package' ?></button>
    </form>
  </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
