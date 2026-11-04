<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
$slug = (string)($_GET['slug'] ?? '');
$guide = seo_blueprint()['guides'][$slug] ?? null;
if (!is_array($guide)) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}
$pageNoindex = true;
$pageNeedsClinicalReview = true;
$useLongFormStyles = true;
$seoTitle = 'Eye Health Guide | Dr. Ritu Aurora';
$seoDescription = 'Eye health information from Dr. Ritu Aurora and Vision Plus Eye Centre, Noida.';
$longForm = [
    'title' => (string)$guide['title'],
    'intro' => (string)($guide['intro'] ?? 'Information on this topic is being prepared. For current advice, please speak with an eye-care professional.'),
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => '/'],
        ['label' => 'Patient Guides', 'url' => '/patient-guides/'],
        ['label' => 'Guide'],
    ],
    'sections' => is_array($guide['sections'] ?? null) ? $guide['sections'] : [],
    'related' => [
        ['label' => (string)($guide['parent'][0] ?? 'Related topic'), 'url' => (string)($guide['parent'][1] ?? '')],
        ['label' => (string)($guide['clinic'][0] ?? 'Vision Plus information'), 'url' => (string)($guide['clinic'][1] ?? ''), 'external' => true],
    ],
    'faqs' => is_array($guide['faqs'] ?? null) ? $guide['faqs'] : [],
    'costEstimate' => is_array($guide['costEstimate'] ?? null) ? $guide['costEstimate'] : null,
    'notice' => [
        'title' => 'More information is coming soon',
        'body' => 'For guidance about your own eye health or to ask about this topic, please contact Vision Plus Eye Centre.',
    ],
    'disclaimer' => (string)($guide['disclaimer'] ?? ''),
    'cta' => [
        'title' => 'Speak with Vision Plus',
        'body' => 'For guidance about your own eye health, please speak with an eye-care professional.',
        'label' => 'Book at Vision Plus',
        'url' => visionplus_booking_url('patient-guide-' . $slug),
        'trackingEvent' => 'booking_start',
        'trackingSource' => 'patient-guide',
    ],
];
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<?php require dirname(__DIR__) . '/app/views/public-long-form.php'; ?>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
