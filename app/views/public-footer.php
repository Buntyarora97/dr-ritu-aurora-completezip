<?php
$footNav = [
  ['label' => 'About Dr. Aurora', 'url' => '/about/'],
  ['label' => 'Qualifications', 'url' => '/qualifications/'],
  ['label' => 'Professional experience', 'url' => '/professional-experience/'],
  ['label' => 'Achievements', 'url' => '/achievements/'],
  ['label' => 'Specialist topics', 'url' => '/treatments/'],
  ['label' => 'Clinic locations', 'url' => '/locations/'],
  ['label' => 'Eye health blog', 'url' => '/blogs/'],
  ['label' => 'Patient guides', 'url' => '/patient-guides/'],
  ['label' => 'Patient resources', 'url' => '/patient-resources/'],
  ['label' => 'FAQs', 'url' => '/faq/'],
  ['label' => 'Contact', 'url' => '/contact/'],
];
$footNav2 = [
  ['label' => 'Privacy policy', 'url' => '/privacy-policy/'],
  ['label' => 'Medical disclaimer', 'url' => '/medical-disclaimer/'],
  ['label' => 'Terms of use', 'url' => '/terms/'],
  ['label' => 'Vision Plus Eye Centre', 'url' => 'https://visionplus.net.in/'],
];
$locs = official_clinic_locations();
$sitePhone = (string)($locs[0]['phone1'] ?? '');
$telPhone = preg_replace('/[^0-9+]/', '', $sitePhone);
$siteEmail = (string)($locs[0]['email'] ?? '');
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <a class="footer-brand" href="<?= APP_URL ?>/" aria-label="Vision Plus Eye Centre home">
          <img src="<?= APP_URL ?>/assets/images/dr-ritu-aurora-logo.webp" alt="Dr. Ritu Aurora, Cataract and Refractive Ophthalmology, Vision Plus Eye Centre" width="900" height="900" loading="lazy">
        </a>
        <h4><?= e(get_doctor()['full_name'] ?? 'Dr. Ritu Aurora') ?></h4>
        <p style="font-size:.92rem;margin-bottom:14px">Medical Director · Cataract &amp; Refractive Consultant<br>Vision Plus Eye Centre, Noida</p>
        <p style="font-size:.85rem">M.S. Ophthalmology · Noida</p>
      </div>
      <div>
        <h4>Quick Links</h4>
        <?php foreach ($footNav as $n): $navExternal=str_starts_with((string)$n['url'],'https://'); $navHref=$navExternal?(string)$n['url']:APP_URL.(string)$n['url']; ?><a href="<?= e($navHref) ?>"<?= $navExternal?' target="_blank" rel="noopener noreferrer"':'' ?>><?= e($n['label']) ?></a><?php endforeach; ?>
      </div>
      <div>
        <h4>More</h4>
        <?php foreach ($footNav2 as $n): $navExternal=str_starts_with((string)$n['url'],'https://'); $navHref=$navExternal?(string)$n['url']:APP_URL.(string)$n['url']; ?><a href="<?= e($navHref) ?>"<?= $navExternal?' target="_blank" rel="noopener noreferrer"':'' ?>><?= e($n['label']) ?></a><?php endforeach; ?>
      </div>
      <div>
        <h4>Contact</h4>
        <?php if ($sitePhone): ?><a href="tel:<?= e($telPhone) ?>">Appointment: <?= e($sitePhone) ?></a><?php endif; ?>
        <?php if ($siteEmail): ?><a href="mailto:<?= e($siteEmail) ?>"><?= e($siteEmail) ?></a><?php endif; ?>
        <?php foreach ($locs as $l): ?>
          <p style="font-size:.85rem;margin-top:10px"><?= e($l['name']) ?><br><?= e($l['address']) ?><br><?= e($l['hours_weekday']) ?> · <?= e($l['hours_sunday']) ?></p>
        <?php endforeach; ?>
        <a href="<?= e(visionplus_booking_url('footer')) ?>" target="_blank" rel="noopener noreferrer">Book at Vision Plus</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <?= date('Y') ?> Dr. Ritu Aurora · Vision Plus Eye Centre, Noida. All rights reserved.</span>
      <span><a href="<?= APP_URL ?>/privacy-policy/">Privacy</a> · <a href="<?= APP_URL ?>/medical-disclaimer/">Medical disclaimer</a></span>
    </div>
  </div>
</footer>
<div class="action-bar">
  <a class="call" href="tel:<?= e($telPhone) ?>">Call</a>
  <a href="https://wa.me/918800313134" target="_blank" rel="noopener noreferrer">WhatsApp</a>
  <a class="appt" href="<?= e(visionplus_booking_url('mobile-bar')) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="mobile-bar">Book</a>
</div>
</body>
</html>
