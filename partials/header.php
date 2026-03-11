<?php
require_once __DIR__ . '/../lib/functions.php';
$cfg = site_config();
$path = current_url_path();
$title = $page_title ?? ($cfg['site_name'] . ' — ' . $cfg['tagline']);
$meta_desc = $page_desc ?? 'Premium yacht brokerage: curated listings, verified details, and white-glove support from inquiry to closing.';

// Homepage uses absolute-positioned transparent header; inner pages use sticky dark header
$is_homepage = ($path === '/' || $path === '/index.php');
$header_class = $is_homepage ? 'site-header' : 'site-header sticky';
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <base href="<?= e(rtrim(url_path('/'), '/') . '/') ?>">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($meta_desc) ?>">
  <meta property="og:title" content="<?= e($title) ?>">
  <meta property="og:description" content="<?= e($meta_desc) ?>">
  <meta property="og:type" content="website">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css?v=<?= filemtime(__DIR__ . '/../assets/css/styles.css') ?>">
  <link rel="stylesheet" href="assets/css/ocean-theme.css?v=<?= filemtime(__DIR__ . '/../assets/css/ocean-theme.css') ?>">
  <link rel="stylesheet" href="assets/css/header-custom.css?v=<?= filemtime(__DIR__ . '/../assets/css/header-custom.css') ?>">
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>

  <header class="<?= $header_class ?>" role="banner">
    <div class="header-inner">

      <!-- Logo — large, upper left -->
      <a class="brand" href="<?= e(url_path('/')) ?>" aria-label="<?= e($cfg['site_name']) ?> Home">
        <img class="logo-img" src="<?= e(asset_url('img/logo.png')) ?>" alt="<?= e($cfg['site_name']) ?> logo">
        <div class="brand-name">
          <strong><?= e($cfg['site_name']) ?></strong>
          <span><?= e($cfg['tagline']) ?></span>
        </div>
      </a>

      <!-- Primary Navigation — center -->
      <nav class="nav" aria-label="Primary navigation">
        <a href="<?= e(url_path('/')) ?>"<?= ($path === '/' || $path === '/index.php') ? ' aria-current="page"' : '' ?>>Home</a>
        <a href="<?= e(url_path('/inventory.php')) ?>"<?= nav_active('/inventory.php') ?>>Yacht Sales</a>
        <a href="<?= e(url_path('/sold.php')) ?>"<?= nav_active('/sold.php') ?>>Sold</a>
        <a href="<?= e(url_path('/services.php')) ?>"<?= nav_active('/services.php') ?>>Service</a>
        <a href="<?= e(url_path('/about.php')) ?>"<?= nav_active('/about.php') ?>>Meet the Team</a>
        <a href="<?= e(url_path('/contact.php')) ?>"<?= nav_active('/contact.php') ?>>Contact</a>
      </nav>

      <!-- Phone + Mobile Toggle — upper right -->
      <div class="header-phone">
        <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $cfg['phone'])) ?>" aria-label="Call <?= e($cfg['phone']) ?>">
          <?= e($cfg['phone']) ?>
        </a>
        <button class="mobile-toggle" data-mobile-toggle aria-expanded="false" aria-controls="mobileDrawer" aria-label="Open navigation menu">
          &#9776; Menu
        </button>
      </div>

    </div>

    <!-- Mobile Drawer -->
    <div id="mobileDrawer" class="mobile-drawer" data-mobile-drawer role="navigation" aria-label="Mobile navigation">
      <a href="<?= e(url_path('/')) ?>">Home</a>
      <a href="<?= e(url_path('/inventory.php')) ?>">Yacht Sales</a>
      <a href="<?= e(url_path('/sold.php')) ?>">Sold</a>
      <a href="<?= e(url_path('/services.php')) ?>">Service</a>
      <a href="<?= e(url_path('/about.php')) ?>">Meet the Team</a>
      <a href="<?= e(url_path('/contact.php')) ?>">Contact</a>
      <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $cfg['phone'])) ?>" style="color:var(--gold);"><?= e($cfg['phone']) ?></a>
    </div>
  </header>

  <main id="main" tabindex="-1">
