<?php
$dashPage = 'properties';
$pageTitle = 'My Properties';
require_once __DIR__ . '/includes/layout-top.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $stmt = db()->prepare('DELETE FROM properties WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $user['id']]);
    flash('success', 'Property deleted.');
    redirect('dashboard/properties.php');
}

$stmt = db()->prepare('SELECT p.*, (SELECT image_path FROM property_images WHERE property_id = p.id ORDER BY is_primary DESC LIMIT 1) AS primary_image
  FROM properties p WHERE p.user_id = ? ORDER BY p.created_at DESC');
$stmt->execute([$user['id']]);
$rows = $stmt->fetchAll();
?>

<div class="sa-toolbar">
  <div>
    <div class="crumb" style="margin-bottom:.15rem">Inventory</div>
    <strong style="font-size:1rem"><?= count($rows) ?> listing<?= count($rows) === 1 ? '' : 's' ?></strong>
  </div>
  <a class="sa-btn sa-btn-primary" href="<?= APP_URL ?>/dashboard/property-form.php">+ Add Property</a>
</div>

<div class="sa-card">
  <div class="sa-card-body" style="padding:0">
    <?php if (!$rows): ?>
      <div class="ud-empty">
        <strong>No listings yet</strong>
        Create your first property to appear on Ozone.
        <div style="margin-top:1rem">
          <a class="sa-btn sa-btn-primary sa-btn-sm" href="<?= APP_URL ?>/dashboard/property-form.php">+ Add property</a>
        </div>
      </div>
    <?php else: ?>
      <div class="sa-table-wrap">
        <table class="sa-table">
          <thead>
            <tr><th>Property</th><th>Listing</th><th>Price</th><th>Views</th><th>Status</th><th>Actions</th></tr>
          </thead>
          <tbody>
          <?php foreach ($rows as $p): ?>
            <tr>
              <td>
                <span class="title"><?= e($p['title']) ?></span>
                <span class="sub"><?= e($p['city']) ?></span>
              </td>
              <td><?= e(ucfirst($p['listing_type'])) ?> · <?= e($p['property_type']) ?></td>
              <td><?= e(format_price((float)$p['price'], $p['price_period'])) ?></td>
              <td><?= (int)$p['views'] ?></td>
              <td><span class="sa-badge <?= e($p['status']) ?>"><?= e($p['status']) ?></span></td>
              <td>
                <div class="sa-actions">
                  <?php if ($p['status'] === 'approved'): ?>
                    <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/property.php?slug=<?= e($p['slug']) ?>" target="_blank">View</a>
                  <?php endif; ?>
                  <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/dashboard/property-form.php?id=<?= (int)$p['id'] ?>">Edit</a>
                  <form method="post" onsubmit="return confirm('Delete this property?')" style="display:inline;margin:0">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                    <button class="sa-btn sa-btn-danger sa-btn-sm" type="submit">Delete</button>
                  </form>
                </div>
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
