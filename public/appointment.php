<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
require_once dirname(__DIR__) . '/app/core/auth.php';

$errors = [];
$success = false;
$reference = '';
$locs = published('clinic_locations');
$cats = array_filter(array_map('trim', explode('|', setting('appointment_categories', 'Eye-care consultation|Other eye concern'))));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name     = trim((string)($_POST['patient_name'] ?? ''));
    $mobile   = trim((string)($_POST['mobile'] ?? ''));
    $email    = trim((string)($_POST['email'] ?? ''));
    $locId    = (int)($_POST['location_id'] ?? 0);
    $category = trim((string)($_POST['category'] ?? ''));
    $date     = trim((string)($_POST['preferred_date'] ?? ''));
    $time     = trim((string)($_POST['preferred_time'] ?? ''));
    $message  = trim((string)($_POST['message'] ?? ''));
    $consent  = !empty($_POST['consent_communication']);
    $privacy  = !empty($_POST['privacy_ack']);

    if ($name === '' || mb_strlen($name) < 3) { $errors[] = 'Please enter your full name (minimum 3 characters).'; }
    $mobileDigits = preg_replace('/\D+/', '', $mobile);
    if (!preg_match('/^[0-9+\-\s()]{10,20}$/', $mobile) || strlen($mobileDigits) < 10 || strlen($mobileDigits) > 15) { $errors[] = 'Please enter a valid mobile number (10–15 digits).'; }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Please enter a valid email address.'; }
    if ($locId > 0) {
        $locationCheck = db()->prepare("SELECT id FROM clinic_locations WHERE id=? AND status='published' AND verification_status='verified'");
        $locationCheck->execute([$locId]);
        if (!$locationCheck->fetchColumn()) { $errors[] = 'Please select a verified clinic location.'; }
    } elseif ($locs) {
        $errors[] = 'Please select a verified clinic location.';
    } else {
        $locId = null;
    }
    if ($category === '' || !in_array($category, $cats, true)) { $errors[] = 'Please select a valid consultation category.'; }
    $requestedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    if (!$requestedDate || $requestedDate->format('Y-m-d') !== $date || $requestedDate < new DateTimeImmutable('today')) { $errors[] = 'Please choose a valid future date.'; }
    if (mb_strlen($message) > 2000) { $errors[] = 'Please keep your message under 2,000 characters.'; }
    if (!$privacy) { $errors[] = 'Please acknowledge the privacy policy to continue.'; }
    if (!$consent) { $errors[] = 'Please allow appointment-related communication.'; }
    if (trim((string)($_POST['website'] ?? '')) !== '') { $errors[] = 'Unable to submit this request.'; }
    if (!$errors && !form_rate_limit('appointment', 3, 900)) { $errors[] = 'Too many requests were submitted. Please wait 15 minutes before trying again.'; }

    if (!$errors) {
        $reference = 'VPE-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $st = db()->prepare('INSERT INTO appointments (reference, patient_name, mobile, email, location_id, requested_doctor, category, preferred_date, preferred_time, message, consent_communication, privacy_ack) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
        $st->execute([$reference, $name, $mobile, $email ?: null, $locId, 'Dr. Ritu Aurora', $category, $date, $time ?: null, $message ?: null, $consent ? 1 : 0, $privacy ? 1 : 0]);
        $apptId = (int)db()->lastInsertId();
        $h = db()->prepare('INSERT INTO appointment_status_history (appointment_id, old_status, new_status, note) VALUES (?,NULL,?,?)');
        $h->execute([$apptId, 'new', 'Enquiry submitted via website']);
        $success = true;
    }
}

require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Appointment</div>
  <h1>Book an Appointment with Dr. Ritu Aurora</h1>
  <p>Request a consultation with Dr. Ritu Aurora. If clinic locations are still being confirmed, the team will discuss the available location with you.</p>
