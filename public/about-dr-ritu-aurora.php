<?php
declare(strict_types=1);
$pageNoindex = false;
$pageNeedsClinicalReview = true;
$profilePageKey = 'about';
require_once dirname(__DIR__) . '/app/views/public-header.php';
$doc = get_doctor();
$quals = db()->query("SELECT * FROM doctor_qualifications WHERE status='published' AND verification_status='verified' ORDER BY sort_order")->fetchAll();
$fellows = db()->query("SELECT * FROM doctor_fellowships WHERE status='published' AND verification_status='verified' ORDER BY sort_order")->fetchAll();
$exps = db()->query("SELECT * FROM doctor_experience WHERE status='published' AND verification_status='verified' ORDER BY sort_order")->fetchAll();
$mems = db()->query("SELECT * FROM doctor_memberships WHERE status='published' AND verification_status='verified' ORDER BY sort_order")->fetchAll();
$awards = db()->query("SELECT * FROM doctor_awards WHERE status='published' AND verification_status='verified' ORDER BY sort_order")->fetchAll();
$contribs = db()->query("SELECT * FROM doctor_contributions WHERE status='published' AND verification_status='verified' ORDER BY sort_order")->fetchAll();
?>
<section class="page-hero">
  <div class="container">
    <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / About</div>
    <h1>About <?= e($doc['full_name']) ?></h1>
    <p><?= e($doc['designation']) ?> · Ophthalmologist &amp; Eye Surgeon · Vision Plus Eye Centre, Noida</p>
  </div>
</section>
<section class="section" id="profile">
  <div class="container split about-profile-layout">
    <div>
      <div class="about-photo">
        <img src="<?= APP_URL ?>/assets/images/professional-eye-clinic-examination-room-1793612074389.webp"
             alt="Dr. Ritu Aurora at work in an eye examination room"
             width="1024" height="1536" loading="lazy">
      </div>
    </div>
    <div class="content-body">
      <span class="eyebrow">Professional Biography</span>
      <h2 class="section-title" style="margin-bottom:18px">Ophthalmologist, Cataract &amp; Refractive Consultant</h2>
      <p class="multiline"><?= e($doc['full_bio']) ?></p>
    </div>
  </div>
</section>
<section class="section soft credentials-section" id="qualifications">
  <div class="container">
    <div class="credentials-heading">
      <span class="eyebrow">Qualifications &amp; Professional Profile</span>
      <h2 class="section-title">Education, Experience &amp; Contributions</h2>
      <p class="section-sub">Verified profile details are shown clearly. Any additional records will be added after confirmation by Vision Plus Eye Centre.</p>
    </div>

    <div class="grid-2 credentials-grid">
      <article class="card credential-card">
        <span class="credential-status is-verified">Clinic-listed</span>
        <h3>Medical qualification</h3>
        <p>Vision Plus identifies Dr. Ritu Aurora as holding an M.S. in Ophthalmology. Institution and completion year are not displayed until the clinic verifies those records.</p>
      </article>

      <article class="card credential-card">
        <span class="credential-status is-verified">Clinic-listed</span>
        <h3>Current professional role</h3>
        <p>Dr. Ritu Aurora is identified by Vision Plus Eye Centre as its Medical Director.</p>
      </article>

      <article class="card credential-card">
        <span class="credential-status is-verified">Clinic-listed</span>
        <h3>Professional designation</h3>
        <p>Her clinic-listed designation is Cataract &amp; Refractive Consultant. Appointment availability is confirmed by the clinic when booking.</p>
      </article>

      <article class="card credential-card">
        <span class="credential-status is-verified">Clinic-listed</span>
        <h3>Consultation focus</h3>
        <p>The profile identifies cataract and refractive eye-care consultations. The clinic confirms which services are available and whether a specific procedure is personally provided by the doctor.</p>
      </article>

      <article class="card credential-card">
        <span class="credential-status <?= $quals || $fellows ? 'is-verified' : 'is-review' ?>"><?= $quals || $fellows ? 'Verified records' : 'Details in review' ?></span>
        <h3>Additional qualifications &amp; fellowships</h3>
        <?php if ($quals || $fellows): ?>
          <ul class="credential-list">
            <?php foreach ($quals as $q): ?><li><?= e($q['degree']) ?><?= !empty($q['institution']) ? ' — ' . e($q['institution']) : '' ?><?= !empty($q['year']) ? ' (' . e((string)$q['year']) . ')' : '' ?></li><?php endforeach; ?>
            <?php foreach ($fellows as $f): ?><li><?= e($f['title']) ?><?= !empty($f['institution']) ? ' — ' . e($f['institution']) : '' ?><?= !empty($f['year']) ? ' (' . e((string)$f['year']) . ')' : '' ?></li><?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p>No additional fellowship or training record is published yet. Exact programme names, institutions and dates will be added after clinic verification.</p>
        <?php endif; ?>
      </article>

      <article class="card credential-card">
        <span class="credential-status <?= $exps ? 'is-verified' : 'is-review' ?>"><?= $exps ? 'Verified records' : 'Details in review' ?></span>
        <h3>Professional experience</h3>
        <?php if ($exps): ?>
          <ul class="credential-list">
            <?php foreach ($exps as $x): ?>
              <li><?= e($x['role']) ?> — <?= e($x['organization']) ?><?= !empty($x['start_year']) ? ' (' . e((string)$x['start_year']) . (!empty($x['is_current']) ? '–present' : (!empty($x['end_year']) ? '–' . e((string)$x['end_year']) : '')) . ')' : '' ?></li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p>The clinic-listed Medical Director role is shown above. Earlier appointments and dates are not listed until the clinic verifies the supporting records.</p>
        <?php endif; ?>
      </article>

      <article class="card credential-card">
        <span class="credential-status <?= $mems ? 'is-verified' : 'is-review' ?>"><?= $mems ? 'Verified records' : 'Details in review' ?></span>
        <h3>Professional memberships</h3>
        <?php if ($mems): ?>
          <ul class="credential-list"><?php foreach ($mems as $m): ?><li><?= e($m['organization']) ?></li><?php endforeach; ?></ul>
        <?php else: ?>
          <p>Professional memberships are not listed until the clinic confirms the exact organisation names and current status.</p>
        <?php endif; ?>
      </article>

      <article class="card credential-card">
        <span class="credential-status <?= $awards || $contribs ? 'is-verified' : 'is-review' ?>"><?= $awards || $contribs ? 'Verified records' : 'Details in review' ?></span>
        <h3>Awards, teaching &amp; contributions</h3>
        <?php if ($awards || $contribs): ?>
          <ul class="credential-list">
            <?php foreach ($awards as $a): ?><li><?= e($a['title']) ?><?= !empty($a['awarding_body']) ? ' — ' . e($a['awarding_body']) : '' ?><?= !empty($a['year']) ? ' (' . e((string)$a['year']) . ')' : '' ?></li><?php endforeach; ?>
            <?php foreach ($contribs as $cn): ?><li><?= e($cn['title']) ?><?= !empty($cn['year']) ? ' (' . e((string)$cn['year']) . ')' : '' ?><?= !empty($cn['description']) ? ' — ' . e($cn['description']) : '' ?></li><?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p>Talks, teaching roles, awards and professional contributions will be listed here once the clinic has checked the relevant records.</p>
        <?php endif; ?>
      </article>
    </div>
  </div>
