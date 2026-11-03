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
$seoTitle = 'Clinical review draft | Dr. Ritu Aurora';
$seoDescription = 'This page is an outline from the approved SEO blueprint. Patient-facing copy is withheld until clinical review.';
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / <a href="<?= APP_URL ?>/#treatments">Specialist topics</a> / Review draft</div>
    <h1><?= e($page['h1']) ?></h1>
    <p>Blueprint outline only — this page is not medical advice and is not ready for publication.</p>
  </div>
</section>
<section class="section">
  <div class="container" style="max-width:1000px">
    <div class="card" style="border-left:5px solid var(--gold);margin-bottom:30px">
      <strong>Clinical review required</strong>
      <p style="margin:8px 0 0">The spreadsheet does not contain approved article copy for this page. The section headings are shown for review; factual details and patient guidance are intentionally withheld.</p>
      <p style="margin:8px 0 0"><strong>Target length:</strong> <?= e($page['words']) ?> words · <strong>Pending facts:</strong> <?= e($page['facts']) ?></p>
    </div>
    <div class="grid-2">
      <?php foreach ($page['outline'] as $index => $heading): ?>
      <section class="card">
        <span class="date">Section <?= sprintf('%02d', $index + 1) ?></span>
        <h2 style="font-size:1.12rem;margin-top:8px"><?= e($heading) ?></h2>
        <p>Approved copy required before this section can be published.</p>
      </section>
      <?php endforeach; ?>
    </div>
    <?php if (!empty($page['internal']) || !empty($page['external'])): ?>
    <section class="section" style="padding-bottom:0">
      <h2 class="section-title">Blueprint links</h2>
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
      <a class="btn btn-gold" href="<?= e(visionplus_booking_url('blueprint-' . slugify($path))) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="blueprint-page">Book at Vision Plus</a>
    </div>
  </div>
</section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
