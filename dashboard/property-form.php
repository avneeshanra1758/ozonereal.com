<?php
require_once __DIR__ . '/../includes/functions.php';
require_role(['agent', 'customer', 'admin']);
$user = current_user();

$id = (int)($_GET['id'] ?? 0);
$property = null;
$dashPage = 'add';
$pageTitle = 'Add Property';
if ($id) {
    $stmt = db()->prepare('SELECT * FROM properties WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $user['id']]);
    $property = $stmt->fetch();
    if (!$property) {
        flash('error', 'Property not found.');
        redirect('dashboard/properties.php');
    }
    $dashPage = 'properties';
    $pageTitle = 'Edit Property';
}

require_once __DIR__ . '/includes/layout-top.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $data = [
        'title' => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'property_type' => $_POST['property_type'] ?? 'apartment',
        'listing_type' => ($_POST['listing_type'] ?? 'sale') === 'rent' ? 'rent' : 'sale',
        'price' => (float)($_POST['price'] ?? 0),
        'price_period' => in_array($_POST['price_period'] ?? '', ['total','monthly','yearly'], true) ? $_POST['price_period'] : 'total',
        'bedrooms' => (int)($_POST['bedrooms'] ?? 0),
        'bathrooms' => (int)($_POST['bathrooms'] ?? 0),
        'area' => (float)($_POST['area'] ?? 0),
        'area_unit' => $_POST['area_unit'] ?? 'sqft',
        'furnishing' => $_POST['furnishing'] ?? 'unfurnished',
        'parking' => (int)($_POST['parking'] ?? 0),
        'address' => trim($_POST['address'] ?? ''),
        'city' => trim($_POST['city'] ?? ''),
        'state' => trim($_POST['state'] ?? 'Haryana'),
        'pincode' => trim($_POST['pincode'] ?? ''),
        'amenities' => implode(',', $_POST['amenities'] ?? []),
        'urgent' => !empty($_POST['urgent']) ? 1 : 0,
    ];

    if ($data['title'] === '' || $data['description'] === '' || $data['address'] === '' || $data['city'] === '' || $data['price'] <= 0) {
        flash('error', 'Please fill title, description, address, city, and a valid price.');
        redirect($id ? 'dashboard/property-form.php?id=' . $id : 'dashboard/property-form.php');
    }

    if (!array_key_exists($data['property_type'], property_types())) {
        $data['property_type'] = 'apartment';
    }

    if (!$id) {
        $sub = active_subscription((int)$user['id']);
        $limit = $sub ? (int)$sub['listing_limit'] : (int)setting('free_listing_limit', '1');
        $cnt = db()->prepare('SELECT COUNT(*) FROM properties WHERE user_id=?');
        $cnt->execute([(int)$user['id']]);
        if ((int)$cnt->fetchColumn() >= $limit) {
            flash('error', 'Listing limit reached (' . $limit . '). Upgrade your package to add more properties.');
            redirect('packages.php');
        }
    }

    if ($id) {
        $slug = unique_slug($data['title'], $id);
        $sql = 'UPDATE properties SET title=?, slug=?, description=?, property_type=?, listing_type=?, price=?, price_period=?,
          bedrooms=?, bathrooms=?, area=?, area_unit=?, furnishing=?, parking=?, address=?, city=?, state=?, pincode=?,
          amenities=?, urgent=?, status="pending" WHERE id=? AND user_id=?';
        db()->prepare($sql)->execute([
            $data['title'], $slug, $data['description'], $data['property_type'], $data['listing_type'],
            $data['price'], $data['price_period'], $data['bedrooms'], $data['bathrooms'], $data['area'],
            $data['area_unit'], $data['furnishing'], $data['parking'], $data['address'], $data['city'],
            $data['state'], $data['pincode'], $data['amenities'], $data['urgent'], $id, $user['id']
        ]);
        if (!empty($_FILES['images']['name'][0])) {
            upload_images($_FILES['images'], $id);
        }
        flash('success', 'Property updated and sent for re-approval.');
        redirect('dashboard/properties.php');
    } else {
        $slug = unique_slug($data['title']);
        $sql = 'INSERT INTO properties (user_id, title, slug, description, property_type, listing_type, price, price_period,
          bedrooms, bathrooms, area, area_unit, furnishing, parking, address, city, state, pincode, amenities, urgent, status)
          VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?, "pending")';
        db()->prepare($sql)->execute([
            $user['id'], $data['title'], $slug, $data['description'], $data['property_type'], $data['listing_type'],
            $data['price'], $data['price_period'], $data['bedrooms'], $data['bathrooms'], $data['area'],
            $data['area_unit'], $data['furnishing'], $data['parking'], $data['address'], $data['city'],
            $data['state'], $data['pincode'], $data['amenities'], $data['urgent']
        ]);
        $newId = (int) db()->lastInsertId();
        if (!empty($_FILES['images']['name'][0])) {
            upload_images($_FILES['images'], $newId);
        }
        flash('success', 'Property submitted! It will appear after admin approval.');
        redirect('dashboard/properties.php');
    }
}

