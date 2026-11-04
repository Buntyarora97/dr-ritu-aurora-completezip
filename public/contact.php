<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';

$locs = official_clinic_locations();
$sitePhone = (string)($locs[0]['phone1'] ?? '+91-8800313134');
$surgeryPhone = (string)($locs[0]['phone2'] ?? '+91-9717417417');
$siteEmail = (string)($locs[0]['email'] ?? 'wecare@visionplus.net.in');
$siteTel = preg_replace('/[^0-9+]/', '', $sitePhone);
$surgeryTel = preg_replace('/[^0-9+]/', '', $surgeryPhone);
$pageStructuredType = 'ContactPage';
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Contact</div>
  <h1>Contact Dr. Ritu Aurora</h1>
  <p>Contact the Vision Plus Eye Centre appointment team to confirm Dr. Aurora’s availability and book a consultation.</p>
</div></section>
<section class="section"><div class="container">
  <h2 class="section-title">Consult days and timings by centre</h2>
  <p class="section-sub" style="margin-bottom:30px">The times below are the centres’ published opening hours, not Dr. Aurora’s personal OPD schedule. Please confirm her availability when booking.</p>
  <div class="grid-2">
    <?php foreach ($locs as $location): ?>
    <?php $locationLabel = str_contains($location['name'], 'Sector 51') ? 'Sector 51 centre' : 'Noida Extension centre'; ?>
    <article class="loc-card">
      <h3><?= e($location['name']) ?></h3>
      <p><?= e($location['address']) ?></p>
      <div class="hours"><strong>Centre opening hours</strong><br><?= e($location['hours_weekday']) ?><br><?= e($location['hours_sunday']) ?></div>
      <p class="medical-note"><?= e($location['doctor_availability_note']) ?></p>
      <p><a href="<?= e($location['location_link']) ?>" target="_blank" rel="noopener noreferrer"><?= e($locationLabel) ?></a></p>
      <a class="btn btn-outline btn-sm" href="<?= e($location['map_link']) ?>" target="_blank" rel="noopener noreferrer">Get directions</a>
    </article>
    <?php endforeach; ?>
  </div>

  <div class="section" style="padding-bottom:0">
    <div class="grid-2">
      <section class="card">
        <h2>Phone and WhatsApp</h2>
        <p>Appointment desk: <a href="tel:<?= e($siteTel) ?>"><?= e($sitePhone) ?></a></p>
        <p>Surgery helpline: <a href="tel:<?= e($surgeryTel) ?>"><?= e($surgeryPhone) ?></a></p>
        <p>WhatsApp: <a href="https://wa.me/918800313134" target="_blank" rel="noopener noreferrer">Message Vision Plus</a></p>
        <p>Email: <a href="mailto:<?= e($siteEmail) ?>"><?= e($siteEmail) ?></a></p>
      </section>
      <section class="card">
        <h2>Book online at Vision Plus</h2>
        <p>Booking opens the official Vision Plus appointment system and includes source attribution. The clinic team confirms the date, centre and doctor availability.</p>
        <a class="btn btn-primary" href="<?= e(visionplus_booking_url('contact-page')) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="contact-page">Book with Dr. Ritu Aurora</a>
      </section>
    </div>
  </div>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
