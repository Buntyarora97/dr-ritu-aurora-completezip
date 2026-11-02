<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Patient Resources</div>
  <h1>Patient Resources</h1>
  <p>Patient information is published after clinical review and confirmation by the clinic.</p>
</div></section>
<section class="section"><div class="container" style="max-width:900px">
  <div class="card">
    <h2>Resources are being reviewed</h2>
    <p>Visit preparation and eye-care guidance will be added here after review by an authorised medical reviewer. For current appointment details, please contact the clinic directly.</p>
    <div style="margin-top:20px;display:flex;gap:12px;flex-wrap:wrap">
      <a class="btn btn-primary" href="<?= APP_URL ?>/book-appointment">Request an appointment</a>
      <a class="btn btn-outline" href="<?= APP_URL ?>/contact.php">Contact the clinic</a>
    </div>
  </div>
  <p class="medical-note">This website is not an emergency service and cannot provide diagnosis or individual medical advice.</p>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
