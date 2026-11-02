<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/views/public-header.php';
$cats = db()->query("SELECT * FROM condition_categories ORDER BY sort_order")->fetchAll();
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Eye Conditions</div>
  <h1>Eye Conditions Library</h1>
  <p>Clear, medically reviewed explanations of common eye conditions — symptoms, causes, diagnosis and treatment options in plain English.</p>
</div></section>
<?php foreach ($cats as $cat):
  $st = db()->prepare("SELECT * FROM eye_conditions WHERE category_id=? AND status='published' ORDER BY sort_order");
  $st->execute([$cat['id']]); $items = $st->fetchAll();
  if (!$items) continue; ?>
<section class="section <?= $cat['sort_order'] % 2 ? 'soft' : '' ?>">
  <div class="container">
    <span class="eyebrow"><?= e($cat['name']) ?></span>
    <h2 class="section-title" style="margin-bottom:30px"><?= e($cat['name']) ?></h2>
    <div class="grid-3">
      <?php foreach ($items as $c): ?>
      <a class="card" href="<?= APP_URL ?>/condition.php?slug=<?= e($c['slug']) ?>" style="color:inherit">
        <span class="ic">🔍</span><h3><?= e($c['title']) ?></h3><p><?= e($c['summary']) ?></p><span class="link">Read more →</span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endforeach; ?>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
