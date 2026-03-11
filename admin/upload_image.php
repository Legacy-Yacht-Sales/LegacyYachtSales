<?php
/**
 * AJAX image upload endpoint for listing gallery.
 * Accepts: POST multipart/form-data with field "file"
 * Returns: JSON { ok: true, path: "/assets/img/listings/filename.jpg" }
 *       or JSON { ok: false, error: "..." }
 */
require_once __DIR__ . '/../lib/functions.php';
require_admin();

header('Content-Type: application/json; charset=utf-8');

// Only accept POST
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

// Check file was sent
if (empty($_FILES['file']) || $_FILES['file']['error'] === UPLOAD_ERR_NO_FILE) {
    echo json_encode(['ok' => false, 'error' => 'No file received']);
    exit;
}

$file = $_FILES['file'];

// Check for upload errors
if ($file['error'] !== UPLOAD_ERR_OK) {
    $upload_errors = [
        UPLOAD_ERR_INI_SIZE   => 'File exceeds server upload limit',
        UPLOAD_ERR_FORM_SIZE  => 'File exceeds form size limit',
        UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded',
        UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
        UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
        UPLOAD_ERR_EXTENSION  => 'Upload blocked by server extension',
    ];
    $msg = $upload_errors[$file['error']] ?? 'Unknown upload error';
    echo json_encode(['ok' => false, 'error' => $msg]);
    exit;
}

// Validate file size (max 15MB)
$max_bytes = 15 * 1024 * 1024;
if ($file['size'] > $max_bytes) {
    echo json_encode(['ok' => false, 'error' => 'File too large. Maximum size is 15 MB.']);
    exit;
}

// Validate MIME type using finfo (not just extension)
$allowed_mime = [
    'image/jpeg' => 'jpg',
    'image/jpg'  => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    'image/gif'  => 'gif',
    'image/heic' => 'jpg',  // HEIC → save as jpg
];

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime  = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!array_key_exists($mime, $allowed_mime)) {
    echo json_encode(['ok' => false, 'error' => 'Invalid file type. Allowed: JPG, PNG, WebP, GIF.']);
    exit;
}

$ext = $allowed_mime[$mime];

// Ensure upload directory exists
$upload_dir  = __DIR__ . '/../assets/img/listings/';
$upload_path = realpath(__DIR__ . '/../assets/img') . DIRECTORY_SEPARATOR . 'listings' . DIRECTORY_SEPARATOR;

if (!is_dir($upload_dir)) {
    if (!mkdir($upload_dir, 0755, true)) {
        echo json_encode(['ok' => false, 'error' => 'Could not create upload directory']);
        exit;
    }
}

// Generate a unique, safe filename
$filename = 'listing_' . date('Ymd') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
$dest     = $upload_dir . $filename;

// Move uploaded file
if (!move_uploaded_file($file['tmp_name'], $dest)) {
    echo json_encode(['ok' => false, 'error' => 'Failed to save file. Check directory permissions.']);
    exit;
}

// Return the web-accessible path
$web_path = '/assets/img/listings/' . $filename;

echo json_encode(['ok' => true, 'path' => $web_path]);
