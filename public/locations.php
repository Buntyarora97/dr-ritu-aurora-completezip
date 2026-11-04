<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
$locs = published('clinic_locations');
if (!$locs) {
  $locs = official_clinic_locations();
}
$pageNoindex = empty($locs);
$pageNeedsClinicalReview = true;
$pageStructuredType = 'CollectionPage';
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Locations</div>
  <h1>Clinic Locations</h1><p>Verified clinic locations and their published opening hours are listed below. These are centre hours, not Dr. Aurora’s personal OPD schedule; please confirm her availability when booking.</p>
</div></section>
<section class="section"><div class="container"><div class="grid-2">
  <?php foreach ($locs as $l): ?>
  <?php $tel1 = preg_replace('/[^0-9+]/', '', (string)($l['phone1'] ?? '')); $tel2 = preg_replace('/[^0-9+]/', '', (string)($l['phone2'] ?? '')); ?>
  <div class="loc-card">
    <h3><?= e($l['name']) ?></h3>
    <p><?= e($l['address']) ?></p>
    <div class="hours"><strong>Timings</strong><br><?= e($l['hours_weekday']) ?><br><?= e($l['hours_sunday']) ?><br><br><?= e($l['doctor_availability_note'] ?? '') ?></div>
    <p><a href="tel:<?= e($tel1) ?>"><?= e($l['phone1']) ?></a><?= $l['phone2'] ? ' · <a href="tel:' . e($tel2) . '">' . e($l['phone2']) . '</a>' : '' ?><?php if (!empty($l['email'])): ?><br><a href="mailto:<?= e($l['email']) ?>"><?= e($l['email']) ?></a><?php endif; ?></p>
    <div style="margin-top:14px;display:flex;gap:12px;flex-wrap:wrap">
      <a class="btn btn-primary btn-sm" href="<?= APP_URL ?>/book-appointment">Book Here</a>
      <?php if (!empty($l['map_link'])): ?><a class="btn btn-outline btn-sm" href="<?= e($l['map_link']) ?>" target="_blank" rel="noopener">Directions</a><?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
  <?php if (!$locs): ?><div class="card"><h2>Clinic details are being confirmed</h2><p>Verified clinic locations and appointment hours will appear here after confirmation. You may still submit a consultation request.</p><a class="btn btn-primary" href="<?= APP_URL ?>/book-appointment">Request an appointment</a></div><?php endif; ?>
</div></div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
