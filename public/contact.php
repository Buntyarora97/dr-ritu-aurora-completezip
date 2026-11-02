<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
require_once dirname(__DIR__) . '/app/core/auth.php';
$sent = false; $errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string)($_POST['name'] ?? '')); $email = trim((string)($_POST['email'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? '')); $msg = trim((string)($_POST['message'] ?? ''));
    if ($name === '' || $msg === '') { $errors[] = 'Name and message are required.'; }
    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Invalid email address.'; }
    if (!$errors) {
        $st = db()->prepare('INSERT INTO contact_enquiries (name, email, phone, message) VALUES (?,?,?,?)');
        $st->execute([$name, $email ?: null, $phone ?: null, $msg]);
        $sent = true;
    }
}
require_once dirname(__DIR__) . '/app/views/public-header.php';
$locs = published('clinic_locations');
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Contact</div>
  <h1>Contact Us</h1><p>Vision Plus Eye Centre — appointment desk +91 8800313134 · wecare@visionplus.net.in</p>
</div></section>
<section class="section"><div class="container">
  <div class="grid-2" style="align-items:start">
    <div>
      <?php foreach ($locs as $l): ?>
      <div class="loc-card" style="margin-bottom:22px">
        <h3>📍 <?= e($l['name']) ?></h3>
        <p><?= e($l['address']) ?></p>
        <div class="hours"><?= e($l['hours_weekday']) ?><br><?= e($l['hours_sunday']) ?></div>
        <a class="btn btn-outline btn-sm" href="<?= e($l['map_link']) ?>" target="_blank" rel="noopener">Get Directions</a>
      </div>
      <?php endforeach; ?>
    </div>
    <div>
      <?php if ($sent): ?><div class="alert success">Thank you — your message has been sent. We will get back to you shortly.</div><?php endif; ?>
      <?php if ($errors): ?><div class="alert error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
      <form class="form-card" method="post">
        <?= csrf_field() ?>
        <div class="form-grid">
          <div class="field full"><label>Name *</label><input name="name" required></div>
          <div class="field"><label>Email</label><input type="email" name="email"></div>
          <div class="field"><label>Phone</label><input name="phone"></div>
          <div class="field full"><label>Message *</label><textarea name="message" rows="5" required></textarea></div>
        </div>
        <button class="btn btn-primary" style="margin-top:20px">Send Message</button>
      </form>
    </div>
  </div>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
