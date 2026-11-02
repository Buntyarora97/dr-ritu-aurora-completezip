<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Terms of Use</div>
  <h1>Terms of Use</h1>
  <p>Terms for using this informational website.</p>
</div></section>
<section class="section"><div class="container content-body" style="max-width:900px">
  <h2>Website information</h2>
  <p>This website provides general information about eye care and Vision Plus Eye Centre. It is not a substitute for an examination, diagnosis, or treatment plan from a qualified clinician.</p>
  <h2>Appointment requests</h2>
  <p>Submitting an appointment request does not confirm a booking. Clinic staff will contact you to discuss availability and confirm the appointment.</p>
  <h2>Medical decisions</h2>
  <p>Information about procedures, benefits, risks, and recovery is general in nature. The appropriate treatment depends on individual examination findings and discussion with a clinician.</p>
  <h2>External links</h2>
  <p>Links to external sites are provided for convenience. The clinic does not control the content or privacy practices of third-party sites.</p>
  <h2>Contact</h2>
  <p>For questions about this website, use the <a href="<?= APP_URL ?>/contact.php">contact form</a>.</p>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
