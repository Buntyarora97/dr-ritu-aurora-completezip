<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
require_once dirname(__DIR__) . '/app/core/docx-pages.php';

$route = (string)($_GET['docx_path'] ?? '/');
$docxPage = docx_page_for_route($route);
if (!$docxPage) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$isDocxLegalPage = in_array($route, ['/privacy/', '/disclaimer/'], true);
$docxPageFaqs = docx_page_faqs(is_array($docxPage['nodes'] ?? null) ? $docxPage['nodes'] : []);
$pageFaqSchemaItems = $isDocxLegalPage ? [] : $docxPageFaqs;
$pageStructuredType = match ($route) {
    '/' => 'ProfilePage',
    '/about-dr-ritu-aurora/' => 'ProfilePage',
    '/contact-dr-ritu-aurora-noida/' => 'ContactPage',
    '/patient-guides/' => 'CollectionPage',
    '/privacy/', '/disclaimer/' => 'WebPage',
    default => 'WebPage',
};
$pageHtmlLang = in_array($route, [
    '/motiyabind-ka-operation-noida/',
    '/chashma-hatane-ka-operation-noida/',
    '/patient-guides/motiyabind-kab-karayen/',
], true) ? 'hi' : 'en-IN';
$useLongFormStyles = true;
$longForm = ['breadcrumbs' => docx_page_breadcrumbs($docxPage)];
$docxLocations = official_clinic_locations();
if ($route === '/patient-guides/') {
    $guides = seo_blueprint()['guides'];
    foreach (docx_site_pages() as $guidePage) {
        $guideRoute = (string)($guidePage['route'] ?? '');
        if (str_starts_with($guideRoute, '/patient-guides/') && $guideRoute !== '/patient-guides/') {
            $guideSlug = trim(substr($guideRoute, strlen('/patient-guides/')), '/');
            $guides[$guideSlug] = ['title' => (string)($guidePage['h1'] ?? $guideSlug)];
        }
    }
}
$seoTitle = str_replace(['—', '–'], '-', (string)($docxPage['metaTitle'] ?? 'Dr. Ritu Aurora | Vision Plus Eye Centre'));
$seoDescription = str_replace(['—', '–'], '-', (string)($docxPage['metaDescription'] ?? 'Dr. Ritu Aurora at Vision Plus Eye Centre, Noida.'));
$docxHeroImage = docx_page_hero_image($docxPage);
if ($docxPageFaqs) {
    $pageFaqSchemaItems = array_map(static fn(array $faq): array => [
        'question' => docx_schema_plain_text((string)$faq['question']),
        'answer' => docx_schema_plain_text((string)$faq['answer']),
    ], $pageFaqSchemaItems);
}

if ($route === '/') {
    define('DOCX_HOME_RENDER', true);
    require __DIR__ . '/home-template.php';
    return;
}

require dirname(__DIR__) . '/app/views/public-header.php';
require dirname(__DIR__) . '/app/views/docx-page.php';
require dirname(__DIR__) . '/app/views/public-footer.php';
