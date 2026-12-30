<?php
$adminPage = 'earnings';
$pageTitle = 'Earnings';
require_once __DIR__ . '/includes/layout-top.php';

$total = (float) db()->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status='completed'")->fetchColumn();
$month = (float) db()->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status='completed' AND paid_at >= DATE_FORMAT(NOW(), '%Y-%m-01')")->fetchColumn();
$pending = (float) db()->query("SELECT COALESCE(SUM(amount),0) FROM subscriptions WHERE payment_status='pending'")->fetchColumn();
$avg = (float) db()->query("SELECT COALESCE(AVG(amount),0) FROM payments WHERE status='completed'")->fetchColumn();

$byPackage = db()->query("SELECT pk.name, COUNT(s.id) AS sales, COALESCE(SUM(pay.amount),0) AS revenue
  FROM packages pk
  LEFT JOIN subscriptions s ON s.package_id = pk.id AND s.payment_status='paid'
  LEFT JOIN payments pay ON pay.subscription_id = s.id AND pay.status='completed'
  GROUP BY pk.id ORDER BY revenue DESC")->fetchAll();

$payments = db()->query("SELECT pay.*, u.name AS user_name, u.email, pk.name AS package_name
  FROM payments pay
  LEFT JOIN users u ON u.id = pay.user_id
  LEFT JOIN subscriptions s ON s.id = pay.subscription_id
  LEFT JOIN packages pk ON pk.id = s.package_id
  ORDER BY pay.created_at DESC LIMIT 50")->fetchAll();
?>

<div class="sa-kpis">
  <div class="sa-kpi tone-teal"><div class="label">Lifetime revenue</div><div class="value"><?= e(money($total)) ?></div><div class="delta up">Completed payments</div></div>
  <div class="sa-kpi tone-indigo"><div class="label">This month</div><div class="value"><?= e(money($month)) ?></div><div class="delta up">Month-to-date</div></div>
  <div class="sa-kpi tone-amber"><div class="label">Pending pipeline</div><div class="value"><?= e(money($pending)) ?></div><div class="delta">Awaiting payment</div></div>
  <div class="sa-kpi tone-blue"><div class="label">Avg. order value</div><div class="value"><?= e(money($avg)) ?></div><div class="delta">Per completed sale</div></div>
</div>

<div class="sa-grid-2">
  <div class="sa-card">
    <div class="sa-card-head"><h2>Revenue by package</h2></div>
    <div class="sa-table-wrap">
      <table class="sa-table">
        <thead><tr><th>Package</th><th>Sales</th><th>Revenue</th></tr></thead>
        <tbody>
        <?php foreach ($byPackage as $r): ?>
          <tr>
            <td class="title"><?= e($r['name']) ?></td>
            <td><?= (int)$r['sales'] ?></td>
            <td><strong><?= e(money((float)$r['revenue'])) ?></strong></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="sa-card">
    <div class="sa-card-head"><h2>Growth tips</h2></div>
    <div class="sa-card-body" style="color:var(--sa-muted);display:grid;gap:.75rem;font-size:.9rem">
      <p>Highlight the <strong>Growth</strong> plan as default on the public packages page.</p>
      <p>Approve listings faster — active inventory converts package buyers.</p>
      <p>Use featured/urgent boosts as upsells inside agent dashboards.</p>
      <a class="sa-btn sa-btn-primary" href="<?= APP_URL ?>/admin/subscriptions.php?action=add" style="width:fit-content">Record a sale</a>
    </div>
  </div>
</div>

<div class="sa-card">
  <div class="sa-card-head"><h2>Payment ledger</h2></div>
  <div class="sa-table-wrap">
    <table class="sa-table">
      <thead><tr><th>Date</th><th>Customer</th><th>Package</th><th>Method</th><th>Reference</th><th>Amount</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($payments as $p): ?>
        <tr>
          <td><?= e($p['paid_at'] ? date('d M Y', strtotime($p['paid_at'])) : date('d M Y', strtotime($p['created_at']))) ?></td>
          <td><span class="title"><?= e($p['user_name'] ?: '—') ?></span><span class="sub"><?= e($p['email'] ?? '') ?></span></td>
          <td><?= e($p['package_name'] ?: '—') ?></td>
          <td><?= e($p['method']) ?></td>
          <td><code style="font-family:var(--sa-mono);font-size:.75rem"><?= e($p['reference'] ?: '—') ?></code></td>
          <td><strong><?= e(money((float)$p['amount'])) ?></strong></td>
          <td><span class="sa-badge <?= e($p['status']) ?>"><?= e($p['status']) ?></span></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
