<?php
$activeNav = 'properties';
$pageTitle = 'Properties — Ozone Real Estate';
require_once __DIR__ . '/includes/header.php';

$filters = [
  'listing_type'  => $_GET['listing_type'] ?? '',
  'property_type' => $_GET['property_type'] ?? '',
  'city'          => trim($_GET['city'] ?? ''),
  'bedrooms'      => $_GET['bedrooms'] ?? '',
  'min_price'     => $_GET['min_price'] ?? '',
  'max_price'     => $_GET['max_price'] ?? '',
  'q'             => trim($_GET['q'] ?? ''),
  'featured'      => !empty($_GET['featured']) ? 1 : 0,
  'urgent'        => !empty($_GET['urgent']) ? 1 : 0,
];

$page = max(1, (int)($_GET['page'] ?? 1));
$total = count_properties($filters);
$pages = max(1, (int)ceil($total / ITEMS_PER_PAGE));
$page = min($page, $pages);
$offset = ($page - 1) * ITEMS_PER_PAGE;
$properties = fetch_properties($filters, ITEMS_PER_PAGE, $offset);

$heading = 'All Properties';
if ($filters['listing_type'] === 'sale') $heading = 'Properties for Sale';
if ($filters['listing_type'] === 'rent') $heading = 'Properties for Rent';
if ($filters['featured']) $heading = 'Featured Properties';
if ($filters['urgent']) $heading = 'Urgent Properties';
?>

<section class="page-hero">
  <div class="container">
    <p class="eyebrow">Ozone inventory · Est. <?= APP_FOUNDED ?></p>
    <h1><?= e($heading) ?></h1>
    <p class="lead"><?= $total ?> verified listing<?= $total === 1 ? '' : 's' ?> — curated with <?= APP_YEARS ?> years of NCR market judgment.</p>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <form class="filters-bar" method="get">
      <div class="field">
        <label>Search</label>
        <input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Keyword">
      </div>
      <div class="field">
        <label>Type</label>
        <select name="listing_type">
          <option value="">Any</option>
          <option value="sale" <?= $filters['listing_type']==='sale'?'selected':'' ?>>Buy</option>
          <option value="rent" <?= $filters['listing_type']==='rent'?'selected':'' ?>>Rent</option>
        </select>
      </div>
      <div class="field">
        <label>Category</label>
        <select name="property_type">
          <option value="">Any</option>
          <?php foreach (property_types() as $k => $v): ?>
            <option value="<?= e($k) ?>" <?= $filters['property_type']===$k?'selected':'' ?>><?= e($v) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label>Location</label>
        <select name="city">
          <option value="">All areas</option>
          <?php foreach (service_locations() as $cityName => $areas): ?>
            <optgroup label="<?= e($cityName) ?>">
              <?php foreach ($areas as $area): ?>
                <option value="<?= e($area) ?>" <?= $filters['city'] === $area ? 'selected' : '' ?>><?= e($area) ?></option>
              <?php endforeach; ?>
            </optgroup>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label>Beds</label>
        <select name="bedrooms">
          <option value="">Any</option>
          <?php for ($i=1;$i<=5;$i++): ?>
            <option value="<?= $i ?>" <?= (string)$filters['bedrooms']===(string)$i?'selected':'' ?>><?= $i ?>+</option>
          <?php endfor; ?>
        </select>
      </div>
      <button class="btn btn-dark" type="submit">Filter</button>
    </form>

    <?php if (!$properties): ?>
      <div class="panel" style="text-align:center;padding:3rem">
        <h2>No properties match your filters</h2>
        <p style="color:var(--muted);margin:0.5rem 0 1.25rem">Try widening your search or browse all listings.</p>
        <a class="btn btn-primary" href="<?= APP_URL ?>/properties.php">Clear filters</a>
      </div>
    <?php else: ?>
      <div class="prop-grid">
        <?php foreach ($properties as $property) include __DIR__ . '/partials/property-card.php'; ?>
      </div>
      <?php if ($pages > 1): ?>
        <div style="display:flex;justify-content:center;gap:.5rem;margin-top:2.5rem;flex-wrap:wrap">
          <?php for ($i = 1; $i <= $pages; $i++):
            $qs = $_GET; $qs['page'] = $i;
          ?>
            <a class="btn <?= $i === $page ? 'btn-dark' : 'btn-outline' ?> btn-sm" href="?<?= e(http_build_query($qs)) ?>"><?= $i ?></a>
          <?php endfor; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
