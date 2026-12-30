<?php
$adminPage = 'settings';
$pageTitle = 'Settings';
require_once __DIR__ . '/includes/layout-top.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $keys = [
        'site_name','site_phone','site_email','site_address','site_about',
        'currency_symbol','free_listing_limit','commission_note','promo_ticker',
        'social_facebook','social_instagram','social_linkedin','admin_notify_email'
    ];
    foreach ($keys as $key) {
        save_setting($key, trim($_POST[$key] ?? ''));
    }
    save_setting('enable_packages', !empty($_POST['enable_packages']) ? '1' : '0');
    save_setting('razorpay_enabled', !empty($_POST['razorpay_enabled']) ? '1' : '0');
    save_setting('razorpay_key_id', trim($_POST['razorpay_key_id'] ?? ''));
    $secretIn = trim($_POST['razorpay_key_secret'] ?? '');
    // Keep existing secret if the field is left blank (so admins don't wipe it by accident)
    if ($secretIn !== '') {
        save_setting('razorpay_key_secret', $secretIn);
    } elseif (!empty($_POST['razorpay_clear_secret'])) {
        save_setting('razorpay_key_secret', '');
    }
    flash('success', 'Settings saved.');
    redirect('admin/settings.php');
}
?>

<form method="post">
  <?= csrf_field() ?>
  <div class="sa-grid-2">
    <div class="sa-card">
      <div class="sa-card-head"><h2>Brand & contact</h2></div>
      <div class="sa-card-body">
        <div class="sa-form">
          <div class="sa-field"><label>Site name</label><input name="site_name" value="<?= e(setting('site_name', 'Ozone Real Estate')) ?>"></div>
          <div class="sa-form-row">
            <div class="sa-field"><label>Phone</label><input name="site_phone" value="<?= e(setting('site_phone')) ?>"></div>
            <div class="sa-field"><label>Email</label><input name="site_email" value="<?= e(setting('site_email')) ?>"></div>
          </div>
          <div class="sa-field"><label>Address</label><input name="site_address" value="<?= e(setting('site_address')) ?>"></div>
          <div class="sa-field"><label>About blurb</label><textarea name="site_about" rows="4"><?= e(setting('site_about')) ?></textarea></div>
          <div class="sa-field"><label>Admin notify email</label><input name="admin_notify_email" value="<?= e(setting('admin_notify_email')) ?>"></div>
        </div>
      </div>
    </div>

    <div class="sa-card">
      <div class="sa-card-head"><h2>Monetization & social</h2></div>
      <div class="sa-card-body">
        <div class="sa-form">
          <div class="sa-form-row">
            <div class="sa-field"><label>Currency symbol</label><input name="currency_symbol" value="<?= e(setting('currency_symbol', '₹')) ?>"></div>
            <div class="sa-field"><label>Free listing limit</label><input type="number" name="free_listing_limit" value="<?= e(setting('free_listing_limit', '1')) ?>"></div>
          </div>
          <label class="sa-check"><input type="checkbox" name="enable_packages" value="1" <?= setting('enable_packages','1')==='1'?'checked':'' ?>> Enable paid packages on public site</label>
          <div class="sa-field"><label>Commission / monetization note</label><textarea name="commission_note" rows="3"><?= e(setting('commission_note')) ?></textarea></div>
          <div class="sa-field"><label>Facebook</label><input name="social_facebook" value="<?= e(setting('social_facebook')) ?>"></div>
          <div class="sa-field"><label>Instagram</label><input name="social_instagram" value="<?= e(setting('social_instagram')) ?>"></div>
          <div class="sa-field"><label>LinkedIn</label><input name="social_linkedin" value="<?= e(setting('social_linkedin')) ?>"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="sa-card" style="margin-top:1rem">
    <div class="sa-card-head"><h2>Razorpay payments</h2></div>
    <div class="sa-card-body">
      <div class="sa-form">
        <p class="sa-help" style="margin-top:0">Connect Razorpay for package checkout on the public Packages page. You can save Test keys first, then replace with Live keys later.</p>
        <label class="sa-check">
          <input type="checkbox" name="razorpay_enabled" value="1" <?= setting('razorpay_enabled','0')==='1'?'checked':'' ?>>
          Enable Razorpay checkout
        </label>
        <div class="sa-form-row">
          <div class="sa-field">
            <label>Key ID</label>
            <input name="razorpay_key_id" value="<?= e(setting('razorpay_key_id')) ?>" placeholder="rzp_test_xxxxxxxx or rzp_live_xxxxxxxx" autocomplete="off">
          </div>
          <div class="sa-field">
            <label>Key Secret <?= setting('razorpay_key_secret') !== '' ? '<span style="color:#0f9a7a;font-weight:700">(saved — leave blank to keep)</span>' : '' ?></label>
            <input type="password" name="razorpay_key_secret" value="" placeholder="<?= setting('razorpay_key_secret') !== '' ? '••••••••  (unchanged if blank)' : 'Enter Key Secret' ?>" autocomplete="new-password">
          </div>
        </div>
        <label class="sa-check">
          <input type="checkbox" name="razorpay_clear_secret" value="1">
          Clear saved Key Secret
        </label>
        <p class="sa-help">Dashboard: <a href="https://dashboard.razorpay.com/app/keys" target="_blank" rel="noopener">razorpay.com → API Keys</a>. Amounts charge in INR. Webhook optional for v1.</p>
      </div>
    </div>
  </div>

  <div class="sa-card" style="margin-top:1rem">
    <div class="sa-card-head"><h2>Top offer ticker</h2></div>
    <div class="sa-card-body">
      <div class="sa-form">
        <div class="sa-field">
          <label>Offers (separate each offer with | )</label>
          <textarea name="promo_ticker" rows="4" placeholder="🔥 20% OFF Growth Package | Free featured boost this week | Verified NCR listings"><?= e(setting('promo_ticker')) ?></textarea>
          <p class="sa-help">Shown as a scrolling ticker above the main menu. Leave blank to use default Ozone offers.</p>
        </div>
        <button class="sa-btn sa-btn-primary" type="submit" style="width:fit-content">Save all settings</button>
      </div>
    </div>
  </div>
</form>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
