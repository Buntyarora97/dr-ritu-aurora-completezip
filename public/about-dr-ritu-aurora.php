<?php
declare(strict_types=1);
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
  <div class="container split">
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
<section class="section soft" id="qualifications">
  <div class="container split">
    <div>
      <span class="eyebrow">Qualifications &amp; Education</span>
      <h2 class="section-title">Education</h2>
      <div class="timeline">
        <?php foreach ($quals as $q): ?>
        <div class="tl-item"><span class="yr"><?= $q['year'] ?: '—' ?></span><h4><?= e($q['degree']) ?></h4><p><?= e($q['institution']) ?></p></div>
        <?php endforeach; ?>
        <?php foreach ($fellows as $f): ?>
        <div class="tl-item"><span class="yr"><?= $f['year'] ?: '—' ?></span><h4><?= e($f['title']) ?></h4><p><?= e($f['institution']) ?></p></div>
        <?php endforeach; ?>
      </div>
    </div>
    <div>
      <span class="eyebrow">Professional Journey</span>
      <h2 class="section-title">Experience</h2>
      <div class="timeline">
        <?php foreach ($exps as $x): ?>
        <div class="tl-item">
          <span class="yr"><?= $x['start_year'] ?: '—' ?> <?= $x['is_current'] ? '– Present' : ($x['end_year'] ? '– ' . e((string)$x['end_year']) : '') ?></span>
          <h4><?= e($x['role']) ?></h4>
          <p><?= e($x['organization']) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
      <?php if ($mems): ?>
      <h3 style="margin-top:34px">Professional Memberships</h3>
      <ul class="check-list"><?php foreach ($mems as $m): ?><li><?= e($m['organization']) ?></li><?php endforeach; ?></ul>
      <?php endif; ?>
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
<section class="section soft"><div class="container"><div class="band" style="grid-template-columns:1fr;display:block;text-align:center">
  <h2>Consult Dr. Ritu Aurora</h2><p style="margin:12px auto 22px;max-width:520px">Cataract and refractive consultations at Vision Plus Eye Centre, Noida.</p>
  <a class="btn btn-gold" href="<?= APP_URL ?>/book-appointment">Book an Appointment</a>
</div></div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
