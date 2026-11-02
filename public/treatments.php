<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/views/public-header.php';
$cats = db()->query("SELECT * FROM treatment_categories ORDER BY sort_order")->fetchAll();
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Treatments</div>
  <h1>Eye Treatments in Noida</h1>
  <p>Cataract surgery, premium lens options, LASIK, ICL and comprehensive eye care — personally provided by Dr. Ritu Aurora or the wider Vision Plus team, clearly attributed on every page.</p>
</div></section>
<?php foreach ($cats as $cat):
  $st = db()->prepare("SELECT * FROM treatments WHERE category_id=? AND status='published' ORDER BY sort_order");
  $st->execute([$cat['id']]); $items = $st->fetchAll();
  if (!$items) continue; ?>
<section class="section <?= $cat['sort_order'] % 2 ? 'soft' : '' ?>">
  <div class="container">
    <span class="eyebrow"><?= e($cat['name']) ?></span>
    <h2 class="section-title" style="margin-bottom:30px"><?= e($cat['name']) ?></h2>
    <div class="grid-3">
      <?php foreach ($items as $t): ?>
      <a class="card" href="<?= APP_URL ?>/treatment.php?slug=<?= e($t['slug']) ?>" style="color:inherit">
        <span class="ic">👁</span><h3><?= e($t['title']) ?></h3><p><?= e($t['summary']) ?></p><span class="link">Learn more →</span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endforeach; ?>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
