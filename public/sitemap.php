<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
header('Content-Type: application/xml; charset=utf-8');
$host = strtolower(preg_replace('/:\d+$/', '', (string)($_SERVER['HTTP_HOST'] ?? '')));
$isFinalHost = in_array($host, ['drrituaurora.com', 'www.drrituaurora.com'], true);
$clinicalApproved = setting('clinical_content_approved') === '1';
$legalApproved = setting('legal_content_approved') === '1';
$blueprintFaqs = seo_blueprint()['faqs'];
$homeQuestions = array_values(array_filter($blueprintFaqs, static fn(array $faq): bool => str_contains($faq['page'], 'Home')));
$approvedHomeQuestions = array_unique(array_map(
    static fn(array $faq): string => strtolower(trim((string)$faq['question'])),
    faqs_for('homepage')
));
$approvedFaqQuestions = array_unique(array_map(
    static fn(array $faq): string => strtolower(trim((string)$faq['question'])),
    all_approved_faqs()
));
$urls = [];
if ($isFinalHost) {
    if ($clinicalApproved) {
        $urls[] = '/about/';
        if (count($approvedHomeQuestions) >= count($homeQuestions)) { $urls[] = '/'; }
        if (count($approvedFaqQuestions) >= count($blueprintFaqs)) { $urls[] = '/faq/'; }
    }
    $urls[] = '/contact/';
    if ($legalApproved) { $urls[] = '/privacy-policy/'; $urls[] = '/medical-disclaimer/'; }
}
$urls = array_values(array_unique($urls));
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo '  <url><loc>' . htmlspecialchars(site_origin() . $u, ENT_XML1) . '</loc><changefreq>weekly</changefreq></url>' . "\n";
}
echo '</urlset>';
