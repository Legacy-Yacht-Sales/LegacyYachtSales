<?php
$page_title = "Legacy Yacht Sales — Premium Yacht Brokerage";
$page_desc  = "Premium yacht brokerage offering curated listings, verified details, and white-glove support from inquiry to closing.";
require __DIR__ . '/partials/header.php';

$cfg      = site_config();
$listings = get_listings();
$featured = array_values(array_filter($listings, fn($l) => !empty($l['featured']) && ($l['status'] ?? '') === 'available'));
$featured = array_slice($featured, 0, 6);
?>

<!-- HERO -->
<section class="hero" aria-label="Homepage hero">
  <video class="hero-video" autoplay muted loop playsinline preload="auto" aria-hidden="true">
    <source src="<?= e(asset_url('video/BestYachtVideo.mp4')) ?>" type="video/mp4">
  </video>
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <span class="hero-eyebrow">Legacy Yacht Sales</span>
    <h1>Premium Yacht<br>Brokerage</h1>
    <p class="hero-sub">Curated listings, verified details, and white-glove support from first inquiry to closing day.</p>
    <div class="hero-actions">
      <a class="btn btn-gold" href="<?= e(url_path('/inventory.php')) ?>">Browse Yachts</a>
      <a class="btn btn-outline-white" href="<?= e(url_path('/contact.php')) ?>">Talk to a Broker</a>
    </div>
  </div>
  <div class="hero-scroll" aria-hidden="true">Scroll</div>
</section>

<!-- THREE PANELS: BUY / SELL / SERVICE -->
<div class="panels" role="region" aria-label="Main services">

  <a class="panel-item" href="<?= e(url_path('/inventory.php')) ?>" aria-label="Browse yacht inventory">
    <div class="panel-bg" style="background-image:url('<?= e(asset_url('img/inventory.jpeg')) ?>');background-position:center center;"></div>
    <div class="panel-overlay"></div>
    <div class="panel-content">
      <span class="panel-label">Explore Inventory</span>
      <h2>Buy</h2>
      <p>Curated yachts with verified specs, clean presentation, and fast filters.</p>
      <span class="panel-arrow">View Listings &rarr;</span>
    </div>
  </a>

  <a class="panel-item" href="<?= e(url_path('/sell.php')) ?>" aria-label="Sell your yacht">
    <div class="panel-bg" style="background-image:url('<?= e(asset_url('img/Boat-sales.jpeg')) ?>');background-position:center center;"></div>
    <div class="panel-overlay"></div>
    <div class="panel-content">
      <span class="panel-label">List With Us</span>
      <h2>Sell</h2>
      <p>Professional listing prep, inquiry handling, and closing support — without the noise.</p>
      <span class="panel-arrow">Get a Valuation &rarr;</span>
    </div>
  </a>

  <a class="panel-item" href="<?= e(url_path('/services.php')) ?>" aria-label="Marine services">
    <div class="panel-bg" style="background-image:url('<?= e(asset_url('img/detailing.jpeg')) ?>');background-position:center center;"></div>
    <div class="panel-overlay"></div>
    <div class="panel-content">
      <span class="panel-label">Expert Care</span>
      <h2>Service</h2>
      <p>Detailing, transport, and maintenance from trusted marine professionals.</p>
      <span class="panel-arrow">Our Services &rarr;</span>
    </div>
  </a>

</div>

<!-- FEATURED INVENTORY -->
<?php if (!empty($featured)): ?>
<section class="section" aria-labelledby="featured-heading">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-eyebrow">Hand-Picked Listings</span>
      <h2 id="featured-heading">Featured Yachts</h2>
      <p>Standardized specs, verified details, and photography that matches what you'll see in person.</p>
    </div>
    <div class="grid cards">
      <?php foreach ($featured as $l): ?>
        <article class="card reveal">
          <div class="card-img">
            <img src="<?= e(url_path($l['gallery'][0] ?? '/assets/img/placeholder-boat.svg')) ?>" alt="<?= e($l['title']) ?>" loading="lazy">
            <?php if (!empty($l['featured'])): ?>
              <div style="position:absolute;top:12px;left:12px;"><span class="badge gold">Featured</span></div>
            <?php endif; ?>
          </div>
          <div class="card-body">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;margin-bottom:6px;">
              <h3 class="card-title"><?= e($l['title']) ?></h3>
              <?php if (($l['status'] ?? '') === 'pending'): ?><span class="badge pending">Pending</span><?php endif; ?>
            </div>
            <div class="card-sub">
              <span class="price"><?= e(money($l['price'] ?? null)) ?></span>
              <span><?= e($l['location'] ?? '') ?></span>
            </div>
            <div class="specs">
              <span><?= e($l['length_ft']) ?> ft</span>
              <span><?= e($l['year']) ?></span>
              <span><?= e($l['engine_hours']) ?> hrs</span>
              <?php if (!empty($l['type'])): ?><span><?= e($l['type']) ?></span><?php endif; ?>
            </div>
            <div class="card-actions">
              <a class="btn btn-navy" href="<?= e(url_path('/boat.php')) ?>?id=<?= e($l['id']) ?>">View Details</a>
              <a class="btn btn-ghost" href="<?= e(url_path('/contact.php')) ?>?ref=<?= e($l['id']) ?>">Enquire</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:40px;" class="reveal">
      <a class="btn btn-outline-navy" href="<?= e(url_path('/inventory.php')) ?>">View All Listings</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- WHY CHOOSE US -->
