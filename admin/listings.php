<?php
require_once __DIR__ . '/../lib/functions.php';
require_admin();

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    verify_csrf();
    $del_id = trim($_POST['delete_id']);
    $all = load_json(listings_path(), []);
    $all = array_values(array_filter($all, fn($l) => ($l['id'] ?? '') !== $del_id));
    save_json(listings_path(), $all);
    header('Location: ' . url_path('/admin/listings.php'));
    exit;
}

$listings = get_listings();
$admin_title = 'Listings';
require __DIR__ . '/partials/header.php';
?>
<div class="container">
  <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
    <h2 style="margin-top:0;">Listings</h2>
    <a class="btn btn-primary" href="<?= e(url_path('/admin/listing_edit.php')) ?>">Add listing</a>
  </div>

  <div class="panel" style="overflow:auto">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
      <thead>
        <tr style="text-align:left; border-bottom:1px solid var(--border);">
          <th style="padding:10px;">ID</th>
          <th style="padding:10px;">Title</th>
          <th style="padding:10px;">Status</th>
          <th style="padding:10px;">Price</th>
          <th style="padding:10px;">Featured</th>
          <th style="padding:10px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($listings as $l): ?>
          <tr style="border-bottom:1px solid var(--border);">
            <td style="padding:10px; white-space:nowrap;"><?= e($l['id']) ?></td>
            <td style="padding:10px;"><?= e($l['title']) ?></td>
            <td style="padding:10px;"><?= e($l['status'] ?? 'available') ?></td>
            <td style="padding:10px;"><?= e(money($l['price'] ?? null)) ?></td>
            <td style="padding:10px;"><?= !empty($l['featured']) ? 'Yes' : 'No' ?></td>
            <td style="padding:10px; white-space:nowrap;">
              <a class="btn btn-secondary" href="<?= e(url_path('/admin/listing_edit.php?id=' . urlencode($l['id']))) ?>">Edit</a>
              <a class="btn btn-ghost" href="<?= e(url_path('/boat.php?id=' . urlencode($l['id']))) ?>" target="_blank" rel="noopener">View</a>
              <form method="post" style="display:inline;"
                    onsubmit="return confirm('Delete listing <?= e(addslashes($l['title'])) ?>? This cannot be undone.');">
                <?= csrf_field() ?>
                <input type="hidden" name="delete_id" value="<?= e($l['id']) ?>">
                <button type="submit" class="btn btn-ghost"
                        style="color:#c0392b; border-color:#c0392b;">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="notice" style="margin-top:14px">
    Listings and image references are stored in MySQL. For production, use your hosting provider's persistent storage/CDN strategy for uploaded assets.
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
