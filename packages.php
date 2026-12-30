<?php
$activeNav = 'packages';
$pageTitle = 'Packages — Ozone Real Estate';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/razorpay.php';

if (setting('enable_packages', '1') !== '1') {
    echo '<section class="page-hero"><div class="container"><h1>Packages unavailable</h1><p class="lead">Contact admin for listing access.</p></div></section>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$packages = db()->query("SELECT * FROM packages WHERE status='active' ORDER BY sort_order, id")->fetchAll();
$razorpayOn = razorpay_enabled();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    require_login();
    $u = current_user();
    if ($u['role'] === 'admin') {
        flash('error', 'Admins manage sales from the console.');
        redirect('packages.php');
    }
    $pkgId = (int)($_POST['package_id'] ?? 0);
    $stmt = db()->prepare("SELECT * FROM packages WHERE id=? AND status='active'");
    $stmt->execute([$pkgId]);
    $pkg = $stmt->fetch();
    if (!$pkg) {
        flash('error', 'Invalid package.');
        redirect('packages.php');
    }
    // Manual / pay-later request (always available as fallback)
    db()->prepare('INSERT INTO subscriptions (user_id, package_id, amount, payment_method, payment_status, notes) VALUES (?,?,?,"manual","pending",?)')
       ->execute([(int)$u['id'], $pkgId, (float)$pkg['price'], 'Requested via website — await confirmation']);
    flash('success', 'Package request submitted! Our team will confirm payment and activate your plan.');
    redirect('dashboard/');
}
?>

