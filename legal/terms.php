<?php
$page_title = "Terms of Service \u2014 Legacy Yacht Sales";
require __DIR__ . '/../partials/header.php';
?>

<section class="section">
  <div class="container">
    <h2>Terms of Service</h2>
    <p class="lead">Template terms. Replace with real terms for your business.</p>

    <div class="panel">
      <h3>Use of site</h3>
      <p class="small">Content is provided for informational purposes. Do not misuse the site or attempt unauthorized access.</p>

      <h3>Listings</h3>
      <p class="small">Listings are subject to availability and may change without notice.</p>

      <h3>Limitation of liability</h3>
      <p class="small">To the fullest extent permitted by law, we are not liable for indirect damages arising from site use.</p>

      <h3>Contact</h3>
      <p class="small">Questions: <a href="mailto:<?= e($cfg['email']) ?>" style="text-decoration:underline"><?= e($cfg['email']) ?></a></p>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
