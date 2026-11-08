<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';

$pageNoindex = false;
$pageNeedsClinicalReview = true;
$useLongFormStyles = true;
$seoTitle = 'FAQs | Dr. Ritu Aurora, Eye Surgeon Noida';
$seoDescription = 'Answers to common questions about consulting Dr. Ritu Aurora: where, when, what to bring, surgeries she performs and how to book at Vision Plus.';

$approvedFaqs = all_approved_faqs();
$approvedByQuestion = [];
foreach ($approvedFaqs as $approvedFaq) {
    $approvedByQuestion[strtolower(trim((string)$approvedFaq['question']))] = $approvedFaq;
}
$faqCopy = require dirname(__DIR__) . '/app/data/faq-content.php';
$faqTopics = seo_blueprint()['faqs'];
$displayFaqs = [];
foreach ($faqTopics as $faqTopic) {
    $question = (string)($faqTopic['question'] ?? '');
    $key = strtolower(trim($question));
    $approved = $approvedByQuestion[$key] ?? null;
    $draft = $faqCopy[$question] ?? null;
    if (!is_array($approved) && !is_array($draft)) {
        continue;
    }
    $faqTopic['answer'] = is_array($approved)
        ? (string)$approved['answer']
        : (string)$draft['answer'];
    $faqTopic['category'] = (string)($draft['category'] ?? 'General eye-care questions');
    $faqTopic['is_approved'] = is_array($approved);
    $displayFaqs[] = $faqTopic;
}
$allFaqsApproved = count($displayFaqs) === count($faqTopics)
    && count($approvedByQuestion) >= count($faqTopics);
$pageFaqSchemaItems = array_values(array_filter(
    $displayFaqs,
    static fn(array $faq): bool => !empty($faq['is_approved'])
));
$pageNoindex = !$allFaqsApproved;
$pageNeedsClinicalReview = $pageNoindex;
$seoTitle = 'FAQs | Dr. Ritu Aurora, Eye Surgeon Noida';
$seoDescription = 'Answers to common questions about consulting Dr. Ritu Aurora: where, when, what to bring, surgeries she performs and how to book at Vision Plus.';

