<?php
require_once __DIR__ . '/../lib/functions.php';
require_admin();

$inquiries = load_json(inquiries_path(), []);
// newest first
usort($inquiries, fn($a,$b)=>strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));

if (isset($_POST['mark']) && post_json_ok()) {
  verify_csrf();
  $id = $_POST['id'] ?? '';
  $mark = $_POST['mark'];
  foreach ($inquiries as &$i) {
    if (($i['id'] ?? '') === $id) {
      $i['status'] = $mark;
      break;
    }
  }
  save_json(inquiries_path(), $inquiries);
  header('Location: ' . url_path('/admin/inquiries.php'));
  exit;
}

$admin_title = 'Inquiries';
require __DIR__ . '/partials/header.php';
?>
<div class="container">
  <?= csrf_field() ?>
  <h2 style="margin-top:0;">Inquiries</h2>
  <p class="lead">Form submissions are stored in <code>data/inquiries.json</code>.</p>

  <div class="panel" style="overflow:auto">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
      <thead>
        <tr style="text-align:left; border-bottom:1px solid var(--border);">
          <th style="padding:10px;">Date</th>
          <th style="padding:10px;">Type</th>
          <th style="padding:10px;">From</th>
          <th style="padding:10px;">Summary</th>
          <th style="padding:10px;">Status</th>
          <th style="padding:10px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($inquiries as $i): ?>
          <tr style="border-bottom:1px solid var(--border); vertical-align:top;">
            <td style="padding:10px; white-space:nowrap;"><?= e(substr($i['created_at'] ?? '', 0, 10)) ?></td>
            <td style="padding:10px;"><?= e($i['type'] ?? '') ?></td>
            <td style="padding:10px;">
              <div style="font-weight:700;"><?= e($i['name'] ?? '') ?></div>
              <div class="small"><?= e($i['email'] ?? '') ?></div>
              <?php if (!empty($i['phone'])): ?><div class="small"><?= e($i['phone']) ?></div><?php endif; ?>
            </td>
            <td style="padding:10px; min-width:260px;">
              <?php if (($i['type'] ?? '') === 'listing'): ?>
                <div class="small"><strong>Listing:</strong> <?= e($i['listing_title'] ?? '') ?> (<?= e($i['listing_id'] ?? '') ?>)</div>
              <?php elseif (($i['type'] ?? '') === 'valuation'): ?>
                <div class="small"><strong>Boat:</strong> <?= e($i['boat']['year'] ?? '') ?> <?= e($i['boat']['make'] ?? '') ?> <?= e($i['boat']['model'] ?? '') ?> • <?= e($i['boat']['length'] ?? '') ?> ft • <?= e($i['boat']['location'] ?? '') ?></div>
              <?php endif; ?>
              <div class="small" style="margin-top:6px;"><?= e($i['message'] ?? ($i['boat']['notes'] ?? '')) ?></div>
            </td>
            <td style="padding:10px;"><?= e($i['status'] ?? 'new') ?></td>
            <td style="padding:10px; white-space:nowrap;">
              <form method="post" style="display:inline">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= e($i['id']) ?>">
                <button class="btn btn-secondary" name="mark" value="contacted" type="submit">Mark contacted</button>
              </form>
              <form method="post" style="display:inline">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= e($i['id']) ?>">
                <button class="btn btn-ghost" name="mark" value="closed" type="submit">Close</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
