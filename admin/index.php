<?php
require_once __DIR__ . '/../lib/functions.php';
require_admin();
$admin_title = 'Dashboard';
require __DIR__ . '/partials/header.php';

$listings = get_listings();
$available = count(array_filter($listings, fn($l)=>($l['status']??'')==='available'));
$pending = count(array_filter($listings, fn($l)=>($l['status']??'')==='pending'));
$sold = count(array_filter($listings, fn($l)=>($l['status']??'')==='sold'));

$inquiries = load_json(inquiries_path(), []);
$newInq = count(array_filter($inquiries, fn($i)=>($i['status']??'')==='new'));
?>
<div class="container">
  <h2 style="margin-top:0;">Dashboard</h2>
  <p class="lead">Quick overview. This demo stores data in JSON files under <code>/data</code>.</p>

  <div class="feature-row" style="grid-template-columns: repeat(4, 1fr);">
    <div class="feature"><h3><?= (int)$available ?></h3><p>Available listings</p></div>
    <div class="feature"><h3><?= (int)$pending ?></h3><p>Pending</p></div>
    <div class="feature"><h3><?= (int)$sold ?></h3><p>Sold</p></div>
    <div class="feature"><h3><?= (int)$newInq ?></h3><p>New inquiries</p></div>
  </div>

  <div style="margin-top:18px; display:flex; gap:10px; flex-wrap:wrap;">
    <a class="btn btn-primary" href="<?= e(url_path('/admin/listings.php')) ?>">Manage listings</a>
    <a class="btn btn-secondary" href="<?= e(url_path('/admin/inquiries.php')) ?>">View inquiries</a>
    <a class="btn btn-ghost" href="<?= e(url_path('/admin/testimonials.php')) ?>">Manage testimonials</a>
  </div>

  <div class="notice warn" style="margin-top:18px">
    <strong>Production note:</strong> For a real business, move listings/inquiries into a database (MySQL/Postgres) and add proper user roles + audit logs.
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
