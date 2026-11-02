<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/views/public-header.php';

$treatments = [];
try { $treatments = db()->query("SELECT * FROM treatments WHERE status='published' AND medical_reviewer IS NOT NULL AND medical_reviewed_at IS NOT NULL AND source_references IS NOT NULL AND sort_order<=6 ORDER BY sort_order LIMIT 6")->fetchAll(); } catch (Throwable $e) {}
$quals = [];
try { $quals = db()->query("SELECT * FROM doctor_qualifications WHERE status='published' AND verification_status='verified' ORDER BY sort_order")->fetchAll(); } catch (Throwable $e) {}
$exps = [];
try { $exps = db()->query("SELECT * FROM doctor_experience WHERE status='published' AND verification_status='verified' ORDER BY sort_order")->fetchAll(); } catch (Throwable $e) {}
$posts = [];
try { $posts = db()->query("SELECT p.*, c.name AS cat FROM blog_posts p LEFT JOIN blog_categories c ON c.id=p.category_id WHERE p.status='published' AND p.medical_reviewer IS NOT NULL AND p.medical_reviewed_at IS NOT NULL AND p.source_references IS NOT NULL ORDER BY p.published_at DESC LIMIT 3")->fetchAll(); } catch (Throwable $e) {}
$testis = published('testimonials');
$homeFaqs = faqs_for('homepage');
$locs = published('clinic_locations');
$contrib = [];
try { $contrib = db()->query("SELECT * FROM doctor_contributions WHERE status='published' AND verification_status='verified' ORDER BY sort_order")->fetchAll(); } catch (Throwable $e) {}
$doc = get_doctor();
$initials = 'RA';
$heroClaim = page_section('homepage', 'hero_claim', 'Clarity in Vision. Confidence in Care.');
$heroLead = page_section('homepage', 'hero_lead', 'Explore personalised cataract and refractive eye-care consultations with individualised surgical planning, honest guidance and clear communication at every step.');
$treatmentHeading = page_section('homepage', 'treatment_heading', 'Cataract & Refractive Eye Care');
$appointmentHeading = page_section('homepage', 'appointment_heading', 'Discuss Your Vision with Dr. Ritu Aurora');
$cataractInfo = null;
try {
    $cataractQuery = db()->prepare("SELECT title,summary,slug FROM treatments WHERE slug=? AND status='published' AND medical_reviewer IS NOT NULL AND medical_reviewer<>'' AND medical_reviewed_at IS NOT NULL AND source_references IS NOT NULL AND source_references<>''");
    $cataractQuery->execute(['cataract-surgery-noida']);
    $cataractInfo = $cataractQuery->fetch() ?: null;
} catch (Throwable $e) {}
$refractiveTreatments = [];
try {
    $refractiveTreatments = db()->query("SELECT title,summary,slug FROM treatments WHERE status='published' AND medical_reviewer IS NOT NULL AND medical_reviewer<>'' AND medical_reviewed_at IS NOT NULL AND source_references IS NOT NULL AND source_references<>'' AND (slug LIKE 'lasik-%' OR slug LIKE 'icl-%' OR slug LIKE 'prk-%') ORDER BY sort_order")->fetchAll();
} catch (Throwable $e) {}
?>
<!-- ================= HERO ================= -->
<section class="hero">
  <div class="container hero-grid">
    <div>
      <span class="eyebrow"><?= e($doc['designation'] ?? 'Medical Director | Cataract & Refractive Consultant') ?></span>
      <h1><?= e($doc['full_name'] ?? 'Dr. Ritu Aurora') ?> <span class="accent">— <?= e($heroClaim) ?></span></h1>
      <p class="tagline">Ophthalmologist &amp; Eye Surgeon · Vision Plus Eye Centre, Noida</p>
      <p class="lead"><?= e($heroLead) ?></p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="<?= APP_URL ?>/book-appointment">Book a Consultation</a>
        <a class="btn btn-outline" href="<?= APP_URL ?>/treatments">Explore Eye Treatments</a>
      </div>
    </div>
    <div class="hero-photo">
      <div class="frame">
          <img src="<?= APP_URL ?>/assets/images/friendly-eye-doctor-in-modern-clinic-1793612074386.webp"
               alt="Dr. Ritu Aurora in the Vision Plus Eye Centre examination room"
               width="1536" height="1024" fetchpriority="high">
      </div>
      <div class="badge">
        <span class="ic" aria-hidden="true">VP</span>
        <span><strong>Cataract &amp; Refractive Care</strong><span>Vision Plus Eye Centre, Noida</span></span>
      </div>
    </div>
  </div>