<section class="section" style="background:var(--gray-100);" aria-labelledby="why-heading">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-eyebrow">Why Legacy Yacht Sales</span>
      <h2 id="why-heading">A Premium Experience</h2>
      <p>Clear process, verified specs, and support that feels calm and professional from start to finish.</p>
    </div>
    <div class="features-grid">
      <div class="feature-card reveal">
        <div class="feature-icon">&#9875;</div>
        <h3>Verified Listings</h3>
        <p>Standardized fields and consistent presentation so buyers can compare quickly and confidently.</p>
      </div>
      <div class="feature-card reveal">
        <div class="feature-icon">&#128200;</div>
        <h3>Transparent Pricing</h3>
        <p>Pricing guidance grounded in market comps and condition — no guesswork, no hype.</p>
      </div>
      <div class="feature-card reveal">
        <div class="feature-icon">&#128274;</div>
        <h3>Secure Closing</h3>
        <p>Guided paperwork, partner referrals, and clarity around documentation and as-is terms.</p>
      </div>
      <div class="feature-card reveal">
        <div class="feature-icon">&#128247;</div>
        <h3>Professional Presentation</h3>
        <p>Photos, listing prep, and inquiry handling that reflects the quality of your vessel.</p>
      </div>
      <div class="feature-card reveal">
        <div class="feature-icon">&#128101;</div>
        <h3>Dedicated Support</h3>
        <p>Inspection-friendly details, walkthrough options, and quick answers throughout the process.</p>
      </div>
      <div class="feature-card reveal">
        <div class="feature-icon">&#128666;</div>
        <h3>Shipping &amp; Finance Network</h3>
        <p>Connections to reputable partners for transport quotes and financing options nationwide.</p>
      </div>
    </div>
  </div>
</section>

<!-- SERVICES OVERVIEW -->
<section class="section" aria-labelledby="services-heading">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-eyebrow">What We Offer</span>
      <h2 id="services-heading">Marine Services</h2>
      <p>Beyond brokerage — expert care for your vessel at every stage.</p>
    </div>
    <div class="services-grid">
      <div class="service-card reveal">
        <div class="service-img">
          <img src="<?= e(asset_url('img/boat-yard.jpeg')) ?>" alt="Yacht brokerage" loading="lazy" style="width:100%;height:100%;object-fit:cover;">
        </div>
        <div class="service-body">
          <div class="service-icon">&#9875;</div>
          <h3>Yacht Brokerage</h3>
          <p>Full-service buying and selling support. We handle listings, inquiries, negotiations, and closing guidance so you can focus on the water.</p>
          <a class="btn btn-outline-navy" href="<?= e(url_path('/services.php')) ?>">Learn More</a>
        </div>
      </div>
      <div class="service-card reveal">
        <div class="service-img">
          <img src="<?= e(asset_url('img/detailing.jpeg')) ?>" alt="Boat detailing" loading="lazy" style="width:100%;height:100%;object-fit:cover;">
        </div>
        <div class="service-body">
          <div class="service-icon">&#10024;</div>
          <h3>Boat Detailing</h3>
          <p>Professional interior and exterior detailing to restore and protect your vessel's finish. From hull polishing to upholstery care — showroom ready.</p>
          <a class="btn btn-outline-navy" href="<?= e(url_path('/services.php')) ?>#detailing">Learn More</a>
        </div>
      </div>
      <div class="service-card reveal">
        <div class="service-img">
          <img src="<?= e(asset_url('img/delivery.jpeg')) ?>" alt="Boat transport" loading="lazy" style="width:100%;height:100%;object-fit:cover;">
        </div>
        <div class="service-body">
          <div class="service-icon">&#128666;</div>
          <h3>Boat Transport</h3>
          <p>Land and water transport solutions through our trusted partner network. Safe, insured delivery to marinas, storage facilities, or your doorstep.</p>
          <a class="btn btn-outline-navy" href="<?= e(url_path('/services.php')) ?>#transport">Learn More</a>
        </div>
      </div>
      <div class="service-card reveal">
        <div class="service-img">
          <img src="<?= e(asset_url('img/Handshake.jpeg')) ?>" alt="Marine consultation" loading="lazy" style="width:100%;height:100%;object-fit:cover;">
        </div>
        <div class="service-body">
          <div class="service-icon">&#128203;</div>
          <h3>Marine Consultation</h3>
          <p>Expert guidance on vessel valuation, market timing, survey coordination, and financing options. Honest advice without the pressure.</p>
          <a class="btn btn-outline-navy" href="<?= e(url_path('/contact.php')) ?>">Get Advice</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- MEET THE TEAM -->
