<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/views/public-header.php';

$quals = db()->query("SELECT * FROM doctor_qualifications WHERE status='published' AND verification_status='verified' ORDER BY sort_order, id")->fetchAll();
$fellows = db()->query("SELECT * FROM doctor_fellowships WHERE status='published' AND verification_status='verified' ORDER BY sort_order, id")->fetchAll();
$experience = db()->query("SELECT * FROM doctor_experience WHERE status='published' AND verification_status='verified' ORDER BY sort_order, id")->fetchAll();
$memberships = db()->query("SELECT * FROM doctor_memberships WHERE status='published' AND verification_status='verified' ORDER BY sort_order, id")->fetchAll();
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Professional Profile</div>
  <h1>Education &amp; Professional Experience</h1>
  <p>Verified professional profile information for Dr. Ritu Aurora.</p>
</div></section>
<section class="section"><div class="container split">
  <div>
    <span class="eyebrow">Qualifications</span>
    <h2 class="section-title">Education &amp; Advanced Training</h2>
    <div class="timeline">
      <?php foreach (array_merge($quals, $fellows) as $item): ?>
        <div class="tl-item">
          <span class="yr"><?= e((string)($item['year'] ?? '')) ?: 'Verified profile' ?></span>
          <h3><?= e($item['degree'] ?? $item['title'] ?? '') ?></h3>
          <?php if (!empty($item['institution'])): ?><p><?= e($item['institution']) ?></p><?php endif; ?>
          <?php if (!empty($item['description'])): ?><p><?= e($item['description']) ?></p><?php endif; ?>
        </div>
      <?php endforeach; ?>
      <?php if (!$quals && !$fellows): ?>
        <p>Additional qualification details will be published after confirmation by the clinic.</p>
      <?php endif; ?>
    </div>
  </div>
  <div>
    <span class="eyebrow">Professional Journey</span>
    <h2 class="section-title">Experience</h2>
    <div class="timeline">
      <?php foreach ($experience as $item): ?>
        <div class="tl-item">
          <span class="yr"><?= !empty($item['start_year']) ? e((string)$item['start_year']) : 'Current profile' ?><?= !empty($item['is_current']) ? ' – Present' : (!empty($item['end_year']) ? ' – ' . e((string)$item['end_year']) : '') ?></span>
          <h3><?= e($item['role']) ?></h3>
          <p><?= e($item['organization']) ?></p>
          <?php if (!empty($item['description'])): ?><p><?= e($item['description']) ?></p><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <?php if ($memberships): ?>
      <h2 class="section-title">Professional Memberships</h2>
      <ul class="check-list"><?php foreach ($memberships as $membership): ?><li><?= e($membership['organization']) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
  </div>
</div></section>
<section class="section soft"><div class="container">
  <p class="section-sub">Only items marked as verified are shown as qualifications. Historical roles, memberships, registration details, and additional training remain unpublished until confirmed by the clinic.</p>
  <p style="margin-top:20px"><a href="<?= APP_URL ?>/about-dr-ritu-aurora.php">Read Dr. Aurora’s biography</a></p>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