$p = $property ?: [];
$selectedAmenities = array_filter(array_map('trim', explode(',', $p['amenities'] ?? '')));
$listingType = $p['listing_type'] ?? 'sale';
$sub = active_subscription((int)$user['id']);
$limit = $sub ? (int)$sub['listing_limit'] : (int)setting('free_listing_limit', '1');
$cntStmt = db()->prepare('SELECT COUNT(*) FROM properties WHERE user_id=?');
$cntStmt->execute([(int)$user['id']]);
$used = (int)$cntStmt->fetchColumn();
?>

<section class="pf-hero">
  <div class="pf-hero-copy">
    <p class="pf-kicker"><?= $id ? 'Update listing' : 'New listing' ?></p>
    <h1><?= $id ? 'Edit your property' : 'List with Ozone' ?></h1>
    <p>Clear details help buyers trust you faster. Fields marked * are required — admin reviews before publish.</p>
  </div>
  <div class="pf-hero-meta">
    <div class="pf-meta-card">
      <span>Plan</span>
      <strong><?= e($sub['package_name'] ?? 'Free') ?></strong>
    </div>
    <div class="pf-meta-card">
      <span>Listings</span>
      <strong><?= $used ?>/<?= $limit ?></strong>
    </div>
    <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/dashboard/properties.php">My properties</a>
  </div>
</section>