$faqGroups = [];
foreach ($displayFaqs as $faq) {
    $faqGroups[$faq['category']][] = $faq;
}
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<main class="vp-longform treatment-directory faq-directory">
  <section class="page-hero lf-hero">
    <div class="container lf-hero-inner">
      <nav class="lf-crumbs" aria-label="Breadcrumb">
        <a href="<?= APP_URL ?>/">Home</a>
        <span class="lf-separator" aria-hidden="true">/</span>
        <span aria-current="page">FAQs</span>
      </nav>
      <div class="faq-hero-layout">
        <div class="faq-hero-copy">
          <span class="treatment-kicker">EYE CARE · PATIENT QUESTIONS</span>
          <h1>Frequently Asked Questions</h1>
          <p class="lf-intro">Find answers to common searches about cataract surgery in Noida, phaco, glaucoma and MIGS, children’s vision, dry eye, myopia management and clinic visits. These general answers help you prepare questions; they cannot diagnose an eye condition or replace advice based on your examination.</p>
          <div class="treatment-hero-actions">
            <a class="btn btn-gold" href="#faq-library">Browse all FAQs</a>
            <a class="btn btn-white" href="<?= APP_URL ?>/contact/">Contact Vision Plus</a>
          </div>
          <div class="treatment-trust-row" aria-label="FAQ topics">
            <span>Cataract &amp; phaco</span><span>Glaucoma &amp; MIGS</span><span>Children’s eye health</span><span>Appointments &amp; costs</span>
          </div>
        </div>
        <aside class="faq-hero-visual" aria-label="Helpful questions to take to your appointment">
          <img src="<?= APP_URL ?>/assets/images/friendly-eye-doctor-in-modern-clinic-1793612074386.webp" alt="Dr. Ritu Aurora in the Vision Plus Eye Centre examination room" width="640" height="800" loading="eager" decoding="async" fetchpriority="high">
          <div class="faq-hero-visual-card">
            <span class="faq-hero-visual-label">FOR YOUR NEXT VISIT</span>
            <strong>Questions worth asking</strong>
            <span>What did the examination show?</span>
            <span>What options should I discuss?</span>
            <span>When should I follow up?</span>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <section class="section faq-directory-intro">
    <div class="container">
      <div class="faq-category-nav" aria-label="FAQ categories">
        <?php foreach ($faqGroups as $category => $items): ?>
        <?php $categoryId = 'faq-' . strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $category), '-')); ?>
        <a href="#<?= e($categoryId) ?>"><?= e($category) ?><span><?= count($items) ?></span></a>
        <?php endforeach; ?>
      </div>
      <div class="faq-content-guide">
        <div>
          <span class="eyebrow">How to use these answers</span>
          <h2 class="section-title">Search questions are a starting point—not a diagnosis</h2>
        </div>
        <p>Use the questions to find a topic and prepare for a conversation with an eye-care professional. Symptoms can overlap, and a search phrase cannot show what an examination would reveal. If you already have a diagnosis, ask your clinician how the answer applies to your history, test results and daily needs.</p>
        <p>For a treatment decision, ask what the examination showed, what alternatives exist, what benefits and limitations matter to you, and what follow-up is recommended. For clinic services, addresses, timings, estimates, insurance or CGHS, confirm current details directly with Vision Plus before travelling or making financial plans.</p>
      </div>
    </div>
  </section>

  <section class="section soft" id="faq-library">
    <div class="container faq-directory-container">
      <?php foreach ($faqGroups as $category => $items): ?>
      <?php $categoryId = 'faq-' . strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $category), '-')); ?>
      <section class="faq-topic-group" id="<?= e($categoryId) ?>" aria-labelledby="<?= e($categoryId) ?>-title">
        <div class="faq-topic-heading">
          <span class="eyebrow"><?= count($items) ?> common questions</span>
          <h2 class="section-title" id="<?= e($categoryId) ?>-title"><?= e($category) ?></h2>
        </div>
        <div class="faq faq-topic-list">
          <?php foreach ($items as $index => $faq): ?>
          <details>
            <summary><?= e($faq['question']) ?></summary>
            <div class="faq-a"><?= e($faq['answer']) ?></div>
          </details>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="section">
    <div class="container faq-followup-grid">
      <article>
        <span class="eyebrow">Before an eye appointment</span>
        <h2 class="section-title">Bring the details that help answer your question</h2>
        <p>For an eye-care consultation or second opinion, bring old prescriptions, available test reports, operation records if relevant, a current medicines list and a note about when symptoms began. Tell the clinician about allergies, previous eye treatment and any changes since your last visit. If a document is missing, explain what you know and ask whether it is needed.</p>
        <p>Write your questions down so you can use the appointment well. Ask the clinic if there are preparation instructions for your visit or a particular test. Do not change prescribed eye drops or other medicines based on a general FAQ. Follow instructions from the clinician who knows your case.</p>
        <div class="faq-related-links">
          <a href="<?= APP_URL ?>/treatments/">Explore treatment information <span aria-hidden="true">→</span></a>
          <a href="<?= APP_URL ?>/eye-conditions/">Browse eye-condition topics <span aria-hidden="true">→</span></a>
          <a href="<?= APP_URL ?>/patient-guides/">Read patient guides <span aria-hidden="true">→</span></a>
          <a href="https://wa.me/918800313134?text=Hello%20Vision%20Plus%2C%20please%20share%20current%20CGHS%20and%20insurance%20information." target="_blank" rel="noopener noreferrer">CGHS and insurance at Vision Plus <span aria-hidden="true">↗</span></a>
          <a href="https://wa.me/918800313134?text=Hello%20Vision%20Plus%2C%20please%20share%20current%20cataract%20surgery%20cost%20information." target="_blank" rel="noopener noreferrer">Ask for current cataract cost information <span aria-hidden="true">↗</span></a>
        </div>
      </article>
      <aside class="faq-urgent-note">
        <span class="eyebrow">Urgent symptoms</span>
        <h2>Know when not to wait for an FAQ</h2>
        <p>Sudden vision loss, severe eye pain, a significant injury, a curtain-like shadow, or flashes with many new floaters need prompt medical assessment. Do not wait for an online answer or a routine booking if a symptom is sudden, severe or rapidly worsening. This website is not an emergency service.</p>
        <a class="btn btn-outline" href="<?= APP_URL ?>/contact/">Contact the clinic</a>
      </aside>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="band faq-final-cta">
        <div>
          <span class="eyebrow">Vision Plus Eye Centre</span>
          <h2>Need an answer about your own eyes?</h2>
          <p>Contact the clinic to confirm current services, appointment availability, location and any insurance or CGHS requirements.</p>
        </div>
        <div class="treatment-cta-actions">
          <a class="btn btn-gold" href="<?= e(visionplus_booking_url('faq')) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="faq">Book through Vision Plus</a>
          <a class="btn btn-outline" href="<?= APP_URL ?>/contact/">Ask the clinic</a>
        </div>
      </div>
    </div>
  </section>
</main>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
