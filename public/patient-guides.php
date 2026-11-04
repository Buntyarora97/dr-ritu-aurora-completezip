<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
$pageNoindex = true;
$pageNeedsClinicalReview = true;
$seoTitle = 'Eye Health Guides | Dr. Ritu Aurora';
$seoDescription = 'Explore eye health topics from Dr. Ritu Aurora and Vision Plus Eye Centre, Noida.';
$guides = seo_blueprint()['guides'];
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Patient Guides</div>
  <h1>Eye Health Guides from Dr. Ritu Aurora</h1>
  <p>Explore practical eye-health topics. For advice about your own care, please contact the clinic.</p>
</div></section>
<section class="section"><div class="container">
  <div class="card" style="border-left:5px solid var(--gold);margin-bottom:28px">
    <strong>More patient information is being prepared</strong>
    <p style="margin:8px 0 0">Detailed guidance will be added here. For current information or advice, please speak with your eye-care professional.</p>
  </div>
  <div class="grid-3">
    <?php foreach ($guides as $slug => $guide): ?>
    <a class="card" href="<?= APP_URL ?>/patient-guides/<?= e($slug) ?>/" style="color:inherit">
      <span class="date">Eye health topic</span>
      <h2 style="font-size:1.15rem;margin-top:8px"><?= e($guide['title']) ?></h2>
      <p>Information about this topic is being prepared.</p>
      <span class="link">Explore this topic →</span>
    </a>
    <?php endforeach; ?>
  </div>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
