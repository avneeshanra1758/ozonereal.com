<?php
try {
  $footerPages = db()->query("SELECT title, slug FROM pages WHERE status='published' AND show_in_footer=1 ORDER BY sort_order")->fetchAll();
} catch (Throwable $e) {
  $footerPages = [];
}
$phoneRaw = preg_replace('/\s+/', '', setting('site_phone', '+919540405011'));
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-cta-band">
      <div>
        <p class="eyebrow" style="color:var(--ozone)">List with a trusted brand</p>
        <h3>Put <?= APP_YEARS ?> years of Ozone behind your next deal.</h3>
        <p>Owners and agents across NCR list with us for verified reach, advisor support, and packages built for serious growth.</p>
      </div>
      <div class="footer-cta-actions">
        <a class="btn btn-primary" href="<?= APP_URL ?>/register.php">Create free account</a>
        <a class="btn btn-ghost" href="<?= APP_URL ?>/packages.php">View packages</a>
      </div>
    </div>

    <div class="footer-grid footer-grid-long">
      <div class="footer-brand">
        <a href="<?= APP_URL ?>/index.php" class="logo">
          <span class="mark">Oz<span>one</span></span>
          <span class="sub">Real Estate · Est. <?= APP_FOUNDED ?></span>
        </a>
        <p><?= e(setting('site_about', 'Since 2018, Ozone Real Estate has helped buyers, sellers, and tenants move with clarity across NCR — combining neighbourhood expertise with a modern marketplace.')) ?></p>
        <div class="footer-social">
          <a class="social-fb" href="<?= e(setting('social_facebook', '#')) ?>" aria-label="Facebook" target="_blank" rel="noopener noreferrer">
            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M24 12.07C24 5.41 18.63 0 12 0S0 5.41 0 12.07C0 18.1 4.39 23.09 10.13 24v-8.44H7.08v-3.49h3.05V9.41c0-3.02 1.79-4.7 4.53-4.7 1.31 0 2.68.24 2.68.24v2.97h-1.51c-1.49 0-1.95.93-1.95 1.89v2.26h3.32l-.53 3.49h-2.79V24C19.61 23.09 24 18.1 24 12.07z"/></svg>
          </a>
          <a class="social-ig" href="<?= e(setting('social_instagram', '#')) ?>" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M12 2.16c3.2 0 3.58.01 4.85.07 3.25.15 4.77 1.69 4.92 4.92.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.15 3.23-1.66 4.77-4.92 4.92-1.27.06-1.64.07-4.85.07s-3.58-.01-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92-.06-1.27-.07-1.64-.07-4.85s.01-3.58.07-4.85C2.38 3.92 3.9 2.38 7.15 2.23 8.42 2.17 8.8 2.16 12 2.16zm0 1.8c-3.15 0-3.52.01-4.76.07-2.25.1-3.3 1.15-3.4 3.4-.06 1.24-.07 1.61-.07 4.76s.01 3.52.07 4.76c.1 2.24 1.16 3.3 3.4 3.4 1.24.06 1.61.07 4.76.07s3.52-.01 4.76-.07c2.23-.1 3.3-1.16 3.4-3.4.06-1.24.07-1.61.07-4.76s-.01-3.52-.07-4.76c-.1-2.25-1.17-3.3-3.4-3.4-1.24-.06-1.61-.07-4.76-.07zm0 3.06a4.98 4.98 0 110 9.96 4.98 4.98 0 010-9.96zm0 1.8a3.18 3.18 0 100 6.36 3.18 3.18 0 000-6.36zm6.41-.9a1.16 1.16 0 11-2.32 0 1.16 1.16 0 012.32 0z"/></svg>
          </a>
          <a class="social-in" href="<?= e(setting('social_linkedin', '#')) ?>" aria-label="LinkedIn" target="_blank" rel="noopener noreferrer">
            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M22.23 0H1.77C.8 0 0 .77 0 1.73v20.54C0 23.23.8 24 1.77 24h20.46c.98 0 1.77-.77 1.77-1.73V1.73C24 .77 23.2 0 22.23 0zM7.12 20.45H3.56V9h3.56v11.45zM5.34 7.43a2.06 2.06 0 110-4.12 2.06 2.06 0 010 4.12zM20.45 20.45h-3.55v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28z"/></svg>
          </a>
          <a class="social-wa" href="https://wa.me/<?= e(ltrim($phoneRaw, '+')) ?>" aria-label="WhatsApp" target="_blank" rel="noopener noreferrer">
            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M17.47 14.38c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.48-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.5h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.87 1.22 3.07c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35zM12.05 21.78h-.01a9.8 9.8 0 01-4.98-1.36l-.36-.21-3.7.97 1-3.61-.24-.37a9.76 9.76 0 01-1.5-5.2 9.8 9.8 0 0119.6 0 9.79 9.79 0 01-9.81 9.78zM20.52 3.48A11.76 11.76 0 0012.04 0C5.46 0 .1 5.35.1 11.93c0 2.1.55 4.15 1.6 5.96L0 24l6.27-1.64a11.9 11.9 0 005.77 1.47h.01c6.58 0 11.93-5.35 11.93-11.93 0-3.19-1.24-6.18-3.46-8.42z"/></svg>
          </a>
        </div>
        <div class="footer-trust">
          <span>Since <?= APP_FOUNDED ?></span>
          <span><?= APP_YEARS ?> years trusted</span>
          <span>Verified listings</span>
          <span>Advisor-led deals</span>
        </div>
      </div>

      <div class="footer-acc" id="footerAcc">
        <div class="footer-acc-item">
          <button type="button" class="footer-acc-btn" aria-expanded="false">
            <span>Explore</span>
            <span class="footer-acc-ico" aria-hidden="true"></span>
          </button>
          <div class="footer-acc-panel">
            <a href="<?= APP_URL ?>/properties.php">All Properties</a>
            <a href="<?= APP_URL ?>/properties.php?listing_type=sale">Buy a Home</a>
            <a href="<?= APP_URL ?>/properties.php?listing_type=rent">Rent a Home</a>
            <a href="<?= APP_URL ?>/properties.php?featured=1">Featured Listings</a>
            <a href="<?= APP_URL ?>/properties.php?urgent=1">Urgent Deals</a>
            <a href="<?= APP_URL ?>/properties.php?property_type=apartment">Apartments</a>
            <a href="<?= APP_URL ?>/properties.php?property_type=villa">Villas</a>
            <a href="<?= APP_URL ?>/properties.php?property_type=plot">Plots</a>
            <a href="<?= APP_URL ?>/properties.php?property_type=office">Offices</a>
          </div>
        </div>

        <div class="footer-acc-item">
          <button type="button" class="footer-acc-btn" aria-expanded="false">
            <span>For professionals</span>
            <span class="footer-acc-ico" aria-hidden="true"></span>
          </button>
          <div class="footer-acc-panel">
            <a href="<?= APP_URL ?>/packages.php">Pricing Packages</a>
            <a href="<?= APP_URL ?>/register.php">Become an Agent</a>
            <a href="<?= APP_URL ?>/register.php">List as Owner</a>
            <a href="<?= APP_URL ?>/agents.php">Our Agents</a>
            <a href="<?= APP_URL ?>/login.php">Member Login</a>
            <a href="<?= APP_URL ?>/dashboard/">Seller Dashboard</a>
            <a href="<?= APP_URL ?>/contact.php">Partnerships</a>
          </div>
        </div>

        <div class="footer-acc-item">
          <button type="button" class="footer-acc-btn" aria-expanded="false">
            <span>Company</span>
            <span class="footer-acc-ico" aria-hidden="true"></span>
          </button>
          <div class="footer-acc-panel">
            <a href="<?= APP_URL ?>/about.php">About Ozone</a>
            <a href="<?= APP_URL ?>/blog.php">Ozone Journal</a>
            <a href="<?= APP_URL ?>/contact.php">Contact Us</a>
            <?php
            $shownSlugs = [];
            foreach ($footerPages as $fp):
              $shownSlugs[] = $fp['slug'];
            ?>
              <a href="<?= APP_URL ?>/page.php?slug=<?= e($fp['slug']) ?>"><?= e($fp['title']) ?></a>
            <?php endforeach; ?>
            <?php if (!in_array('faq', $shownSlugs, true)): ?><a href="<?= APP_URL ?>/page.php?slug=faq">FAQ</a><?php endif; ?>
            <?php if (!in_array('terms', $shownSlugs, true)): ?><a href="<?= APP_URL ?>/page.php?slug=terms">Terms & Conditions</a><?php endif; ?>
            <?php if (!in_array('privacy', $shownSlugs, true)): ?><a href="<?= APP_URL ?>/page.php?slug=privacy">Privacy Policy</a><?php endif; ?>
          </div>
        </div>

        <div class="footer-acc-item">
          <button type="button" class="footer-acc-btn" aria-expanded="false">
            <span>Visit & talk</span>
            <span class="footer-acc-ico" aria-hidden="true"></span>
          </button>
          <div class="footer-acc-panel">
            <a class="footer-contact-item" href="tel:<?= e($phoneRaw) ?>">
              <strong>Call</strong>
              <span><?= e(setting('site_phone')) ?></span>
            </a>
            <a class="footer-contact-item" href="mailto:<?= e(setting('site_email')) ?>">
              <strong>Email</strong>
              <span><?= e(setting('site_email')) ?></span>
            </a>
            <div class="footer-contact-item">
              <strong>Office</strong>
              <span><?= e(setting('site_address')) ?></span>
            </div>
          </div>
        </div>

        <div class="footer-acc-item">
          <button type="button" class="footer-acc-btn" aria-expanded="false">
            <span>Service areas</span>
            <span class="footer-acc-ico" aria-hidden="true"></span>
          </button>
          <div class="footer-acc-panel">
            <p class="footer-acc-note">Ozone covers <?= location_count() ?> localities across Gurugram, Faridabad &amp; Bahadurgarh.</p>
            <div class="footer-areas-grid">
              <div>
                <strong>Gurugram</strong>
                <a href="<?= APP_URL ?>/properties.php?city=Gurugram">All Gurugram</a>
                <a href="<?= APP_URL ?>/properties.php?city=Golf%20Course%20Road">Golf Course Road</a>
                <a href="<?= APP_URL ?>/properties.php?city=Sohna%20Road">Sohna Road</a>
                <a href="<?= APP_URL ?>/properties.php?city=Dwarka%20Expressway">Dwarka Expressway</a>
                <a href="<?= APP_URL ?>/properties.php?city=Manesar">Manesar</a>
              </div>
              <div>
                <strong>Faridabad</strong>
                <a href="<?= APP_URL ?>/properties.php?city=Faridabad">All Faridabad</a>
                <a href="<?= APP_URL ?>/properties.php?city=Greater%20Faridabad">Greater Faridabad</a>
                <a href="<?= APP_URL ?>/properties.php?city=Neharpar">Neharpar</a>
                <a href="<?= APP_URL ?>/properties.php?city=Surajkund">Surajkund</a>
                <a href="<?= APP_URL ?>/properties.php?city=Ballabgarh">Ballabgarh</a>
              </div>
              <div>
                <strong>Bahadurgarh</strong>
                <a href="<?= APP_URL ?>/properties.php?city=Bahadurgarh">All Bahadurgarh</a>
                <a href="<?= APP_URL ?>/properties.php?city=Line%20Par">Line Par</a>
                <a href="<?= APP_URL ?>/properties.php?city=Sector%209">Sector 9</a>
                <a href="<?= APP_URL ?>/properties.php?city=IMT%20Bahadurgarh">IMT Bahadurgarh</a>
                <a href="<?= APP_URL ?>/properties.php?city=Model%20Town">Model Town</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="footer-newsletter">
      <div>
        <h4>Stay ahead with Ozone</h4>
        <p><?= APP_YEARS ?> years of NCR insight — listing tips, package offers, and market notes. No spam.</p>
      </div>
      <form class="footer-news-form" action="<?= APP_URL ?>/contact.php" method="get">
        <input type="email" name="email" placeholder="Your email address" required>
        <button class="btn btn-primary" type="submit">Notify me</button>
      </form>
    </div>

    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> <?= e(setting('site_name', 'Ozone Real Estate')) ?>. Est. <?= APP_FOUNDED ?>. All rights reserved.</span>
      <span>Buy · Sell · Rent · Elevated living</span>
      <span><?= APP_YEARS ?> years · Trusted across NCR</span>
    </div>
  </div>