</div></section>
<section class="section"><div class="container" style="max-width:820px">
<?php if ($success): ?>
  <div class="form-card center">
    <div class="success-mark" aria-hidden="true">✓</div>
    <h2 class="section-title">Request Received</h2>
    <p style="color:var(--muted)">Thank you, <?= e($name) ?>. Your appointment enquiry has been recorded. Please save your reference number:</p>
    <div class="ref-box"><?= e($reference) ?></div>
    <p style="color:var(--muted);font-size:.93rem">An authorised staff member from Vision Plus Eye Centre will contact you on <?= e($mobile) ?> to confirm your appointment with Dr. Ritu Aurora.</p>
    <a class="btn btn-primary" style="margin-top:22px" href="<?= APP_URL ?>/">Back to Home</a>
  </div>
<?php else: ?>
  <?php if ($errors): ?><div class="alert error"><ul style="margin-left:18px"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <form class="form-card" method="post" action="">
    <?= csrf_field() ?>
    <div class="form-grid">
      <div class="field honeypot" aria-hidden="true"><label for="website">Leave this field empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
      <div class="field"><label>Patient Name *</label><input type="text" name="patient_name" maxlength="120" required value="<?= e($_POST['patient_name'] ?? '') ?>"></div>
      <div class="field"><label>Mobile Number *</label><input type="tel" name="mobile" maxlength="20" required placeholder="10-digit mobile" value="<?= e($_POST['mobile'] ?? '') ?>"></div>
      <div class="field"><label>Email Address</label><input type="email" name="email" maxlength="150" value="<?= e($_POST['email'] ?? '') ?>"></div>
      <div class="field"><label>Doctor</label><input type="text" value="Dr. Ritu Aurora" disabled></div>
      <div class="field"><label>Clinic Location *</label>
        <select name="location_id" required>
          <?php if ($locs): ?><option value="">— Select clinic —</option>
            <?php foreach ($locs as $l): ?><option value="<?= (int)$l['id'] ?>" <?= (($_POST['location_id'] ?? '') == $l['id']) ? 'selected' : '' ?>><?= e($l['name']) ?></option><?php endforeach; ?>
          <?php else: ?><option value="0" selected>Clinic location to be confirmed</option><?php endif; ?>
        </select>
      </div>
      <div class="field"><label>Consultation Category *</label>
        <select name="category" required>
          <option value="">— Select category —</option>
          <?php foreach ($cats as $c): ?><option <?= (($_POST['category'] ?? '') === $c) ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="field"><label>Preferred Date *</label><input type="date" name="preferred_date" min="<?= date('Y-m-d') ?>" required value="<?= e($_POST['preferred_date'] ?? '') ?>"></div>
      <div class="field"><label>Preferred Time Window</label>
        <select name="preferred_time">
          <option value="">Any</option>
          <option <?= (($_POST['preferred_time'] ?? '')==='Morning (9 AM – 12 PM)')?'selected':'' ?>>Morning (9 AM – 12 PM)</option>
          <option <?= (($_POST['preferred_time'] ?? '')==='Afternoon (12 PM – 4 PM)')?'selected':'' ?>>Afternoon (12 PM – 4 PM)</option>
          <option <?= (($_POST['preferred_time'] ?? '')==='Evening (4 PM – 7:30 PM)')?'selected':'' ?>>Evening (4 PM – 7:30 PM)</option>
        </select>
      </div>
      <div class="field full"><label>Message / Concern (optional)</label><textarea name="message" rows="4" maxlength="2000" placeholder="Briefly describe your eye concern..."><?= e($_POST['message'] ?? '') ?></textarea></div>
      <div class="field full consent"><input type="checkbox" name="consent_communication" value="1" <?= !empty($_POST['consent_communication'])?'checked':'' ?> required><span>I consent to receive appointment-related communication from Vision Plus Eye Centre. *</span></div>
      <div class="field full consent"><input type="checkbox" name="privacy_ack" value="1" <?= !empty($_POST['privacy_ack'])?'checked':'' ?> required><span>I have read and accept the <a href="<?= APP_URL ?>/privacy.php" target="_blank">Privacy Policy</a>. *</span></div>
    </div>
    <button class="btn btn-primary" type="submit" style="margin-top:22px;width:100%;justify-content:center">Submit Appointment Request</button>
    <p style="font-size:.82rem;color:var(--muted);margin-top:14px;text-align:center">This form sends an appointment request, not a confirmed live slot. The clinic team will confirm your timing by phone.</p>
  </form>
<?php endif; ?>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
