<?php
/** @var array $property */
$img = property_image($property);
$types = property_types();
?>
<article class="prop-card reveal">
  <a href="<?= APP_URL ?>/property.php?slug=<?= e($property['slug']) ?>" class="prop-media">
    <img src="<?= e($img) ?>" alt="<?= e($property['title']) ?>" loading="lazy" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800&q=80'">
    <div class="prop-badges">
      <span class="badge <?= $property['listing_type'] === 'rent' ? 'rent' : 'sale' ?>">
        <?= $property['listing_type'] === 'rent' ? 'For Rent' : 'For Sale' ?>
      </span>
      <?php if (!empty($property['featured'])): ?><span class="badge feat">Featured</span><?php endif; ?>
      <?php if (!empty($property['urgent'])): ?><span class="badge urgent">Urgent</span><?php endif; ?>
    </div>
  </a>
  <div class="prop-body">
    <div class="prop-price"><?= e(format_price((float)$property['price'], $property['price_period'])) ?></div>
    <a class="prop-title" href="<?= APP_URL ?>/property.php?slug=<?= e($property['slug']) ?>"><?= e($property['title']) ?></a>
    <div class="prop-loc">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10z"/><circle cx="12" cy="11" r="2"/></svg>
      <?= e($property['address']) ?>, <?= e($property['city']) ?>
    </div>
    <div class="prop-meta">
      <?php if ((int)$property['bedrooms'] > 0): ?><span><?= (int)$property['bedrooms'] ?> Bed</span><?php endif; ?>
      <?php if ((int)$property['bathrooms'] > 0): ?><span><?= (int)$property['bathrooms'] ?> Bath</span><?php endif; ?>
      <?php if ((float)$property['area'] > 0): ?><span><?= e(rtrim(rtrim(number_format((float)$property['area'], 0), '0'), '.')) ?> <?= e($property['area_unit']) ?></span><?php endif; ?>
      <span><?= e($types[$property['property_type']] ?? ucfirst($property['property_type'])) ?></span>
    </div>
  </div>
</article>
