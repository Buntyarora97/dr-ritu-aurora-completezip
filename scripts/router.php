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

$legacyRedirects = [
    '/about-dr-ritu-aurora' => '/about/',
    '/about-dr-ritu-aurora.php' => '/about/',
    '/locations' => '/contact/',
    '/locations.php' => '/contact/',
    '/treatments' => '/#treatments',
    '/conditions' => '/#treatments',
    '/treatments.php' => '/#treatments',
    '/conditions.php' => '/#treatments',
    '/education.php' => '/about/',
    '/achievements.php' => '/about/',
    '/research.php' => '/teaching-and-talks/',
    '/gallery.php' => '/community-eye-camps/',
    '/videos.php' => '/teaching-and-talks/',
    '/terms.php' => '/medical-disclaimer/',
    '/faq.php' => '/faq/',
    '/contact.php' => '/contact/',
    '/appointment.php' => '/book-appointment/',
    '/privacy.php' => '/privacy-policy/',
    '/disclaimer.php' => '/medical-disclaimer/',
    '/blog' => '/patient-guides/',
    '/blog.php' => '/patient-guides/',
    '/patient-resources' => '/patient-guides/',
    '/patient-resources.php' => '/patient-guides/',
    '/qualifications' => '/about/',
    '/professional-experience' => '/about/',
    '/achievements' => '/about/',
    '/media-gallery' => '/community-eye-camps/',
];
if (isset($legacyRedirects[$normalizedPath])) {
    header('Location: ' . $legacyRedirects[$normalizedPath], true, 301);
    exit;
}

$slashRoute = preg_match(
    '~^/(?:about|faq|contact|book-appointment|privacy-policy|medical-disclaimer|patient-guides|cataract-surgeon-noida|phaco-cataract-surgery-noida|complicated-cataract-surgery|paediatric-cataract-surgery|refractive-surgeon-noida|glaucoma-surgery-migs-noida|child-eye-specialist-noida|dry-eye-specialist-noida|myopia-management-children|second-opinion|community-eye-camps|teaching-and-talks)(?:/patient-guides/[a-z0-9-]+)?$~',
    $normalizedPath
) || preg_match('~^/patient-guides/[a-z0-9-]+$~', $normalizedPath);
if ($slashRoute && $path === $normalizedPath) {
    $query = (string)($_SERVER['QUERY_STRING'] ?? '');
    header('Location: ' . $normalizedPath . '/' . ($query !== '' ? '?' . $query : ''), true, 301);
    exit;
}

$mappedScript = null;
if ($normalizedPath === '/robots.txt') {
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
        '/faq' => '/faq.php',
        '/contact' => '/contact.php',
        '/book-appointment' => '/appointment.php',
        '/privacy-policy' => '/privacy.php',
        '/medical-disclaimer' => '/disclaimer.php',
        '/patient-guides' => '/patient-guides.php',
        '/qualifications' => '/education.php',
        '/professional-experience' => '/education.php',
        '/treatments' => '/treatments.php',
        '/eye-conditions' => '/conditions.php',
        '/diagnostics' => '/diagnostic-tests.php',
        '/patient-resources' => '/patient-resources.php',
        '/research' => '/research.php',
        '/achievements' => '/achievements.php',
        '/blog' => '/blog.php',
        '/book-appointment' => '/appointment.php',
        '/media-gallery' => '/gallery.php',
        '/gallery' => '/gallery.php',
        '/videos' => '/videos.php',
        '/research' => '/research.php',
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
    if ($path === '/') {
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
