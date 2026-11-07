<?php
declare(strict_types=1);

$root = realpath(dirname(__DIR__));
$public = $root . '/public';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = is_string($path) ? rawurldecode($path) : '/';
$normalizedPath = rtrim($path, '/') ?: '/';

$notFound = static function () use ($public): never {
    http_response_code(404);
    require $public . '/404.php';
    exit;
};

if (str_contains($path, "\0") || preg_match('~(?:^|/)\.\.(?:/|$)~', $path) || str_starts_with($path, '/public/')) {
    $notFound();
}

$mappedScript = null;
$docPageRoute = $normalizedPath === '/' ? '/' : rtrim($normalizedPath, '/') . '/';
$docPageRoutes = require $root . '/app/data/docx-page-routes.php';
if (in_array($docPageRoute, $docPageRoutes, true)) {
    $_GET['docx_path'] = $docPageRoute;
    $mappedScript = '/docx-page.php';
}

if ($mappedScript !== null) {
    // Routed from the current Word content document.
} elseif ($normalizedPath === '/robots.txt') {
    $mappedScript = '/robots.php';
} elseif ($normalizedPath === '/sitemap.xml') {
    $mappedScript = '/sitemap.php';
} elseif (preg_match('~^/patient-guides/([a-z0-9-]+)$~', $normalizedPath, $matches)) {
    $_GET['slug'] = $matches[1];
    $mappedScript = '/guide.php';
} elseif (preg_match('~^/treatments/([a-z0-9-]+)$~', $normalizedPath, $matches)) {
    $_GET['slug'] = $matches[1];
    $mappedScript = '/treatment.php';
} elseif (preg_match('~^/eye-conditions/([a-z0-9-]+)$~', $normalizedPath, $matches)) {
    $_GET['slug'] = $matches[1];
    $mappedScript = '/condition.php';
} elseif (preg_match('~^/blog/([a-z0-9-]+)$~', $normalizedPath, $matches)) {
    $_GET['slug'] = $matches[1];
    $mappedScript = '/article.php';
} else {
    $cleanPages = [
        '/about' => '/about-dr-ritu-aurora.php',
        '/about-dr-ritu-aurora' => '/about-dr-ritu-aurora.php',
        '/faq' => '/faq.php',
        '/contact' => '/contact.php',
        '/book-appointment' => '/appointment.php',
        '/privacy-policy' => '/privacy.php',
        '/medical-disclaimer' => '/disclaimer.php',
        '/patient-guides' => '/patient-guides.php',
        '/qualifications' => '/education.php',
        '/professional-experience' => '/professional-experience.php',
        '/treatments' => '/treatments.php',
        '/conditions' => '/conditions.php',
        '/eye-conditions' => '/conditions.php',
        '/diagnostics' => '/diagnostic-tests.php',
        '/patient-resources' => '/patient-resources.php',
        '/locations' => '/locations.php',
        '/research' => '/research.php',
        '/achievements' => '/achievements.php',
        '/education' => '/education.php',
        '/blog' => '/blog.php',
        '/blogs' => '/blog.php',
        '/media-gallery' => '/gallery.php',
        '/gallery' => '/gallery.php',
        '/videos' => '/videos.php',
        '/terms' => '/terms.php',
    ];
    $mappedScript = $cleanPages[$normalizedPath] ?? null;
    if ($mappedScript === null && preg_match('~^/([a-z0-9-]+)$~', $normalizedPath, $matches)) {
        $blueprint = require $root . '/app/data/seo-blueprint.php';
        if (isset($blueprint['pages'][$matches[1]])) {
            $_GET['blueprint_path'] = '/' . $matches[1] . '/';
            $mappedScript = '/blueprint.php';
        }
    }
}

if ($normalizedPath === '/admin') {
    $path = '/admin/login.php';
}

if (str_starts_with($path, '/admin/')) {
    $relative = substr($path, 1);
    if (str_starts_with(basename($relative), '_') || str_starts_with(basename($relative), '.')) {
        $notFound();
    }
    $file = realpath($root . '/' . $relative);
    $adminRoot = realpath($root . '/admin');
    if (!$file || !$adminRoot || !str_starts_with($file, $adminRoot . DIRECTORY_SEPARATOR) || !is_file($file)) {
        $notFound();
    }
} else {
    $relative = ltrim($mappedScript ?? $path, '/');
    $file = realpath($public . '/' . $relative);
    if ($path === '/' && $mappedScript === null) {
        $file = realpath($public . '/index.php');
    }
    if (!$file || !str_starts_with($file, realpath($public) . DIRECTORY_SEPARATOR) || !is_file($file)) {
        $notFound();
    }
}

$extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
if ($extension === 'php') {
    $_SERVER['SCRIPT_FILENAME'] = $file;
    $_SERVER['SCRIPT_NAME'] = $path;
    $_SERVER['PHP_SELF'] = $path;
    require $file;
    exit;
}

$mimeTypes = [
    'css' => 'text/css; charset=utf-8',
    'js' => 'application/javascript; charset=utf-8',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'webp' => 'image/webp',
    'gif' => 'image/gif',
    'svg' => 'image/svg+xml',
    'ico' => 'image/x-icon',
    'woff' => 'font/woff',
    'woff2' => 'font/woff2',
    'xml' => 'application/xml; charset=utf-8',
    'txt' => 'text/plain; charset=utf-8',
    'pdf' => 'application/pdf',
];
header('X-Content-Type-Options: nosniff');
header('Content-Type: ' . ($mimeTypes[$extension] ?? 'application/octet-stream'));
header('Content-Length: ' . (string)filesize($file));
readfile($file);
