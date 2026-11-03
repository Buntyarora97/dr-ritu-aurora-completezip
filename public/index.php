<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';

$treatments = [];
try { $treatments = db()->query("SELECT * FROM treatments WHERE status='published' AND medical_reviewer IS NOT NULL AND medical_reviewed_at IS NOT NULL AND source_references IS NOT NULL AND sort_order<=6 ORDER BY sort_order LIMIT 6")->fetchAll(); } catch (Throwable $e) {}
$quals = [];
try { $quals = db()->query("SELECT * FROM doctor_qualifications WHERE status='published' AND verification_status='verified' ORDER BY sort_order")->fetchAll(); } catch (Throwable $e) {}
$exps = [];
try { $exps = db()->query("SELECT * FROM doctor_experience WHERE status='published' AND verification_status='verified' ORDER BY sort_order")->fetchAll(); } catch (Throwable $e) {}
$posts = [];
try { $posts = db()->query("SELECT p.*, c.name AS cat FROM blog_posts p LEFT JOIN blog_categories c ON c.id=p.category_id WHERE p.status='published' AND p.medical_reviewer IS NOT NULL AND p.medical_reviewed_at IS NOT NULL AND p.source_references IS NOT NULL ORDER BY p.published_at DESC LIMIT 3")->fetchAll(); } catch (Throwable $e) {}
$homeFaqs = faqs_for('homepage');
$homeFaqAnswers = [];
foreach ($homeFaqs as $faqAnswer) {
    $homeFaqAnswers[strtolower(trim((string)$faqAnswer['question']))] = $faqAnswer;
}
$homeBlueprintFaqs = array_values(array_filter(
    seo_blueprint()['faqs'],
    static fn(array $faq): bool => str_contains($faq['page'], 'Home')
));
$locs = official_clinic_locations();
$contrib = [];
try { $contrib = db()->query("SELECT * FROM doctor_contributions WHERE status='published' AND verification_status='verified' ORDER BY sort_order")->fetchAll(); } catch (Throwable $e) {}
$doc = get_doctor();
$initials = 'RA';
$heroLead = 'Medical Director and Cataract & Refractive Consultant at Vision Plus Eye Centre, Noida. Book a consultation through the Vision Plus appointment system.';
$appointmentHeading = 'Book an Appointment with Dr. Ritu Aurora';
$pageNoindex = count($homeFaqAnswers) < count($homeBlueprintFaqs);
$pageNeedsClinicalReview = $pageNoindex;
$pageStructuredType = 'ProfilePage';
$seoTitle = 'Dr. Ritu Aurora | Cataract & Refractive Consultant, Noida';
$seoDescription = 'Official profile and clinic contact information for Dr. Ritu Aurora at Vision Plus Eye Centre, Noida.';
$seoImage = APP_URL . '/assets/images/portrait-of-a-south-asian-female-doctor-1793612074389.webp';
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<!-- ================= HERO ================= -->
<section class="hero">
  <div class="container hero-grid">
    <div>
      <span class="eyebrow">Medical Director · Cataract &amp; Refractive Consultant</span>
      <h1>Dr. Ritu Aurora, Cataract and <span class="accent">Refractive Consultant in Noida</span></h1>
      <p class="tagline">Cataract &amp; Refractive Consultant · Vision Plus Eye Centre, Noida</p>
      <p class="lead"><?= e($heroLead) ?></p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="<?= e(visionplus_booking_url('home-hero')) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="home-hero">Book at Vision Plus</a>
        <a class="btn btn-outline" href="#treatments">Explore Specialist Topics</a>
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
    <div class="q">M.S. Ophthalmology</div>
    <div class="q">Cataract &amp; Refractive Consultant</div>
    <div class="q">Medical Director</div>
    <div class="q">Vision Plus Eye Centre, Noida</div>
  </div>
</div>

<!-- ================= TREATMENTS ================= -->
<section class="section soft" id="treatments">
  <div class="container">
    <div class="center" style="margin-bottom:48px">
      <span class="eyebrow">Specialist Topics</span>
      <h2 class="section-title">Cataract &amp; Refractive Eye Care</h2>
      <p class="section-sub">The page outlines follow the approved SEO blueprint. Clinical details are shown only after confirmation and medical review.</p>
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
    <?php if (!$treatments): ?><p class="treatment-review-note">These cards identify planned information pages; they do not confirm that a procedure is currently offered by Dr. Aurora. Ask the clinic team when booking.</p><?php endif; ?>
    <div class="center" style="margin-top:36px"><a class="btn btn-outline" href="<?= APP_URL ?>/patient-guides/">Patient Guides</a></div>
  </div>
</section>

<!-- ================= SURGEON-LED CONSULT ================= -->
<section class="section">
  <div class="container split">
    <div>
      <span class="eyebrow">Meet the Doctor</span>
      <h2 class="section-title">Why patients choose a surgeon-led consult</h2>
      <p>Dr. Ritu Aurora is listed by Vision Plus Eye Centre as Medical Director and Cataract &amp; Refractive Consultant, with an M.S. in Ophthalmology. The clinic confirms service availability and the doctor’s schedule when you book.</p>
      <ul class="check-list">
        <li>Share your concern and relevant eye-care history</li>
        <li>Discuss the assessment and options appropriate to your case</li>
        <li>Confirm next steps and availability with the clinic team</li>
      </ul>
      <a class="btn btn-navy" href="<?= APP_URL ?>/about/">Full Profile &amp; Qualifications</a>
    </div>
    <div>
      <div class="about-photo">
        <img src="<?= APP_URL ?>/assets/images/portrait-of-a-south-asian-female-doctor-1793612074389.webp"
             alt="Dr. Ritu Aurora at Vision Plus Eye Centre"
             width="1024" height="1536" loading="lazy">
      </div>
      <p class="photo-note">Vision Plus Eye Centre, Noida</p>
    </div>
  </div>