</footer>

<nav class="app-tabbar" id="appTabbar" aria-label="Primary">
  <div class="tabbar-shell">
    <a href="<?= APP_URL ?>/index.php" class="tab-item <?= $activeNav === 'home' ? 'active' : '' ?>">
      <span class="tab-ico" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 11.2L12 4.5l8 6.7"/><path d="M7 10.2V19h10v-8.8"/><path d="M10 19v-5h4v5"/></svg>
      </span>
      <span class="tab-label">Home</span>
    </a>
    <a href="<?= APP_URL ?>/properties.php" class="tab-item <?= $activeNav === 'properties' ? 'active' : '' ?>">
      <span class="tab-ico" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="6.5"/><path d="M20 20l-3.5-3.5"/></svg>
      </span>
      <span class="tab-label">Search</span>
    </a>
    <a href="<?= APP_URL ?>/<?= is_logged_in() ? 'dashboard/property-form.php' : 'register.php' ?>" class="tab-item tab-list" aria-label="List property">
      <span class="tab-list-btn">
        <span class="tab-list-mark">Oz</span>
        <span class="tab-list-plus">+</span>
      </span>
      <span class="tab-label">List</span>
    </a>
    <a href="<?= APP_URL ?>/packages.php" class="tab-item <?= $activeNav === 'packages' ? 'active' : '' ?>">
      <span class="tab-ico" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/><path d="M12 12l8-4.5M12 12v9M12 12L4 7.5"/></svg>
      </span>
      <span class="tab-label">Plans</span>
    </a>
    <a href="<?= APP_URL ?>/<?= is_logged_in() ? (($user['role'] ?? '') === 'admin' ? 'admin/' : 'dashboard/') : 'login.php' ?>" class="tab-item <?= in_array($activeNav, ['dashboard','account'], true) ? 'active' : '' ?>">
      <span class="tab-ico" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.4"/><path d="M5.5 19.2a6.5 6.5 0 0113 0"/></svg>
      </span>
      <span class="tab-label">Account</span>
    </a>
  </div>
</nav>

<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
