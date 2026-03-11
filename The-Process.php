<?php
$page_title = "The Process \u2014 Legacy Yacht Sales";
require __DIR__ . '/partials/header.php';
?>

<section class="section">
  <div class="container">
    <h2>The Process</h2>
    <p class="lead">Simple steps that keep the experience fast and quiet—on desktop and mobile.</p>

    <div class="split">
      <div class="panel">
        <h3>For Sellers</h3>
        <div class="steps" style="padding:6px">
          <details class="step" open>
            <summary>1) Share details + photos</summary>
            <p>Year/make/model, length, engine info, location, and any known issues. Photos help the most.</p>
          </details>
          <details class="step">
            <summary>2) Valuation + listing prep</summary>
            <p>We compare comps, standardize specs, and build a clean listing page with consistent formatting.</p>
          </details>
          <details class="step">
            <summary>3) Marketing + inquiries</summary>
            <p>We handle messages and schedule showings, then summarize what matters for you.</p>
          </details>
          <details class="step">
            <summary>4) Offer + closing steps</summary>
            <p>We help keep timelines and “as-is” expectations clear. Payments are handled through secure providers (no card storage).</p>
          </details>
        </div>
      </div>

      <div class="panel">
        <h3>For Buyers</h3>
        <div class="steps" style="padding:6px">
          <details class="step" open>
            <summary>1) Filter fast</summary>
            <p>Search by make/model, price, length, year, and more. Save listings you like.</p>
          </details>
          <details class="step">
            <summary>2) Request info</summary>
            <p>We can share additional photos, a walkthrough video, and available documents where permitted.</p>
          </details>
          <details class="step">
            <summary>3) Offer + survey</summary>
            <p>We guide offer terms and help coordinate a survey/inspection where applicable.</p>
          </details>
          <details class="step">
            <summary>4) Closing + transport</summary>
            <p>We connect you with shipping/financing partners if needed and help keep the closing steps clear.</p>
          </details>
        </div>
      </div>
    </div>

    <div class="notice warn" style="margin-top:18px">
      <strong>Note:</strong> Boats are frequently sold “as-is.” Specs may be approximate unless documented. See our <a href="<?= e(url_path('/legal/disclaimer.php')) ?>" style="text-decoration:underline">listing disclaimer</a>.
    </div>
  </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
