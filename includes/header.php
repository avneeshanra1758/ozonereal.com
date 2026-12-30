<?php
require_once __DIR__ . '/functions.php';
$user = current_user();
$pageTitle = $pageTitle ?? APP_FULL_NAME;
$isHome = !empty($isHome);
$bodyClass = $bodyClass ?? '';
$activeNav = $activeNav ?? '';

$phoneRaw = preg_replace('/\s+/', '', setting('site_phone', '+919540405011'));
$defaultOffers = [
  '🌿 Ozone Real Estate — ' . APP_YEARS . ' years trusted across NCR · Est. ' . APP_FOUNDED,
  '🔥 Flat 20% OFF on Growth Package — limited seats this month',
  '🏠 Free featured boost on your first listing with Ozone',
  '✅ Verified NCR properties · Zero brokerage on select rentals',
  '📦 Pro Agency — 90 days access + priority leads',
  '🤝 Advisor-led deals from shortlist to handover',
];
$tickerRaw = setting('promo_ticker', '');
$offers = array_values(array_filter(array_map('trim', $tickerRaw !== '' ? explode('|', $tickerRaw) : $defaultOffers)));
if (!$offers) $offers = $defaultOffers;
// Duplicate for seamless marquee
$tickerItems = array_merge($offers, $offers);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#0b1612">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="description" content="Ozone Real Estate — <?= APP_YEARS ?> years helping families buy, sell, and rent premium properties across NCR. Trusted advisors since <?= APP_FOUNDED ?>.">
  <title><?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>O</text></svg>">
  <link rel="apple-touch-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect fill='%230b1612' width='100' height='100' rx='22'/><text x='50' y='68' text-anchor='middle' font-size='54' font-family='Georgia' fill='%231dbf9a'>O</text></svg>">
</head>
<body class="app-shell has-promo <?= e($bodyClass) ?> <?= $isHome ? 'page-home' : '' ?>">

<div class="promo-bar" id="promoBar" role="region" aria-label="Offers and announcements">
  <div class="promo-bar-inner">
    <div class="promo-meta">
      <a href="tel:<?= e($phoneRaw) ?>" class="promo-chip">📞 <?= e(setting('site_phone', '+91 95404 05011')) ?></a>
      <a href="https://wa.me/<?= e(ltrim($phoneRaw, '+')) ?>" class="promo-chip promo-chip-wa" target="_blank" rel="noopener">WhatsApp</a>
    </div>

    <div class="promo-ticker" aria-live="off">
      <div class="promo-track">
        <?php foreach ($tickerItems as $offer): ?>
          <span class="promo-item"><?= e($offer) ?></span>
          <span class="promo-dot" aria-hidden="true">◆</span>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="promo-actions">
      <a class="promo-cta" href="<?= APP_URL ?>/packages.php">View offers</a>
      <button type="button" class="promo-close" id="promoClose" aria-label="Hide offers">✕</button>
    </div>
  </div>
</div>

