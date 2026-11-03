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
$seoTitle = 'Clinical review draft | Dr. Ritu Aurora';
$seoDescription = 'This patient guide is an outline only and is not published medical advice.';
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / <a href="<?= APP_URL ?>/patient-guides/">Patient Guides</a> / Review draft</div>
  <h1><?= e($guide['title']) ?></h1>
  <p>Patient guide outline — full article copy is withheld until clinical review.</p>
</div></section>
<section class="section"><div class="container" style="max-width:900px">
  <div class="card" style="border-left:5px solid var(--gold)">
    <strong>Not ready for publication</strong>
    <p>The blueprint specifies a target of <?= e($guide['words']) ?> words, but does not include the full article. The clinic must provide and approve the copy before this guide can be published or indexed.</p>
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
