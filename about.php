<?php
$page_title = "About \u2014 Legacy Yacht Sales";
require __DIR__ . '/partials/header.php';
$team = load_json(team_path(), []);
usort($team, fn($a, $b) => (int)($a['order'] ?? 0) <=> (int)($b['order'] ?? 0));
?>

<section class="section">
  <div class="container">
    <h2>About</h2>
    <p class="lead">A premium brokerage experience built around clarity, verified data, and respectful communication.</p>

    <div class="split">
      <div class="panel">
        <h3>Mission</h3>
        <p>Replace this text with your real story. The goal: make visitors trust you in 30 seconds without feeling “sold to.”</p>
        <p>Suggested proof points to add:</p>
        <ul class="small">
          <li>Years in business</li>
          <li>Boats sold</li>
          <li>Average days to sell (only if true)</li>
          <li>Certifications / memberships</li>
        </ul>
      </div>

      <div class="panel">
        <h3>Team</h3>
        <?php if (empty($team)): ?>
          <p class="small">No team members added yet.</p>
        <?php else: ?>
        <div class="grid" style="grid-template-columns: repeat(2,1fr); gap:12px; margin-top:10px;">
          <?php foreach ($team as $member): ?>
            <div class="card" style="box-shadow:none;">
              <div class="card-img">
                <?php if (!empty($member['photo'])): ?>
                  <img src="<?= e($member['photo']) ?>" alt="<?= e($member['name']) ?> photo"
                       style="width:100%; height:180px; object-fit:cover;">
                <?php else: ?>
                  <img src="<?= e(url_path('/assets/img/placeholder-boat.svg')) ?>"
                       alt="<?= e($member['name']) ?> placeholder photo">
                <?php endif; ?>
              </div>
              <div class="card-body">
                <div class="card-title"><?= e($member['name']) ?></div>
                <div class="small"><?= e($member['role']) ?></div>
                <?php if (!empty($member['bio'])): ?>
                  <p class="small" style="margin-top:6px; color:var(--muted);"><?= e($member['bio']) ?></p>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="panel" style="margin-top:18px">
      <h3>Why trust us</h3>
      <div class="feature-row" style="grid-template-columns: repeat(3, 1fr);">
        <div class="feature">
          <h3>Standardized listings</h3>
          <p>Consistent fields help buyers compare quickly and reduce surprises.</p>
        </div>
        <div class="feature">
          <h3>Professional media</h3>
          <p>Large, sharp images with consistent cropping (16:10 recommended).</p>
        </div>
        <div class="feature">
          <h3>Clear next steps</h3>
          <p>Each page guides visitors toward the next action: browse, inquire, or list.</p>
        </div>
      </div>

      <div style="margin-top:14px">
        <a class="btn btn-primary" href="<?= e(url_path('/contact.php')) ?>">Contact us</a>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