</section>
<section class="section" id="achievements">
  <div class="container">
    <div class="center" style="margin-bottom:40px"><span class="eyebrow">Recognition</span><h2 class="section-title">Achievements &amp; Contributions</h2></div>
    <?php if ($awards || $contribs): ?>
    <div class="grid-2">
      <?php foreach ($awards as $a): ?><div class="card"><h3><?= e($a['title']) ?></h3><p><?= e($a['awarding_body']) ?> <?= $a['year'] ? '· ' . e((string)$a['year']) : '' ?></p></div><?php endforeach; ?>
      <?php foreach ($contribs as $cn): ?><div class="card"><h3><?= e($cn['title']) ?></h3><p><?= e($cn['body']) ?> <?= $cn['year'] ? '· ' . e((string)$cn['year']) : '' ?><?= $cn['description'] ? ' — ' . e($cn['description']) : '' ?></p></div><?php endforeach; ?>
    </div>
    <?php else: ?>
      <div class="card"><h3>Records awaiting verification</h3><p>Achievements and professional contributions will appear here after the clinic verifies their supporting records.</p></div>
    <?php endif; ?>
  </div>
</section>
<section class="section soft">
  <div class="container">
    <div class="center" style="margin-bottom:30px">
      <span class="eyebrow">Official clinic information</span>
      <h2 class="section-title">Dr. Aurora at Vision Plus Eye Centre</h2>
    </div>
    <div class="grid-2">
      <article class="card">
        <h3>Vision Plus Eye Centre</h3>
        <p>Visit the official clinic website for centre information and services.</p>
        <a href="<?= e(visionplus_tracking_url('https://visionplus.net.in/about.php', 'about')) ?>" target="_blank" rel="noopener noreferrer">Vision Plus Eye Centre <span aria-hidden="true">↗</span></a>
      </article>
      <article class="card">
        <h3>Dr. Ritu Aurora at Vision Plus</h3>
        <p>View Dr. Aurora in the official Vision Plus doctors directory and confirm current appointment details with the clinic.</p>
        <a href="<?= e(visionplus_tracking_url('https://visionplus.net.in/doctors.php', 'about')) ?>" target="_blank" rel="noopener noreferrer">Dr. Aurora’s page at Vision Plus <span aria-hidden="true">↗</span></a>
      </article>
    </div>
  </div>
</section>
<section class="section soft"><div class="container"><div class="band" style="grid-template-columns:1fr;display:block;text-align:center">
  <h2>Consult Dr. Ritu Aurora</h2><p style="margin:12px auto 22px;max-width:520px">Cataract and refractive consultations at Vision Plus Eye Centre, Noida.</p>
  <a class="btn btn-gold" href="<?= APP_URL ?>/book-appointment">Book an Appointment</a>
</div></div></section>
<?php require dirname(__DIR__) . '/app/views/profile-page-copy.php'; ?>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
