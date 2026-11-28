<?php
$footerExplore = [
  ['label' => 'About Dr. Aurora', 'url' => '/about-dr-ritu-aurora/'],
  ['label' => 'Qualifications', 'url' => '/qualifications/'],
  ['label' => 'Professional experience', 'url' => '/professional-experience/'],
  ['label' => 'Achievements', 'url' => '/achievements/'],
  ['label' => 'Cataract surgery', 'url' => '/cataract-surgery-noida/'],
  ['label' => 'LASIK surgery', 'url' => '/lasik-surgery-noida/'],
  ['label' => 'Specialist topics', 'url' => '/treatments/'],
  ['label' => 'Clinic locations', 'url' => '/locations/'],
];
$footerPatientLinks = [
  ['label' => 'Eye health blog', 'url' => '/blogs/'],
  ['label' => 'Patient guides', 'url' => '/patient-guides/'],
  ['label' => 'Choosing a cataract surgeon', 'url' => '/patient-guides/how-to-choose-a-cataract-surgeon-noida/'],
  ['label' => 'LASIK eligibility', 'url' => '/patient-guides/lasik-eligibility-noida/'],
  ['label' => 'Patient resources', 'url' => '/patient-resources/'],
  ['label' => 'FAQs', 'url' => '/faq/'],
  ['label' => 'Contact', 'url' => '/contact-dr-ritu-aurora-noida/'],
];
$footerLegalLinks = [
  ['label' => 'Privacy policy', 'url' => '/privacy/'],
  ['label' => 'Medical disclaimer', 'url' => '/disclaimer/'],
  ['label' => 'Terms of use', 'url' => '/terms/'],
  ['label' => 'Vision Plus Eye Centre', 'url' => visionplus_tracking_url('https://visionplus.net.in/', 'footer')],
];
$locs = official_clinic_locations();
$sitePhone = (string)($locs[0]['phone1'] ?? '');
$telPhone = preg_replace('/[^0-9+]/', '', $sitePhone);
$siteEmail = (string)($locs[0]['email'] ?? '');
?>
<footer id="site-footer" class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <section class="footer-identity" aria-label="About the clinic">
        <div class="footer-brand-lockup">
          <a class="footer-brand" href="<?= APP_URL ?>/" aria-label="Vision Plus Eye Centre home">
          <img src="<?= APP_URL ?>/assets/images/dr-ritu-aurora-logo.webp" alt="Dr. Ritu Aurora, Cataract and Refractive Ophthalmology, Vision Plus Eye Centre" width="900" height="900" loading="lazy">
          </a>
          <div class="footer-brand-copy">
            <h2><?= e(get_doctor()['full_name'] ?? 'Dr. Ritu Aurora') ?></h2>
            <p>Medical Director · Cataract &amp; Refractive Consultant</p>
            <span>M.S. Ophthalmology</span>
          </div>
        </div>
        <p class="footer-identity-note">Vision Plus Eye Centre, Noida</p>
        <a class="footer-book-button" href="<?= e(visionplus_booking_url('footer')) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="footer">Book at Vision Plus <span aria-hidden="true">↗</span></a>
      </section>
      <nav class="footer-link-column" aria-label="Explore the clinic">
        <h3>Explore</h3>
        <div class="footer-link-list">
          <?php foreach ($footerExplore as $n): $navHref=APP_URL.(string)$n['url']; ?>
            <a href="<?= e($navHref) ?>"><?= e($n['label']) ?></a>
          <?php endforeach; ?>
        </div>
      </nav>
      <nav class="footer-link-column" aria-label="Patient information">
        <h3>Patient information</h3>
        <div class="footer-link-list">
          <?php foreach ($footerPatientLinks as $n): $navHref=APP_URL.(string)$n['url']; ?>
            <a href="<?= e($navHref) ?>"><?= e($n['label']) ?></a>
          <?php endforeach; ?>
        </div>
      </nav>
      <section class="footer-contact" aria-label="Clinic contact and locations">
        <div class="footer-contact-heading">
          <h3>Contact &amp; locations</h3>
          <p>Contact the clinic to confirm appointment availability.</p>
        </div>
        <div class="footer-contact-methods">
          <?php if ($sitePhone): ?>
            <a class="footer-contact-item" href="tel:<?= e($telPhone) ?>">
              <span>Call the clinic</span>
              <strong><?= e($sitePhone) ?></strong>
            </a>
          <?php endif; ?>
          <?php if ($siteEmail): ?>
            <a class="footer-contact-item" href="mailto:<?= e($siteEmail) ?>">
              <span>Email</span>
              <strong><?= e($siteEmail) ?></strong>
            </a>
          <?php endif; ?>
        </div>
        <div class="footer-location-list">
        <?php foreach ($locs as $l): ?>
          <article class="footer-location-card">
             <h4><?= e($isDocxPage ? str_replace(['—', '–'], '-', (string)$l['name']) : (string)$l['name']) ?></h4>
             <address><?= e($isDocxPage ? str_replace(['—', '–'], '-', (string)$l['address']) : (string)$l['address']) ?></address>
            <div class="footer-hours">
              <span class="footer-hours-label">Centre hours</span>
               <span><?= e($isDocxPage ? str_replace(['—', '–'], '-', (string)$l['hours_weekday']) : (string)$l['hours_weekday']) ?><br><?= e($isDocxPage ? str_replace(['—', '–'], '-', (string)$l['hours_sunday']) : (string)$l['hours_sunday']) ?></span>
            </div>
          </article>
        <?php endforeach; ?>
        </div>
      </section>
    </div>
    <div class="footer-bottom">
      <span>© <?= date('Y') ?> Dr. Ritu Aurora · Vision Plus Eye Centre, Noida. All rights reserved. · Developed by <a href="https://digitaldots.in/" target="_blank" rel="noopener noreferrer">Digital Dots</a></span>
      <nav class="footer-legal-links" aria-label="Legal information">
        <?php foreach ($footerLegalLinks as $n): $navExternal=str_starts_with((string)$n['url'],'https://'); $navHref=$navExternal?(string)$n['url']:APP_URL.(string)$n['url']; ?>
          <a href="<?= e($navHref) ?>"<?= $navExternal?' target="_blank" rel="noopener noreferrer"':'' ?>><?= e($n['label']) ?></a>
        <?php endforeach; ?>
      </nav>
    </div>
  </div>
</footer>
<div class="action-bar">
  <a class="call" href="tel:<?= e($telPhone) ?>" data-track="mobile-call">Call <?= e($sitePhone) ?></a>
  <a class="appt" href="<?= e(visionplus_booking_url('mobile-bar')) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="mobile-bar">Book</a>
</div>
<script src="<?= APP_URL ?>/assets/js/header-navigation.js" defer></script>
</body>
</html>
