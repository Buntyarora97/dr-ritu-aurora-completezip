<?php
$footNav = [];
try { $footNav = db()->query("SELECT * FROM navigation_items WHERE menu_area='footer' AND status='published' ORDER BY sort_order LIMIT 5")->fetchAll(); } catch (Throwable $e) {}
$footNav2 = [];
try { $footNav2 = db()->query("SELECT * FROM navigation_items WHERE menu_area='footer' AND status='published' ORDER BY sort_order LIMIT 5 OFFSET 5")->fetchAll(); } catch (Throwable $e) {}
$locs = published('clinic_locations');
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <h4><?= e(get_doctor()['full_name'] ?? 'Dr. Ritu Aurora') ?></h4>
        <p style="font-size:.92rem;margin-bottom:14px"><?= e(get_doctor()['designation'] ?? 'Medical Director | Cataract & Refractive Consultant') ?><br>Vision Plus Eye Centre, Noida</p>
        <p style="font-size:.85rem">MBBS, MS Ophthalmology (Maulana Azad Medical College, New Delhi)</p>
      </div>
      <div>
        <h4>Quick Links</h4>
        <?php foreach ($footNav as $n): ?><a href="<?= APP_URL . e($n['url']) ?>"><?= e($n['label']) ?></a><?php endforeach; ?>
      </div>
      <div>
        <h4>More</h4>
        <?php foreach ($footNav2 as $n): ?><a href="<?= APP_URL . e($n['url']) ?>"><?= e($n['label']) ?></a><?php endforeach; ?>
      </div>
      <div>
        <h4>Contact</h4>
        <a href="tel:+918800313134">Appointment: +91 8800313134</a>
        <a href="tel:+919717417417">Surgery: +91 9717417417</a>
        <a href="mailto:<?= e(setting('site_email','wecare@visionplus.net.in')) ?>"><?= e(setting('site_email','wecare@visionplus.net.in')) ?></a>
        <?php foreach ($locs as $l): ?>
          <p style="font-size:.85rem;margin-top:10px"><?= e($l['name']) ?><br><?= e($l['address']) ?></p>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <?= date('Y') ?> Dr. Ritu Aurora · Vision Plus Eye Centre, Noida. All rights reserved.</span>
      <span><a href="<?= APP_URL ?>/privacy.php">Privacy</a> · <a href="<?= APP_URL ?>/disclaimer.php">Disclaimer</a></span>
    </div>
  </div>
</footer>
<div class="action-bar">
  <a class="call" href="tel:+918800313134">📞 Call</a>
  <a href="https://wa.me/<?= e(setting('site_whatsapp','919810216679')) ?>" rel="noopener">WhatsApp</a>
  <a class="appt" href="<?= APP_URL ?>/appointment.php">Appointment</a>
</div>
</body>
</html>
