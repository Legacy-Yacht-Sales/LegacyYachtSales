</main>

<footer class="footer" role="contentinfo">
  <div class="container">
    <div class="footer-grid">

      <!-- Brand Column -->
      <div>
        <a class="brand" href="<?= e(url_path('/')) ?>" style="margin-bottom:16px;display:inline-flex;align-items:center;gap:12px;text-decoration:none;">
          <img class="logo-img" src="<?= e(asset_url('img/logo.png')) ?>" alt="<?= e($cfg['site_name']) ?> logo" style="height:60px;opacity:.9;">
          <div class="brand-name">
            <strong><?= e($cfg['site_name']) ?></strong>
            <span><?= e($cfg['tagline']) ?></span>
          </div>
        </a>
        <p class="footer-desc">Verified listings, transparent guidance, and a quiet premium experience from inquiry to closing.</p>
        <div class="footer-contact">
          <div><strong style="color:rgba(255,255,255,.55);">Phone:</strong> <a href="tel:<?= e(preg_replace('/[^0-9+]/','',$cfg['phone'])) ?>"><?= e($cfg['phone']) ?></a></div>
          <div><strong style="color:rgba(255,255,255,.55);">Email:</strong> <a href="mailto:<?= e($cfg['email']) ?>"><?= e($cfg['email']) ?></a></div>
          <div><strong style="color:rgba(255,255,255,.55);">Hours:</strong> <?= e($cfg['hours']) ?></div>
        </div>
      </div>

      <!-- Navigation Column -->
      <div>
        <h4>Navigation</h4>
        <a href="<?= e(url_path('/')) ?>">Home</a>
        <a href="<?= e(url_path('/inventory.php')) ?>">Yacht Sales</a>
        <a href="<?= e(url_path('/sold.php')) ?>">Sold</a>
        <a href="<?= e(url_path('/services.php')) ?>">Service</a>
        <a href="<?= e(url_path('/about.php')) ?>">Meet the Team</a>
        <a href="<?= e(url_path('/contact.php')) ?>">Contact</a>
      </div>

      <!-- Services Column -->
      <div>
        <h4>Services</h4>
        <a href="<?= e(url_path('/inventory.php')) ?>">Buy a Yacht</a>
        <a href="<?= e(url_path('/sell.php')) ?>">Sell Your Boat</a>
        <a href="<?= e(url_path('/services.php')) ?>#detailing">Boat Detailing</a>
        <a href="<?= e(url_path('/services.php')) ?>#transport">Boat Transport</a>
        <a href="<?= e(url_path('/The-Process.php')) ?>">The Process</a>
        <a href="<?= e(url_path('/reviews.php')) ?>">Client Reviews</a>
      </div>

      <!-- Legal Column -->
      <div>
        <h4>Legal</h4>
        <a href="<?= e(url_path('/legal/privacy.php')) ?>">Privacy Policy</a>
        <a href="<?= e(url_path('/legal/terms.php')) ?>">Terms of Service</a>
        <a href="<?= e(url_path('/legal/cookies.php')) ?>">Cookie Notice</a>
        <a href="<?= e(url_path('/legal/disclaimer.php')) ?>">Listing Disclaimer</a>
        <a href="<?= e(url_path('/admin/login.php')) ?>" style="margin-top:12px;opacity:.45;">Admin</a>
      </div>

    </div>

    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> <?= e($cfg['site_name']) ?>. All rights reserved.</p>
      <p style="color:rgba(255,255,255,.20);font-size:11px;">Premium Yacht Brokerage</p>
    </div>
  </div>
</footer>

<script src="assets/js/main.js" defer></script>
<?php if (!empty($page_scripts) && is_array($page_scripts)): ?>
  <?php foreach ($page_scripts as $src): ?>
    <script src="<?= e($src) ?>" defer></script>
  <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
