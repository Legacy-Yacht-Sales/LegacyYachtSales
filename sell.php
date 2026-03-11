<?php
$page_title = "Sell Your Boat \u2014 Legacy Yacht Sales";
require __DIR__ . '/partials/header.php';
?>

<?php
$submitted=false; $err='';
if (post_json_ok()) {
  $year = trim($_POST['year'] ?? '');
  $make = trim($_POST['make'] ?? '');
  $model = trim($_POST['model'] ?? '');
  $length = trim($_POST['length'] ?? '');
  $engine = trim($_POST['engine'] ?? '');
  $hours = trim($_POST['hours'] ?? '');
  $location = trim($_POST['location'] ?? '');
  $notes = trim($_POST['notes'] ?? '');
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');

  if ($year==='' || $make==='' || $model==='' || $length==='' || $location==='' || $name==='' || $email==='') {
    $err='Please complete required fields.';
  } else {
    $inquiries = load_json(inquiries_path(), []);
    $inquiries[] = [
      'id' => 'VAL-' . time(),
      'created_at' => date('c'),
      'type' => 'valuation',
      'boat' => [
        'year'=>$year,'make'=>$make,'model'=>$model,'length'=>$length,'engine'=>$engine,'hours'=>$hours,'location'=>$location,'notes'=>$notes
      ],
      'name'=>$name,'email'=>$email,'phone'=>$phone,
      'status' => 'new'
    ];
    save_json(inquiries_path(), $inquiries);
    $submitted=true;
  }
}
?>
<section class="section">
  <div class="container">
    <h2>Sell Your Boat</h2>
    <p class="lead">White-glove listing support with transparent guidance. Send details + photos and we’ll respond within <?= (int)$cfg['inquiry_response_hours'] ?> business hours.</p>

    <div class="split">
      <div class="panel">
        <h3>How selling works</h3>
        <div class="steps" style="padding:6px">
          <details class="step" open>
            <summary>Valuation</summary>
            <p>We compare comps, condition, and local demand to recommend pricing.</p>
          </details>
          <details class="step">
            <summary>Photos + listing prep</summary>
            <p>We organize photos, standardize specs, and write a clean listing description.</p>
          </details>
          <details class="step">
            <summary>Marketing + showings</summary>
            <p>We handle inquiries and coordinate showings. You get clear updates.</p>
          </details>
          <details class="step">
            <summary>Negotiation + closing</summary>
            <p>We guide terms, timelines, and paperwork. Boats are commonly sold “as-is.”</p>
          </details>
        </div>

        <div class="notice warn" style="margin-top:14px">
          Typical timeline depends on pricing, season, and condition. We’ll give an honest expectation after review.
        </div>
      </div>

      <div class="panel" aria-label="Valuation form">
        <h3>Get a free valuation</h3>
        <?php if ($submitted): ?>
          <div class="notice ok">
            <strong>Thanks — we got your request.</strong><br>
            Next step: we’ll confirm details and ask for photos if you didn’t include them. Expect a response within <?= (int)$cfg['inquiry_response_hours'] ?> business hours.
          </div>
        <?php else: ?>
          <?php if ($err): ?><div class="notice warn"><?= e($err) ?></div><?php endif; ?>

          <form class="form" method="post" enctype="multipart/form-data" style="margin-top:12px">
            <div class="field">
              <label for="year">Year *</label>
              <input id="year" class="input" name="year" required>
            </div>
            <div class="field">
              <label for="make">Make *</label>
              <input id="make" class="input" name="make" required>
            </div>
            <div class="field">
              <label for="model">Model *</label>
              <input id="model" class="input" name="model" required>
            </div>
            <div class="field">
              <label for="length">Length (ft) *</label>
              <input id="length" class="input" name="length" required>
            </div>
            <div class="field">
              <label for="engine">Engine type</label>
              <input id="engine" class="input" name="engine" placeholder="Outboard / Inboard">
            </div>
            <div class="field">
              <label for="hours">Engine hours</label>
              <input id="hours" class="input" name="hours">
            </div>
            <div class="field">
              <label for="location">Location *</label>
              <input id="location" class="input" name="location" required placeholder="City, State">
            </div>
            <div class="field">
              <label for="notes">Condition notes</label>
              <textarea id="notes" name="notes" placeholder="Maintenance, known issues, upgrades, trailer, etc."></textarea>
            </div>

            <div class="notice" style="margin-top:6px">
              <strong>Photo uploads:</strong> For a real production build, wire this form to upload files to a server folder or S3. This demo stores your request but does not save files.
            </div>

            <hr style="border:none; border-top:1px solid var(--border); margin: 6px 0">

            <div class="field">
              <label for="name">Your name *</label>
              <input id="name" class="input" name="name" required>
            </div>
            <div class="field">
              <label for="email">Email *</label>
              <input id="email" class="input" type="email" name="email" required>
            </div>
            <div class="field">
              <label for="phone">Phone</label>
              <input id="phone" class="input" name="phone">
            </div>

            <button class="btn btn-primary" type="submit">Submit</button>
          </form>
        <?php endif; ?>
      </div>
    </div>

    <section class="section" style="padding-bottom:0">
      <div class="container" style="padding:0">
        <h2>FAQ</h2>
        <div class="steps">
          <details class="step" open>
            <summary>What are your fees/commission?</summary>
            <p>Replace this with your actual policy. Keep it clear and transparent.</p>
          </details>
          <details class="step">
            <summary>How long does it take to sell?</summary>
            <p>Depends on pricing, season, and condition. We’ll provide a realistic expectation after valuation.</p>
          </details>
          <details class="step">
            <summary>Can you sell a financed boat?</summary>
            <p>Often yes, with lender coordination. We’ll outline steps and documents after review.</p>
          </details>
          <details class="step">
            <summary>Do you handle shipping/financing?</summary>
            <p>We provide partner referrals for quotes. You choose what you want to use.</p>
          </details>
        </div>
      </div>
    </section>

  </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
