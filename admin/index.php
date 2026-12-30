<?php
$adminPage = 'overview';
$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/layout-top.php';

$stats = [
  'revenue'     => (float) db()->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status='completed'")->fetchColumn(),
  'mrr'         => (float) db()->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status='completed' AND paid_at >= DATE_FORMAT(NOW(), '%Y-%m-01')")->fetchColumn(),
  'properties'  => (int) db()->query('SELECT COUNT(*) FROM properties')->fetchColumn(),
  'pending'     => (int) db()->query("SELECT COUNT(*) FROM properties WHERE status='pending'")->fetchColumn(),
  'customers'   => (int) db()->query("SELECT COUNT(*) FROM users WHERE role IN ('customer','agent')")->fetchColumn(),
  'agents'      => (int) db()->query("SELECT COUNT(*) FROM users WHERE role='agent'")->fetchColumn(),
  'subs_active' => (int) db()->query("SELECT COUNT(*) FROM subscriptions WHERE payment_status='paid' AND ends_at >= NOW()")->fetchColumn(),
  'inquiries'   => (int) db()->query("SELECT COUNT(*) FROM inquiries WHERE status='new'")->fetchColumn(),
];

$recentProps = db()->query("SELECT p.*, u.name AS owner_name FROM properties p JOIN users u ON u.id=p.user_id ORDER BY p.created_at DESC LIMIT 6")->fetchAll();
$recentPays = db()->query("SELECT pay.*, u.name AS user_name, pk.name AS package_name
  FROM payments pay
  LEFT JOIN users u ON u.id = pay.user_id
  LEFT JOIN subscriptions s ON s.id = pay.subscription_id
  LEFT JOIN packages pk ON pk.id = s.package_id
  ORDER BY pay.created_at DESC LIMIT 6")->fetchAll();

$monthBars = db()->query("SELECT DATE_FORMAT(paid_at, '%b') AS m, COALESCE(SUM(amount),0) AS total
  FROM payments WHERE status='completed' AND paid_at >= DATE_SUB(NOW(), INTERVAL 5 MONTH)
  GROUP BY YEAR(paid_at), MONTH(paid_at), DATE_FORMAT(paid_at, '%b')
  ORDER BY YEAR(paid_at), MONTH(paid_at)")->fetchAll();
$maxBar = max(1, ...array_map(fn($r) => (float)$r['total'], $monthBars ?: [['total' => 1]]));
?>

<div class="sa-kpis">
  <div class="sa-kpi tone-teal">
    <div class="label">Total Revenue</div>
    <div class="value"><?= e(money($stats['revenue'])) ?></div>
    <div class="delta up">All completed payments</div>
  </div>
  <div class="sa-kpi tone-indigo">
    <div class="label">This Month</div>
    <div class="value"><?= e(money($stats['mrr'])) ?></div>
    <div class="delta up"><?= $stats['subs_active'] ?> active subscriptions</div>
  </div>
  <div class="sa-kpi tone-blue">
    <div class="label">Customers</div>
    <div class="value"><?= $stats['customers'] ?></div>
    <div class="delta"><?= $stats['agents'] ?> agents on platform</div>
  </div>
  <div class="sa-kpi tone-amber">
    <div class="label">Listings Queue</div>
    <div class="value"><?= $stats['pending'] ?></div>
    <div class="delta"><?= $stats['properties'] ?> total · <?= $stats['inquiries'] ?> new leads</div>
  </div>
</div>

<div class="sa-grid-2">
  <div class="sa-card">
    <div class="sa-card-head">
      <h2>Revenue trend</h2>
      <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/admin/earnings.php">Details</a>
    </div>
    <div class="sa-card-body">
      <?php if (!$monthBars): ?>
        <div class="sa-empty"><strong>No payments yet</strong>Package sales will appear here.</div>
      <?php else: ?>
        <div class="sa-bars">
          <?php foreach ($monthBars as $b): ?>
            <div class="bar" style="height:<?= max(8, ((float)$b['total'] / $maxBar) * 140) ?>px" title="<?= e(money((float)$b['total'])) ?>">
              <span><?= e($b['m']) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
        <div style="height:1.5rem"></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="sa-card">
    <div class="sa-card-head">
      <h2>Quick actions</h2>
    </div>
    <div class="sa-card-body" style="display:grid;gap:.65rem">
      <a class="sa-btn sa-btn-primary" href="<?= APP_URL ?>/admin/properties.php?status=pending">Approve pending properties</a>
      <a class="sa-btn sa-btn-ghost" href="<?= APP_URL ?>/admin/packages.php">Manage pricing packages</a>
      <a class="sa-btn sa-btn-ghost" href="<?= APP_URL ?>/admin/blog-form.php">Write a blog post</a>
      <a class="sa-btn sa-btn-ghost" href="<?= APP_URL ?>/admin/subscriptions.php?action=add">Record a package sale</a>
      <a class="sa-btn sa-btn-ghost" href="<?= APP_URL ?>/admin/media.php">Upload media assets</a>
    </div>
  </div>
</div>

<div class="sa-grid-2" style="margin-top:0">
  <div class="sa-card">
    <div class="sa-card-head">
      <h2>Latest properties</h2>
      <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/admin/properties.php">View all</a>
    </div>
    <div class="sa-table-wrap">
      <table class="sa-table">
        <thead><tr><th>Property</th><th>Owner</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($recentProps as $p): ?>
          <tr>
            <td><span class="title"><?= e($p['title']) ?></span><span class="sub"><?= e(ucfirst($p['listing_type'])) ?> · <?= e($p['city']) ?></span></td>
            <td><?= e($p['owner_name']) ?></td>
            <td><span class="sa-badge <?= e($p['status']) ?>"><?= e($p['status']) ?></span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="sa-card">
    <div class="sa-card-head">
      <h2>Recent payments</h2>
      <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/admin/earnings.php">Earnings</a>
    </div>
    <div class="sa-table-wrap">
      <table class="sa-table">
        <thead><tr><th>Customer</th><th>Package</th><th>Amount</th></tr></thead>
        <tbody>
        <?php foreach ($recentPays as $pay): ?>
          <tr>
            <td><span class="title"><?= e($pay['user_name'] ?: '—') ?></span><span class="sub"><?= e($pay['reference'] ?: $pay['method']) ?></span></td>
            <td><?= e($pay['package_name'] ?: 'Custom') ?></td>
            <td><strong><?= e(money((float)$pay['amount'])) ?></strong></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$recentPays): ?><tr><td colspan="3"><div class="sa-empty">No payments yet</div></td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