</section>

<!-- ================= EDUCATION TIMELINE ================= -->
<section class="section">
  <div class="container split">
    <div>
      <span class="eyebrow">Education &amp; Training</span>
      <h2 class="section-title">Professional Education &amp; Clinical Experience</h2>
      <p style="color:var(--muted)">Vision Plus identifies Dr. Aurora as holding an M.S. in Ophthalmology. Further degrees, training dates, registrations and experience details will be shown after the clinic verifies the supporting records.</p>
      <a class="btn btn-outline" style="margin-top:24px" href="<?= APP_URL ?>/about/">Professional Profile</a>
    </div>
    <div class="timeline">
      <?php foreach ($quals as $q): ?>
      <div class="tl-item">
        <span class="yr"><?= $q['year'] ? e((string)$q['year']) : 'Verified' ?></span>
        <h4><?= e($q['degree']) ?></h4>
        <p><?= e($q['institution']) ?><?= $q['description'] ? ' — ' . e($q['description']) : '' ?></p>
      </div>
      <?php endforeach; ?>
      <?php if (!$quals && !$exps): ?>
        <div class="tl-item"><span class="yr">Verified</span><h4>M.S. Ophthalmology</h4><p>Medical Director · Cataract &amp; Refractive Consultant, Vision Plus Eye Centre</p></div>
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
    <?php if (!$posts): ?>
      <div class="grid-3" style="margin-top:18px">
        <?php foreach (array_slice(seo_blueprint()['guides'], 0, 3, true) as $slug => $guide): ?>
        <a class="card" href="<?= APP_URL ?>/patient-guides/<?= e($slug) ?>/" style="color:inherit">
          <span class="date">Draft · doctor review required</span>
          <h3 style="margin-top:8px"><?= e($guide['title']) ?></h3>
          <p>Article copy is not published until it has been reviewed by the clinic.</p>
          <span class="link">View review outline →</span>
        </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <div class="center" style="margin-top:34px"><a class="btn btn-outline" href="<?= APP_URL ?>/patient-guides/">All Patient Guides</a></div>
  </div>
</section>

<!-- ================= LOCATIONS ================= -->
<section class="section soft">
  <div class="container">
    <div class="center" style="margin-bottom:40px">
      <span class="eyebrow">Vision Plus Eye Centre</span>
      <h2 class="section-title">Vision Plus Eye Centre Locations</h2>
    </div>
    <div class="grid-2">
      <?php foreach ($locs as $l): ?>
      <div class="loc-card">
        <h3><?= e($l['name']) ?></h3>
        <p><?= e($l['address']) ?></p>
        <div class="hours"><strong>Centre opening hours</strong><br><?= e($l['hours_weekday']) ?><br><?= e($l['hours_sunday']) ?></div>
        <?php if ($l['doctor_availability_note']): ?><p style="font-size:.88rem"><?= e($l['doctor_availability_note']) ?></p><?php endif; ?>
        <div style="margin-top:14px;display:flex;gap:12px;flex-wrap:wrap">
          <a class="btn btn-primary btn-sm" href="tel:<?= e(preg_replace('/[^0-9+]/','',$l['phone1'])) ?>">Call Clinic</a>
          <?php if ($l['map_link']): ?><a class="btn btn-outline btn-sm" href="<?= e($l['map_link']) ?>" target="_blank" rel="noopener">Directions</a><?php endif; ?>
          <a class="btn btn-outline btn-sm" href="https://visionplus.net.in/contact.php#locations" target="_blank" rel="noopener noreferrer">Clinic details</a>
          <a class="btn btn-outline btn-sm" href="<?= e(visionplus_booking_url('home-location')) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="home-location">Book</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= FAQ ================= -->
<section class="section">
  <div class="container" style="max-width:820px">
    <div class="center" style="margin-bottom:40px">
      <span class="eyebrow">FAQs</span>
      <h2 class="section-title">Common Questions</h2>
    </div>
    <div class="faq">
      <?php foreach ($homeBlueprintFaqs as $f): ?>
      <?php $approvedFaq = $homeFaqAnswers[strtolower(trim($f['question']))] ?? null; ?>
      <details>
        <summary><?= e($f['question']) ?></summary>
        <div class="faq-a">
          <?php if ($approvedFaq): ?>
            <?= e($approvedFaq['answer']) ?>
          <?php else: ?>
            <span class="provider-note">Answer pending doctor approval.</span>
          <?php endif; ?>
        </div>
      </details>
      <?php endforeach; ?>
    </div>
    <div class="center" style="margin-top:24px"><a class="btn btn-outline" href="<?= APP_URL ?>/faq/">All 16 FAQ topics</a></div>
  </div>
</section>

<!-- ================= FINAL CTA ================= -->
<section class="section">
  <div class="container">
    <div class="band" style="grid-template-columns:1fr;text-align:center;display:block">
      <span class="eyebrow" style="color:#8fd8dc">Take the First Step</span>
      <h2><?= e($appointmentHeading) ?></h2>
      <p style="max-width:560px;margin:16px auto 28px">Request a consultation to understand your eye condition and the options that may be appropriate for you.</p>
      <a class="btn btn-gold" href="<?= e(visionplus_booking_url('home-footer')) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="home-footer">Book at Vision Plus</a>
    </div>
  </div>
</section>

<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
