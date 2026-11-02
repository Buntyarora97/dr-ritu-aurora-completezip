<?php
declare(strict_types=1);
if (!function_exists('e')) { require_once dirname(__DIR__) . '/app/views/public-header.php'; }
http_response_code(404);
?>
<section class="section" style="text-align:center;padding-top:100px">
  <div class="container">
    <div style="font-size:4rem">👁</div>
    <h1 class="section-title">Page Not Found</h1>
    <p style="color:var(--muted);margin-bottom:26px">The page you are looking for may have moved. Let us help you find your way back to clear vision.</p>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
      <a class="btn btn-primary" href="<?= APP_URL ?>/">Go Home</a>
      <a class="btn btn-outline" href="<?= APP_URL ?>/appointment.php">Book Appointment</a>
    </div>
  </div>
</section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
