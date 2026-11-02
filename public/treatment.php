<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/views/public-header.php';

$slug = preg_replace('/[^a-z0-9\-]/', '', (string)($_GET['slug'] ?? ''));
$st = db()->prepare("SELECT t.*, c.name AS cat_name FROM treatments t LEFT JOIN treatment_categories c ON c.id=t.category_id WHERE t.slug = ? AND t.status = 'published'");
$st->execute([$slug]);
$t = $st->fetch();
if (!$t) { http_response_code(404); require dirname(__DIR__) . '/public/404.php'; exit; }

$faqs = faqs_for('treatment', (int)$t['id']);
$related = [];
$rs = db()->prepare("SELECT title, slug FROM treatments WHERE status='published' AND id != ? AND category_id <=> ? LIMIT 4");
$rs->execute([$t['id'], $t['category_id']]);
$related = $rs->fetchAll();
$locs = published('clinic_locations');
$attr = ['doctor'=>'Personally provided by Dr. Ritu Aurora','clinic_team'=>'Available through the Vision Plus team','education'=>'Educational information','pending'=>'Availability to be confirmed at the clinic'][$t['provider_type']] ?? '';
?>
<section class="page-hero">
  <div class="container">
    <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / <a href="<?= APP_URL ?>/treatments.php">Treatments</a> / <?= e($t['title']) ?></div>
    <h1><?= e($t['title']) ?></h1>
    <p><?= e($t['summary']) ?></p>
    <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap">
      <a class="btn btn-white" href="<?= APP_URL ?>/appointment.php">Book a Consultation</a>
      <a class="btn btn-outline" style="border-color:rgba(255,255,255,.5);color:#fff" href="tel:+918800313134">Call +91 8800313134</a>
    </div>
  </div>
</section>

<div class="section">
  <div class="container content-body" style="max-width:860px">
    <?php if ($attr): ?><p style="font-size:.85rem;color:var(--muted)"><em><?= e($attr) ?></em></p><?php endif; ?>
    <h2>Understanding the Condition &amp; Treatment</h2>
    <p class="multiline"><?= e($t['overview']) ?></p>

    <?php if ($t['symptoms']): ?><h2>Symptoms &amp; Warning Signs</h2><p class="multiline"><?= e($t['symptoms']) ?></p><?php endif; ?>
    <?php if ($t['indications']): ?><h2>Who May Need Assessment</h2><p class="multiline"><?= e($t['indications']) ?></p><?php endif; ?>
    <?php if ($t['diagnostics']): ?><h2>Diagnostic Tests</h2><p class="multiline"><?= e($t['diagnostics']) ?></p><?php endif; ?>
    <?php if ($t['procedure_details']): ?><h2>About the Procedure</h2><p class="multiline"><?= e($t['procedure_details']) ?></p><?php endif; ?>
    <?php if ($t['benefits']): ?><h2>Benefits</h2><p class="multiline"><?= e($t['benefits']) ?></p><?php endif; ?>
    <?php if ($t['risks']): ?><h2>Risks &amp; Limitations</h2><p class="multiline"><?= e($t['risks']) ?></p><?php endif; ?>
    <?php if ($t['recovery']): ?><h2>Recovery &amp; Aftercare</h2><p class="multiline"><?= e($t['recovery']) ?></p><?php endif; ?>
    <?php if ($t['cost_notes']): ?><h2>Cost Considerations</h2><p class="multiline"><?= e($t['cost_notes']) ?></p><?php endif; ?>

    <h2>Why Consult Dr. Ritu Aurora</h2>
    <p>MBBS and MS Ophthalmology from Maulana Azad Medical College, New Delhi, with extensive clinical experience in cataract, refractive and comprehensive ophthalmic care. Her consultation style emphasises careful examination, honest discussion of options and individualised planning — including telling you clearly when a procedure is not the right choice.</p>

    <?php if ($faqs): ?>
    <h2>Frequently Asked Questions</h2>
    <div class="faq">
      <?php foreach ($faqs as $f): ?>
      <details><summary><?= e($f['question']) ?></summary><div class="faq-a"><?= e($f['answer']) ?></div></details>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="disclaimer-box">The information on this page is general educational content and does not replace a personal consultation. Treatment suitability depends on a detailed eye examination. Your ophthalmologist will explain the benefits, alternatives and risks specific to your eyes.</div>
  </div>
</div>

<?php if ($related): ?>
<section class="section soft">
  <div class="container">
    <h2 class="section-title" style="margin-bottom:30px">Related Treatments</h2>
    <div class="grid-3">
      <?php foreach ($related as $r): ?>
      <a class="card" href="<?= APP_URL ?>/treatment.php?slug=<?= e($r['slug']) ?>" style="color:inherit"><h3><?= e($r['title']) ?></h3><span class="link">Learn more →</span></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section">
  <div class="container">
    <div class="band" style="grid-template-columns:1fr;display:block;text-align:center">
      <h2>Book a Consultation</h2>
      <p style="margin:12px auto 22px;max-width:520px"><?= e($locs[0]['name'] ?? 'Vision Plus Eye Centre') ?> · <?= e($locs[0]['address'] ?? 'Sector 51, Noida') ?></p>
      <a class="btn btn-gold" href="<?= APP_URL ?>/appointment.php">Request an Appointment</a>
    </div>
  </div>
</section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
