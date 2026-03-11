<?php
require_once __DIR__ . '/../lib/functions.php';
require_admin();

$t = load_json(testimonials_path(), []);
$err = '';

if (post_json_ok() && isset($_POST['action'])) {
  verify_csrf();
  $action = $_POST['action'];
  if ($action === 'add') {
    $name = trim($_POST['name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $rating = (int)($_POST['rating'] ?? 5);
    $text = trim($_POST['text'] ?? '');
    if ($name==='' || $text==='') $err = 'Name and text are required.';
    else {
      $t[] = ['name'=>$name,'location'=>$location,'type'=>$type,'rating'=>$rating,'text'=>$text];
      save_json(testimonials_path(), $t);
      header('Location: ' . url_path('/admin/testimonials.php')); exit;
    }
  }
  if ($action === 'delete') {
    $idx = (int)($_POST['idx'] ?? -1);
    if ($idx >= 0 && $idx < count($t)) {
      array_splice($t, $idx, 1);
      save_json(testimonials_path(), $t);
    }
    header('Location: ' . url_path('/admin/testimonials.php')); exit;
  }
}

$admin_title = 'Testimonials';
require __DIR__ . '/partials/header.php';
?>
<div class="container">
  <h2 style="margin-top:0;">Testimonials</h2>
  <p class="lead">These appear on the homepage and reviews page.</p>

  <?php if ($err): ?><div class="notice warn"><?= e($err) ?></div><?php endif; ?>

  <div class="split" style="grid-template-columns: 1fr 1fr;">
    <div class="panel">
      <h3>Add testimonial</h3>
      <form class="form" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">
        <div class="field">
          <label for="name">Name *</label>
          <input id="name" class="input" name="name" required>
        </div>
        <div class="field">
          <label for="location">City/State</label>
          <input id="location" class="input" name="location">
        </div>
        <div class="field">
          <label for="type">Type</label>
          <input id="type" class="input" name="type" placeholder="Buyer / Seller">
        </div>
        <div class="field">
          <label for="rating">Rating</label>
          <input id="rating" class="input" type="number" min="1" max="5" name="rating" value="5">
        </div>
        <div class="field">
          <label for="text">Text *</label>
          <textarea id="text" name="text" required></textarea>
        </div>
        <button class="btn btn-primary" type="submit">Add</button>
      </form>
    </div>

    <div class="panel">
      <h3>Current testimonials (<?= count($t) ?>)</h3>
      <div class="grid" style="grid-template-columns: 1fr; gap:12px;">
        <?php foreach ($t as $idx => $r): ?>
          <div class="card" style="box-shadow:none;">
            <div class="card-body">
              <div style="display:flex; justify-content:space-between; gap:10px; align-items:center;">
                <div style="font-weight:800"><?= e($r['name']) ?></div>
                <div class="badge"><?= (int)$r['rating'] ?>★</div>
              </div>
              <div class="small"><?= e($r['type'] ?? '') ?> • <?= e($r['location'] ?? '') ?></div>
              <div class="small" style="margin-top:8px;"><?= e($r['text']) ?></div>
              <form method="post" style="margin-top:10px;">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="idx" value="<?= (int)$idx ?>">
                <button class="btn btn-ghost" type="submit" onclick="return confirm('Delete this testimonial?')">Delete</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
