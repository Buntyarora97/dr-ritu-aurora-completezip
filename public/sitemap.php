<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
header('Content-Type: application/xml; charset=utf-8');
$urls = [
    '/',
    '/about-dr-ritu-aurora',
    '/qualifications',
    '/achievements',
    '/treatments',
    '/eye-conditions',
    '/diagnostics',
    '/patient-resources',
    '/videos.php',
    '/gallery.php',
    '/research',
    '/blog',
    '/book-appointment',
    '/locations.php',
    '/contact.php',
    '/faq.php',
    '/privacy.php',
    '/disclaimer.php',
    '/terms.php',
];
foreach (db()->query("SELECT slug FROM treatments WHERE status='published' AND medical_reviewer IS NOT NULL AND medical_reviewed_at IS NOT NULL AND source_references IS NOT NULL") as $r) { $urls[] = '/treatments/' . rawurlencode($r['slug']); }
foreach (db()->query("SELECT slug FROM eye_conditions WHERE status='published' AND medical_reviewer IS NOT NULL AND medical_reviewed_at IS NOT NULL AND source_references IS NOT NULL") as $r) { $urls[] = '/eye-conditions/' . rawurlencode($r['slug']); }
foreach (db()->query("SELECT slug FROM blog_posts WHERE status='published' AND medical_reviewer IS NOT NULL AND medical_reviewed_at IS NOT NULL AND source_references IS NOT NULL") as $r) { $urls[] = '/blog/' . rawurlencode($r['slug']); }
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo '  <url><loc>' . htmlspecialchars(site_origin() . $u, ENT_XML1) . '</loc><changefreq>weekly</changefreq></url>' . "\n";
}
echo '</urlset>';
