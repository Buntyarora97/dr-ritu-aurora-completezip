<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';

$pageNoindex = true;
$seoTitle = 'Book a Consultation | Dr. Ritu Aurora, Noida';
$seoDescription = 'Request a consultation with Dr. Ritu Aurora at Vision Plus Eye Centre in Noida. Confirm the clinic location and available appointment times.';
$appointmentUrl = visionplus_booking_url('book-appointment');
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Book an appointment</div>
    <h1>Book a Consultation with Dr. Ritu Aurora</h1>
    <p>Appointments are arranged through Vision Plus Eye Centre. Use the button below to open the clinic’s booking page in a new tab; this page will stay open.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-2">
      <article class="card">
        <span class="eyebrow">Step 1</span>
        <h2>Choose a clinic location</h2>
        <p>Check the current locations, available appointment times and clinic instructions on the Vision Plus booking page before confirming.</p>
      </article>
      <article class="card">
        <span class="eyebrow">Step 2</span>
        <h2>Share your appointment details</h2>
        <p>Include the reason for your visit and the doctor you want to consult. The clinic team will confirm availability and any details needed for your appointment.</p>
      </article>
    </div>
    <div class="center" style="margin-top:34px">
      <a class="btn btn-primary" href="<?= e($appointmentUrl) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="appointment-page">Continue to Vision Plus booking <span aria-hidden="true">↗</span></a>
      <p class="section-sub" style="margin:16px auto 0">The booking service opens separately; this page does not redirect automatically.</p>
    </div>
  </div>
</section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
