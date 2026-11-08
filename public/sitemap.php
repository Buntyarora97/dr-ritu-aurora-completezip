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
$blueprintPages = seo_blueprint()['pages'];
$guidePages = seo_blueprint()['guides'];
$docxRoutes = require dirname(__DIR__) . '/app/data/docx-page-routes.php';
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
        $urls = [
            '/about/',
            '/contact/',
            '/locations/',
            '/qualifications/',
            '/professional-experience/',
            '/achievements/',
            '/research/',
            '/teaching-and-talks/',
            '/community-eye-camps/',
            '/patient-guides/',
            '/patient-resources/',
            '/treatments/',
        ];
        foreach (array_keys($blueprintPages) as $slug) {
            $urls[] = '/' . trim((string)$slug, '/') . '/';
        }
        foreach (array_keys($guidePages) as $slug) {
            $urls[] = '/patient-guides/' . trim((string)$slug, '/') . '/';
        }
        foreach ($docxRoutes as $route) {
            if (!in_array($route, ['/privacy/', '/disclaimer/'], true)) {
                $urls[] = $route;
            }
        }
        if (count($approvedHomeQuestions) >= count($homeQuestions) || in_array('/', $docxRoutes, true)) { $urls[] = '/'; }
        if (count($approvedFaqQuestions) >= count($blueprintFaqs)) { $urls[] = '/faq/'; }

        $conditions = published('eye_conditions');
        if ($conditions) {
            $urls[] = '/eye-conditions/';
            foreach ($conditions as $condition) {
                if (!empty($condition['slug'])) {
                    $urls[] = '/eye-conditions/' . trim((string)$condition['slug'], '/') . '/';
                }
            }
        }

        $tests = published('diagnostic_tests');
        if ($tests) {
            $urls[] = '/diagnostics/';
        }

        $treatments = published('treatments');
        foreach ($treatments as $treatment) {
            if (!empty($treatment['slug'])) {
                $urls[] = '/treatments/' . trim((string)$treatment['slug'], '/') . '/';
            }
        }

        $posts = published('blog_posts');
        if ($posts) {
            $urls[] = '/blogs/';
            foreach ($posts as $post) {
                if (!empty($post['slug'])) {
                    $urls[] = '/blog/' . trim((string)$post['slug'], '/') . '/';
                }
            }
        }
    }
    if ($legalApproved) {
        $urls[] = '/privacy-policy/';
        $urls[] = '/medical-disclaimer/';
        $urls[] = '/terms/';
        $urls[] = '/privacy/';
        $urls[] = '/disclaimer/';
    }
}
$urls = array_values(array_unique($urls));
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo '  <url><loc>' . htmlspecialchars(site_origin() . $u, ENT_XML1) . '</loc></url>' . "\n";
}
echo '</urlset>';