<form method="post" enctype="multipart/form-data" class="pf-form" id="propertyForm">
  <?= csrf_field() ?>

  <section class="pf-card">
    <header class="pf-card-head">
      <span class="pf-step">01</span>
      <div>
        <h2>Basics</h2>
        <p>Title, story, and how you want to list it.</p>
      </div>
    </header>

    <fieldset class="pf-listing">
      <legend>Listing type *</legend>
      <div class="pf-listing-grid">
        <label class="pf-listing-opt">
          <input type="radio" name="listing_type" value="sale" <?= $listingType !== 'rent' ? 'checked' : '' ?>>
          <span>
            <strong>For Sale</strong>
            <small>Sell with Ozone reach</small>
          </span>
        </label>
        <label class="pf-listing-opt">
          <input type="radio" name="listing_type" value="rent" <?= $listingType === 'rent' ? 'checked' : '' ?>>
          <span>
            <strong>For Rent</strong>
            <small>Monthly or yearly lease</small>
          </span>
        </label>
      </div>
    </fieldset>

    <div class="field">
      <label for="pfTitle">Title *</label>
      <input id="pfTitle" type="text" name="title" required value="<?= e($p['title'] ?? '') ?>" placeholder="e.g. Modern 3BHK with balcony on Golf Course Road">
    </div>

    <div class="field">
      <label for="pfDesc">Description *</label>
      <textarea id="pfDesc" name="description" rows="5" required placeholder="Highlight locality, finishes, viewings, and what makes this home special…"><?= e($p['description'] ?? '') ?></textarea>
    </div>

    <div class="field">
      <label for="pfType">Property type *</label>
      <select id="pfType" name="property_type">
        <?php foreach (property_types() as $k => $v): ?>
          <option value="<?= e($k) ?>" <?= ($p['property_type'] ?? '') === $k ? 'selected' : '' ?>><?= e($v) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </section>

  <section class="pf-card">
    <header class="pf-card-head">
      <span class="pf-step">02</span>
      <div>
        <h2>Pricing</h2>
        <p>Transparent numbers build faster inquiries.</p>
      </div>
    </header>
    <div class="form-row">
      <div class="field">
        <label for="pfPrice">Price *</label>
        <div class="pf-input-prefix">
          <span>₹</span>
          <input id="pfPrice" type="number" name="price" min="1" step="1" required value="<?= e($p['price'] ?? '') ?>" placeholder="Amount">
        </div>
      </div>
      <div class="field">
        <label for="pfPeriod">Price period</label>
        <select id="pfPeriod" name="price_period">
          <option value="total" <?= ($p['price_period'] ?? '') === 'total' ? 'selected' : '' ?>>Total</option>
          <option value="monthly" <?= ($p['price_period'] ?? '') === 'monthly' ? 'selected' : '' ?>>Monthly</option>
          <option value="yearly" <?= ($p['price_period'] ?? '') === 'yearly' ? 'selected' : '' ?>>Yearly</option>
        </select>
      </div>
    </div>
  </section>

  <section class="pf-card">
    <header class="pf-card-head">
      <span class="pf-step">03</span>
      <div>
        <h2>Specifications</h2>
        <p>Beds, baths, size, and parking.</p>
      </div>
    </header>
    <div class="pf-specs">
      <div class="field">
        <label for="pfBeds">Bedrooms</label>
        <input id="pfBeds" type="number" name="bedrooms" min="0" value="<?= e($p['bedrooms'] ?? 0) ?>">
      </div>
      <div class="field">
        <label for="pfBaths">Bathrooms</label>
        <input id="pfBaths" type="number" name="bathrooms" min="0" value="<?= e($p['bathrooms'] ?? 0) ?>">
      </div>
      <div class="field">
        <label for="pfArea">Area</label>
        <input id="pfArea" type="number" name="area" min="0" step="0.01" value="<?= e($p['area'] ?? '') ?>" placeholder="0">
      </div>
      <div class="field">
        <label for="pfUnit">Unit</label>
        <select id="pfUnit" name="area_unit">
          <?php foreach (['sqft','sqm','acre','bigha'] as $u): ?>
            <option value="<?= $u ?>" <?= ($p['area_unit'] ?? 'sqft') === $u ? 'selected' : '' ?>><?= $u ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="pfFurnish">Furnishing</label>
        <select id="pfFurnish" name="furnishing">
          <?php foreach (['unfurnished'=>'Unfurnished','semi'=>'Semi','fully'=>'Fully'] as $k=>$v): ?>
            <option value="<?= $k ?>" <?= ($p['furnishing'] ?? '') === $k ? 'selected' : '' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="pfParking">Parking</label>
        <input id="pfParking" type="number" name="parking" min="0" value="<?= e($p['parking'] ?? 0) ?>">
      </div>
    </div>
  </section>

  <section class="pf-card">
    <header class="pf-card-head">
      <span class="pf-step">04</span>
      <div>
        <h2>Location</h2>
        <p>Pin it to an Ozone service locality.</p>
      </div>
    </header>
    <div class="field">
      <label for="pfAddress">Address *</label>
      <input id="pfAddress" type="text" name="address" required value="<?= e($p['address'] ?? '') ?>" placeholder="Building, street, landmark">
    </div>
    <div class="form-row">
      <div class="field">
        <label for="pfCity">Locality *</label>
        <select id="pfCity" name="city" required>
          <option value="">Select area</option>
          <?php
          $currentCity = $p['city'] ?? '';
          $matched = false;
          foreach (service_locations() as $cityName => $areas):
          ?>
            <optgroup label="<?= e($cityName) ?>">
              <?php foreach ($areas as $area):
                $sel = ($currentCity === $area || $currentCity === $area . ', ' . $cityName);
                if ($sel) $matched = true;
              ?>
                <option value="<?= e($area) ?>" <?= $sel ? 'selected' : '' ?>><?= e($area) ?></option>
              <?php endforeach; ?>
            </optgroup>
          <?php endforeach; ?>
          <?php if ($currentCity !== '' && !$matched): ?>
            <option value="<?= e($currentCity) ?>" selected><?= e($currentCity) ?> (current)</option>
          <?php endif; ?>
        </select>
      </div>
      <div class="field">
        <label for="pfState">State</label>
        <input id="pfState" type="text" name="state" value="<?= e($p['state'] ?? 'Haryana') ?>">
      </div>
    </div>
    <div class="field pf-field-narrow">
      <label for="pfPin">Pincode</label>
      <input id="pfPin" type="text" name="pincode" inputmode="numeric" value="<?= e($p['pincode'] ?? '') ?>" placeholder="122001">
    </div>
  </section>

  <section class="pf-card">
    <header class="pf-card-head">
      <span class="pf-step">05</span>
      <div>
        <h2>Amenities</h2>
        <p>Select what this property offers.</p>
      </div>
    </header>
    <div class="pf-amenities">
      <?php foreach (amenity_list() as $a): ?>
        <label class="pf-amenity">
          <input type="checkbox" name="amenities[]" value="<?= e($a) ?>" <?= in_array($a, $selectedAmenities, true) ? 'checked' : '' ?>>
          <span><?= e($a) ?></span>
        </label>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="pf-card">
    <header class="pf-card-head">
      <span class="pf-step">06</span>
      <div>
        <h2>Photos & publish</h2>
        <p>Bright, wide shots convert better. <?= $id ? 'New uploads are added to existing images.' : 'You can add more later.' ?></p>
      </div>
    </header>

    <label class="pf-upload" for="pfImages">
      <input id="pfImages" type="file" name="images[]" accept="image/*" multiple>
      <span class="pf-upload-ico" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16V5"/><path d="M8 8l4-4 4 4"/><path d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2"/></svg>
      </span>
      <strong>Upload photos</strong>
      <small id="pfFileHint">JPG or PNG · multiple files OK</small>
    </label>

    <label class="pf-urgent">
      <input type="checkbox" name="urgent" value="1" <?= !empty($p['urgent']) ? 'checked' : '' ?>>
      <span>
        <strong>Mark as urgent</strong>
        <small>Highlight this listing in urgent deals</small>
      </span>
    </label>
  </section>

  <div class="pf-actions">
    <a class="sa-btn sa-btn-ghost" href="<?= APP_URL ?>/dashboard/properties.php">Cancel</a>
    <button class="sa-btn sa-btn-primary" type="submit">
      <?= $id ? 'Save & send for approval' : 'Submit for approval' ?>
    </button>
  </div>
</form>

<script>
(() => {
  const input = document.getElementById('pfImages');
  const hint = document.getElementById('pfFileHint');
  input?.addEventListener('change', () => {
    const n = input.files?.length || 0;
    hint.textContent = n ? `${n} file${n > 1 ? 's' : ''} selected` : 'JPG or PNG · multiple files OK';
  });
})();
</script>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
