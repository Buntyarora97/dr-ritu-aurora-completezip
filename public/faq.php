<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
$pageNoindex = true;
$pageNeedsClinicalReview = true;
$seoTitle = 'FAQ review draft | Dr. Ritu Aurora';
$seoDescription = 'Questions from the approved SEO blueprint. Answers are withheld until medical review.';
$approvedFaqs = all_approved_faqs();
$approvedByQuestion = [];
foreach ($approvedFaqs as $approvedFaq) {
    $approvedByQuestion[strtolower(trim((string)$approvedFaq['question']))] = $approvedFaq;
}
$blueprintFaqs = seo_blueprint()['faqs'];
$allFaqsApproved = count($approvedByQuestion) >= count($blueprintFaqs);
$pageNoindex = !$allFaqsApproved;
$pageNeedsClinicalReview = $pageNoindex;
$seoTitle = $allFaqsApproved
    ? 'FAQs | Dr. Ritu Aurora, Eye Surgeon Noida'
    : 'FAQ review draft | Dr. Ritu Aurora';
$seoDescription = $allFaqsApproved
    ? 'Answers to common questions about consulting Dr. Ritu Aurora: where, when, what to bring, surgeries she performs and how to book at Vision Plus.'
    : 'Questions from the SEO blueprint. Answers are withheld until medical review.';
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / FAQs</div>
  <h1>Frequently Asked Questions</h1><p>Approved answers appear here after medical review and source verification.</p>
</div></section>
<section class="section"><div class="container" style="max-width:820px">
  <?php if (!$allFaqsApproved): ?>
  <div class="card" style="border-left:5px solid var(--gold);margin-bottom:30px">
    <strong>FAQ answers are still waiting for doctor approval.</strong>
    <p style="margin:8px 0 0">Unapproved answers are not shown. The workbook contains 16 questions; each answer must be reviewed in the clinic content approval flow.</p>
  </div>
  <?php endif; ?>
  <div class="faq">
    <?php foreach ($blueprintFaqs as $faq): ?>
      <?php $approved = $approvedByQuestion[strtolower(trim($faq['question']))] ?? null; ?>
      <details>
        <summary><?= e($faq['question']) ?></summary>
        <div class="faq-a">
          <?php if ($approved): ?>
            <?= e($approved['answer']) ?>
          <?php else: ?>
            <span class="provider-note">Answer withheld pending doctor approval · Page: <?= e($faq['page']) ?></span>
          <?php endif; ?>
        </div>
      </details>
    <?php endforeach; ?>
  </div>
  <div class="center" style="margin-top:30px">
    <a class="btn btn-primary" href="<?= e(visionplus_booking_url('faq')) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="faq">Book through Vision Plus</a>
    <a class="btn btn-outline" href="https://visionplus.net.in/contact.php#locations" target="_blank" rel="noopener noreferrer">Ask Vision Plus about insurance and CGHS</a>
  </div>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
