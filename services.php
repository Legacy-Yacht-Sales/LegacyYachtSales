<?php
$page_title = "Services \u2014 Legacy Yacht Sales";
require __DIR__ . '/partials/header.php';
?>

<!-- PAGE HEADER -->
<section class="section" style="padding-bottom:0;">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-eyebrow">What We Offer</span>
      <h1 style="font-size:clamp(32px,4vw,52px);margin-bottom:12px;">Marine Services</h1>
      <p style="max-width:60ch;margin:0 auto;">Full-service brokerage support alongside professional detailing and transport — everything your vessel needs, handled with care.</p>
    </div>
  </div>
</section>

<!-- FEATURED SERVICES: DETAILING + TRANSPORT -->
<section class="section" id="detailing">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-eyebrow">Featured Services</span>
      <h2>Expert Care for Your Vessel</h2>
    </div>

    <div class="services-grid" style="grid-template-columns:repeat(2,1fr);">

      <!-- DETAILING -->
      <div class="service-card reveal" id="detailing-service">
        <div class="service-img">
          <img src="<?= e(asset_url('img/detailing.jpeg')) ?>" alt="Professional boat detailing" loading="lazy" style="width:100%;height:100%;object-fit:cover;">
        </div>
        <div class="service-body">
          <div class="service-icon">&#10024;</div>
          <h3>Boat Detailing</h3>
          <p>Professional interior and exterior detailing to restore and protect your vessel's finish. From hull polishing and oxidation removal to upholstery care and teak treatment — we leave your boat showroom ready.</p>
          <ul style="color:var(--muted);font-size:14px;line-height:1.8;padding-left:18px;margin:12px 0 20px;">
            <li>Full hull wash, polish &amp; wax</li>
            <li>Oxidation and stain removal</li>
            <li>Interior deep clean &amp; upholstery care</li>
            <li>Teak cleaning and treatment</li>
            <li>Glass and chrome polishing</li>
          </ul>
          <a class="btn btn-navy" href="<?= e(url_path('/contact.php')) ?>?service=detailing">Request a Quote</a>
        </div>
      </div>

      <!-- TRANSPORT -->
      <div class="service-card reveal" id="transport">
        <div class="service-img">
          <img src="<?= e(asset_url('img/delivery.jpeg')) ?>" alt="Boat transport on and off water" loading="lazy" style="width:100%;height:100%;object-fit:cover;">
        </div>
        <div class="service-body">
          <div class="service-icon">&#128666;</div>
          <h3>Boat Transport</h3>
          <p>Safe, insured delivery for your vessel — on water or over land. Whether you need a boat moved to a local marina, hauled to a storage facility, or shipped across the country, we coordinate it through our trusted partner network.</p>
          <ul style="color:var(--muted);font-size:14px;line-height:1.8;padding-left:18px;margin:12px 0 20px;">
            <li>On-water delivery &amp; delivery skippers</li>
            <li>Over-land transport &amp; cradle hauling</li>
            <li>Marina-to-marina transfers</li>
            <li>Long-distance nationwide shipping</li>
            <li>Fully insured, licensed carriers</li>
          </ul>
          <a class="btn btn-navy" href="<?= e(url_path('/contact.php')) ?>?service=transport">Request a Quote</a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- BROKERAGE & ADDITIONAL SERVICES -->
<section class="section" style="background:var(--gray-100);" aria-labelledby="brokerage-heading">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-eyebrow">Brokerage &amp; Support</span>
      <h2 id="brokerage-heading">Everything Else We Handle</h2>
      <p>From first inquiry to closing day — clear, practical support with no hype and no clutter.</p>
    </div>

    <div class="features-grid">
      <div class="feature-card reveal">
        <div class="feature-icon">&#9875;</div>
        <h3>Consignment &amp; Listing Management</h3>
        <p>Professional photography coordination, standardized specs, marketing, inquiry handling, and showing coordination — all managed for you.</p>
      </div>
      <div class="feature-card reveal">
        <div class="feature-icon">&#128200;</div>
        <h3>Selling Help</h3>
        <p>Pricing guidance grounded in market comps, a prep checklist, and help organizing documents and setting realistic expectations before you list.</p>
      </div>
      <div class="feature-card reveal">
        <div class="feature-icon">&#128101;</div>
        <h3>Buyer Representation</h3>
        <p>Shortlists, side-by-side comparisons, and clear communication through offer, counter-offer, and closing — so you always know where things stand.</p>
      </div>
      <div class="feature-card reveal">
        <div class="feature-icon">&#128269;</div>
        <h3>Inspections &amp; Surveys</h3>
        <p>We connect you with reputable marine surveyors and coordinate vessel access. Independent surveys are always recommended before purchase.</p>
      </div>
      <div class="feature-card reveal">
        <div class="feature-icon">&#128176;</div>
        <h3>Financing Referrals</h3>
        <p>We work with a network of marine finance specialists and can point you toward lenders who understand boat loans — always optional, never pressured.</p>
      </div>
      <div class="feature-card reveal">
        <div class="feature-icon">&#128274;</div>
        <h3>Secure Closing Guidance</h3>
        <p>We outline every step, timeline, and "as-is" disclaimer clearly so there are no surprises at the table. Calm, professional, and thorough.</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section">
  <div class="container" style="text-align:center;">
    <h2 style="margin-bottom:12px;">Ready to Get Started?</h2>
    <p style="color:var(--muted);max-width:50ch;margin:0 auto 28px;">Whether you're buying, selling, or need your vessel cared for — we're here to help.</p>
    <div style="display:flex;gap:12px;flex-wrap:wrap;justify-content:center;">
      <a class="btn btn-gold" href="<?= e(url_path('/sell.php')) ?>">Get a Free Valuation</a>
      <a class="btn btn-outline-navy" href="<?= e(url_path('/inventory.php')) ?>">Browse Inventory</a>
      <a class="btn btn-ghost" href="<?= e(url_path('/contact.php')) ?>">Ask a Question</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