</section>

<div class="qual-strip">
  <div class="container">
    <div class="q">Ophthalmologist &amp; Eye Surgeon</div>
    <div class="q">Cataract &amp; Refractive Consultant</div>
    <div class="q">Medical Director</div>
    <div class="q">Vision Plus Eye Centre, Noida</div>
  </div>
</div>

<!-- ================= ABOUT ================= -->
<section class="section">
  <div class="container split">
    <div>
      <div class="about-photo">
        <img src="<?= APP_URL ?>/assets/images/portrait-of-a-south-asian-female-doctor-1793612074389.webp"
             alt="Dr. Ritu Aurora at Vision Plus Eye Centre"
             width="1024" height="1536" loading="lazy">
      </div>
      <p class="photo-note">Clinical focus: cataract and refractive eye-care consultations</p>
    </div>
    <div>
      <span class="eyebrow">Meet the Doctor</span>
      <h2 class="section-title">Meet Dr. Ritu Aurora</h2>
      <p class="multiline" style="margin-bottom:16px"><?= e($doc['short_bio'] ?? '') ?></p>
      <p style="color:var(--muted)"><?= e($doc['experience_statement'] ?? '') ?></p>
      <ul class="check-list">
        <li>Detailed eye assessment and individualised surgical planning</li>
        <li>Intraocular lens selection matched to your lifestyle</li>
        <li>Honest discussion of benefits, risks and alternatives</li>
        <li>Clear communication and structured follow-up care</li>
      </ul>
      <a class="btn btn-navy" href="<?= APP_URL ?>/about-dr-ritu-aurora.php">Full Profile &amp; Qualifications</a>
    </div>
  </div>
</section>

<!-- ================= TREATMENTS ================= -->
<section class="section soft">
  <div class="container">
    <div class="center" style="margin-bottom:48px">
      <span class="eyebrow"><?= $treatments ? 'Core Treatments' : 'Explore Eye Care' ?></span>
      <h2 class="section-title"><?= e($treatmentHeading) ?></h2>
      <p class="section-sub"><?= $treatments ? 'Every eye is different. Every treatment plan begins with careful measurement and an unhurried consultation.' : 'Start with your questions. The right next step depends on an individual clinical assessment.' ?></p>
    </div>
    <div class="grid-3">
      <?php foreach ($treatments as $i => $t): ?>
      <a class="card treat-card" href="<?= APP_URL ?>/treatments/<?= e($t['slug']) ?>" style="color:inherit;text-decoration:none">
        <span class="num">0<?= $i+1 ?></span>
        <span class="ic" aria-hidden="true">01</span>
        <h3><?= e($t['title']) ?></h3>
        <small class="provider-note"><?= e(['doctor'=>'Dr. Ritu Aurora','clinic_team'=>'Vision Plus team','education'=>'Educational information only','pending'=>'Availability pending clinic confirmation'][$t['provider_type']] ?? 'Availability pending clinic confirmation') ?></small>
        <p><?= e($t['summary']) ?></p>
        <span class="link">Learn more →</span>
      </a>
      <?php endforeach; ?>
      <?php if (!$treatments) { require dirname(__DIR__) . '/app/views/treatment-topic-cards.php'; } ?>
    </div>
    <?php if (!$treatments): ?><p class="treatment-review-note">These are general information topics, not a list of confirmed procedures. The clinic can confirm current services; treatment suitability requires a clinical assessment.</p><?php endif; ?>
    <div class="center" style="margin-top:36px"><a class="btn btn-outline" href="<?= APP_URL ?>/treatments">View All Treatments</a></div>
  </div>
</section>

