<?php
require_once __DIR__ . '/../../lib/functions.php';
send_security_headers();
$cfg = site_config();
ensure_session();
$admin_title = $admin_title ?? 'Admin';
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($admin_title) ?> — <?= e($cfg['site_name']) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset_url('css/styles.css')) ?>?v=<?= filemtime(__DIR__ . '/../../assets/css/styles.css') ?>">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header sticky">
  <div class="container header-inner">
    <a class="brand" href="<?= e(url_path('/admin/index.php')) ?>" aria-label="Admin home">
      <img class="logo-img" src="<?= e(asset_url('img/logo.png')) ?>" alt="" style="height:48px;max-width:180px;">
      <div class="brand-name">
        <strong>Admin</strong>
        <span><?= e($cfg['site_name']) ?></span>
      </div>
    </a>

    <nav class="nav" aria-label="Admin navigation" style="display:flex">
      <a href="<?= e(url_path('/admin/listings.php')) ?>">Listings</a>
      <a href="<?= e(url_path('/admin/inquiries.php')) ?>">Inquiries</a>
      <a href="<?= e(url_path('/admin/testimonials.php')) ?>">Testimonials</a>
      <a href="<?= e(url_path('/admin/team.php')) ?>">Team</a>
      <a href="<?= e(url_path('/inventory.php')) ?>">View site</a>
    </nav>

    <div class="header-cta">
      <?php if (is_admin()): ?>
        <a class="btn btn-ghost" href="<?= e(url_path('/admin/logout.php') . '?csrf_token=' . urlencode(csrf_token())) ?>">Log out</a>
      <?php else: ?>
        <a class="btn btn-primary" href="<?= e(url_path('/admin/login.php')) ?>">Log in</a>
      <?php endif; ?>
      <button class="mobile-toggle" data-mobile-toggle aria-expanded="false" aria-controls="mobileDrawer">Menu</button>
    </div>
  </div>

  <div id="mobileDrawer" class="container mobile-drawer" data-mobile-drawer>
    <a href="<?= e(url_path('/admin/listings.php')) ?>">Listings</a>
    <a href="<?= e(url_path('/admin/inquiries.php')) ?>">Inquiries</a>
    <a href="<?= e(url_path('/admin/testimonials.php')) ?>">Testimonials</a>
    <a href="<?= e(url_path('/admin/team.php')) ?>">Team</a>
    <a href="<?= e(url_path('/inventory.php')) ?>">View site</a>
    <?php if (is_admin()): ?><a href="<?= e(url_path('/admin/logout.php') . '?csrf_token=' . urlencode(csrf_token())) ?>">Log out</a><?php endif; ?>
  </div>
</header>

<main id="main" class="section" tabindex="-1">
