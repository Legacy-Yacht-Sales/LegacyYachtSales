<?php
require_once __DIR__ . '/../lib/functions.php';
ensure_session();

// Verify CSRF token to prevent forced-logout attacks.
// Accept token via POST (form) or GET query string (link).
$token     = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';
$expected  = $_SESSION['csrf_token'] ?? '';
if ($expected === '' || !hash_equals($expected, $token)) {
    // Invalid token — redirect back to admin without logging out
    header('Location: ' . url_path('/admin/listings.php'));
    exit;
}

$_SESSION = [];
session_destroy();
header('Location: ' . url_path('/admin/login.php'));
exit;
