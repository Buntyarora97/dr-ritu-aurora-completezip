<?php
declare(strict_types=1);
$pageNeedsClinicalReview = true;
$profilePageKey = 'professional-experience';
$experience = [];
try {
    require_once dirname(__DIR__) . '/app/config/config.php';
    require_once dirname(__DIR__) . '/app/config/db.php';
    require_once dirname(__DIR__) . '/app/core/functions.php';
    $experience = db()->query(
        "SELECT * FROM doctor_experience
         WHERE status='published' AND verification_status='verified'
         ORDER BY start_year DESC, sort_order, id"
    )->fetchAll();
} catch (Throwable $e) {
    $experience = [];
}

$pageNoindex = false;
$seoTitle = 'Professional Experience | Dr. Ritu Aurora';
$seoDescription = 'Review clinic-verified professional roles and experience for Dr. Ritu Aurora.';
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Professional Experience</div>
    <h1>Professional Experience</h1>
    <p>Only roles confirmed in clinic records are listed here.</p>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:960px">
    <?php if ($experience): ?>
      <div class="timeline">
        <?php foreach ($experience as $item): ?>
          <article class="tl-item">
            <span class="yr">
              <?= !empty($item['start_year']) ? e((string)$item['start_year']) : 'Verified role' ?>
              <?= !empty($item['is_current']) ? ' – Present' : (!empty($item['end_year']) ? ' – ' . e((string)$item['end_year']) : '') ?>
            </span>
            <h2><?= e($item['role']) ?></h2>
            <p><?= e($item['organization']) ?></p>
            <?php if (!empty($item['description'])): ?><p><?= e($item['description']) ?></p><?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <article class="card">
        <span class="eyebrow">Current clinic profile</span>
        <h2>Vision Plus Eye Centre</h2>
        <p>Vision Plus identifies Dr. Ritu Aurora as Medical Director and Cataract &amp; Refractive Consultant at the clinic.</p>
        <p>Earlier appointments, dates and role descriptions will be added when the clinic verifies their supporting records. No unverified employment history is shown.</p>
      </article>
    <?php endif; ?>

    <div class="center" style="margin-top:32px">
      <a class="btn btn-outline" href="<?= APP_URL ?>/qualifications/">View qualifications</a>
      <a class="btn btn-primary" href="<?= APP_URL ?>/about/">Back to professional profile</a>
    </div>
  </div>
</section>
<?php require dirname(__DIR__) . '/app/views/profile-page-copy.php'; ?>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
