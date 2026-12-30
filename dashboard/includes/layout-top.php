<?php
require_once __DIR__ . '/../../includes/functions.php';
require_role(['agent', 'customer', 'admin']);
$user = current_user();
$dashPage = $dashPage ?? 'overview';
$dashTitles = [
  'overview' => 'Overview',
  'properties' => 'My Properties',
  'add' => 'Add Property',
  'inquiries' => 'Inquiries',
  'profile' => 'Profile',
];
$mobileTitle = $pageTitle ?? ($dashTitles[$dashPage] ?? 'Dashboard');
$role = $user['role'] ?? '';
if ($role === 'agent') $roleLabel = 'Agent';
elseif ($role === 'admin') $roleLabel = 'Admin';
else $roleLabel = 'Owner';

function ud_ico(string $path): string {
  return '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . $path . '</svg>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#0b1220">
  <title><?= e($pageTitle ?? 'Dashboard') ?> — Ozone</title>
  <link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/admin.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/dashboard.css">
</head>
<body class="sa-body ud-body">
<div class="sa-app" id="dashLayout">
  <div class="sa-backdrop" id="dashBackdrop" hidden></div>
  <aside class="sa-sidebar" id="dashSide">
    <div class="sa-brand">
      <div class="sa-brand-mark">O</div>
      <div>
        <strong>Ozone</strong>
        <span>Seller Console</span>
      </div>
    </div>
    <nav class="sa-nav">
      <div class="sa-nav-label">Workspace</div>
      <a class="<?= $dashPage==='overview'?'active':'' ?>" href="<?= APP_URL ?>/dashboard/">
        <?= ud_ico('<path d="M3 12l9-9 9 9"/><path d="M5 10v10h14V10"/>') ?> Overview
      </a>
      <a class="<?= $dashPage==='properties'?'active':'' ?>" href="<?= APP_URL ?>/dashboard/properties.php">
        <?= ud_ico('<path d="M3 21h18"/><path d="M5 21V8l7-4 7 4v13"/><path d="M9 21v-6h6v6"/>') ?> My Properties
      </a>
      <a class="<?= $dashPage==='add'?'active':'' ?>" href="<?= APP_URL ?>/dashboard/property-form.php">
        <?= ud_ico('<path d="M12 5v14"/><path d="M5 12h14"/>') ?> Add Property
      </a>
      <a class="<?= $dashPage==='inquiries'?'active':'' ?>" href="<?= APP_URL ?>/dashboard/inquiries.php">
        <?= ud_ico('<path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>') ?> Inquiries
      </a>

      <div class="sa-nav-label">Account</div>
      <a href="<?= APP_URL ?>/packages.php">
        <?= ud_ico('<path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/><path d="M12 12l8-4.5M12 12v9M12 12L4 7.5"/>') ?> Packages
      </a>
      <a class="<?= $dashPage==='profile'?'active':'' ?>" href="<?= APP_URL ?>/dashboard/profile.php">
        <?= ud_ico('<circle cx="12" cy="8" r="3.4"/><path d="M5.5 19.2a6.5 6.5 0 0113 0"/>') ?> Profile
      </a>
    </nav>
    <div class="sa-side-foot">
      <div style="padding:.35rem .75rem .65rem;display:flex;align-items:center;gap:.5rem">
        <span class="ud-role-pill"><?= e($roleLabel) ?></span>
      </div>
      <a href="<?= APP_URL ?>/index.php">↗ View website</a>
      <a href="<?= APP_URL ?>/logout.php">Logout</a>
    </div>
  </aside>

  <div class="sa-main">
    <header class="sa-topbar">
      <div style="display:flex;align-items:center;gap:.75rem">
        <button class="sa-menu-btn" type="button" id="dashMenuBtn" aria-label="Menu" aria-expanded="false">☰</button>
        <div>
          <div class="crumb">Ozone Seller</div>
          <h1><?= e($mobileTitle) ?></h1>
        </div>
      </div>
      <div class="sa-top-actions">
        <a class="sa-btn sa-btn-primary sa-btn-sm" href="<?= APP_URL ?>/dashboard/property-form.php">+ List property</a>
        <div class="sa-user-chip">
          <div class="sa-avatar"><?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?></div>
          <div>
            <strong style="font-size:.8rem"><?= e($user['name']) ?></strong>
            <small><?= e($roleLabel) ?></small>
          </div>
        </div>
      </div>
    </header>
    <div class="sa-content">
      <?php if ($msg = flash('success')): ?><div class="sa-alert ok"><?= e($msg) ?></div><?php endif; ?>
      <?php if ($msg = flash('error')): ?><div class="sa-alert err"><?= e($msg) ?></div><?php endif; ?>