<?php
$team_all = load_json(team_path(), []);
usort($team_all, fn($a, $b) => (int)($a['order'] ?? 99) <=> (int)($b['order'] ?? 99));
$team_display = array_slice($team_all, 0, 4);
?>
<section class="section" style="background:var(--gray-100);" aria-labelledby="team-heading">
  <div class="container">
    <div class="section-header">
      <span class="section-eyebrow">The People Behind the Brand</span>
      <h2 id="team-heading">Meet the Team</h2>
      <p>Experienced brokers and marine professionals dedicated to a calm, premium experience from first inquiry to closing day.</p>
    </div>
    <div class="team-grid">
      <?php foreach ($team_display as $member): ?>
        <?php $short_bio = !empty($member['bio']) ? (mb_strlen($member['bio']) > 130 ? mb_substr($member['bio'], 0, 130) . '…' : $member['bio']) : ''; ?>
        <div class="team-card reveal">
          <div class="team-photo" style="<?= !empty($member['photo']) ? 'padding:0;overflow:hidden;' : '' ?>">
            <?php if (!empty($member['photo'])): ?>
              <img src="<?= e($member['photo']) ?>" alt="<?= e($member['name']) ?>" style="width:100%;height:100%;object-fit:cover;border-radius:inherit;">
            <?php else: ?>
              &#128100;
            <?php endif; ?>
          </div>
          <div class="team-name"><?= e($member['name']) ?></div>
          <div class="team-title"><?= e($member['role'] ?? '') ?></div>
          <?php if ($short_bio !== ''): ?>
            <p style="font-size:13px;color:var(--muted);margin-top:10px;line-height:1.65;padding:0 8px;"><?= e($short_bio) ?></p>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:48px;">
      <a class="btn btn-outline-navy" href="<?= e(url_path('/about.php')) ?>">About Our Team</a>
    </div>
  </div>
</section>

<!-- FAQ / QUESTIONS SECTION -->
<section class="section" id="faq" aria-labelledby="faq-heading">
  <div class="container">
    <div class="section-header">
      <span class="section-eyebrow">Common Questions</span>
      <h2 id="faq-heading">Frequently Asked Questions</h2>
      <p>Answers to the questions we hear most often. Don't see yours? Send us a message below.</p>
    </div>
    <div class="faq-grid">

      <div class="faq-item">
        <div class="faq-q">How does the buying process work?</div>
        <div class="faq-a">Browse our verified listings, shortlist vessels that match your criteria, and contact us to arrange a viewing or sea trial. We guide you through the offer, survey, and closing process step by step.</div>
      </div>

      <div class="faq-item">
        <div class="faq-q">How do I get a valuation for my boat?</div>
        <div class="faq-a">Submit your vessel details through our free valuation form. We'll review the specs, condition, and current market comps and respond within <?= (int)$cfg['inquiry_response_hours'] ?> business hours with a realistic price range.</div>
      </div>

      <div class="faq-item">
        <div class="faq-q">Are all listings verified?</div>
        <div class="faq-a">Yes. Every listing goes through a standardised review process. Specs are confirmed, photos are reviewed for accuracy, and any known condition notes are included in the listing details.</div>
      </div>

      <div class="faq-item">
        <div class="faq-q">Do you assist with financing?</div>
        <div class="faq-a">We work with a network of marine finance partners and can connect you with lenders who specialise in boat loans. We don't arrange finance directly, but we'll point you in the right direction.</div>
      </div>

      <div class="faq-item">
        <div class="faq-q">Can you help with boat transport?</div>
        <div class="faq-a">Yes. We have trusted transport partners for both land and water delivery. Whether you need the vessel moved to a local marina or shipped across the country, we can coordinate a quote.</div>
      </div>

      <div class="faq-item">
        <div class="faq-q">What does your brokerage fee cover?</div>
        <div class="faq-a">Our fee covers listing preparation, professional photography coordination, inquiry handling, negotiation support, and closing guidance. No hidden charges — we'll explain the full structure upfront.</div>
      </div>

      <div class="faq-item">
        <div class="faq-q">How long does it take to sell a boat?</div>
        <div class="faq-a">Timelines vary by vessel type, condition, and pricing. Well-presented listings at market value typically attract serious inquiries within the first few weeks. We'll give you an honest timeline estimate during your valuation.</div>
      </div>

      <div class="faq-item">
        <div class="faq-q">Do you offer detailing before listing?</div>
        <div class="faq-a">Yes. We can arrange professional interior and exterior detailing through our service partners before your vessel goes live. A well-presented boat sells faster and at a stronger price.</div>
      </div>

    </div>
    <div style="text-align:center;margin-top:48px;">
      <p style="color:var(--muted);font-size:15px;margin-bottom:20px;">Still have a question? We're happy to help.</p>
      <a class="btn btn-gold" href="#contact">Send Us a Message</a>
    </div>
  </div>