<!-- ================= CATARACT BAND ================= -->
<section class="section">
  <div class="container">
    <div class="band">
      <div>
        <span class="eyebrow" style="color:#8fd8dc">Cataract Care</span>
        <?php if ($cataractInfo): ?>
          <h2><?= e($cataractInfo['title']) ?></h2>
          <p style="margin:16px 0"><?= e($cataractInfo['summary']) ?></p>
          <a class="btn btn-gold" href="<?= APP_URL ?>/treatments/<?= e($cataractInfo['slug']) ?>">Read reviewed information</a>
        <?php else: ?>
          <h2>Cataract information is under clinical review</h2>
          <p style="margin:16px 0">The clinic will publish service details after medical review and confirmation.</p>
          <a class="btn btn-gold" href="<?= APP_URL ?>/book-appointment">Contact the clinic</a>
        <?php endif; ?>
      </div>
      <div><p style="color:#fff">A consultation request lets the clinic confirm current services and help direct your questions to the right team member.</p></div>
    </div>
  </div>
</section>

<!-- ================= REFRACTIVE ================= -->
<section class="section soft">
  <div class="container">
    <div class="center" style="margin-bottom:48px">
      <span class="eyebrow">Spectacle Independence</span>
      <h2 class="section-title">Refractive Vision Correction Options</h2>
      <p class="section-sub">Treatment information is published only after medical review and confirmation by the clinic.</p>
    </div>
    <div class="grid-3">
      <?php
       foreach ($refractiveTreatments as $rt): ?>
      <a class="card" href="<?= APP_URL ?>/treatments/<?= e($rt['slug']) ?>" style="color:inherit">
        <span class="ic" aria-hidden="true">02</span>
        <h3><?= e($rt['title']) ?></h3>
        <p><?= e($rt['summary']) ?></p>
        <span class="link">Learn more →</span>
      </a>
      <?php endforeach; ?>
      <?php if (!$refractiveTreatments): ?><div class="card"><h3>Refractive information is under clinical review</h3><p>Approved treatment information will appear here after review.</p></div><?php endif; ?>
    </div>
  </div>
</section>

<!-- ================= EDUCATION TIMELINE ================= -->
<section class="section">
  <div class="container split">
    <div>
      <span class="eyebrow">Education &amp; Training</span>
      <h2 class="section-title">Professional Education &amp; Clinical Experience</h2>
      <p style="color:var(--muted)">The clinic profile identifies Dr. Aurora as an ophthalmologist and cataract and refractive consultant. Detailed qualifications and training will be shown here after verification with the clinic.</p>
      <a class="btn btn-outline" style="margin-top:24px" href="<?= APP_URL ?>/about-dr-ritu-aurora.php">Professional Profile</a>
    </div>
    <div class="timeline">
      <?php foreach ($quals as $q): ?>
      <div class="tl-item">
        <span class="yr"><?= $q['year'] ? e((string)$q['year']) : '—' ?></span>
        <h4><?= e($q['degree']) ?></h4>
        <p><?= e($q['institution']) ?><?= $q['description'] ? ' — ' . e($q['description']) : '' ?></p>
      </div>
      <?php endforeach; ?>
      <?php if (!$quals && !$exps): ?>
        <div class="tl-item"><span class="yr">Profile</span><h4>Ophthalmologist &amp; Eye Surgeon</h4><p>Vision Plus Eye Centre, Noida</p></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ================= PHILOSOPHY ================= -->
<section class="section soft">
  <div class="container center">
    <span class="eyebrow">Patient-Centred Care</span>
    <h2 class="section-title">Every Eye Is Different. Every Decision Matters.</h2>
    <p class="section-sub" style="margin-bottom:40px">A consultation philosophy built on listening, measuring thoroughly and explaining honestly — so every decision about your eyes is one you understand and own.</p>
    <div class="grid-3" style="text-align:left">
      <div class="card"><span class="ic" aria-hidden="true">01</span><h3>Listen First</h3><p>Your symptoms, daily visual demands and concerns shape what "good vision" means for you — before any instrument is used.</p></div>
      <div class="card"><span class="ic" aria-hidden="true">02</span><h3>Examine Thoroughly</h3><p>An evaluation may include refraction, biometry, corneal mapping or retinal assessment when clinically indicated and available at your location.</p></div>
      <div class="card"><span class="ic" aria-hidden="true">03</span><h3>Explain Honestly</h3><p>Benefits, alternatives, risks and limitations in plain language — including when the best decision is no procedure at all.</p></div>
    </div>
  </div>
</section>

