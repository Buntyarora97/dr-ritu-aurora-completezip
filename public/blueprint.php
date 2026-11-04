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
$seoTitle = 'Eye Care Information | Dr. Ritu Aurora';
$seoDescription = 'Learn about eye-care services and contact Vision Plus Eye Centre for current availability and personalised guidance.';
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / <a href="<?= APP_URL ?>/#treatments">Specialist topics</a> / More information</div>
    <h1><?= e($page['h1']) ?></h1>
    <p>Information about this area of eye care is being prepared. Contact the clinic for current services and personalised guidance.</p>
  </div>
</section>
<section class="section">
  <div class="container" style="max-width:1000px">
    <div class="card" style="border-left:5px solid var(--gold);margin-bottom:30px">
      <strong>Need information about this service?</strong>
      <p style="margin:8px 0 0">Please contact Vision Plus Eye Centre to confirm current availability and discuss what may be appropriate for you.</p>
    </div>
    <?php if (!empty($page['internal']) || !empty($page['external'])): ?>
    <section class="section" style="padding-bottom:0">
      <h2 class="section-title">Related information</h2>
      <div class="grid-2">
        <?php foreach (($page['internal'] ?? []) as $label => $url): ?>
        <a class="card" href="<?= APP_URL . e($url) ?>"><?= e($label) ?> <span class="link">→</span></a>
        <?php endforeach; ?>
        <?php foreach (($page['external'] ?? []) as $label => $url): ?>
        <a class="card" href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer"><?= e($label) ?> <span class="link">↗</span></a>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>
    <div class="band" style="margin-top:36px">
      <div>
        <h2>Book through Vision Plus</h2>
        <p>Dr. Aurora’s clinic availability is confirmed by the Vision Plus appointment team.</p>
      </div>
      <a class="btn btn-gold" href="<?= e(visionplus_booking_url('specialist-' . slugify($path))) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="specialist-page">Book at Vision Plus</a>
    </div>
  </div>
</section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
