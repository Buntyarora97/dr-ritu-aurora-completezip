<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';

$pageNoindex = false;
$pageNeedsClinicalReview = true;
$useLongFormStyles = true;
$pageStructuredType = 'CollectionPage';
$seoTitle = 'Eye Treatment Topics in Noida | Dr. Ritu Aurora';
$seoDescription = 'Explore cataract, refractive and comprehensive eye-care topics. Confirm current services, fees and appointment availability with Vision Plus Eye Centre.';
$bookingUrl = visionplus_booking_url('treatment-directory');

$treatmentGroups = [
    [
        'id' => 'cataract',
        'eyebrow' => '01 · CATARACT CARE',
        'title' => 'Cataract treatment topics',
        'intro' => 'A cataract consultation is an opportunity to understand how a cloudy natural lens may be affecting vision, what an examination shows, and whether monitoring or a treatment discussion is appropriate. A treatment decision should be based on the person’s eye findings, needs and preferences—not on a website description alone.',
        'items' => [
            ['title' => 'Cataract Surgery', 'text' => 'Learn what a cataract assessment may cover, which questions to raise, and how an ophthalmologist discusses possible next steps. The clinic must confirm the current service and the clinician available for your visit.', 'url' => '/cataract-surgeon-noida/', 'cta' => 'Cataract care information'],
            ['title' => 'Intraocular Lens (IOL) Implantation', 'text' => 'Understand why lens options are discussed alongside eye measurements, visual priorities and individual trade-offs. Ask which choices are currently available and which, if any, are suitable in your case.', 'url' => '/cataract-surgeon-noida/#lens-choices', 'cta' => 'Explore lens discussions'],
            ['title' => 'Phacoemulsification', 'text' => 'Read a plain-language introduction to phaco and the kinds of questions patients can ask about the proposed approach, preparation, risks and follow-up. This topic page does not confirm personal availability.', 'url' => '/phaco-cataract-surgery-noida/', 'cta' => 'Read about phaco'],
            ['title' => 'Complicated Cataract Surgery', 'text' => 'Some eyes need additional planning because of other eye conditions, previous surgery or injury, or difficult examination findings. The clinician can explain what applies to your eye and whether a further opinion is useful.', 'url' => '/complicated-cataract-surgery/', 'cta' => 'Understand complex cases'],
            ['title' => 'Cataract Second Opinion', 'text' => 'A second opinion can help you understand a diagnosis, the reasons for a proposed plan, alternatives and unanswered questions. Bring available reports and ask the clinic how this appointment is arranged.', 'url' => '/second-opinion/', 'cta' => 'See second-opinion information'],
            ['title' => 'Paediatric (Child) Cataract Surgery', 'text' => 'A child’s eye concern needs assessment by an appropriate eye-care professional. Parents can ask how an examination is adapted to a child, what follow-up may involve and which services the clinic can provide.', 'url' => '/paediatric-cataract-surgery/', 'cta' => 'Read child cataract guidance'],
        ],
    ],
    [
        'id' => 'refractive',
        'eyebrow' => '02 · REFRACTIVE VISION',
        'title' => 'Refractive and glasses-reduction topics',
        'intro' => 'Refractive care looks at how the eye focuses and what may help a person see comfortably. Glasses, contact lenses and procedures are not interchangeable solutions for everyone. Eligibility, options and likely trade-offs need a proper assessment and a conversation with a qualified clinician.',
        'items' => [
            ['title' => 'Refractive surgery assessment', 'text' => 'An assessment helps determine whether a procedure should even be considered. Ask which tests are required, what findings could rule an option out, what alternatives remain, and which procedures are actually offered by the clinic.', 'url' => '/refractive-surgeon-noida/', 'cta' => 'Explore refractive assessment'],
            ['title' => 'LASIK Consultation & Surgery', 'text' => 'A consultation can cover suitability, eye measurements, potential benefits, limitations and risks. This page does not confirm that LASIK or a particular laser platform is available at Vision Plus.', 'url' => '/refractive-surgeon-noida/', 'cta' => 'Discuss refractive options'],
            ['title' => 'Femto LASIK, SMILE and Photorefractive Keratectomy (PRK)', 'text' => 'These names describe different procedure approaches and are not recommendations. Ask the clinician to explain whether a named option is available, why it might or might not suit your eyes, and what alternatives exist.', 'url' => '/refractive-surgeon-noida/', 'cta' => 'Ask about procedure options'],
            ['title' => 'Implantable Collamer Lens (ICL)', 'text' => 'Some refractive discussions include a lens-based option. The decision depends on a detailed eye assessment and individual factors. Confirm the available service, the clinician’s role, expected follow-up and any limits before proceeding.', 'url' => '/refractive-surgeon-noida/', 'cta' => 'Review lens-based options'],
            ['title' => 'Refractive Lens Exchange (RLE)', 'text' => 'A lens-based procedure may be discussed only after considering a person’s examination findings and alternatives. Ask the clinician to explain the intended benefit, limitations, risks, follow-up and whether this option is currently provided.', 'url' => '/refractive-surgeon-noida/', 'cta' => 'Ask about refractive options'],
            ['title' => 'Astigmatism Correction', 'text' => 'Astigmatism is one part of a person’s prescription and can be discussed in relation to glasses, contact lenses or selected procedures. Ask for an explanation of your actual measurements and realistic choices.', 'url' => '/refractive-surgeon-noida/', 'cta' => 'Learn about refractive care'],
        ],
    ],
    [
        'id' => 'comprehensive',
        'eyebrow' => '03 · COMPREHENSIVE EYE CARE',
        'title' => 'Examinations and ongoing eye-care topics',
        'intro' => 'Not every visit leads to a procedure. An eye-care appointment may be for a symptom, a routine concern, a second opinion or follow-up. The clinician decides what examination is appropriate after hearing the history and assessing the person.',
        'items' => [
            ['title' => 'Comprehensive Eye Check-Up', 'text' => 'A visit may include questions about symptoms and health history followed by examination steps selected for the person. Ask what each recommended test is intended to clarify and when results will be explained.', 'url' => '/diagnostics/', 'cta' => 'Explore diagnostic tests'],
            ['title' => 'Presbyopia Assessment', 'text' => 'Changes in near vision can have several explanations. An eye examination can help distinguish a focusing change from other causes and identify whether glasses or another option should be discussed.', 'url' => '/eye-conditions/', 'cta' => 'Browse eye-condition information'],
            ['title' => 'Children’s eye-care assessment', 'text' => 'Children may not describe changes in sight clearly. Parents can share observations from home or school and ask how the examination is adapted to the child’s age and comfort.', 'url' => '/child-eye-specialist-noida/', 'cta' => 'Children’s eye-care information'],
            ['title' => 'Dry-eye and eye-surface concerns', 'text' => 'Irritation, watering or a gritty feeling can have more than one cause. An assessment helps the clinician consider the symptoms and decide whether any treatment or further evaluation is appropriate.', 'url' => '/dry-eye-specialist-noida/', 'cta' => 'Read about dry-eye assessment'],
            ['title' => 'Glaucoma and pressure-related questions', 'text' => 'Glaucoma care commonly involves clinical assessment and ongoing review. Do not stop prescribed drops or change a treatment plan based on general website content; discuss changes with your treating clinician.', 'url' => '/glaucoma-surgery-migs-noida/', 'cta' => 'Explore glaucoma information'],
            ['title' => 'Myopia management for children', 'text' => 'A child’s changing prescription should be assessed over time by an eye-care professional. Ask what the measurements mean, what options are appropriate and how follow-up is planned.', 'url' => '/myopia-management-children/', 'cta' => 'Read about myopia management'],
        ],
    ],
];

