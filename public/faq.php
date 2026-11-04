<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
$pageNoindex = true;
$pageNeedsClinicalReview = true;
$seoTitle = 'FAQs | Dr. Ritu Aurora, Vision Plus Eye Centre';
$seoDescription = 'Common questions about eye care, clinic locations and appointments at Vision Plus Eye Centre.';
$approvedFaqs = all_approved_faqs();
$approvedByQuestion = [];
foreach ($approvedFaqs as $approvedFaq) {
    $approvedByQuestion[strtolower(trim((string)$approvedFaq['question']))] = $approvedFaq;
}
$faqTopics = seo_blueprint()['faqs'];
$displayFaqs = array_values(array_filter(
    $faqTopics,
    static fn(array $faq): bool => isset($approvedByQuestion[strtolower(trim((string)$faq['question']))])
));
$allFaqsApproved = count($displayFaqs) >= count($faqTopics);
$pageNoindex = !$allFaqsApproved;
$pageNeedsClinicalReview = $pageNoindex;
$seoTitle = $allFaqsApproved
    ? 'FAQs | Dr. Ritu Aurora, Eye Surgeon Noida'
    : 'FAQs | Dr. Ritu Aurora, Vision Plus Eye Centre';
$seoDescription = $allFaqsApproved
    ? 'Answers to common questions about consulting Dr. Ritu Aurora: where, when, what to bring, surgeries she performs and how to book at Vision Plus.'
    : 'Common questions about eye care, clinic locations and appointments at Vision Plus Eye Centre.';
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / FAQs</div>
  <h1>Frequently Asked Questions</h1><p>Find information about eye care and clinic visits. For personal advice, please contact the clinic.</p>
</div></section>
<section class="section"><div class="container" style="max-width:820px">
  <?php if (!$allFaqsApproved): ?>
  <div class="card" style="border-left:5px solid var(--gold);margin-bottom:30px">
    <strong>More answers are being prepared.</strong>
    <p style="margin:8px 0 0">For current clinic information or advice about your own care, please contact Vision Plus Eye Centre.</p>
  </div>
  <?php endif; ?>
  <div class="faq">
    <?php foreach ($displayFaqs as $faq): ?>
      <?php $approved = $approvedByQuestion[strtolower(trim($faq['question']))] ?? null; ?>
      <details>
        <summary><?= e($faq['question']) ?></summary>
        <div class="faq-a">
          <?= e($approved['answer']) ?>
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
