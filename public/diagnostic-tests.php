<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
$tests = published('diagnostic_tests');
$pageNoindex = empty($tests);
$pageNeedsClinicalReview = true;
$pageStructuredType = 'CollectionPage';
$seoTitle = 'Eye Diagnostic Tests | Vision Plus, Noida';
$seoDescription = 'Learn about eye diagnostic tests listed by Vision Plus Eye Centre in Noida and what to confirm before an appointment.';
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Diagnostic Tests</div>
  <h1>Eye Diagnostic Tests</h1>
  <p>Clinic-approved information about assessments that may be recommended based on symptoms and examination findings.</p>
</div></section>
<section class="section"><div class="container">
  <?php if ($tests): ?><div class="grid-3">
    <?php foreach ($tests as $test): ?><article class="card"><?php if (!empty($test['image'])): ?><img src="<?= e(media_url($test['image'])) ?>" alt="<?= e($test['title']) ?>" loading="lazy"><?php endif; ?><h2><?= e($test['title']) ?></h2><p><?= e($test['description'] ?? '') ?></p></article><?php endforeach; ?>
  </div><?php else: ?><div class="card"><p>Diagnostic information will be listed after the clinic confirms availability and medical review.</p></div><?php endif; ?>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
