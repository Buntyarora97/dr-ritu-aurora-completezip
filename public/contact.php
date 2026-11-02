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
    if (mb_strlen($name) > 120 || mb_strlen($phone) > 30 || mb_strlen($msg) > 3000) { $errors[] = 'Please shorten one or more fields and try again.'; }
    if (trim((string)($_POST['website'] ?? '')) !== '') { $errors[] = 'Unable to submit this request.'; }
    if (!$errors && !form_rate_limit('contact', 3, 900)) { $errors[] = 'Too many requests were submitted. Please wait 15 minutes and try again.'; }
    if (!$errors) {
        $st = db()->prepare('INSERT INTO contact_enquiries (name, email, phone, message) VALUES (?,?,?,?)');
        $st->execute([$name, $email ?: null, $phone ?: null, $msg]);
        $sent = true;
    }
}
$locs = published('clinic_locations');
$sitePhone = (string)($locs[0]['phone1'] ?? '');
$siteEmail = (string)($locs[0]['email'] ?? '');
$siteTel = preg_replace('/[^0-9+]/', '', $sitePhone);
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Contact</div>
  <h1>Contact Us</h1><p><?php if ($sitePhone || $siteEmail): ?>Verified clinic contact: <?php if ($sitePhone): ?><a href="tel:<?= e($siteTel) ?>"><?= e($sitePhone) ?></a><?php endif; ?><?= $sitePhone && $siteEmail ? ' · ' : '' ?><?php if ($siteEmail): ?><a href="mailto:<?= e($siteEmail) ?>"><?= e($siteEmail) ?></a><?php endif; ?><?php else: ?>Clinic contact details are being confirmed. Use the enquiry form below.<?php endif; ?></p>
</div></section>
<section class="section"><div class="container">
  <div class="grid-2" style="align-items:start">
    <div>
        <?php foreach ($locs as $l): ?>
      <div class="loc-card" style="margin-bottom:22px">
          <h3><?= e($l['name']) ?></h3>
        <p><?= e($l['address']) ?></p>
        <div class="hours"><?= e($l['hours_weekday']) ?><br><?= e($l['hours_sunday']) ?></div>
        <?php if (!empty($l['map_link'])): ?><a class="btn btn-outline btn-sm" href="<?= e($l['map_link']) ?>" target="_blank" rel="noopener">Get Directions</a><?php endif; ?>
      </div>
      <?php endforeach; ?>
        <?php if (!$locs): ?><div class="card"><h3>Location details are being confirmed</h3><p>Verified addresses and hours will be published when confirmed by the clinic.</p></div><?php endif; ?>
    </div>
    <div>
      <?php if ($sent): ?><div class="alert success">Thank you — your message has been sent. We will get back to you shortly.</div><?php endif; ?>
      <?php if ($errors): ?><div class="alert error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
      <form class="form-card" method="post">
        <?= csrf_field() ?>
         <div class="form-grid">
          <div class="field honeypot" aria-hidden="true"><label for="website">Leave this field empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
          <div class="field full"><label>Name *</label><input name="name" maxlength="120" required></div>
          <div class="field"><label>Email</label><input type="email" name="email" maxlength="150"></div>
          <div class="field"><label>Phone</label><input name="phone" maxlength="30"></div>
          <div class="field full"><label>Message *</label><textarea name="message" rows="5" maxlength="3000" required></textarea></div>
        </div>
        <button class="btn btn-primary" style="margin-top:20px">Send Message</button>
      </form>
    </div>
  </div>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
