<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';

$relative = (string)($_GET['f'] ?? '');
if (!preg_match('~^(?:[a-zA-Z0-9_-]+/)*[a-f0-9]{24}\.(?:jpg|png|webp)$~i', $relative)) {
    http_response_code(404);
    exit;
}

$base = realpath(UPLOAD_DIR);
$file = realpath(UPLOAD_DIR . '/' . $relative);
if (!$base || !$file || !is_file($file) || !str_starts_with($file, $base . DIRECTORY_SEPARATOR)) {
    http_response_code(404);
    exit;
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file);
$allowed = ['image/jpeg', 'image/png', 'image/webp'];
if (!in_array($mime, $allowed, true)) {
    http_response_code(415);
    exit;
}

header('Content-Type: ' . $mime);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: public, max-age=86400');
header('Content-Length: ' . filesize($file));
readfile($file);
