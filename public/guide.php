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
$seoTitle = 'Eye Health Guide | Dr. Ritu Aurora';
$seoDescription = 'Eye health information from Dr. Ritu Aurora and Vision Plus Eye Centre, Noida.';
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / <a href="<?= APP_URL ?>/patient-guides/">Patient Guides</a> / Guide</div>
  <h1><?= e($guide['title']) ?></h1>
  <p>Information on this topic is being prepared. For current advice, please speak with an eye-care professional.</p>
</div></section>
<section class="section"><div class="container" style="max-width:900px">
  <div class="card" style="border-left:5px solid var(--gold)">
    <strong>More information is coming soon</strong>
    <p>For guidance about your own eye health or to ask about this topic, please contact Vision Plus Eye Centre.</p>
  </div>
  <div class="grid-2" style="margin-top:24px">
    <a class="card" href="<?= APP_URL . e($guide['parent'][1]) ?>"><strong>Related topic</strong><p><?= e($guide['parent'][0]) ?> →</p></a>
    <a class="card" href="<?= e($guide['clinic'][1]) ?>" target="_blank" rel="noopener noreferrer"><strong>Vision Plus information</strong><p><?= e($guide['clinic'][0]) ?> ↗</p></a>
  </div>
  <div class="center" style="margin-top:28px">
    <a class="btn btn-primary" href="<?= e(visionplus_booking_url('patient-guide-' . $slug)) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="patient-guide">Book at Vision Plus</a>
  </div>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
