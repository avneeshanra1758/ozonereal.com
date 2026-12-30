<?php
require_once __DIR__ . '/../../includes/functions.php';
require_role(['admin']);
$user = current_user();
$adminPage = $adminPage ?? 'overview';

$pendingProps = (int) db()->query("SELECT COUNT(*) FROM properties WHERE status='pending'")->fetchColumn();
$newInquiries = (int) db()->query("SELECT COUNT(*) FROM inquiries WHERE status='new'")->fetchColumn();
$newMessages = (int) db()->query("SELECT COUNT(*) FROM contact_messages WHERE status='new'")->fetchColumn();
$pendingSubs = (int) db()->query("SELECT COUNT(*) FROM subscriptions WHERE payment_status='pending'")->fetchColumn();

function sa_nav(string $key, string $current): string {
    return $key === $current ? 'active' : '';
}
function sa_ico(string $path): string {
    return '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . $path . '</svg>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Admin') ?> · Ozone SaaS</title>
  <link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/admin.css">
</head>
<body class="sa-body">
<div class="sa-app">
  <div class="sa-backdrop" id="saBackdrop" hidden></div>
  <aside class="sa-sidebar" id="saSidebar">
    <div class="sa-brand">
      <div class="sa-brand-mark">O</div>
      <div>
        <strong>Ozone</strong>
        <span>SaaS Console</span>
      </div>
    </div>
    <nav class="sa-nav">
      <div class="sa-nav-label">Overview</div>
      <a class="<?= sa_nav('overview', $adminPage) ?>" href="<?= APP_URL ?>/admin/">
        <?= sa_ico('<path d="M3 12l9-9 9 9"/><path d="M5 10v10h14V10"/>') ?> Dashboard
      </a>
      <a class="<?= sa_nav('earnings', $adminPage) ?>" href="<?= APP_URL ?>/admin/earnings.php">
        <?= sa_ico('<path d="M12 1v22"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>') ?> Earnings
      </a>

      <div class="sa-nav-label">Marketplace</div>
      <a class="<?= sa_nav('properties', $adminPage) ?>" href="<?= APP_URL ?>/admin/properties.php">
        <?= sa_ico('<path d="M3 21h18"/><path d="M5 21V8l7-4 7 4v13"/><path d="M9 21v-6h6v6"/>') ?> Properties
        <?php if ($pendingProps): ?><span class="pill"><?= $pendingProps ?></span><?php endif; ?>
      </a>
      <a class="<?= sa_nav('users', $adminPage) ?>" href="<?= APP_URL ?>/admin/users.php">
        <?= sa_ico('<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/>') ?> Customers
      </a>
      <a class="<?= sa_nav('inquiries', $adminPage) ?>" href="<?= APP_URL ?>/admin/inquiries.php">
        <?= sa_ico('<path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>') ?> Inquiries
        <?php if ($newInquiries): ?><span class="pill"><?= $newInquiries ?></span><?php endif; ?>
      </a>

      <div class="sa-nav-label">Monetization</div>
      <a class="<?= sa_nav('packages', $adminPage) ?>" href="<?= APP_URL ?>/admin/packages.php">
        <?= sa_ico('<path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/>') ?> Packages
      </a>
      <a class="<?= sa_nav('subscriptions', $adminPage) ?>" href="<?= APP_URL ?>/admin/subscriptions.php">
        <?= sa_ico('<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/>') ?> Subscriptions
        <?php if ($pendingSubs): ?><span class="pill"><?= $pendingSubs ?></span><?php endif; ?>
      </a>

      <div class="sa-nav-label">Content</div>
      <a class="<?= sa_nav('blogs', $adminPage) ?>" href="<?= APP_URL ?>/admin/blogs.php">
        <?= sa_ico('<path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>') ?> Blog
      </a>
      <a class="<?= sa_nav('pages', $adminPage) ?>" href="<?= APP_URL ?>/admin/pages.php">
        <?= sa_ico('<path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/><path d="M10 9H8"/>') ?> Pages
      </a>
      <a class="<?= sa_nav('media', $adminPage) ?>" href="<?= APP_URL ?>/admin/media.php">
        <?= sa_ico('<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/>') ?> Media
      </a>
      <a class="<?= sa_nav('slides', $adminPage) ?>" href="<?= APP_URL ?>/admin/slides.php">
        <?= sa_ico('<rect x="2" y="6" width="20" height="12" rx="2"/><path d="M12 12h.01"/>') ?> Hero Slides
      </a>
      <a class="<?= sa_nav('testimonials', $adminPage) ?>" href="<?= APP_URL ?>/admin/testimonials.php">
        <?= sa_ico('<path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>') ?> Testimonials
      </a>

      <div class="sa-nav-label">System</div>
      <a class="<?= sa_nav('messages', $adminPage) ?>" href="<?= APP_URL ?>/admin/messages.php">
        <?= sa_ico('<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><path d="M22 6l-10 7L2 6"/>') ?> Messages
        <?php if ($newMessages): ?><span class="pill"><?= $newMessages ?></span><?php endif; ?>
      </a>
      <a class="<?= sa_nav('settings', $adminPage) ?>" href="<?= APP_URL ?>/admin/settings.php">
        <?= sa_ico('<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 00.3 1.8l.1.1a2 2 0 11-2.8 2.8l-.1-.1a1.7 1.7 0 00-1.8-.3 1.7 1.7 0 00-1 1.5V21a2 2 0 11-4 0v-.1a1.7 1.7 0 00-1.1-1.5 1.7 1.7 0 00-1.8.3l-.1.1a2 2 0 11-2.8-2.8l.1-.1a1.7 1.7 0 00.3-1.8 1.7 1.7 0 00-1.5-1H3a2 2 0 110-4h.1a1.7 1.7 0 001.5-1.1 1.7 1.7 0 00-.3-1.8l-.1-.1a2 2 0 112.8-2.8l.1.1a1.7 1.7 0 001.8.3H9a1.7 1.7 0 001-1.5V3a2 2 0 114 0v.1a1.7 1.7 0 001 1.5 1.7 1.7 0 001.8-.3l.1-.1a2 2 0 112.8 2.8l-.1.1a1.7 1.7 0 00-.3 1.8V9c.3.7.9 1.2 1.6 1.3H21a2 2 0 110 4h-.1a1.7 1.7 0 00-1.5 1.1z"/>') ?> Settings
      </a>
    </nav>
    <div class="sa-side-foot">
      <a href="<?= APP_URL ?>/index.php" target="_blank">↗ View website</a>
      <a href="<?= APP_URL ?>/logout.php">Logout</a>
    </div>
  </aside>

  <div class="sa-main">
    <header class="sa-topbar">
      <div style="display:flex;align-items:center;gap:.75rem">
        <button class="sa-menu-btn" type="button" id="saMenuBtn" aria-label="Menu">☰</button>
        <div>
          <div class="crumb">Ozone Control</div>
          <h1><?= e($pageTitle ?? 'Dashboard') ?></h1>
        </div>
      </div>
      <div class="sa-top-actions">
        <form class="sa-search" action="<?= APP_URL ?>/admin/properties.php" method="get">
          <span style="color:#94a3b8">⌕</span>
          <input type="search" name="q" placeholder="Search properties…">
        </form>
        <a class="sa-btn sa-btn-primary sa-btn-sm" href="<?= APP_URL ?>/admin/subscriptions.php?action=add">+ Sale</a>
        <div class="sa-user-chip">
          <div class="sa-avatar"><?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?></div>
          <div>
            <strong style="font-size:.8rem"><?= e($user['name']) ?></strong>
            <small>Administrator</small>
          </div>
        </div>
      </div>
    </header>
    <div class="sa-content">
      <?php if ($msg = flash('success')): ?><div class="sa-alert ok"><?= e($msg) ?></div><?php endif; ?>
      <?php if ($msg = flash('error')): ?><div class="sa-alert err"><?= e($msg) ?></div><?php endif; ?>
