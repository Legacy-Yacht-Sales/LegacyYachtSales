<?php
require_once __DIR__ . '/../lib/functions.php';
require_admin();

$team = load_json(team_path(), []);

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    verify_csrf();
    $del_id = trim($_POST['delete_id']);
    $team = array_values(array_filter($team, fn($m) => ($m['id'] ?? '') !== $del_id));
    save_json(team_path(), $team);
    header('Location: ' . url_path('/admin/team.php'));
    exit;
}

// Sort by order field
usort($team, fn($a, $b) => (int)($a['order'] ?? 0) <=> (int)($b['order'] ?? 0));

$admin_title = 'Team Members';
require __DIR__ . '/partials/header.php';
?>
<div class="container" style="width:min(900px, calc(100% - 48px)); padding-bottom:60px;">
  <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:20px;">
    <h2 style="margin:0;">Team Members</h2>
    <a class="btn btn-primary" href="<?= e(url_path('/admin/team_edit.php')) ?>">+ Add Member</a>
  </div>

  <?php if (empty($team)): ?>
    <div class="notice" style="margin-top:14px;">No team members yet. Click <strong>+ Add Member</strong> to get started.</div>
  <?php else: ?>
  <div class="panel" style="overflow:auto;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
      <thead>
        <tr style="text-align:left; border-bottom:1px solid var(--border);">
          <th style="padding:10px; width:60px;">Photo</th>
          <th style="padding:10px;">Name</th>
          <th style="padding:10px;">Role</th>
          <th style="padding:10px;">Order</th>
          <th style="padding:10px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($team as $member): ?>
          <tr style="border-bottom:1px solid var(--border);">
            <td style="padding:10px;">
              <?php if (!empty($member['photo'])): ?>
                <img src="<?= e($member['photo']) ?>" alt="<?= e($member['name']) ?>"
                     style="width:44px; height:44px; object-fit:cover; border-radius:50%; display:block;">
              <?php else: ?>
                <div style="width:44px; height:44px; border-radius:50%; background:var(--gray-200); display:flex; align-items:center; justify-content:center; font-size:18px;">👤</div>
              <?php endif; ?>
            </td>
            <td style="padding:10px; font-weight:600;"><?= e($member['name']) ?></td>
            <td style="padding:10px; color:var(--muted);"><?= e($member['role']) ?></td>
            <td style="padding:10px;"><?= e((string)($member['order'] ?? '—')) ?></td>
            <td style="padding:10px; white-space:nowrap;">
              <a class="btn btn-secondary"
                 href="<?= e(url_path('/admin/team_edit.php?id=' . urlencode($member['id']))) ?>">Edit</a>
              <form method="post" style="display:inline;"
                    onsubmit="return confirm('Delete <?= e(addslashes($member['name'])) ?>? This cannot be undone.');">
                <?= csrf_field() ?>
                <input type="hidden" name="delete_id" value="<?= e($member['id']) ?>">
                <button type="submit" class="btn btn-ghost"
                        style="color:#c0392b; border-color:#c0392b;">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>

  <div class="notice" style="margin-top:14px;">
    Team members are stored in <code>data/team.json</code> and displayed on the <a href="<?= e(url_path('/about.php')) ?>" target="_blank" rel="noopener">About page</a>.
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