<section class="page-hero">
  <div class="container">
    <p class="eyebrow">Ozone growth plans</p>
    <h1>Packages backed by <?= APP_YEARS ?> years of market trust</h1>
    <p class="lead">Unlock more listings, featured placement, and urgent boosts — the same Ozone brand families have trusted since <?= APP_FOUNDED ?>, now built for owners and growing agencies.</p>
    <?php if ($razorpayOn): ?>
      <p class="pkg-pay-note">Secure online checkout via Razorpay is available on paid plans.</p>
    <?php endif; ?>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($msg = flash('error')): ?><div class="alert alert-error"><?= e($msg) ?></div><?php endif; ?>

    <div class="prop-grid" style="grid-template-columns:repeat(auto-fit,minmax(280px,1fr))">
      <?php foreach ($packages as $pkg):
        $features = array_filter(array_map('trim', explode('|', $pkg['features'] ?? '')));
        $price = (float)$pkg['price'];
      ?>
      <article class="prop-card reveal" style="<?= $pkg['is_popular'] ? 'outline:2px solid var(--ozone);' : '' ?>">
        <div class="prop-body" style="padding:1.75rem">
          <?php if ($pkg['badge']): ?><span class="badge feat"><?= e($pkg['badge']) ?></span><?php endif; ?>
          <h2 style="font-family:var(--font-display);font-size:1.6rem;margin:.5rem 0 .25rem"><?= e($pkg['name']) ?></h2>
          <p style="color:var(--muted);margin-bottom:1rem"><?= e($pkg['tagline']) ?></p>
          <div class="prop-price"><?= e(format_price($price)) ?><span style="font-size:.95rem;color:var(--muted);font-family:var(--font-body)"> / <?= (int)$pkg['duration_days'] ?> days</span></div>
          <?php if ($pkg['compare_price']): ?><div style="text-decoration:line-through;color:var(--muted);margin-bottom:.75rem"><?= e(format_price((float)$pkg['compare_price'])) ?></div><?php endif; ?>
          <ul style="display:grid;gap:.45rem;margin:1.25rem 0;color:var(--ink-soft);font-size:.92rem">
            <li>✓ <?= (int)$pkg['listing_limit'] ?> active listings</li>
            <li>✓ <?= (int)$pkg['featured_limit'] ?> featured slots</li>
            <li>✓ <?= (int)$pkg['urgent_limit'] ?> urgent boosts</li>
            <?php foreach ($features as $f): ?><li>✓ <?= e($f) ?></li><?php endforeach; ?>
          </ul>
          <?php if (is_logged_in()): ?>
            <div class="pkg-actions">
              <?php if ($razorpayOn && $price > 0): ?>
                <button
                  type="button"
                  class="btn <?= $pkg['is_popular'] ? 'btn-primary' : 'btn-dark' ?> btn-block js-razorpay-pay"
                  data-package-id="<?= (int)$pkg['id'] ?>"
                  data-package-name="<?= e($pkg['name']) ?>"
                >Pay with Razorpay</button>
                <form method="post" class="pkg-manual-form">
                  <?= csrf_field() ?>
                  <input type="hidden" name="package_id" value="<?= (int)$pkg['id'] ?>">
                  <input type="hidden" name="pay_mode" value="manual">
                  <button class="btn btn-outline btn-block btn-sm" type="submit">Request plan (pay later)</button>
                </form>
              <?php elseif ($price <= 0): ?>
                <button
                  type="button"
                  class="btn <?= $pkg['is_popular'] ? 'btn-primary' : 'btn-dark' ?> btn-block js-razorpay-pay"
                  data-package-id="<?= (int)$pkg['id'] ?>"
                  data-package-name="<?= e($pkg['name']) ?>"
                >Activate free plan</button>
              <?php else: ?>
                <form method="post">
                  <?= csrf_field() ?>
                  <input type="hidden" name="package_id" value="<?= (int)$pkg['id'] ?>">
                  <button class="btn <?= $pkg['is_popular'] ? 'btn-primary' : 'btn-dark' ?> btn-block" type="submit">Choose <?= e($pkg['name']) ?></button>
                </form>
                <?php if (setting('razorpay_enabled', '0') === '1' && !razorpay_configured()): ?>
                  <p class="pkg-hint">Online pay will appear after Razorpay keys are saved in Settings.</p>
                <?php endif; ?>
              <?php endif; ?>
            </div>
          <?php else: ?>
            <a class="btn <?= $pkg['is_popular'] ? 'btn-primary' : 'btn-dark' ?> btn-block" href="<?= APP_URL ?>/register.php">Register to buy</a>
          <?php endif; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if (is_logged_in()): ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(() => {
  const csrf = <?= json_encode(csrf_token()) ?>;
  const createUrl = <?= json_encode(APP_URL . '/api/razorpay-create-order.php') ?>;
  const verifyUrl = <?= json_encode(APP_URL . '/api/razorpay-verify.php') ?>;

  const setBusy = (btn, busy) => {
    if (!btn) return;
    btn.disabled = !!busy;
    btn.dataset.originalText = btn.dataset.originalText || btn.textContent;
    btn.textContent = busy ? 'Please wait…' : btn.dataset.originalText;
  };

  document.querySelectorAll('.js-razorpay-pay').forEach((btn) => {
    btn.addEventListener('click', async () => {
      setBusy(btn, true);
      try {
        const res = await fetch(createUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrf,
          },
          body: JSON.stringify({
            csrf,
            package_id: Number(btn.dataset.packageId),
          }),
        });
        const data = await res.json();
        if (!data.ok) {
          if (data.login) window.location = data.login;
          else alert(data.error || 'Could not start payment.');
          setBusy(btn, false);
          return;
        }
        if (data.free && data.redirect) {
          window.location = data.redirect;
          return;
        }
        if (typeof Razorpay === 'undefined') {
          alert('Razorpay checkout failed to load. Check your connection.');
          setBusy(btn, false);
          return;
        }
        const rzp = new Razorpay({
          key: data.key_id,
          amount: data.amount,
          currency: data.currency || 'INR',
          name: 'Ozone Real Estate',
          description: data.package_name || 'Package',
          order_id: data.order_id,
          prefill: data.prefill || {},
          theme: data.theme || { color: '#1dbf9a' },
          handler: async function (response) {
            try {
              const vRes = await fetch(verifyUrl, {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-Token': csrf,
                },
                body: JSON.stringify({
                  csrf,
                  subscription_id: data.subscription_id,
                  razorpay_order_id: response.razorpay_order_id,
                  razorpay_payment_id: response.razorpay_payment_id,
                  razorpay_signature: response.razorpay_signature,
                }),
              });
              const vData = await vRes.json();
              if (vData.ok && vData.redirect) {
                window.location = vData.redirect;
                return;
              }
              alert(vData.error || 'Payment received but verification failed. Contact support with your payment id.');
            } catch (err) {
              alert('Payment may have succeeded. Contact support if your plan is not active.');
            } finally {
              setBusy(btn, false);
            }
          },
          modal: {
            ondismiss: function () { setBusy(btn, false); },
          },
        });
        rzp.on('payment.failed', function (resp) {
          alert(resp?.error?.description || 'Payment failed. Please try again.');
          setBusy(btn, false);
        });
        rzp.open();
      } catch (e) {
        alert('Could not reach payment server. Try again.');
        setBusy(btn, false);
      }
    });
  });
})();
</script>
<?php endif; ?>

<style>
.pkg-actions { display: grid; gap: .55rem; }
.pkg-manual-form { margin: 0; }
.pkg-hint { margin: .55rem 0 0; font-size: .78rem; color: var(--muted); }
.pkg-pay-note { margin-top: .85rem; color: var(--ozone-deep); font-weight: 700; font-size: .92rem; }
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
