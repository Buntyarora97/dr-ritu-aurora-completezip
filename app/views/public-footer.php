<?php
$footNav = [];
try { $footNav = db()->query("SELECT * FROM navigation_items WHERE menu_area='footer' AND status='published' ORDER BY sort_order LIMIT 6")->fetchAll(); } catch (Throwable $e) {}
$footNav2 = [];
try { $footNav2 = db()->query("SELECT * FROM navigation_items WHERE menu_area='footer' AND status='published' ORDER BY sort_order LIMIT 20 OFFSET 6")->fetchAll(); } catch (Throwable $e) {}
$locs = published('clinic_locations');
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
        <p style="font-size:.92rem;margin-bottom:14px"><?= e(get_doctor()['designation'] ?? 'Medical Director | Cataract & Refractive Consultant') ?><br>Vision Plus Eye Centre, Noida</p>
        <p style="font-size:.85rem">Ophthalmologist &amp; Eye Surgeon · Noida</p>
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
          <p style="font-size:.85rem;margin-top:10px"><?= e($l['name']) ?><br><?= e($l['address']) ?></p>
        <?php endforeach; ?>
        <?php if (!$locs): ?><p>Clinic contact and location details are being confirmed. <a href="<?= APP_URL ?>/contact.php">Send an enquiry</a></p><?php endif; ?>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <?= date('Y') ?> Dr. Ritu Aurora · Vision Plus Eye Centre, Noida. All rights reserved.</span>
      <span><a href="<?= APP_URL ?>/privacy.php">Privacy</a> · <a href="<?= APP_URL ?>/disclaimer.php">Disclaimer</a></span>
    </div>
  </div>
</footer>
<div class="action-bar">
  <?php if ($sitePhone): ?><a class="call" href="tel:<?= e($telPhone) ?>">Call</a><?php else: ?><a class="call" href="<?= APP_URL ?>/contact.php">Contact</a><?php endif; ?>
  <a href="<?= APP_URL ?>/contact.php">Message</a>
  <a class="appt" href="<?= APP_URL ?>/book-appointment">Appointment</a>
</div>
</body>
</html>
