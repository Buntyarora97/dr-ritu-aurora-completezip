<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/views/public-header.php';
$cats = db()->query("SELECT * FROM condition_categories ORDER BY sort_order")->fetchAll();
$hasPublished = false;
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Eye Conditions</div>
  <h1>Eye Conditions Library</h1>
  <p>General educational information about common eye conditions, symptoms, diagnosis and treatment options.</p>
</div></section>
<?php foreach ($cats as $cat):
  $st = db()->prepare("SELECT * FROM eye_conditions WHERE category_id=? AND status='published' AND medical_reviewer IS NOT NULL AND medical_reviewed_at IS NOT NULL AND source_references IS NOT NULL ORDER BY sort_order");
  $st->execute([$cat['id']]); $items = $st->fetchAll();
  if (!$items) continue; ?>
<?php $hasPublished = true; ?>
<section class="section <?= $cat['sort_order'] % 2 ? 'soft' : '' ?>">
  <div class="container">
    <span class="eyebrow"><?= e($cat['name']) ?></span>
    <h2 class="section-title" style="margin-bottom:30px"><?= e($cat['name']) ?></h2>
    <div class="grid-3">
      <?php foreach ($items as $c): ?>
      <a class="card" href="<?= APP_URL ?>/eye-conditions/<?= e($c['slug']) ?>" style="color:inherit">
        <span class="ic" aria-hidden="true">01</span><h3><?= e($c['title']) ?></h3><p><?= e($c['summary']) ?></p><span class="link">Read more →</span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endforeach; ?>
<?php if (!$hasPublished): ?><section class="section"><div class="container"><div class="card"><h2>Condition information is under clinical review</h2><p>Patient information will be published after medical review and source verification.</p></div></div></section><?php endif; ?>
<section class="section soft"><div class="container"><p class="medical-note">These pages provide general education and are not a substitute for a clinician’s review or personal medical advice.</p></div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
