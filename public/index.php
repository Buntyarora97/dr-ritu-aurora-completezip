<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/views/public-header.php';

$treatments = [];
try { $treatments = db()->query("SELECT * FROM treatments WHERE status='published' AND sort_order<=6 ORDER BY sort_order LIMIT 6")->fetchAll(); } catch (Throwable $e) {}
$quals = [];
try { $quals = db()->query("SELECT * FROM doctor_qualifications WHERE status='published' ORDER BY sort_order")->fetchAll(); } catch (Throwable $e) {}
$exps = [];
try { $exps = db()->query("SELECT * FROM doctor_experience WHERE status='published' ORDER BY sort_order")->fetchAll(); } catch (Throwable $e) {}
$posts = [];
try { $posts = db()->query("SELECT p.*, c.name AS cat FROM blog_posts p LEFT JOIN blog_categories c ON c.id=p.category_id WHERE p.status='published' ORDER BY p.published_at DESC LIMIT 3")->fetchAll(); } catch (Throwable $e) {}
$testis = published('testimonials');
$homeFaqs = faqs_for('homepage');
$locs = published('clinic_locations');
$contrib = [];
try { $contrib = db()->query("SELECT * FROM doctor_contributions WHERE status='published' ORDER BY sort_order")->fetchAll(); } catch (Throwable $e) {}
$doc = get_doctor();
$initials = 'RA';
?>
<!-- ================= HERO ================= -->
<section class="hero">
  <div class="container hero-grid">
    <div>
      <span class="eyebrow"><?= e($doc['designation'] ?? 'Medical Director | Cataract & Refractive Consultant') ?></span>
      <h1><?= e($doc['full_name'] ?? 'Dr. Ritu Aurora') ?> <span class="accent">— Clarity in Vision. Confidence in Care.</span></h1>
      <p class="tagline">Ophthalmologist &amp; Eye Surgeon · Vision Plus Eye Centre, Noida</p>
      <p class="lead">Explore personalised cataract and refractive eye-care consultations with individualised surgical planning, honest guidance and clear communication at every step.</p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="<?= APP_URL ?>/appointment.php">Book a Consultation</a>
        <a class="btn btn-outline" href="<?= APP_URL ?>/treatments.php">Explore Eye Treatments</a>
      </div>
    </div>
    <div class="hero-photo">
      <div class="frame">
        <?php if (!empty($doc['hero_photo'])): ?>
          <img src="<?= APP_URL ?>/../<?= e($doc['hero_photo']) ?>" alt="<?= e($doc['full_name']) ?>" style="width:100%;height:100%;object-fit:cover">
        <?php else: ?>
          <span class="ph-initials">Dr. RA</span>
          <span class="ph-label">Authentic photograph<br>placeholder — upload via Admin Panel</span>
        <?php endif; ?>
      </div>
      <div class="badge">
        <span class="ic">👁</span>
        <span><strong>Cataract &amp; Refractive Care</strong><span>Vision Plus Eye Centre, Noida</span></span>
      </div>
    </div>
  </div>
</section>

<div class="qual-strip">
  <div class="container">
    <div class="q">MBBS — Maulana Azad Medical College</div>
    <div class="q">MS Ophthalmology — MAMC, New Delhi</div>
    <div class="q">Cataract &amp; Refractive Consultant</div>
    <div class="q">Medical Director, Vision Plus Eye Centre</div>
  </div>
</div>

