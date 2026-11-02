<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/views/public-header.php';
$locs = published('clinic_locations');
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Locations</div>
  <h1>Clinic Locations</h1><p>Vision Plus Eye Centre — Sector 51, Noida &amp; Noida Extension (Greater Noida West).</p>
</div></section>
<section class="section"><div class="container"><div class="grid-2">
  <?php foreach ($locs as $l): ?>
  <div class="loc-card">
    <h3>📍 <?= e($l['name']) ?></h3>
    <p><?= e($l['address']) ?></p>
    <div class="hours"><strong>Timings</strong><br><?= e($l['hours_weekday']) ?><br><?= e($l['hours_sunday']) ?><br><br><?= e($l['doctor_availability_note'] ?? '') ?></div>
    <p>📞 <a href="tel:+918800313134"><?= e($l['phone1']) ?></a><?= $l['phone2'] ? ' · <a href="tel:+919717417417">' . e($l['phone2']) . '</a>' : '' ?><br>✉️ <a href="mailto:<?= e($l['email']) ?>"><?= e($l['email']) ?></a></p>
    <div style="margin-top:14px;display:flex;gap:12px;flex-wrap:wrap">
      <a class="btn btn-primary btn-sm" href="<?= APP_URL ?>/appointment.php">Book Here</a>
      <?php if ($l['map_link']): ?><a class="btn btn-outline btn-sm" href="<?= e($l['map_link']) ?>" target="_blank" rel="noopener">Directions</a><?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div></div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
