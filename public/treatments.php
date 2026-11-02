<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/views/public-header.php';
$cats = db()->query("SELECT * FROM treatment_categories ORDER BY sort_order")->fetchAll();
$hasPublished = false;
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Treatments</div>
  <h1>Eye Treatments in Noida</h1>
  <p>Treatment information will appear here after clinical review and confirmation of current services by the clinic.</p>
</div></section>
<?php foreach ($cats as $cat):
  $st = db()->prepare("SELECT * FROM treatments WHERE category_id=? AND status='published' AND medical_reviewer IS NOT NULL AND medical_reviewed_at IS NOT NULL AND source_references IS NOT NULL ORDER BY sort_order");
  $st->execute([$cat['id']]); $items = $st->fetchAll();
  if (!$items) continue; ?>
<?php $hasPublished = true; ?>
<section class="section <?= $cat['sort_order'] % 2 ? 'soft' : '' ?>">
  <div class="container">
    <span class="eyebrow"><?= e($cat['name']) ?></span>
    <h2 class="section-title" style="margin-bottom:30px"><?= e($cat['name']) ?></h2>
    <div class="grid-3">
      <?php foreach ($items as $t): ?>
      <a class="card" href="<?= APP_URL ?>/treatments/<?= e($t['slug']) ?>" style="color:inherit">
        <span class="ic" aria-hidden="true">01</span><h3><?= e($t['title']) ?></h3><p><?= e($t['summary']) ?></p><span class="link">Learn more →</span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endforeach; ?>
<?php if (!$hasPublished): ?>
<section class="section">
  <div class="container">
    <div class="grid-3"><?php require dirname(__DIR__) . '/app/views/treatment-topic-cards.php'; ?></div>
    <p class="treatment-review-note">These are general information topics, not a list of confirmed procedures. The clinic can confirm current services; treatment suitability requires a clinical assessment.</p>
  </div>
</section>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
