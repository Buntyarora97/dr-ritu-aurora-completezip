<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';

$slug = preg_replace('/[^a-z0-9\-]/', '', (string)($_GET['slug'] ?? ''));
$st = db()->prepare("SELECT * FROM eye_conditions WHERE slug = ? AND status = 'published' AND medical_reviewer IS NOT NULL AND medical_reviewed_at IS NOT NULL AND source_references IS NOT NULL");
$st->execute([$slug]);
$c = $st->fetch();
if (!$c) {
    http_response_code(404);
    $pageNoindex = true;
    $isNotFoundPage = true;
    require_once dirname(__DIR__) . '/app/views/public-header.php';
    require dirname(__DIR__) . '/public/404.php';
    exit;
}
$seoTitle = $c['meta_title'] ?: ($c['title'] . ' | Eye Health Information');
$seoDescription = $c['meta_description'] ?: (string)$c['summary'];
require_once dirname(__DIR__) . '/app/views/public-header.php';
$faqs = faqs_for('condition', (int)$c['id']);
?>
<section class="page-hero">
  <div class="container">
    <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / <a href="<?= APP_URL ?>/eye-conditions">Eye Conditions</a> / <?= e($c['title']) ?></div>
    <h1><?= e($c['title']) ?></h1>
    <p><?= e($c['summary']) ?></p>
  </div>
</section>
<div class="section">
  <div class="container content-body" style="max-width:860px">
    <h2>Overview</h2><p class="multiline"><?= e($c['description']) ?></p>
    <?php foreach (['symptoms'=>'Symptoms','causes'=>'Causes','risk_factors'=>'Risk Factors','diagnosis'=>'Diagnostic Evaluation','treatment_options'=>'Treatment Options','complications'=>'Possible Complications','when_to_seek'=>'When to Seek Medical Assessment','prevention'=>'Prevention &amp; Monitoring'] as $k=>$label): if ($c[$k]): ?>
    <h2><?= $label ?></h2><p class="multiline"><?= e($c[$k]) ?></p>
    <?php endif; endforeach; ?>
    <?php if ($faqs): ?><h2>FAQs</h2>
    <div class="faq"><?php foreach ($faqs as $f): ?><details><summary><?= e($f['question']) ?></summary><div class="faq-a"><?= e($f['answer']) ?></div></details><?php endforeach; ?></div>
    <?php endif; ?>
    <div class="medical-note"><strong>Medical review:</strong> <?= e($c['medical_reviewer']) ?> · Reviewed <?= e(date('d M Y', strtotime($c['medical_reviewed_at']))) ?><br><strong>Sources:</strong><br><?= nl2br(e($c['source_references'])) ?></div>
    <div class="disclaimer-box">This page provides general information for education and is not a substitute for professional medical advice, diagnosis or treatment. Please consult an ophthalmologist for guidance about your specific condition.</div>
  </div>
</div>
<section class="section soft"><div class="container"><div class="band" style="grid-template-columns:1fr;display:block;text-align:center">
  <h2>Concerned About Your Vision?</h2>
  <p style="margin:12px auto 22px;max-width:520px">A detailed evaluation is the first step toward clarity.</p>
   <a class="btn btn-gold" href="<?= APP_URL ?>/book-appointment">Book an Eye Examination</a>
</div></div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
