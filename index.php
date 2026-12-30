<?php
require_once __DIR__ . '/includes/functions.php';
$isHome = true;
$activeNav = 'home';
$pageTitle = 'Ozone Real Estate — ' . APP_YEARS . ' Years of Trusted NCR Living';
require_once __DIR__ . '/includes/header.php';

$featured = fetch_properties(['featured' => 1], 6);
$urgent = fetch_properties(['urgent' => 1], 3);
$latest = fetch_properties([], 6);
$totalProps = count_properties();
try {
  $testimonials = db()->query("SELECT * FROM testimonials WHERE status = 'active' ORDER BY id ASC LIMIT 12")->fetchAll();
} catch (Throwable $e) {
  $testimonials = [];
}
$reviewTrack = $testimonials ? array_merge($testimonials, $testimonials) : [];
?>

<section class="hero">
  <div class="hero-media" aria-hidden="true">
    <div class="hero-glow"></div>
    <div class="hero-grain"></div>
  </div>
  <div class="hero-content">
    <div class="hero-copy-block">
      <p class="hero-kicker">
        <span class="hero-kicker-dot"></span>
        Est. <?= APP_FOUNDED ?> · <?= APP_YEARS ?> years across NCR
      </p>
      <h1 class="hero-brand">Oz<em>one</em></h1>
      <p class="hero-tagline">Elevated living. Clearer deals.</p>
      <p class="hero-copy">Verified homes, honest pricing, and advisors who stay with you from shortlist to keys.</p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="<?= APP_URL ?>/properties.php?listing_type=sale">Explore Homes</a>
        <a class="btn btn-ghost" href="<?= APP_URL ?>/register.php">List Your Property</a>
      </div>
      <div class="hero-trust">
        <div><strong><?= APP_YEARS ?>+</strong><span>Years trusted</span></div>
        <div><strong>1.8k</strong><span>Families guided</span></div>
        <div><strong><?= location_count() ?></strong><span>Local areas</span></div>
      </div>
    </div>
  </div>
  <div class="hero-fade" aria-hidden="true"></div>
</section>

<section class="search-panel">
  <div class="container">
    <form class="search-card" action="<?= APP_URL ?>/properties.php" method="get">
      <div class="search-tabs">
        <label><input type="radio" name="listing_type" value="" checked> Any</label>
        <label><input type="radio" name="listing_type" value="sale"> Buy</label>
        <label><input type="radio" name="listing_type" value="rent"> Rent</label>
      </div>
      <div class="search-grid">
        <div class="field">
          <label>Location</label>
          <select name="city">
            <option value="">All areas (<?= location_count() ?>)</option>
            <?php foreach (service_locations() as $cityName => $areas): ?>
              <optgroup label="<?= e($cityName) ?>">
                <?php foreach ($areas as $area): ?>
                  <option value="<?= e($area) ?>"><?= e($area) ?></option>
                <?php endforeach; ?>
              </optgroup>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label>Property Type</label>
          <select name="property_type">
            <option value="">Any type</option>
            <?php foreach (property_types() as $k => $v): ?>
              <option value="<?= e($k) ?>"><?= e($v) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label>Bedrooms</label>
          <select name="bedrooms">
            <option value="">Any</option>
            <?php for ($i = 1; $i <= 5; $i++): ?>
              <option value="<?= $i ?>"><?= $i ?>+</option>
            <?php endfor; ?>
          </select>
        </div>
        <div class="field">
          <label>Max Price</label>
          <input type="number" name="max_price" placeholder="₹ Budget" min="0">
        </div>
        <button class="btn btn-dark" type="submit">Search</button>
      </div>
    </form>

    <div class="stats">
      <div class="stat reveal"><strong data-count="<?= APP_YEARS ?>">0</strong><span>Years in Business</span></div>
      <div class="stat reveal"><strong data-count="<?= max($totalProps, 9) ?>">0</strong><span>Live Listings</span></div>
      <div class="stat reveal"><strong data-count="1800">0</strong><span>Families Helped</span></div>
      <div class="stat reveal"><strong data-count="<?= location_count() ?>">0</strong><span>Local Areas Covered</span></div>
    </div>
  </div>
</section>

