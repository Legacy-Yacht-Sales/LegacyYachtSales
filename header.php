<?php
require_once __DIR__ . '/../lib/functions.php';
$cfg = site_config();
$path = current_url_path();
$title = $page_title ?? ($cfg['site_name'] . ' — ' . $cfg['tagline']);
$meta_desc = $page_desc ?? 'Premium marine brokerage: curated listings, verified details, and white-glove support from inquiry to closing.';
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <base href="<?= e(rtrim(url_path('/'), '/').'/') ?>">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($meta_desc) ?>">
  <meta property="og:title" content="<?= e($title) ?>">
  <meta property="og:description" content="<?= e($meta_desc) ?>">
  <meta property="og:type" content="website">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
  <!-- Theme overrides (ocean palette + header/logo sizing) -->
  <link rel="stylesheet" href="assets/css/ocean-theme.css">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>

<header class="header" role="banner">
  <div class="container header-inner">
    <a class="brand" href="<?= e(url_path('/')) ?>" aria-label="<?= e($cfg['site_name']) ?> Home">
      <?php
        // Logo path should be a URL path (not a Windows filesystem path).
        // If config provides a relative path, convert it using url_path() so base_path works.
        $logo_cfg = $cfg['logo_path'] ?? 'assets/img/logo.png';
        if (preg_match('~^https?://~i', $logo_cfg) || str_starts_with($logo_cfg, 'data:')) {
          $logo_src = $logo_cfg;
        } else {
          $logo_src = url_path('/' . ltrim($logo_cfg, '/'));
        }
      ?>
      <img class="logo-img" src="<?= e($logo_src) ?>" alt="<?= e($cfg['site_name']) ?> logo" loading="eager" decoding="async">
      <div class="brand-name">
        <strong><?= e($cfg['site_name']) ?></strong>
        <span><?= e($cfg['tagline']) ?></span>
      </div>
    </a>

    <nav class="nav" aria-label="Primary">
      <a href="<?= e(url_path('/inventory.php')) ?>"<?= nav_active('/inventory.php') ?>>Inventory</a>
      <a href="<?= e(url_path('/services.php')) ?>"<?= nav_active('/services.php') ?>>Services</a>
      <a href="<?= e(url_path('/how-it-works.php')) ?>"<?= nav_active('/how-it-works.php') ?>>How It Works</a>
      <a href="<?= e(url_path('/reviews.php')) ?>"<?= nav_active('/reviews.php') ?>>Reviews</a>
      <a href="<?= e(url_path('/about.php')) ?>"<?= nav_active('/about.php') ?>>About</a>
      <a href="<?= e(url_path('/contact.php')) ?>"<?= nav_active('/contact.php') ?>>Contact</a>
    </nav>

    <div class="header-cta">
      <a class="btn btn-primary" href="<?= e(url_path('/sell.php')) ?>">Get a Free Valuation</a>
      <button class="mobile-toggle" data-mobile-toggle aria-expanded="false" aria-controls="mobileDrawer">Menu</button>
    </div>
  </div>

  <div id="mobileDrawer" class="container mobile-drawer" data-mobile-drawer>
    <a href="<?= e(url_path('/inventory.php')) ?>"<?= nav_active('/inventory.php') ?>>Inventory</a>
    <a href="<?= e(url_path('/services.php')) ?>"<?= nav_active('/services.php') ?>>Services</a>
    <a href="<?= e(url_path('/how-it-works.php')) ?>"<?= nav_active('/how-it-works.php') ?>>How It Works</a>
    <a href="<?= e(url_path('/reviews.php')) ?>"<?= nav_active('/reviews.php') ?>>Reviews</a>
    <a href="<?= e(url_path('/about.php')) ?>"<?= nav_active('/about.php') ?>>About</a>
    <a href="<?= e(url_path('/contact.php')) ?>"<?= nav_active('/contact.php') ?>>Contact</a>
    <a href="<?= e(url_path('/sell.php')) ?>"<?= nav_active('/sell.php') ?>>Sell Your Boat</a>
  </div>
</header>

<main id="main" tabindex="-1">
