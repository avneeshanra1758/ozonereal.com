<?php
$dashPage = 'overview';
$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/layout-top.php';

$uid = (int)$user['id'];
$stmt = db()->prepare('SELECT COUNT(*) FROM properties WHERE user_id = ?');
$stmt->execute([$uid]);
$total = (int)$stmt->fetchColumn();

$stmt = db()->prepare('SELECT COUNT(*) FROM properties WHERE user_id = ? AND status = "approved"');
$stmt->execute([$uid]);
$approved = (int)$stmt->fetchColumn();

$stmt = db()->prepare('SELECT COUNT(*) FROM properties WHERE user_id = ? AND status = "pending"');
$stmt->execute([$uid]);
$pending = (int)$stmt->fetchColumn();

$stmt = db()->prepare('SELECT COUNT(*) FROM inquiries i JOIN properties p ON p.id = i.property_id WHERE p.user_id = ?');
$stmt->execute([$uid]);
$inq = (int)$stmt->fetchColumn();

$stmt = db()->prepare('SELECT COUNT(*) FROM inquiries i JOIN properties p ON p.id = i.property_id WHERE p.user_id = ? AND i.status = "new"');
$stmt->execute([$uid]);
$inqNew = (int)$stmt->fetchColumn();

$stmt = db()->prepare('SELECT p.*, (SELECT image_path FROM property_images WHERE property_id = p.id ORDER BY is_primary DESC LIMIT 1) AS primary_image
  FROM properties p WHERE p.user_id = ? ORDER BY p.created_at DESC LIMIT 6');
$stmt->execute([$uid]);
$recent = $stmt->fetchAll();
$sub = active_subscription($uid);
$limit = $sub ? (int)$sub['listing_limit'] : (int)setting('free_listing_limit', '1');
$viewsStmt = db()->prepare('SELECT COALESCE(SUM(views),0) FROM properties WHERE user_id = ?');
$viewsStmt->execute([$uid]);
$views = (int)$viewsStmt->fetchColumn();
?>

<div class="ud-plan-banner">
  <div>
    <strong>Hello, <?= e($user['name']) ?></strong>
    <p>
      Plan <b><?= e($sub['package_name'] ?? 'Free') ?></b>
      · <?= $total ?>/<?= $limit ?> listings used
      <?php if ($sub): ?> · expires <?= e(date('d M Y', strtotime($sub['ends_at']))) ?><?php endif; ?>
    </p>
  </div>
  <div style="display:flex;gap:.5rem;flex-wrap:wrap">
    <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/packages.php">Upgrade plan</a>
    <a class="sa-btn sa-btn-primary sa-btn-sm" href="<?= APP_URL ?>/dashboard/property-form.php">+ Add property</a>
  </div>
</div>

<div class="sa-kpis">
  <div class="sa-kpi tone-teal">
    <div class="label">Total listings</div>
    <div class="value"><?= $total ?></div>
    <div class="delta"><?= $limit ?> allowed on current plan</div>
  </div>
  <div class="sa-kpi tone-blue">
    <div class="label">Approved</div>
    <div class="value"><?= $approved ?></div>
    <div class="delta up">Live on Ozone</div>
  </div>
  <div class="sa-kpi tone-amber">
    <div class="label">Pending</div>
    <div class="value"><?= $pending ?></div>
    <div class="delta">Awaiting admin review</div>
  </div>
  <div class="sa-kpi tone-indigo">
    <div class="label">Inquiries</div>
    <div class="value"><?= $inq ?></div>
    <div class="delta"><?= $inqNew ?> new · <?= $views ?> total views</div>
  </div>
</div>

<div class="sa-grid-2">
  <div class="sa-card">
    <div class="sa-card-head">
      <h2>Recent properties</h2>
      <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/dashboard/properties.php">View all</a>
    </div>
    <div class="sa-card-body" style="padding:0">
      <?php if (!$recent): ?>
        <div class="ud-empty">
          <strong>No properties yet</strong>
          Add your first listing to start getting inquiries.
          <div style="margin-top:1rem">
            <a class="sa-btn sa-btn-primary sa-btn-sm" href="<?= APP_URL ?>/dashboard/property-form.php">+ Add property</a>
          </div>
        </div>
      <?php else: ?>
        <div class="sa-table-wrap">
          <table class="sa-table">
            <thead>
              <tr><th>Title</th><th>Type</th><th>Price</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($recent as $p): ?>
              <tr>
                <td>
                  <span class="title"><?= e($p['title']) ?></span>
                  <span class="sub"><?= e($p['city'] ?? '') ?></span>
                </td>
                <td><?= e(ucfirst($p['listing_type'])) ?></td>
                <td><?= e(format_price((float)$p['price'], $p['price_period'])) ?></td>
                <td><span class="sa-badge <?= e($p['status']) ?>"><?= e($p['status']) ?></span></td>
                <td><a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/dashboard/property-form.php?id=<?= (int)$p['id'] ?>">Edit</a></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="sa-card">
    <div class="sa-card-head"><h2>Quick actions</h2></div>
    <div class="sa-card-body">
      <div class="ud-quick">
        <a href="<?= APP_URL ?>/dashboard/property-form.php">
          <?= ud_ico('<path d="M12 5v14"/><path d="M5 12h14"/>') ?>
          List a new property
        </a>
        <a href="<?= APP_URL ?>/dashboard/inquiries.php">
          <?= ud_ico('<path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>') ?>
          Review inquiries<?= $inqNew ? " ($inqNew new)" : '' ?>
        </a>
        <a href="<?= APP_URL ?>/packages.php">
          <?= ud_ico('<path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/>') ?>
          Upgrade package / Razorpay
        </a>
        <a href="<?= APP_URL ?>/dashboard/profile.php">
          <?= ud_ico('<circle cx="12" cy="8" r="3.4"/><path d="M5.5 19.2a6.5 6.5 0 0113 0"/>') ?>
          Update profile
        </a>
        <a href="<?= APP_URL ?>/index.php" target="_blank">
          <?= ud_ico('<path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><path d="M15 3h6v6"/><path d="M10 14L21 3"/>') ?>
          Open public website
        </a>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