<header class="site-header <?= $isHome ? 'is-home' : 'solid' ?>" id="siteHeader">
  <div class="nav-wrap">
    <a href="<?= APP_URL ?>/index.php" class="logo" aria-label="Ozone Real Estate home">
      <span class="mark">Oz<span>one</span></span>
      <span class="sub">Real Estate · Est. <?= APP_FOUNDED ?></span>
    </a>
    <button class="nav-toggle" id="navToggle" aria-label="Open menu" type="button" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
    <!-- Desktop links stay in-flow via CSS; mobile sheet is outside header for correct stacking -->
    <div class="nav-desktop" id="navDesktop">
      <nav class="nav-links">
        <a href="<?= APP_URL ?>/index.php" class="<?= $activeNav === 'home' ? 'active' : '' ?>">Home</a>
        <a href="<?= APP_URL ?>/properties.php" class="<?= $activeNav === 'properties' ? 'active' : '' ?>">Properties</a>
        <a href="<?= APP_URL ?>/properties.php?listing_type=sale">Buy</a>
        <a href="<?= APP_URL ?>/properties.php?listing_type=rent">Rent</a>
        <a href="<?= APP_URL ?>/agents.php" class="<?= $activeNav === 'agents' ? 'active' : '' ?>">Agents</a>
        <a href="<?= APP_URL ?>/packages.php" class="<?= $activeNav === 'packages' ? 'active' : '' ?>">Packages</a>
        <a href="<?= APP_URL ?>/blog.php" class="<?= $activeNav === 'blog' ? 'active' : '' ?>">Blog</a>
        <a href="<?= APP_URL ?>/about.php" class="<?= $activeNav === 'about' ? 'active' : '' ?>">About</a>
        <a href="<?= APP_URL ?>/contact.php" class="<?= $activeNav === 'contact' ? 'active' : '' ?>">Contact</a>
      </nav>
      <div class="nav-cta">
        <?php if ($user): ?>
          <?php if ($user['role'] === 'admin'): ?>
            <a class="btn btn-outline btn-sm" href="<?= APP_URL ?>/admin/">Admin Console</a>
          <?php else: ?>
            <a class="btn btn-outline btn-sm" href="<?= APP_URL ?>/dashboard/">My Dashboard</a>
          <?php endif; ?>
          <a class="btn btn-dark btn-sm" href="<?= APP_URL ?>/logout.php">Logout</a>
        <?php else: ?>
          <a class="btn btn-outline btn-sm" href="<?= APP_URL ?>/login.php">Login</a>
          <a class="btn btn-primary btn-sm" href="<?= APP_URL ?>/register.php">List Property</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</header>

<div class="nav-backdrop" id="navBackdrop" hidden></div>
<div class="nav-sheet" id="navSheet" aria-hidden="true">
  <div class="nav-sheet-head">
    <div class="nav-sheet-brand">
      <span class="nav-sheet-mark">Oz<span>one</span></span>
      <small>Est. <?= APP_FOUNDED ?> · Trusted across NCR</small>
    </div>
    <button type="button" class="nav-sheet-close" id="navClose" aria-label="Close menu">
      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
    </button>
  </div>
  <nav class="nav-links" id="navLinks">
    <a href="<?= APP_URL ?>/index.php" class="<?= $activeNav === 'home' ? 'active' : '' ?>">Home</a>
    <a href="<?= APP_URL ?>/properties.php" class="<?= $activeNav === 'properties' ? 'active' : '' ?>">Properties</a>
    <a href="<?= APP_URL ?>/properties.php?listing_type=sale">Buy</a>
    <a href="<?= APP_URL ?>/properties.php?listing_type=rent">Rent</a>
    <a href="<?= APP_URL ?>/agents.php" class="<?= $activeNav === 'agents' ? 'active' : '' ?>">Agents</a>
    <a href="<?= APP_URL ?>/packages.php" class="<?= $activeNav === 'packages' ? 'active' : '' ?>">Packages</a>
    <a href="<?= APP_URL ?>/blog.php" class="<?= $activeNav === 'blog' ? 'active' : '' ?>">Blog</a>
    <a href="<?= APP_URL ?>/about.php" class="<?= $activeNav === 'about' ? 'active' : '' ?>">About</a>
    <a href="<?= APP_URL ?>/contact.php" class="<?= $activeNav === 'contact' ? 'active' : '' ?>">Contact</a>
  </nav>
  <div class="nav-cta" id="navCta">
    <?php if ($user): ?>
      <?php if ($user['role'] === 'admin'): ?>
        <a class="btn btn-outline btn-sm" href="<?= APP_URL ?>/admin/">Admin Console</a>
      <?php else: ?>
        <a class="btn btn-outline btn-sm" href="<?= APP_URL ?>/dashboard/">My Dashboard</a>
      <?php endif; ?>
      <a class="btn btn-dark btn-sm" href="<?= APP_URL ?>/logout.php">Logout</a>
    <?php else: ?>
      <a class="btn btn-outline btn-sm" href="<?= APP_URL ?>/login.php">Login</a>
      <a class="btn btn-primary btn-sm" href="<?= APP_URL ?>/register.php">List Property</a>
    <?php endif; ?>
  </div>
</div>
