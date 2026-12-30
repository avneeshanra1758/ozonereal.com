<?php
require_once __DIR__ . '/includes/functions.php';

$slug = trim($_GET['slug'] ?? '');
if ($slug === '') redirect('properties.php');

$stmt = db()->prepare('SELECT p.*, u.name AS agent_name, u.email AS agent_email, u.phone AS agent_phone, u.company AS agent_company, u.bio AS agent_bio
  FROM properties p JOIN users u ON u.id = p.user_id WHERE p.slug = ? AND p.status = "approved"');
$stmt->execute([$slug]);
$property = $stmt->fetch();
if (!$property) {
    flash('error', 'Property not found.');
    redirect('properties.php');
}

db()->prepare('UPDATE properties SET views = views + 1 WHERE id = ?')->execute([$property['id']]);

$imgs = db()->prepare('SELECT * FROM property_images WHERE property_id = ? ORDER BY is_primary DESC, sort_order ASC');
$imgs->execute([$property['id']]);
$images = $imgs->fetchAll();
if (!$images) {
    $images = [['image_path' => property_image($property), 'is_primary' => 1]];
}

function img_url(string $path): string {
    return str_starts_with($path, 'http') ? $path : UPLOAD_URL . $path;
}

$primary = img_url($images[0]['image_path']);
$amenities = array_filter(array_map('trim', explode(',', $property['amenities'] ?? '')));
$types = property_types();

// Inquiry
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'inquire') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $message) {
        $ins = db()->prepare('INSERT INTO inquiries (property_id, user_id, name, email, phone, message) VALUES (?,?,?,?,?,?)');
        $ins->execute([$property['id'], $_SESSION['user_id'] ?? null, $name, $email, $phone, $message]);
        flash('success', 'Inquiry sent! The agent will contact you soon.');
        redirect('property.php?slug=' . urlencode($slug));
    }
    flash('error', 'Please fill name, valid email, and message.');
}

$pageTitle = $property['title'] . ' — Ozone';
$activeNav = 'properties';
require_once __DIR__ . '/includes/header.php';
$user = current_user();
?>

<section class="page-hero" style="padding-bottom:1.5rem">
  <div class="container">
    <p class="eyebrow"><?= $property['listing_type'] === 'rent' ? 'For Rent' : 'For Sale' ?> · <?= e($types[$property['property_type']] ?? '') ?></p>
    <h1><?= e($property['title']) ?></h1>
    <p class="lead"><?= e($property['address']) ?>, <?= e($property['city']) ?>, <?= e($property['state']) ?></p>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($msg = flash('error')): ?><div class="alert alert-error"><?= e($msg) ?></div><?php endif; ?>

    <div class="detail-layout">
      <div>
        <div data-gallery>
          <div class="gallery-main">
            <img src="<?= e($primary) ?>" alt="<?= e($property['title']) ?>" data-gallery-main>
          </div>
          <?php if (count($images) > 1): ?>
          <div class="gallery-thumbs">
            <?php foreach ($images as $i => $img): ?>
              <button type="button" data-gallery-thumb data-src="<?= e(img_url($img['image_path'])) ?>" class="<?= $i===0?'active':'' ?>">
                <img src="<?= e(img_url($img['image_path'])) ?>" alt="">
              </button>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>

        <div class="panel" style="margin-top:1.5rem">
          <h2>Overview</h2>
          <div class="prop-meta" style="border:0;padding:0;margin-bottom:1.25rem;gap:1.25rem">
            <?php if ((int)$property['bedrooms']): ?><span><?= (int)$property['bedrooms'] ?> Bedrooms</span><?php endif; ?>
            <?php if ((int)$property['bathrooms']): ?><span><?= (int)$property['bathrooms'] ?> Bathrooms</span><?php endif; ?>
            <?php if ((float)$property['area']): ?><span><?= number_format((float)$property['area'], 0) ?> <?= e($property['area_unit']) ?></span><?php endif; ?>
            <?php if ($property['furnishing']): ?><span><?= e(ucfirst($property['furnishing'])) ?> furnished</span><?php endif; ?>
            <?php if ((int)$property['parking']): ?><span><?= (int)$property['parking'] ?> Parking</span><?php endif; ?>
          </div>
          <p style="color:var(--muted);white-space:pre-line"><?= e($property['description']) ?></p>
          <?php if ($amenities): ?>
            <h2 style="margin-top:1.75rem">Amenities</h2>
            <div class="amenity-chips">
              <?php foreach ($amenities as $a): ?><span class="chip"><?= e($a) ?></span><?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <aside class="detail-panel">
        <div class="price"><?= e(format_price((float)$property['price'], $property['price_period'])) ?></div>
        <p style="color:var(--muted);font-size:.9rem;margin-bottom:1.25rem"><?= (int)$property['views'] ?> views · Listed by <?= e($property['agent_name']) ?></p>

        <div style="display:flex;gap:.75rem;align-items:center;margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:1px solid var(--mist)">
          <div class="agent-avatar" style="width:52px;height:52px;font-size:1.2rem;margin:0"><?= e(mb_substr($property['agent_name'], 0, 1)) ?></div>
          <div>
            <strong><?= e($property['agent_name']) ?></strong>
            <div style="font-size:.85rem;color:var(--muted)"><?= e($property['agent_company'] ?: 'Ozone Agent') ?></div>
          </div>
        </div>

        <h3 style="font-size:1rem;margin-bottom:1rem">Send an inquiry</h3>
        <form method="post" class="form-stack">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="inquire">
          <div class="field">
            <label>Name</label>
            <input type="text" name="name" required value="<?= e($user['name'] ?? '') ?>">
          </div>
          <div class="field">
            <label>Email</label>
            <input type="email" name="email" required value="<?= e($user['email'] ?? '') ?>">
          </div>
          <div class="field">
            <label>Phone</label>
            <input type="text" name="phone" value="<?= e($user['phone'] ?? '') ?>">
          </div>
          <div class="field">
            <label>Message</label>
            <textarea name="message" rows="3" required placeholder="I'm interested in this property..."></textarea>
          </div>
          <button class="btn btn-primary btn-block" type="submit">Send Inquiry</button>
        </form>
        <?php if ($property['agent_phone']): ?>
          <a class="btn btn-outline btn-block" style="margin-top:.75rem" href="tel:<?= e($property['agent_phone']) ?>">Call Agent</a>
        <?php endif; ?>
      </aside>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
