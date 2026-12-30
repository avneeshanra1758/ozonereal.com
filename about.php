<?php
require_once __DIR__ . '/includes/functions.php';
$activeNav = 'about';
$pageTitle = 'About Ozone — ' . APP_YEARS . ' Years of Real Estate Excellence';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <p class="eyebrow">Established <?= APP_FOUNDED ?></p>
    <h1>Ozone is <?= APP_YEARS ?> years of clearer real estate.</h1>
    <p class="lead"><?= e(setting('site_about', 'Since 2018, Ozone Real Estate has helped buyers, sellers, and tenants move with clarity across NCR — combining neighbourhood expertise with a modern marketplace.')) ?></p>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="split">
      <div class="split-visual reveal">
        <img src="https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=1200&q=80" alt="Ozone Real Estate office and architecture">
      </div>
      <div class="reveal">
        <p class="eyebrow">Our brand</p>
        <h2 class="display" style="font-size:2rem;margin:.4rem 0 1rem">Not a startup experiment — a Gurugram-rooted practice, refined for today.</h2>
        <p style="color:var(--muted);margin-bottom:1rem">Ozone began in <?= APP_FOUNDED ?> with a simple promise: property decisions deserve clarity, honest pricing, and advisors who know the lane — not just the listing. Eight years on, that promise still shapes every home we feature and every inquiry we answer.</p>
        <ul style="display:grid;gap:.75rem;color:var(--ink-soft)">
          <li>✓ Verified listings with rich media & transparent pricing</li>
          <li>✓ Direct inquiries between buyers, owners & agents</li>
          <li>✓ Advisor support from shortlist to paperwork</li>
          <li>✓ Digital tools built on <?= APP_YEARS ?> years of market instinct</li>
        </ul>
      </div>
    </div>

    <div class="section-head reveal" style="margin-top:4rem">
      <p class="eyebrow">Milestones</p>
      <h2>How Ozone grew with NCR</h2>
      <p>From a neighbourhood desk to a brand families recognise across the capital region.</p>
    </div>
    <div class="brand-timeline">
      <article class="reveal">
        <span><?= APP_FOUNDED ?></span>
        <h3>Founded in Gurugram</h3>
        <p>Opened with a focus on verified residential deals — today rooted at Amrapali Corporate Hub, Sector 2, IMT Manesar.</p>
      </article>
      <article class="reveal">
        <span>2020</span>
        <h3>NCR footprint expands</h3>
        <p>Delhi, Noida and Faridabad desks join — same Ozone standard, wider neighbourhood coverage.</p>
      </article>
      <article class="reveal">
        <span>2023</span>
        <h3>Digital marketplace</h3>
        <p>Owners and agents begin listing online while keeping human review and quality checks.</p>
      </article>
      <article class="reveal">
        <span><?= date('Y') ?></span>
        <h3><?= APP_YEARS ?> years strong</h3>
        <p>Thousands of families guided. A brand known for clarity, trust, and elevated living across NCR.</p>
      </article>
    </div>

    <div class="stats" style="margin-top:3rem">
      <div class="stat reveal"><strong>01</strong><span>Discover properties matched to how you live</span></div>
      <div class="stat reveal"><strong>02</strong><span>Meet advisors who know the micro-market</span></div>
      <div class="stat reveal"><strong>03</strong><span>List your home with the Ozone brand behind you</span></div>
      <div class="stat reveal"><strong>04</strong><span>Close with clarity — paperwork to handover</span></div>
    </div>

    <div class="cta-banner reveal" style="margin-top:3.5rem">
      <div>
        <p class="eyebrow" style="color:var(--ozone)">Work with Ozone</p>
        <h2>Ready for advice backed by <?= APP_YEARS ?> years?</h2>
        <p>Talk to our team about buying, selling, renting, or growing your agency with Ozone packages.</p>
      </div>
      <a class="btn btn-primary" href="<?= APP_URL ?>/contact.php">Contact us</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