<!-- ================= ABOUT ================= -->
<section class="section">
  <div class="container split">
    <div>
      <div class="about-photo">
        <?php if (!empty($doc['photo'])): ?>
          <img src="<?= APP_URL ?>/../<?= e($doc['photo']) ?>" alt="<?= e($doc['full_name']) ?>" style="width:100%;height:100%;object-fit:cover;border-radius:26px">
        <?php else: ?>
          <span class="ph-initials">Dr. RA</span>
          <span class="ph-sub">Dr. Ritu Aurora<br>Medical Director</span>
        <?php endif; ?>
      </div>
      <p class="photo-note">Clinical focus: cataract surgery, IOL selection &amp; refractive vision correction</p>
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
      <span class="eyebrow">Core Treatments</span>
      <h2 class="section-title">Cataract &amp; Refractive Eye Care</h2>
      <p class="section-sub">Every eye is different. Every treatment plan begins with careful measurement and an unhurried consultation.</p>
    </div>
    <div class="grid-3">
      <?php foreach ($treatments as $i => $t): ?>
      <a class="card treat-card" href="<?= APP_URL ?>/treatment.php?slug=<?= e($t['slug']) ?>" style="color:inherit;text-decoration:none">
        <span class="num">0<?= $i+1 ?></span>
        <span class="ic">👁</span>
        <h3><?= e($t['title']) ?></h3>
        <p><?= e($t['summary']) ?></p>
        <span class="link">Learn more →</span>
      </a>
      <?php endforeach; ?>
    </div>
    <div class="center" style="margin-top:36px"><a class="btn btn-outline" href="<?= APP_URL ?>/treatments.php">View All Treatments</a></div>
  </div>
</section>

<!-- ================= CATARACT BAND ================= -->
<section class="section">
  <div class="container">
    <div class="band">
      <div>
        <span class="eyebrow" style="color:#8fd8dc">Cataract Expertise</span>
        <h2>Why Lens Choice Matters as Much as the Surgery</h2>
        <p style="margin:16px 0">Cataract surgery is among the most successful procedures in modern medicine — but the lens selected, and how honestly the options are explained, shape your visual life afterwards. Precise biometry, careful discussion of monofocal, toric, multifocal and EDOF options, and realistic expectations are the foundation of good planning.</p>
        <a class="btn btn-gold" href="<?= APP_URL ?>/treatment.php?slug=cataract-surgery-noida">Plan Your Cataract Consultation</a>
      </div>
      <div>
        <ul class="check-list" style="margin:0">
          <li style="color:#fff">Precise IOL power calculation</li>
          <li style="color:#fff">Toric options for astigmatism</li>
          <li style="color:#fff">Multifocal &amp; EDOF suitability review</li>
          <li style="color:#fff">Honest discussion of trade-offs</li>
          <li style="color:#fff">Structured postoperative follow-up</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ================= REFRACTIVE ================= -->
<section class="section soft">
  <div class="container">
    <div class="center" style="margin-bottom:48px">
      <span class="eyebrow">Spectacle Independence</span>
      <h2 class="section-title">Refractive Vision Correction Options</h2>
      <p class="section-sub">LASIK, PRK, SMILE, ICL and lens-based correction — compared honestly. Not every option is appropriate or available for every patient; suitability is decided by detailed measurements.</p>
    </div>
    <div class="grid-3">
      <?php
      $refr = ['lasik-surgery-noida'=>'Corneal laser reshaping with rapid recovery','icl-surgery-noida'=>'Implantable lens for high powers & thin corneas','prk-noida'=>'Surface laser option when LASIK is unsuitable'];
      foreach ($refr as $slug => $desc):
        try { $st = db()->prepare("SELECT title FROM treatments WHERE slug=? AND status='published'"); $st->execute([$slug]); $rt = $st->fetch(); } catch (Throwable $e) { $rt = false; }
        if (!$rt) continue;
      ?>
      <a class="card" href="<?= APP_URL ?>/treatment.php?slug=<?= e($slug) ?>" style="color:inherit">
        <span class="ic">✨</span>
        <h3><?= e($rt['title']) ?></h3>
        <p><?= e($desc) ?></p>
        <span class="link">Learn more →</span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= EDUCATION TIMELINE ================= -->
