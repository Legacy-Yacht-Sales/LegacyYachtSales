<?php
$page_title = "Reviews \u2014 Legacy Yacht Sales";
require __DIR__ . '/partials/header.php';
?>

<?php $t = load_json(testimonials_path(), []); ?>
<section class="section">
  <div class="container">
    <h2>Reviews</h2>
    <p class="lead">Replace these with real testimonials or embed Google Reviews.</p>

    <div class="grid cards">
      <?php foreach ($t as $r): ?>
        <article class="card">
          <div class="card-body">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:12px;">
              <div style="font-weight:800"><?= e($r['name']) ?></div>
              <div class="badge"><?= (int)$r['rating'] ?>★</div>
            </div>
            <div class="small" style="margin-top:4px;"><?= e($r['type']) ?> • <?= e($r['location']) ?></div>
            <p style="margin:10px 0 0; color: var(--muted);"><?= e($r['text']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="panel" style="margin-top:18px">
      <h3>Leave a review</h3>
      <p class="small">Link to your Google Business profile or review platform.</p>
      <a class="btn btn-secondary" href="#" onclick="alert('Add your real review link here.'); return false;">Leave a review</a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
