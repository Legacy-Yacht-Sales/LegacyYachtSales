<?php
// boat.php — Listing detail page

require_once __DIR__ . '/lib/functions.php';

$cfg = site_config();

$id = $_GET['id'] ?? '';
$boat = $id ? find_listing($id) : null;

if (!$boat) {
  http_response_code(404); 
}

$page_title = $boat
  ? (($boat['title'] ?? 'Boat') . ' — ' . ($cfg['site_name'] ?? 'Marine Brokerage'))
  : ('Listing not found — ' . ($cfg['site_name'] ?? 'Marine Brokerage'));

$page_desc = $boat
  ? ('View photos and verified specs for ' . ($boat['title'] ?? 'this boat') . '. Request info or schedule a viewing.')
  : 'Listing not found.';

// Load gallery script for this page
$page_scripts = [asset_url('js/gallery.js')];

require __DIR__ . '/partials/header.php';
?>

<section class="section">
  <div class="container">
    <?php if (!$boat): ?>
      <div class="notice warn">
        <strong>Listing not found.</strong> Try returning to
        <a href="<?= e(url_path('/inventory.php')) ?>" style="text-decoration:underline">inventory</a>.
      </div>
    <?php else: ?>

    <div style="display:flex; justify-content:space-between; gap:14px; align-items:flex-start; flex-wrap:wrap;">
      <div>
        <h2 style="margin:0 0 6px;"><?= e($boat['title']) ?></h2>
        <div class="small"><?= e($boat['location'] ?? '') ?> • ID <?= e($boat['id']) ?></div>
      </div>
      <div style="text-align:right;">
        <div style="font-size:26px; font-weight:900;"><?= e(money($boat['price'] ?? null)) ?></div>
        <div style="display:flex; gap:8px; justify-content:flex-end; margin-top:8px; flex-wrap:wrap;">
          <a class="btn btn-primary" href="<?= e(url_path('/contact.php') . '?listing_id=' . urlencode((string)$boat['id']) . '&listing_title=' . urlencode((string)$boat['title'])) ?>">Request Info</a>
          <a class="btn btn-secondary" href="#inquiry">Schedule a Viewing</a>
          <button class="btn btn-ghost" data-fav="<?= e($boat['id']) ?>" aria-pressed="false">Save</button>
        </div>
      </div>
    </div>

    <?php
      $firstImg = $boat['gallery'][0] ?? '/assets/img/placeholder-boat.svg';
      $firstImg = url_path($firstImg);
    ?>

    <div class="gallery" style="margin-top:16px">
      <div class="gallery-main" data-gallery-main data-current="<?= e($firstImg) ?>">
        <img src="<?= e($firstImg) ?>" alt="<?= e($boat['title']) ?> photo 1" loading="eager">
      </div>

      <div class="thumbs" aria-label="Photo thumbnails">
        <?php foreach (($boat['gallery'] ?? []) as $src): ?>
          <?php $u = url_path($src); ?>
          <div class="thumb" data-gallery-thumb data-src="<?= e($u) ?>" role="button" tabindex="0" aria-label="Select photo">
            <img src="<?= e($u) ?>" alt="<?= e($boat['title']) ?> thumbnail" loading="lazy">
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="split" style="margin-top:18px">
      <section class="panel" aria-label="Key specs">
        <h3>Key specs</h3>
        <?php $s = $boat['specs'] ?? []; ?>
        <div class="specs" style="margin-top:10px">
          <span><strong>Length</strong> <?= e($boat['length_ft'] ?? '—') ?> ft</span>
          <span><strong>Beam</strong> <?= e($s['beam_ft'] ?? '—') ?> ft</span>
          <span><strong>Draft</strong> <?= e($s['draft_ft'] ?? '—') ?> ft</span>
          <span><strong>Weight</strong> <?= e($s['weight_lbs'] ?? '—') ?> lbs</span>
          <span><strong>Engine</strong> <?= e($boat['engine_type'] ?? '—') ?></span>
          <span><strong>Hours</strong> <?= e($boat['engine_hours'] ?? '—') ?></span>
          <span><strong>Fuel</strong> <?= e($s['fuel_gal'] ?? '—') ?> gal</span>
          <span><strong>Water</strong> <?= e($s['water_gal'] ?? '—') ?> gal</span>
          <span><strong>Hull</strong> <?= e($s['hull'] ?? '—') ?></span>
        </div>

        <div class="notice warn" style="margin-top:14px">
          Specs may be approximate unless documented. Boats are commonly sold “as-is.” See
          <a href="<?= e(url_path('/legal/disclaimer.php')) ?>" style="text-decoration:underline">listing disclaimer</a>.
        </div>
      </section>

      <aside class="panel" aria-label="Broker contact">
        <h3>Your broker</h3>
        <div class="small"><?= e(($boat['broker_name'] ?? '') !== '' ? $boat['broker_name'] : 'Legacy Yacht Sales Team') ?> • Fast response</div>

        <div style="margin-top:10px">
          <?php $displayPhone = (string)(($boat['broker_phone'] ?? '') !== '' ? $boat['broker_phone'] : ($cfg['phone'] ?? '')); ?>
          <div class="small">
            <strong>Phone</strong>
            <a href="tel:<?= e(preg_replace('/[^0-9+]/','', $displayPhone)) ?>">
              <?= e($displayPhone) ?>
            </a>
          </div>

          <div class="small">
            <strong>Email</strong>
            <a href="mailto:<?= e((string)($cfg['email'] ?? '')) ?>">
              <?= e((string)($cfg['email'] ?? '')) ?>
            </a>
          </div>

          <div class="small"><strong>Hours</strong> <?= e((string)($cfg['hours'] ?? '')) ?></div>
        </div>

        <div style="margin-top:12px; display:flex; gap:10px; flex-wrap:wrap;">
          <a class="btn btn-primary" href="<?= e(url_path('/contact.php') . '?listing_id=' . urlencode((string)$boat['id']) . '&listing_title=' . urlencode((string)$boat['title'])) ?>">Request Info</a>
          <a class="btn btn-ghost" href="<?= e(url_path('/contact.php')) ?>">General contact</a>
        </div>

        <div class="panel" style="margin-top:14px; padding:14px;">
          <h3 style="font-size:16px;">Financing & shipping</h3>
          <p class="small" style="margin:0">Partner referrals available for financing and transport quotes. No obligation.</p>
        </div>
      </aside>
    </div>

    <section class="panel" style="margin-top:18px" aria-label="Description">
      <h3>Description</h3>
      <?php $d = $boat['description'] ?? []; ?>
      <p><strong>Overview:</strong> <?= e($d['overview'] ?? '') ?></p>
      <p><strong>Features:</strong> <?= e($d['features'] ?? '') ?></p>
      <p><strong>Mechanical:</strong> <?= e($d['mechanical'] ?? '') ?></p>
      <p><strong>Recent upgrades:</strong> <?= e($d['upgrades'] ?? '') ?></p>
    </section>

    <section class="panel" style="margin-top:18px" aria-label="Documents">
      <h3>Documents</h3>
      <div class="small">Sensitive documents may require inquiry or confirmation.</div>
      <div style="margin-top:10px; display:flex; gap:10px; flex-wrap:wrap;">
        <?php foreach (($boat['documents'] ?? []) as $doc): ?>
          <a class="btn btn-secondary" href="<?= e(url_path($doc['url'] ?? '#')) ?>" target="_blank" rel="noopener">
            <?= e($doc['label'] ?? 'Document') ?>
          </a>
        <?php endforeach; ?>
      </div>
    </section>


    <?php
      $similar = array_values(array_filter(get_listings(), fn($l) =>
        ($l['id'] ?? '') !== ($boat['id'] ?? '') &&
        ($l['type'] ?? '') === ($boat['type'] ?? '') &&
        ($l['status'] ?? '') === 'available'
      ));
      $similar = array_slice($similar, 0, 3);
    ?>

    <?php if (!empty($similar)): ?>
      <section class="section" style="padding-bottom:0">
        <div class="container" style="padding:0">
          <h2 style="margin-top:0">Similar listings</h2>
          <div class="grid cards">
            <?php foreach ($similar as $l): ?>
              <?php
                $img = $l['gallery'][0] ?? '/assets/img/placeholder-boat.svg';
                $img = url_path($img);
              ?>
              <article class="card">
                <div class="card-img">
                  <img src="<?= e($img) ?>" alt="<?= e($l['title'] ?? 'Boat') ?> photo" loading="lazy">
                </div>
                <div class="card-body">
                  <h3 class="card-title"><?= e($l['title'] ?? '') ?></h3>
                  <div class="card-sub">
                    <span class="price"><?= e(money($l['price'] ?? null)) ?></span>
                    <span><?= e($l['location'] ?? '') ?></span>
                  </div>
                  <div class="card-actions">
                    <a class="btn btn-secondary" href="<?= e(url_path('/boat.php?id=' . urlencode($l['id'] ?? ''))) ?>">View details</a>
                    <button class="btn btn-ghost icon-btn" data-fav="<?= e($l['id'] ?? '') ?>" aria-pressed="false">Save</button>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <?php
      $submitted = false;
      $err = '';

      if (post_json_ok()) {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $msg = trim($_POST['message'] ?? '');
        $consent = !empty($_POST['consent']);

        if ($name === '' || $email === '' || $msg === '' || !$consent) {
          $err = 'Please complete required fields and consent.';
        } else {
          $inquiries = load_json(inquiries_path(), []);
          $newInquiry = [
            'id' => 'INQ-' . time(),
            'created_at' => date('c'),
            'type' => 'listing',
            'listing_id' => $boat['id'],
            'listing_title' => $boat['title'],
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'message' => $msg,
            'status' => 'new',
          ];
          $inquiries[] = $newInquiry;
          save_json(inquiries_path(), $inquiries);
          send_inquiry_notification($boat, $newInquiry);
          $submitted = true;
        }
      }
    ?>

    <section id="inquiry" class="panel" style="margin-top:18px" aria-label="Inquiry form">
      <h3>Request information</h3>
      <div class="small">We respond within <?= (int)($cfg['inquiry_response_hours'] ?? 24) ?> business hours.</div>

      <?php if ($submitted): ?>
        <div class="notice ok" style="margin-top:12px">
          <strong>Message received.</strong> We’ll reach out shortly. Next step: we may confirm availability and share additional photos/documents.
        </div>
      <?php else: ?>
        <?php if ($err): ?>
          <div class="notice warn" style="margin-top:12px"><?= e($err) ?></div>
        <?php endif; ?>

        <form class="form" method="post" style="margin-top:12px">
          <input type="hidden" name="listing" value="<?= e($boat['id']) ?>">

          <div class="field">
            <label for="name">Name *</label>
            <input id="name" class="input" name="name" required>
          </div>

          <div class="field">
            <label for="email">Email *</label>
            <input id="email" class="input" type="email" name="email" required>
          </div>

          <div class="field">
            <label for="phone">Phone (optional)</label>
            <input id="phone" class="input" name="phone">
          </div>

          <div class="field">
            <label for="message">Message *</label>
            <textarea id="message" name="message" required>I'm interested in <?= e($boat['title']) ?> (<?= e($boat['id']) ?>). Please share next steps.</textarea>
          </div>

          <div class="field">
            <label>
              <input type="checkbox" name="consent" value="1" required>
              I agree to be contacted about this inquiry.
            </label>
          </div>

          <button class="btn btn-primary" type="submit">Send request</button>
        </form>
      <?php endif; ?>
    </section>

    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
