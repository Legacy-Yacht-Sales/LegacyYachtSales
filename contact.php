<?php
$page_title = "Contact \u2014 Legacy Yacht Sales";
require __DIR__ . '/partials/header.php';
?>

<?php
$listingId = trim((string)($_GET['listing_id'] ?? ''));
$listingTitle = trim((string)($_GET['listing_title'] ?? ''));
$prefillMessage = ($listingId !== '' || $listingTitle !== '')
  ? ("I'm interested in " . ($listingTitle !== '' ? $listingTitle : 'this boat') . ($listingId !== '' ? " (" . $listingId . ")" : '') . ". Please share next steps.")
  : '';

$submitted=false; $err='';
if (post_json_ok()) {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $msg = trim($_POST['message'] ?? '');
  if ($msg === '' && $prefillMessage !== '') {
    $msg = $prefillMessage;
  }
  $consent = !empty($_POST['consent']);

  if ($name==='' || $email==='' || $msg==='' || !$consent) $err='Please complete required fields and consent.';
  else {
    $inquiries = load_json(inquiries_path(), []);
    $inquiries[] = [
      'id' => 'GEN-' . time(),
      'created_at' => date('c'),
      'type' => 'general',
      'name' => $name,
      'email' => $email,
      'phone' => $phone,
      'message' => $msg,
      'status' => 'new',
    ];
    save_json(inquiries_path(), $inquiries);
    $submitted=true;
  }
}
?>
<section class="section" style="background:var(--navy-900);min-height:calc(100vh - 80px);">
  <div class="container">
    <h2 style="color:var(--white);">Contact</h2>
    <p class="lead" style="color:rgba(255,255,255,.65);">Fast, quiet communication. We respond within <?= (int)$cfg['inquiry_response_hours'] ?> business hours.</p>

    <div class="split">
      <div class="panel" style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.10);">
        <h3 style="color:var(--white);">Call / Email</h3>
        <div class="small" style="color:rgba(255,255,255,.75);"><strong style="color:rgba(255,255,255,.50);">Phone:</strong> <a href="tel:<?= e(preg_replace('/[^0-9+]/','',$cfg['phone'])) ?>" style="color:var(--gold);"><?= e($cfg['phone']) ?></a></div>
        <div class="small" style="color:rgba(255,255,255,.75);"><strong style="color:rgba(255,255,255,.50);">Email:</strong> <a href="mailto:<?= e($cfg['email']) ?>" style="color:var(--gold);"><?= e($cfg['email']) ?></a></div>
        <div class="small" style="color:rgba(255,255,255,.75);"><strong style="color:rgba(255,255,255,.50);">Hours:</strong> <?= e($cfg['hours']) ?></div>
        <?php if (!empty($cfg['address'])): ?>
          <div class="small" style="color:rgba(255,255,255,.75);"><strong style="color:rgba(255,255,255,.50);">Location:</strong> <?= e($cfg['address']) ?></div>
        <?php endif; ?>

        <div class="notice" style="margin-top:20px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.75);">
          <strong style="color:var(--white);">What happens next:</strong> We confirm the request, share next steps, and schedule a viewing or call if needed.
        </div>
      </div>

      <div class="panel" style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.10);">
        <h3 style="color:var(--white);">Message us</h3>
        <?php if ($submitted): ?>
          <div class="notice ok">
            <strong>Message received.</strong> We'll reach out shortly.
          </div>
        <?php else: ?>
          <?php if ($err): ?><div class="notice warn"><?= e($err) ?></div><?php endif; ?>
          <form class="form" method="post" style="margin-top:12px">
            <div class="field">
              <label for="name" style="color:rgba(255,255,255,.70);">Name *</label>
              <input id="name" class="input" name="name" required>
            </div>
            <div class="field">
              <label for="email" style="color:rgba(255,255,255,.70);">Email *</label>
              <input id="email" class="input" type="email" name="email" required>
            </div>
            <div class="field">
              <label for="phone" style="color:rgba(255,255,255,.70);">Phone (optional)</label>
              <input id="phone" class="input" name="phone">
            </div>
            <div class="field">
              <label for="message" style="color:rgba(255,255,255,.70);">Message *</label>
              <textarea id="message" class="input" name="message" rows="6" required placeholder="How can we help?" style="resize:vertical;"><?= e($_POST['message'] ?? $prefillMessage) ?></textarea>
            </div>
            <div class="field">
              <label style="color:rgba(255,255,255,.70);">
                <input type="checkbox" name="consent" value="1" required>
                I agree to be contacted about this message.
              </label>
            </div>
            <button class="btn btn-gold" type="submit">Send</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
