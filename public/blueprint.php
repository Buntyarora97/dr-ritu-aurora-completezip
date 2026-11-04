<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';

$path = (string)($_GET['blueprint_path'] ?? '');
$page = blueprint_page_for_path($path);
if (!$page) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageNoindex = true;
$pageNeedsClinicalReview = true;
$useLongFormStyles = true;
$seoTitle = 'Eye Care Information | Dr. Ritu Aurora';
$seoDescription = 'Learn about eye-care services and contact Vision Plus Eye Centre for current availability and personalised guidance.';
$longFormRelated = [];
foreach (($page['internal'] ?? []) as $label => $url) {
    $longFormRelated[] = ['label' => (string)$label, 'url' => (string)$url];
}
foreach (($page['external'] ?? []) as $label => $url) {
    $longFormRelated[] = ['label' => (string)$label, 'url' => (string)$url, 'external' => true];
}
$longForm = [
    'title' => (string)$page['h1'],
    'intro' => (string)($page['intro'] ?? 'Information about this area of eye care is being prepared. Contact the clinic for current services and personalised guidance.'),
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => '/'],
        ['label' => 'Specialist topics', 'url' => '/#treatments'],
        ['label' => 'More information'],
    ],
    'sections' => is_array($page['sections'] ?? null) ? $page['sections'] : [],
    'related' => $longFormRelated,
    'faqs' => is_array($page['faqs'] ?? null) ? $page['faqs'] : [],
    'costEstimate' => is_array($page['costEstimate'] ?? null) ? $page['costEstimate'] : null,
    'notice' => [
        'title' => 'Need information about this service?',
        'body' => 'Please contact Vision Plus Eye Centre to confirm current availability and discuss what may be appropriate for you.',
    ],
    'disclaimer' => (string)($page['disclaimer'] ?? ''),
    'cta' => [
        'title' => 'Book through Vision Plus',
        'body' => 'Dr. Aurora’s clinic availability is confirmed by the Vision Plus appointment team.',
        'label' => 'Book at Vision Plus',
        'url' => visionplus_booking_url('specialist-' . slugify($path)),
        'trackingEvent' => 'booking_start',
        'trackingSource' => 'specialist-page',
    ],
];
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<?php require dirname(__DIR__) . '/app/views/public-long-form.php'; ?>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
