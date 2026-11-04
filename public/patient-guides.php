<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
$pageNoindex = false;
$pageNeedsClinicalReview = true;
$useLongFormStyles = true;
$pageStructuredType = 'CollectionPage';
$seoTitle = 'Eye Health Guides by Dr. Ritu Aurora';
$seoDescription = 'Plain-language guides on cataract, glaucoma, children\'s eyes and dry eye, written and reviewed by Dr. Ritu Aurora of Vision Plus Eye Centre, Noida.';
$guides = seo_blueprint()['guides'];
$guideCopyBySlug = require dirname(__DIR__) . '/app/data/patient-guides-content.php';
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<main class="vp-longform treatment-directory guide-library-page">
  <section class="page-hero lf-hero">
    <div class="container lf-hero-inner">
      <nav class="lf-crumbs" aria-label="Breadcrumb"><a href="<?= APP_URL ?>/">Home</a><span class="lf-separator" aria-hidden="true">/</span><span aria-current="page">Patient Guides</span></nav>
      <span class="treatment-kicker">PATIENT GUIDES · EYE HEALTH</span>
      <h1>Eye Health Guides from Dr. Ritu Aurora</h1>
      <p class="lf-intro">Browse practical guides on cataract decisions, children’s eye health, glaucoma, dry eye and refractive care. Each article explains useful terms, suggests questions to ask and links to a relevant next step.</p>
      <div class="treatment-hero-actions">
        <a class="btn btn-gold" href="#guide-library">Explore all guides</a>
        <a class="btn btn-white" href="<?= APP_URL ?>/contact/">Contact the clinic</a>
      </div>
    </div>
  </section>
  <section class="section" id="guide-library">
    <div class="container">
      <div class="treatment-section-heading">
        <span class="eyebrow">12 practical topics</span>
        <h2 class="section-title">Browse the guide library</h2>
        <p class="section-sub">Choose a topic to read the full guide, then discuss personal symptoms, test results or treatment choices with a qualified eye-care professional.</p>
      </div>
      <div class="grid-3">
        <?php foreach ($guides as $slug => $guide): ?>
        <?php $guideCopy = $guideCopyBySlug[$slug] ?? []; ?>
        <a class="card guide-library-card" href="<?= APP_URL ?>/patient-guides/<?= e($slug) ?>/">
          <span class="date">Patient education · <?= sprintf('%02d', array_search($slug, array_keys($guides), true) + 1) ?></span>
          <h2><?= e($guide['title']) ?></h2>
          <p><?= e($guideCopy['intro'] ?? 'Read this guide and prepare questions for your eye-care appointment.') ?></p>
          <span class="link">Read this guide →</span>
        </a>
        <?php endforeach; ?>
      </div>
      <div class="treatment-review-card guide-review-note">
        <span class="treatment-review-icon" aria-hidden="true">i</span>
        <h2>Medical review status</h2>
        <p>These pages are educational drafts awaiting clinic review. They are not a diagnosis, a personal treatment plan, or confirmation that a specific service is available. Contact the clinic to confirm current services and appointment details.</p>
      </div>
    </div>
  </section>
</main>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
