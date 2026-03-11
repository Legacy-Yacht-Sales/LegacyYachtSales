<?php
$page_title = "Sold Yachts — Legacy Yacht Sales";
$page_desc  = "Browse our sold yacht listings. A track record of successful transactions and satisfied clients.";
require __DIR__ . '/partials/header.php';

$listings = get_listings();
$sold     = array_values(array_filter($listings, fn($l) => ($l['status'] ?? '') === 'sold'));
$page     = max(1, (int)($_GET['page'] ?? 1));
$perPage  = 9;
$p        = paginate($sold, $page, $perPage);
?>

<!-- Page Hero -->
<div style="background:var(--navy-900);padding:120px 0 64px;text-align:center;">
  <div class="container">
    <span class="section-eyebrow" style="color:var(--gold);">Track Record</span>
    <h1 style="font-size:clamp(32px,5vw,56px);font-weight:800;color:var(--white);letter-spacing:-0.02em;text-transform:uppercase;margin:12px 0 16px;">Sold Yachts</h1>
    <p style="color:rgba(255,255,255,.60);font-size:17px;max-width:52ch;margin:0 auto;">A record of successful transactions — each one representing a smooth, professional experience for buyer and seller alike.</p>
  </div>
</div>

<!-- Sold Grid -->
<section class="section">
  <div class="container">

    <?php if (empty($sold)): ?>
      <div style="text-align:center;padding:80px 0;">
        <div style="font-size:48px;margin-bottom:16px;">&#9875;</div>
        <h2 style="color:var(--navy-900);margin-bottom:10px;">No sold listings yet</h2>
        <p style="color:var(--muted);">Check back soon — our sold archive grows with every successful transaction.</p>
        <div style="margin-top:24px;">
          <a class="btn btn-navy" href="<?= e(url_path('/inventory.php')) ?>">Browse Available Yachts</a>
        </div>
      </div>
    <?php else: ?>

      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:32px;flex-wrap:wrap;gap:12px;">
        <div>
          <span class="section-eyebrow">Completed Sales</span>
          <h2 style="font-size:clamp(22px,3vw,32px);font-weight:800;color:var(--navy-900);letter-spacing:-0.01em;margin-top:4px;"><?= count($sold) ?> Vessel<?= count($sold) !== 1 ? 's' : '' ?> Sold</h2>
        </div>
        <a class="btn btn-outline-navy" href="<?= e(url_path('/inventory.php')) ?>">View Available Inventory</a>
      </div>

      <div class="grid cards">
        <?php foreach ($p['items'] as $l): ?>
          <article class="card">
            <div class="card-img">
              <img src="<?= e(url_path($l['gallery'][0] ?? '/assets/img/placeholder-boat.svg')) ?>"
                   alt="<?= e($l['title']) ?>"
                   loading="lazy">
              <div class="card-sold-overlay">
                <span class="sold-stamp">Sold</span>
              </div>
            </div>
            <div class="card-body">
              <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;margin-bottom:8px;">
                <h3 class="card-title"><?= e($l['title']) ?></h3>
                <span class="badge sold">Sold</span>
              </div>
              <div class="card-sub">
                <span style="font-size:15px;font-weight:700;color:var(--gray-500);"><?= e(money($l['price'] ?? null)) ?></span>
                <span><?= e($l['location'] ?? '') ?></span>
              </div>
              <div class="specs">
                <span><?= e($l['length_ft']) ?> ft</span>
                <span><?= e($l['year']) ?></span>
                <?php if (!empty($l['type'])): ?><span><?= e($l['type']) ?></span><?php endif; ?>
                <?php if (!empty($l['make'])): ?><span><?= e($l['make']) ?></span><?php endif; ?>
              </div>
              <?php if (!empty($l['model'])): ?>
                <p style="font-size:13px;color:var(--muted);margin-top:4px;"><?= e($l['model']) ?></p>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <?php if ($p['pages'] > 1): ?>
        <nav class="pagination" aria-label="Pagination" style="margin-top:40px;">
          <?php for ($i = 1; $i <= $p['pages']; $i++):
            $href = url_path('/sold.php') . '?page=' . $i;
          ?>
            <a href="<?= e($href) ?>"<?= $i === $p['page'] ? ' aria-current="page"' : '' ?>><?= $i ?></a>
          <?php endfor; ?>
        </nav>
      <?php endif; ?>

    <?php endif; ?>

    <!-- CTA -->
    <div style="margin-top:72px;background:var(--navy-900);border-radius:var(--radius-lg);padding:56px 40px;text-align:center;">
      <span class="section-eyebrow" style="color:var(--gold);">Ready to Sell?</span>
      <h2 style="font-size:clamp(24px,4vw,40px);font-weight:800;color:var(--white);letter-spacing:-0.01em;margin:12px 0 16px;">Your Vessel Could Be Next</h2>
      <p style="color:rgba(255,255,255,.60);font-size:16px;max-width:50ch;margin:0 auto 32px;">Get a free valuation and professional listing prep. We respond within <?= (int)site_config()['inquiry_response_hours'] ?> business hours.</p>
      <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
        <a class="btn btn-gold" href="<?= e(url_path('/sell.php')) ?>">Get a Free Valuation</a>
        <a class="btn btn-outline-white" href="<?= e(url_path('/contact.php')) ?>">Talk to a Broker</a>
      </div>
    </div>

  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
