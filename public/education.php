<?php
declare(strict_types=1);
$pageNoindex = false;
$pageNeedsClinicalReview = true;
$profilePageKey = 'qualifications';
require_once dirname(__DIR__) . '/app/views/public-header.php';
$quals = db()->query("SELECT * FROM doctor_qualifications WHERE status='published' AND verification_status='verified' ORDER BY sort_order, id")->fetchAll();
$fellows = db()->query("SELECT * FROM doctor_fellowships WHERE status='published' AND verification_status='verified' ORDER BY sort_order, id")->fetchAll();
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / <a href="<?= APP_URL ?>/about/">Professional Profile</a> / Qualifications</div>
  <h1>Qualifications &amp; Professional Training</h1>
  <p>Clinic-listed qualification information, with unverified institution and date details clearly identified.</p>
</div></section>
<section class="section"><div class="container">
  <div class="grid-2 credentials-grid">
    <article class="card credential-card">
      <span class="credential-status is-verified">Clinic-listed</span>
      <h2>Medical qualification</h2>
      <?php if ($quals): ?>
        <?php foreach ($quals as $item): ?>
          <h3><?= e($item['degree']) ?></h3>
          <?php if (!empty($item['institution'])): ?><p><?= e($item['institution']) ?></p><?php endif; ?>
          <?php if (!empty($item['year'])): ?><p>Completion year: <?= e((string)$item['year']) ?></p><?php endif; ?>
          <?php if (!empty($item['description'])): ?><p><?= e($item['description']) ?></p><?php endif; ?>
        <?php endforeach; ?>
      <?php else: ?>
        <h3>M.S. in Ophthalmology</h3>
        <p>Vision Plus lists this qualification for Dr. Ritu Aurora. The institution and completion year are not displayed until verified by the clinic.</p>
      <?php endif; ?>
    </article>
    <article class="card credential-card">
      <span class="credential-status <?= $fellows ? 'is-verified' : 'is-review' ?>"><?= $fellows ? 'Verified records' : 'No verified record listed' ?></span>
      <h2>Additional training &amp; fellowships</h2>
      <?php if ($fellows): ?>
        <?php foreach ($fellows as $item): ?>
          <h3><?= e($item['title']) ?></h3>
          <?php if (!empty($item['institution'])): ?><p><?= e($item['institution']) ?></p><?php endif; ?>
          <?php if (!empty($item['year'])): ?><p>Year: <?= e((string)$item['year']) ?></p><?php endif; ?>
          <?php if (!empty($item['description'])): ?><p><?= e($item['description']) ?></p><?php endif; ?>
        <?php endforeach; ?>
      <?php else: ?>
        <p>No additional fellowship or advanced-training record is published here. Exact programme names, institutions and dates require clinic verification.</p>
      <?php endif; ?>
    </article>
  </div>
  <div class="center" style="margin-top:30px">
    <a class="btn btn-outline" href="<?= APP_URL ?>/professional-experience/">View professional experience</a>
    <a class="btn btn-primary" href="<?= APP_URL ?>/about/#profile">Back to professional profile</a>
  </div>
</div></section>
<?php require dirname(__DIR__) . '/app/views/profile-page-copy.php'; ?>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
