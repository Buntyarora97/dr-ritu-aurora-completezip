<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
header('Content-Type: application/xml; charset=utf-8');
$urls = ['/','/about-dr-ritu-aurora.php','/treatments.php','/conditions.php','/blog.php','/appointment.php','/locations.php','/contact.php','/faq.php'];
foreach (db()->query("SELECT slug FROM treatments WHERE status='published'") as $r) { $urls[] = '/treatment.php?slug=' . $r['slug']; }
foreach (db()->query("SELECT slug FROM eye_conditions WHERE status='published'") as $r) { $urls[] = '/condition.php?slug=' . $r['slug']; }
foreach (db()->query("SELECT slug FROM blog_posts WHERE status='published'") as $r) { $urls[] = '/article.php?slug=' . $r['slug']; }
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo '  <url><loc>' . htmlspecialchars(APP_URL . $u, ENT_XML1) . '</loc><changefreq>weekly</changefreq></url>' . "\n";
}
echo '</urlset>';
