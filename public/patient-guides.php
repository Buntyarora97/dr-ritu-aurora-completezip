<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
$pageNoindex = true;
$pageNeedsClinicalReview = true;
$seoTitle = 'Patient guide drafts | Dr. Ritu Aurora';
$seoDescription = 'Patient guide topics from the approved SEO blueprint. Articles will be published after medical review.';
$guides = seo_blueprint()['guides'];
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Patient Guides</div>
  <h1>Eye Health Guides from Dr. Ritu Aurora</h1>
  <p>These 12 article topics follow the approved blueprint. Full articles are not published until they have been reviewed by the clinic.</p>
</div></section>
<section class="section"><div class="container">
  <div class="card" style="border-left:5px solid var(--gold);margin-bottom:28px">
    <strong>12 guide drafts · clinical review required</strong>
    <p style="margin:8px 0 0">The workbook provides titles and SEO details, but not complete approved article copy. Each link opens its review outline; no guide is presented as medical advice.</p>
  </div>
  <div class="grid-3">
    <?php foreach ($guides as $slug => $guide): ?>
    <a class="card" href="<?= APP_URL ?>/patient-guides/<?= e($slug) ?>/" style="color:inherit">
      <span class="date">Draft · <?= e($guide['words']) ?> words planned</span>
      <h2 style="font-size:1.15rem;margin-top:8px"><?= e($guide['title']) ?></h2>
      <p>Waiting for full copy and doctor review.</p>
      <span class="link">Open review outline →</span>
    </a>
    <?php endforeach; ?>
  </div>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