</section>

<!-- CONTACT SECTION -->
<section class="contact-section" id="contact" aria-labelledby="contact-heading">
  <div class="container">

    <div class="contact-icons">
      <div class="contact-icon-block reveal">
        <div class="contact-icon">&#128205;</div>
        <div class="ci-label">Location</div>
        <div class="ci-value"><?= e($cfg['address'] ?? 'NA') ?></div>
      </div>
      <div class="contact-icon-block reveal">
        <div class="contact-icon">&#128222;</div>
        <div class="ci-label">Phone Number</div>
        <div class="ci-value">
          <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $cfg['phone'])) ?>"><?= e($cfg['phone']) ?></a>
        </div>
      </div>
      <div class="contact-icon-block reveal">
        <div class="contact-icon">&#9993;</div>
        <div class="ci-label">Email</div>
        <div class="ci-value">
          <a href="mailto:<?= e($cfg['email']) ?>"><?= e($cfg['email']) ?></a>
        </div>
      </div>
    </div>

    <div class="contact-form-wrap reveal">
      <h3 id="contact-heading">Have a Question?</h3>
      <p class="form-sub">We respond within <?= (int)$cfg['inquiry_response_hours'] ?> business hours. No pressure, no noise.</p>

      <?php
      $sent = false;
      $errors = [];
      if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['contact_form'])) {
        $name    = trim($_POST['name'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $phone   = trim($_POST['phone'] ?? '');
        $message = trim($_POST['message'] ?? '');
        if (!$name)    $errors[] = 'Name is required.';
        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
        if (!$message) $errors[] = 'Message is required.';
        if (empty($errors)) {
          $inquiry = [
            'id'         => uniqid('inq_'),
            'name'       => $name,
            'email'      => $email,
            'phone'      => $phone,
            'message'    => $message,
            'listing_id' => '',
            'created_at' => date('Y-m-d H:i:s'),
            'read'       => false,
          ];
          $all = load_json(inquiries_path(), []);
          $all[] = $inquiry;
          save_json(inquiries_path(), $all);
          $sent = true;
        }
      }
      ?>

      <?php if ($sent): ?>
        <div class="notice ok" style="text-align:center;padding:28px;border-radius:var(--radius-lg);">
          <strong style="color:#fff;font-size:18px;">Message received!</strong><br>
          <span style="color:rgba(255,255,255,.65);">We'll be in touch within <?= (int)$cfg['inquiry_response_hours'] ?> business hours.</span>
        </div>
      <?php else: ?>
        <?php if (!empty($errors)): ?>
          <div class="notice error" style="margin-bottom:20px;border-radius:var(--radius);">
            <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
          </div>
        <?php endif; ?>
        <form class="contact-form" method="post" action="<?= e(url_path('/')) ?>#contact" novalidate>
          <input type="hidden" name="contact_form" value="1">
          <div class="field">
            <label for="c-name">Full Name</label>
            <input id="c-name" class="input" type="text" name="name" value="<?= e($_POST['name'] ?? '') ?>" placeholder="John Smith" required autocomplete="name">
          </div>
          <div class="field">
            <label for="c-email">Email Address</label>
            <input id="c-email" class="input" type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" placeholder="john@example.com" required autocomplete="email">
          </div>
          <div class="field">
            <label for="c-phone">Telephone</label>
            <input id="c-phone" class="input" type="tel" name="phone" value="<?= e($_POST['phone'] ?? '') ?>" placeholder="(555) 000-0000" autocomplete="tel">
          </div>
          <div class="field field-full">
            <label for="c-message">Message</label>
            <textarea id="c-message" class="input" name="message" placeholder="Tell us about the vessel you're looking for, or ask us anything..." required><?= e($_POST['message'] ?? '') ?></textarea>
          </div>
          <div class="form-submit">
            <button class="btn btn-gold" type="submit" style="padding:16px 52px;font-size:14px;">Send Message</button>
          </div>
        </form>
      <?php endif; ?>
    </div>

  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
