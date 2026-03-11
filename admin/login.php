<?php
require_once __DIR__ . '/../lib/functions.php';
send_security_headers();
$cfg = site_config();
ensure_session();

// If already logged in, go to Listings
if (is_admin()) {
  header('Location: ' . url_path('/admin/listings.php'));
  exit;
}

$err = '';
if (post_json_ok()) {
  // 1. Verify CSRF token
  verify_csrf();

  // 2. Check brute-force lockout before doing anything else
  $err = check_brute_force();

  if ($err === '') {
    $user = trim($_POST['user'] ?? '');
    $pass = trim($_POST['pass'] ?? '');

    if ($user === ($cfg['admin_user'] ?? '') && verify_password($pass, $cfg['admin_pass_hash'] ?? '')) {
      // Successful login — clear attempts, regenerate session ID to prevent fixation
      clear_login_attempts();
      session_regenerate_id(true);
      $_SESSION['admin_logged_in'] = true;
      header('Location: ' . url_path('/admin/listings.php'));
      exit;
    } else {
      // Record the failure and show a generic error
      record_failed_login();
      // Re-check in case this attempt triggered a lockout
      $lockErr = check_brute_force();
      $err = $lockErr !== '' ? $lockErr : 'Invalid username or password.';
    }
  }
}

$admin_title = 'Log in';
require __DIR__ . '/partials/header.php';
?>
<div class="container" style="width:min(680px, calc(100% - 48px));">
  <h2 style="margin-top:0;">Admin Login</h2>
  

  <?php if ($err): ?><div class="notice warn"><?= e($err) ?></div><?php endif; ?>

  <div class="panel" style="margin-top:12px;">
    <form class="form" method="post">
      <?= csrf_field() ?>
      <div class="field light">
        <label for="user">Username</label>
        <input id="user" class="input" name="user" required autocomplete="username">
      </div>
      <div class="field light" style="margin-top:14px;">
        <label for="pass">Password</label>
        <input id="pass" class="input" name="pass" type="password" required autocomplete="current-password">
      </div>
      <div style="margin-top:20px;">
        <button class="btn btn-primary" type="submit">Log in</button>
      </div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>