<section class="section brand-strip-wrap">
  <div class="container">
    <div class="brand-strip reveal">
      <div>
        <strong>Est. <?= APP_FOUNDED ?></strong>
        <span>Neighbourhood knowledge built over <?= APP_YEARS ?> years</span>
      </div>
      <div>
        <strong>Verified listings</strong>
        <span>Photos, pricing & ownership checks before go-live</span>
      </div>
      <div>
        <strong>Advisor-led</strong>
        <span>Human guidance — not just another property feed</span>
      </div>
      <div>
        <strong>End-to-end</strong>
        <span>From first visit to paperwork & handover</span>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Browse by type</p>
      <h2>Homes & spaces Ozone knows best</h2>
      <p>After <?= APP_YEARS ?> years across Gurugram, Faridabad & Bahadurgarh — <?= location_count() ?> local areas, curated apartments, villas, plots and offices.</p>
    </div>
    <div class="cat-grid">
      <?php
      $cats = [
        ['apartment', 'Apartments', 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&q=80'],
        ['villa', 'Villas', 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=800&q=80'],
        ['plot', 'Plots', 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=800&q=80'],
        ['office', 'Offices', 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=800&q=80'],
      ];
      foreach ($cats as [$type, $label, $img]):
      ?>
      <a class="cat-card reveal" href="<?= APP_URL ?>/properties.php?property_type=<?= e($type) ?>">
        <img src="<?= e($img) ?>" alt="<?= e($label) ?>" loading="lazy">
        <div>
          <h3><?= e($label) ?></h3>
          <span>View listings</span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section band">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Ozone curated</p>
      <h2>Featured properties</h2>
      <p>Handpicked inventory from our desk — design, location, and value that meet the Ozone standard.</p>
    </div>
    <div class="prop-grid">
      <?php foreach ($featured as $property) include __DIR__ . '/partials/property-card.php'; ?>
    </div>
    <div style="text-align:center;margin-top:2rem">
      <a class="btn btn-primary" href="<?= APP_URL ?>/properties.php?featured=1">View all featured</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="split">
      <div class="split-visual reveal">
        <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1200&q=80" alt="Ozone Real Estate — elevated interiors">
        <div class="split-float">
          <div><strong><?= APP_YEARS ?>+</strong><span style="color:var(--muted);font-size:.85rem">Years trusted</span></div>
          <div><strong>98%</strong><span style="color:var(--muted);font-size:.85rem">Client satisfaction</span></div>
        </div>
      </div>
      <div class="reveal">
        <p class="eyebrow">The Ozone brand</p>
        <h2 class="display" style="font-size:clamp(1.9rem,3vw,2.6rem);margin:.4rem 0 1rem">Eight years of clearer deals — rooted in NCR, refined for today.</h2>
        <p class="lead" style="margin-bottom:1.25rem"><?= e(setting('site_about', 'Since 2018, Ozone Real Estate has helped buyers, sellers, and tenants move with clarity across NCR — combining local expertise with a modern marketplace.')) ?></p>
        <p style="color:var(--muted);margin-bottom:1.75rem">Owners and agents list with confidence. Buyers and tenants browse verified listings with transparent pricing, rich photography, and direct inquiry — the same Ozone care from our IMT Manesar desk, now powered for mobile-first discovery.</p>
        <a class="btn btn-dark" href="<?= APP_URL ?>/about.php">Our story since <?= APP_FOUNDED ?></a>
      </div>
    </div>
  </div>
</section>

<?php if ($urgent): ?>
<section class="section bg-mesh">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Move fast</p>
      <h2>Urgent listings</h2>
      <p>Time-sensitive opportunities our advisors are actively closing — enquire while they last.</p>
    </div>
    <div class="prop-grid">
      <?php foreach ($urgent as $property) include __DIR__ . '/partials/property-card.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section bg-mesh reviews-section">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Client voices</p>
      <h2>Trusted across <?= APP_YEARS ?> years</h2>
      <p>Families, investors, and tenants across Gurugram, Faridabad & Bahadurgarh — real stories from real deals.</p>
    </div>
  </div>
  <div class="reviews-marquee" aria-label="Client reviews">
    <div class="reviews-track">
      <?php foreach ($reviewTrack as $t): ?>
      <blockquote class="quote review-card">
        <div class="review-stars" aria-hidden="true"><?= str_repeat('★', (int)$t['rating']) ?></div>
        <p>“<?= e($t['content']) ?>”</p>
        <footer>
          <div class="agent-avatar" style="width:42px;height:42px;font-size:1rem;margin:0"><?= e(mb_substr($t['name'], 0, 1)) ?></div>
          <div>
            <strong><?= e($t['name']) ?></strong>
            <small><?= e($t['role']) ?></small>
          </div>
        </footer>
      </blockquote>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-banner reveal">
      <div>
        <p class="eyebrow" style="color:var(--ozone)">List with Ozone</p>
        <h2>Put <?= APP_YEARS ?> years of market trust behind your property.</h2>
        <p>Create an account, upload photos, and reach serious buyers and tenants — with the Ozone brand standing with you.</p>
      </div>
      <a class="btn btn-primary" href="<?= APP_URL ?>/register.php">Get started</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
