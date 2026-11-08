<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
$seoTitle = 'Patient Resources | Dr. Ritu Aurora';
$seoDescription = 'Browse patient guides, eye-condition information, specialist topics, and clinic contact details from Dr. Ritu Aurora and Vision Plus Eye Centre.';
$pageNeedsClinicalReview = true;
$pageStructuredType = 'CollectionPage';
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<main class="vp-longform treatment-directory">
  <section class="page-hero lf-hero">
    <div class="container lf-hero-inner">
      <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Patient Resources</div>
      <span class="treatment-kicker">PATIENT INFORMATION</span>
      <h1>Patient Resources</h1>
      <p class="lf-intro">Browse the patient guides and eye-care information on this site, or contact Vision Plus to confirm clinic availability and appointment details.</p>
    </div>
  </section>
  <section class="section">
    <div class="container">
      <div class="grid-3">
        <a class="card" href="<?= APP_URL ?>/patient-guides/">
          <span class="treatment-kicker">GUIDES</span>
          <h2>Eye health guides</h2>
          <p>Read the guides on cataract and lenses, glaucoma, children’s eyes, myopia, dry eye and recovery.</p>
          <span class="link">Browse patient guides →</span>
        </a>
        <a class="card" href="<?= APP_URL ?>/eye-conditions/">
          <span class="treatment-kicker">EYE HEALTH</span>
          <h2>Eye conditions</h2>
          <p>Explore general information about eye conditions and questions to discuss with an eye-care professional.</p>
          <span class="link">View eye conditions →</span>
        </a>
        <a class="card" href="<?= APP_URL ?>/treatments/">
          <span class="treatment-kicker">SPECIALIST TOPICS</span>
          <h2>Treatments and procedures</h2>
          <p>Find the specialist topic pages and read about the subjects covered on this site.</p>
          <span class="link">Explore treatments →</span>
        </a>
      </div>
    </div>
  </section>
  <section class="section soft">
    <div class="container">
      <div class="card">
        <span class="treatment-kicker">CLINIC VISIT</span>
        <h2>Confirm appointment details with Vision Plus</h2>
        <p>Contact the clinic team to confirm Dr. Aurora’s availability, centre location and current appointment information.</p>
        <div class="treatment-hero-actions">
          <a class="btn btn-primary" href="<?= e(visionplus_booking_url('patient-resources')) ?>" target="_blank" rel="noopener noreferrer">Book at Vision Plus <span aria-hidden="true">↗</span></a>
          <a class="btn btn-outline" href="<?= APP_URL ?>/contact/">Contact the clinic</a>
        </div>
      </div>
      <p class="medical-note">This website is not an emergency service and cannot provide diagnosis or individual medical advice.</p>
    </div>
  </section>
</main>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