<section class="section">
  <div class="container split">
    <div>
      <span class="eyebrow">Education &amp; Training</span>
      <h2 class="section-title">A Foundation Built at MAMC, New Delhi</h2>
      <p style="color:var(--muted)">Undergraduate and postgraduate medical education at one of India''s most respected medical institutions, followed by extensive clinical practice in cataract and refractive ophthalmology.</p>
      <a class="btn btn-outline" style="margin-top:24px" href="<?= APP_URL ?>/about-dr-ritu-aurora.php">Qualifications &amp; Experience</a>
    </div>
    <div class="timeline">
      <?php foreach ($quals as $q): ?>
      <div class="tl-item">
        <span class="yr"><?= $q['year'] ? e((string)$q['year']) : '—' ?></span>
        <h4><?= e($q['degree']) ?></h4>
        <p><?= e($q['institution']) ?><?= $q['description'] ? ' — ' . e($q['description']) : '' ?></p>
      </div>
      <?php endforeach; ?>
      <div class="tl-item">
        <span class="yr">Career</span>
        <h4><?= e($exps[0]['role'] ?? 'Medical Director') ?></h4>
        <p><?= e($exps[0]['organization'] ?? 'Vision Plus Eye Centre, Noida') ?></p>
      </div>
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
      <div class="card"><span class="ic">🎧</span><h3>Listen First</h3><p>Your symptoms, daily visual demands and concerns shape what "good vision" means for you — before any instrument is used.</p></div>
      <div class="card"><span class="ic">🔬</span><h3>Examine Thoroughly</h3><p>Refraction, biometry, corneal mapping and retinal evaluation — the measurements that make advice safe and individual.</p></div>
      <div class="card"><span class="ic">💬</span><h3>Explain Honestly</h3><p>Benefits, alternatives, risks and limitations in plain language — including when the best decision is no procedure at all.</p></div>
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
      <a class="card" href="<?= APP_URL ?>/article.php?slug=<?= e($p['slug']) ?>" style="color:inherit">
        <span class="date"><?= e($p['cat'] ?? 'Eye Health') ?></span>
        <h3 style="margin-top:8px"><?= e($p['title']) ?></h3>
        <p><?= e($p['excerpt']) ?></p>
        <span class="link">Read article →</span>
      </a>
      <?php endforeach; ?>
    </div>
    <div class="center" style="margin-top:34px"><a class="btn btn-outline" href="<?= APP_URL ?>/blog.php">All Articles</a></div>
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
      <h2 class="section-title">Two Centres, One Standard of Care</h2>
    </div>
    <div class="grid-2">
      <?php foreach ($locs as $l): ?>
      <div class="loc-card">
        <h3>📍 <?= e($l['name']) ?></h3>
        <p><?= e($l['address']) ?></p>
        <div class="hours"><strong>Timings</strong><br><?= e($l['hours_weekday']) ?><br><?= e($l['hours_sunday']) ?></div>
        <?php if ($l['doctor_availability_note']): ?><p style="font-size:.88rem">ℹ️ <?= e($l['doctor_availability_note']) ?></p><?php endif; ?>
        <div style="margin-top:14px;display:flex;gap:12px;flex-wrap:wrap">
          <a class="btn btn-primary btn-sm" href="tel:<?= e(preg_replace('/\s+/','',$l['phone1'])) ?>">Call Clinic</a>
          <?php if ($l['map_link']): ?><a class="btn btn-outline btn-sm" href="<?= e($l['map_link']) ?>" target="_blank" rel="noopener">Directions</a><?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= FINAL CTA ================= -->
<section class="section">
  <div class="container">
    <div class="band" style="grid-template-columns:1fr;text-align:center;display:block">
      <span class="eyebrow" style="color:#8fd8dc">Take the First Step</span>
      <h2>Discuss Your Vision with Dr. Ritu Aurora</h2>
      <p style="max-width:560px;margin:16px auto 28px">Request a consultation to understand your eye condition and the options that may be appropriate for you.</p>
      <a class="btn btn-gold" href="<?= APP_URL ?>/appointment.php">Book a Consultation</a>
    </div>
  </div>
</section>

<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