$approvedTreatments = published('treatments');

$treatmentFaqItems = [
    ['question' => 'Does every topic listed here mean the clinic offers that treatment?', 'answer' => 'No. These cards are educational topic links. The clinic must confirm which services are currently available, which clinician provides them and whether an appointment is suitable for you.'],
    ['question' => 'How is a treatment recommendation made?', 'answer' => 'A clinician considers the person’s symptoms, examination findings, relevant history, goals and available alternatives. A website cannot determine whether a particular treatment is right for an individual.'],
    ['question' => 'Can I choose a procedure before an examination?', 'answer' => 'You can ask about options, but suitability generally needs an assessment. Ask the clinician to explain the findings, benefits, risks, limitations and alternatives before making a decision.'],
    ['question' => 'Where can I ask about fees or an estimate?', 'answer' => 'Contact Vision Plus Eye Centre directly for current fees, inclusions and appointment details. Costs can depend on the service and individual clinical plan; this doctor website does not publish a price list.'],
    ['question' => 'What should I bring to an appointment?', 'answer' => 'Bring your current glasses, a list of medicines, relevant health information and previous eye reports or test results if available. Contact the clinic beforehand if you are unsure what is needed.'],
    ['question' => 'Can I change or stop prescribed eye drops after reading this page?', 'answer' => 'No. Do not start, stop or change prescribed medicine based on general website information. Ask the clinician who knows your case for advice.'],
    ['question' => 'What if I have a sudden or severe eye problem?', 'answer' => 'This website is not an emergency service. Seek urgent medical attention through an appropriate local emergency service or eye-care provider for sudden, severe or rapidly worsening symptoms.'],
    ['question' => 'How do I confirm Dr. Aurora’s availability?', 'answer' => 'Use the Vision Plus appointment system or contact the clinic directly. The clinic team can confirm the location, schedule and current service details.'],
];

