<?php
$page_title = "Privacy Policy \u2014 Legacy Yacht Sales";
require __DIR__ . '/../partials/header.php';
?>

<section class="section">
  <div class="container">
    <h2>Privacy Policy</h2>
    <p class="lead">Replace this template with your real policy (or have a lawyer review).</p>

    <div class="panel">
      <h3>What we collect</h3>
      <p class="small">When you submit a form, we collect contact info (name/email/phone) and your message.</p>

      <h3>How we use it</h3>
      <p class="small">We use your info to respond to inquiries, provide services, and improve the site.</p>

      <h3>Sharing</h3>
      <p class="small">We do not sell personal information. We may share info with service providers you request (e.g., shipping/financing partners).</p>

      <h3>Retention</h3>
      <p class="small">We keep inquiries as long as needed for business purposes or legal compliance.</p>

      <h3>Contact</h3>
      <p class="small">Questions: <a href="mailto:<?= e($cfg['email']) ?>" style="text-decoration:underline"><?= e($cfg['email']) ?></a></p>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