<!-- ================= ARTICLES ================= -->
<section class="section">
  <div class="container">
    <div class="center" style="margin-bottom:44px">
      <span class="eyebrow">Patient Education</span>
      <h2 class="section-title">Learn About Your Eyes</h2>
    </div>
    <div class="grid-3">
      <?php foreach ($posts as $p): ?>
      <a class="card" href="<?= APP_URL ?>/blog/<?= e($p['slug']) ?>" style="color:inherit">
        <span class="date"><?= e($p['cat'] ?? 'Eye Health') ?></span>
        <h3 style="margin-top:8px"><?= e($p['title']) ?></h3>
        <p><?= e($p['excerpt']) ?></p>
        <span class="link">Read article →</span>
      </a>
      <?php endforeach; ?>
    </div>
    <div class="center" style="margin-top:34px"><a class="btn btn-outline" href="<?= APP_URL ?>/blog">All Articles</a></div>
  </div>
</section>

<?php if ($testis): ?>
<section class="section soft">
  <div class="container">
    <div class="center" style="margin-bottom:40px">
      <span class="eyebrow">Patient Feedback</span>
      <h2 class="section-title">What Patients Say</h2>
    </div>
    <div class="grid-3">
      <?php foreach (array_slice($testis, 0, 3) as $t): ?>
      <div class="card testi-card">
        <blockquote>"<?= e($t['review_text']) ?>"</blockquote>
        <span class="who"><?= e($t['reviewer_name']) ?></span>
        <?php if ($t['source']): ?><span style="display:block;font-size:.8rem;color:var(--muted)"><?= e($t['source']) ?></span><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ================= FAQ ================= -->
<section class="section">
  <div class="container" style="max-width:820px">
    <div class="center" style="margin-bottom:40px">
      <span class="eyebrow">FAQs</span>
      <h2 class="section-title">Common Questions</h2>
    </div>
    <div class="faq">
      <?php foreach ($homeFaqs as $f): ?>
      <details>
        <summary><?= e($f['question']) ?></summary>
        <div class="faq-a"><?= e($f['answer']) ?></div>
      </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= LOCATIONS ================= -->
<section class="section soft">
  <div class="container">
    <div class="center" style="margin-bottom:40px">
      <span class="eyebrow">Vision Plus Eye Centre</span>
      <h2 class="section-title"><?= $locs ? 'Verified Clinic Locations' : 'Clinic Details Pending Confirmation' ?></h2>
    </div>
    <div class="grid-2">
      <?php foreach ($locs as $l): ?>
      <div class="loc-card">
        <h3><?= e($l['name']) ?></h3>
        <p><?= e($l['address']) ?></p>
        <div class="hours"><strong>Timings</strong><br><?= e($l['hours_weekday']) ?><br><?= e($l['hours_sunday']) ?></div>
        <?php if ($l['doctor_availability_note']): ?><p style="font-size:.88rem"><?= e($l['doctor_availability_note']) ?></p><?php endif; ?>
        <div style="margin-top:14px;display:flex;gap:12px;flex-wrap:wrap">
          <a class="btn btn-primary btn-sm" href="tel:<?= e(preg_replace('/\s+/','',$l['phone1'])) ?>">Call Clinic</a>
          <?php if ($l['map_link']): ?><a class="btn btn-outline btn-sm" href="<?= e($l['map_link']) ?>" target="_blank" rel="noopener">Directions</a><?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (!$locs): ?><div class="card"><h3>Clinic details are being confirmed</h3><p>Verified addresses, opening hours and contact details will appear here after clinic confirmation.</p><a class="btn btn-outline btn-sm" href="<?= APP_URL ?>/locations.php">Location updates</a></div><?php endif; ?>
    </div>
  </div>
</section>

<!-- ================= FINAL CTA ================= -->
<section class="section">
  <div class="container">
    <div class="band" style="grid-template-columns:1fr;text-align:center;display:block">
      <span class="eyebrow" style="color:#8fd8dc">Take the First Step</span>
      <h2><?= e($appointmentHeading) ?></h2>
      <p style="max-width:560px;margin:16px auto 28px">Request a consultation to understand your eye condition and the options that may be appropriate for you.</p>
      <a class="btn btn-gold" href="<?= APP_URL ?>/book-appointment">Book a Consultation</a>
    </div>
  </div>
</section>

<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