require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<main class="vp-longform treatment-directory">
  <section class="page-hero lf-hero">
    <div class="container lf-hero-inner">
      <nav class="lf-crumbs" aria-label="Breadcrumb">
        <a href="<?= APP_URL ?>/">Home</a><span class="lf-separator" aria-hidden="true">/</span><span aria-current="page">Treatments</span>
      </nav>
      <span class="treatment-kicker">EYE-CARE TOPICS · NOIDA</span>
      <h1>Eye Treatment &amp; Consultation Topics</h1>
      <p class="lf-intro">Explore common areas of eye care, understand what to ask at a consultation, and contact Vision Plus to confirm current services. A topic on this page is not a claim that a procedure is available or suitable for every person.</p>
      <div class="treatment-hero-actions">
        <a class="btn btn-gold" href="<?= e($bookingUrl) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="treatment-directory">Check availability &amp; book</a>
        <a class="btn btn-white" href="#treatment-topics">Browse treatment topics</a>
      </div>
      <div class="treatment-trust-row" aria-label="Important information">
        <span>Individual assessment matters</span><span>Options and risks explained</span><span>Clinic confirms availability</span>
      </div>
    </div>
  </section>

  <section class="section treatment-intro-section">
    <div class="container treatment-intro-grid">
      <div>
        <span class="eyebrow">Start with the person, not a procedure</span>
        <h2 class="section-title">What this treatment directory can—and cannot—do</h2>
        <p>Eye symptoms can overlap, and the same diagnosis may affect people differently. The right next step depends on an examination and a discussion with an eye-care professional. Use these pages to understand terms, prepare questions and find the relevant topic—not to diagnose yourself or select a procedure without clinical advice.</p>
        <p>Dr. Ritu Aurora is identified by Vision Plus Eye Centre as its Medical Director and Cataract &amp; Refractive Consultant. This directory does not confirm that she personally performs each procedure listed, that every service is available at every centre, or that a particular treatment is appropriate for you. The clinic team can confirm current service and appointment information.</p>
      </div>
      <aside class="treatment-review-card">
        <span class="treatment-review-icon" aria-hidden="true">i</span>
        <h2>Confirm the right service before you visit</h2>
        <p>The appropriate service, clinician, centre and treatment options depend on an examination. Contact Vision Plus to confirm current availability, preparation instructions and fees before you travel.</p>
        <a href="<?= APP_URL ?>/contact/">Contact Vision Plus <span aria-hidden="true">→</span></a>
      </aside>
    </div>
  </section>

  <section class="section soft" id="treatment-topics">
    <div class="container">
      <div class="treatment-section-heading">
        <span class="eyebrow">Explore by topic</span>
        <h2 class="section-title">Treatment and consultation topics</h2>
        <p class="section-sub">These links lead to educational pages or the clinic’s appointment information. A link is not a service guarantee.</p>
      </div>

      <?php foreach ($treatmentGroups as $group): ?>
      <section class="treatment-topic-group" id="<?= e($group['id']) ?>" aria-labelledby="<?= e($group['id']) ?>-title">
        <div class="treatment-group-heading">
          <span><?= e($group['eyebrow']) ?></span>
          <h3 id="<?= e($group['id']) ?>-title"><?= e($group['title']) ?></h3>
          <p><?= e($group['intro']) ?></p>
        </div>
        <div class="treatment-topic-grid">
          <?php foreach ($group['items'] as $index => $item): ?>
          <article class="card treatment-directory-card">
            <span class="treatment-card-number"><?= sprintf('%02d', $index + 1) ?></span>
            <span class="treatment-card-label">Information topic</span>
            <h4><?= e($item['title']) ?></h4>
            <p><?= e($item['text']) ?></p>
            <a class="treatment-card-link" href="<?= APP_URL . e($item['url']) ?>"><?= e($item['cta']) ?> <span aria-hidden="true">→</span></a>
          </article>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endforeach; ?>

      <?php if ($approvedTreatments): ?>
      <section class="treatment-approved-list" aria-labelledby="approved-treatment-title">
        <span class="eyebrow">Clinic-reviewed details</span>
        <h3 id="approved-treatment-title">Currently reviewed treatment information</h3>
        <div class="treatment-approved-grid">
          <?php foreach ($approvedTreatments as $item): ?>
          <a class="treatment-approved-card" href="<?= APP_URL ?>/treatments/<?= e($item['slug']) ?>/">
            <strong><?= e($item['title']) ?></strong><span><?= e($item['summary'] ?? '') ?></span><em>Read reviewed information →</em>
          </a>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endif; ?>
    </div>
  </section>

  <section class="section">
    <div class="container treatment-reading-layout">
      <article class="treatment-reading-copy">
        <span class="eyebrow">Making an informed decision</span>
        <h2 class="section-title">How a treatment discussion should work</h2>
        <p>A useful consultation starts with what you have noticed and what you want help with. Describe when the concern began, whether it is changing, what makes it better or worse, and how it affects daily activities. Mention previous eye conditions, operations, injuries, glasses or contact lens use, and medicines. These details help the clinician decide what to assess; they do not by themselves establish a diagnosis.</p>
        <p>After an examination, ask the clinician to explain the findings in plain language. If a treatment is being considered, ask what problem it is intended to address, what alternatives are available, what may happen if you wait, and which benefits are realistic in your case. A decision should include relevant risks, limitations, aftercare and follow-up. You should have time to ask questions and understand the answers before agreeing to a procedure.</p>
        <p>It is reasonable to ask who will provide each part of care, where it will take place, whether a separate assessment is needed, and how to reach the clinic with concerns. If you are unsure, request written information or take time to consider the options. A second opinion may help when you need clarification or want another clinician to review reports. The clinic can confirm how appointments and second opinions are arranged.</p>

        <h3>Questions you can take to an appointment</h3>
        <ul class="treatment-question-list">
          <li>What did the examination show, and what does it mean for my vision?</li>
          <li>Is treatment needed now, or is monitoring another reasonable option?</li>
          <li>What choices are suitable for my eyes, and what are their trade-offs?</li>
          <li>What risks, limitations, recovery steps and follow-up should I understand?</li>
          <li>Who will provide the care, at which clinic location, and how do I contact the team?</li>
          <li>What is included in the estimate, and whom should I ask about fees?</li>
        </ul>
      </article>
      <aside class="treatment-side-note">
        <h3>Bring useful information</h3>
        <p>If available, bring your glasses, current medicine list, previous prescriptions, test results, operation notes and relevant health records. Tell the clinic about allergies and other medical conditions. If records are digital, make sure you can open them during the visit.</p>
        <p>Do not stop prescribed medicine or use someone else’s eye drops unless a treating clinician tells you to. If you have a new or severe symptom, contact a medical professional promptly rather than waiting for a routine appointment.</p>
        <a class="btn btn-outline" href="<?= APP_URL ?>/patient-resources/">Patient resources</a>
      </aside>
    </div>
  </section>

  <section class="section soft">
    <div class="container treatment-process">
      <div class="treatment-section-heading">
        <span class="eyebrow">Your next steps</span>
        <h2 class="section-title">From a question to a confirmed appointment</h2>
        <p class="section-sub">Use the clinic’s official channels for current schedules, services and estimates.</p>
      </div>
      <ol class="treatment-steps">
        <li><span>01</span><div><h3>Choose the topic</h3><p>Start with the section that best matches your question. The information is general and cannot determine what is happening in your eye.</p></div></li>
        <li><span>02</span><div><h3>Contact the clinic</h3><p>Ask whether the relevant consultation or service is currently available, which location provides it and what appointment slots can be offered.</p></div></li>
        <li><span>03</span><div><h3>Attend an assessment</h3><p>Share your symptoms, history and records. The clinician can explain which examination steps or tests are relevant for you.</p></div></li>
        <li><span>04</span><div><h3>Review options together</h3><p>Discuss the findings, possible choices, benefits, risks, alternatives, fees and follow-up. Take time to ask for clarification before deciding.</p></div></li>
      </ol>
    </div>
  </section>

  <section class="section">
    <div class="container treatment-faq-wrap">
      <div class="treatment-section-heading">
        <span class="eyebrow">Clear answers</span>
        <h2 class="section-title">Treatment questions</h2>
      </div>
      <div class="faq treatment-faq">
        <?php foreach ($treatmentFaqItems as $faq): ?>
        <details>
          <summary><?= e($faq['question']) ?></summary>
          <div class="faq-a"><?= e($faq['answer']) ?></div>
        </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section treatment-cost-section">
    <div class="container">
      <div class="treatment-cost-card">
        <div>
          <span class="eyebrow">Fees and estimates</span>
          <h2>Ask Vision Plus for current cost details</h2>
          <p>Fees, inclusions and available payment or insurance information can change and may depend on the assessment and chosen care plan. This website does not publish treatment prices. Request a current, itemised estimate from Vision Plus before making a financial decision.</p>
        </div>
        <a class="btn btn-primary" href="<?= e(visionplus_tracking_url('https://visionplus.net.in/', 'treatments')) ?>" target="_blank" rel="noopener noreferrer">Visit Vision Plus</a>
      </div>
      <p class="treatment-disclaimer">This page is for general education, is not a diagnosis or treatment recommendation, and is not an emergency service. Confirm service availability and treatment suitability with the clinic and your treating eye-care professional.</p>
    </div>
  </section>

  <section class="section soft" id="treatment-appointment">
    <div class="container">
      <div class="band treatment-final-cta">
        <div>
          <span class="eyebrow">Vision Plus Eye Centre</span>
          <h2>Need help choosing the right appointment?</h2>
          <p>Contact the clinic team to confirm Dr. Ritu Aurora’s availability, the right location and the current services related to your concern.</p>
        </div>
        <div class="treatment-cta-actions">
          <a class="btn btn-gold" href="<?= e($bookingUrl) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="treatment-directory-footer">Book through Vision Plus</a>
          <a class="btn btn-outline" href="<?= APP_URL ?>/contact/">Contact details</a>
        </div>
      </div>
    </div>
  </section>
</main>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
