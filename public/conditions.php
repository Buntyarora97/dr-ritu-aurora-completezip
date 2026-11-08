<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';

$pageNoindex = false;
$pageNeedsClinicalReview = true;
$useLongFormStyles = true;
$pageStructuredType = 'CollectionPage';
$seoTitle = 'Eye Conditions Information | Vision Plus Eye Centre, Noida';
$seoDescription = 'Browse general information on cataract, refractive errors and eye-surface concerns. Learn what to ask and when to contact an eye-care professional.';
$bookingUrl = visionplus_booking_url('eye-conditions-directory');

$conditionGroups = [
    [
        'id' => 'lens-conditions',
        'eyebrow' => '01 · LENS AND CATARACT',
        'title' => 'Cataract and lens conditions',
        'intro' => 'Changes in the eye’s natural lens or in the clear membrane behind an implanted lens can affect how light reaches the retina. Only an examination can determine whether a cataract or another cause explains a person’s symptoms.',
        'items' => [
            ['title' => 'Cataract', 'text' => 'A cataract refers to clouding of the eye’s natural lens. People may notice a gradual change in clarity or glare, but similar symptoms can have other causes. An eye examination helps identify what is affecting vision.', 'url' => '/cataract-surgeon-noida/', 'cta' => 'Cataract care information'],
            ['title' => 'Posterior Subcapsular Cataract', 'text' => 'This is a cataract pattern at the back of the natural lens. The term describes a location, not a treatment recommendation. Ask an ophthalmologist to explain the examination findings and their relevance to your vision.', 'url' => '/cataract-surgeon-noida/', 'cta' => 'Explore cataract assessment'],
            ['title' => 'Posterior Capsule Opacification (PCO)', 'text' => 'PCO is a term used for clouding of the capsule behind an intraocular lens after cataract surgery. Blurring after an operation can have several explanations, so a clinician should examine the eye before advising next steps.', 'url' => '/cataract-surgeon-noida/', 'cta' => 'Ask about post-surgery vision'],
        ],
    ],
    [
        'id' => 'refractive-conditions',
        'eyebrow' => '02 · REFRACTIVE ERRORS',
        'title' => 'Prescription and focusing conditions',
        'intro' => 'A refractive error describes how the eye focuses light. A person’s prescription, age, daily needs and eye health all matter when discussing correction. These entries explain common terms; they do not identify which option is right for an individual.',
        'items' => [
            ['title' => 'Myopia (Nearsightedness)', 'text' => 'Myopia commonly means distant objects are less clear than near objects. A refraction can measure the prescription, while an eye professional can advise whether any additional assessment is appropriate.', 'url' => '/myopia-management-children/', 'cta' => 'Myopia information'],
            ['title' => 'Hyperopia (Farsightedness)', 'text' => 'Hyperopia is a focusing condition that may affect near vision, distance vision or visual comfort differently from person to person. The way it presents can vary with age and other eye findings.', 'url' => '/refractive-surgeon-noida/', 'cta' => 'Discuss refractive assessment'],
            ['title' => 'Astigmatism', 'text' => 'Astigmatism is a focusing difference that can be part of a glasses prescription. Its significance and possible correction depend on measurements and the health of the eye.', 'url' => '/refractive-surgeon-noida/', 'cta' => 'Explore refractive care'],
            ['title' => 'Presbyopia', 'text' => 'Presbyopia is a common age-related change in near focusing. An assessment can help distinguish it from other reasons for blurred near vision and explain appropriate choices.', 'url' => '/diagnostics/', 'cta' => 'Learn about eye assessments'],
            ['title' => 'High Refractive Error', 'text' => 'A stronger prescription may need more than a routine refraction, depending on the person’s history and examination. Ask whether any additional eye-health checks are suitable for you.', 'url' => '/myopia-management-children/', 'cta' => 'Read about myopia management'],
            ['title' => 'Anisometropia', 'text' => 'Anisometropia means the prescription differs between the two eyes. The effect can vary by age and degree of difference; a clinician can explain what the measurements mean for a particular person.', 'url' => '/child-eye-specialist-noida/', 'cta' => 'Children’s eye-care information'],
        ],
    ],
    [
        'id' => 'surface-conditions',
        'eyebrow' => '03 · EYE SURFACE AND COMFORT',
        'title' => 'Eye-surface and comfort conditions',
        'intro' => 'Redness, itching, watering, irritation and fluctuating clarity can arise from different causes. A symptom alone cannot confirm dry eye, allergy, corneal change or another condition. Assessment is especially important when symptoms persist, recur or worsen.',
        'items' => [
            ['title' => 'Dry Eye Disease', 'text' => 'Dry-eye symptoms may include discomfort or variable clarity, but similar sensations can occur for other reasons. A clinician can review symptoms, medicines, environment and examination findings before discussing care.', 'url' => '/dry-eye-specialist-noida/', 'cta' => 'Dry-eye assessment information'],
            ['title' => 'Keratoconus', 'text' => 'Keratoconus is a corneal condition that requires clinical assessment and appropriate measurements. If your prescription is changing or a clinician has raised this possibility, ask what tests and follow-up are recommended.', 'url' => '/diagnostics/', 'cta' => 'Explore diagnostic assessment'],
            ['title' => 'Eye allergies and itchy red eyes', 'text' => 'Itching and redness can have several causes. Avoid assuming symptoms are an allergy or using medication prescribed for someone else. A professional can help assess persistent or troublesome symptoms.', 'url' => '/contact/', 'cta' => 'Contact the clinic'],
        ],
    ],
];

$reviewedConditions = published('eye_conditions');
$conditionFaqItems = [
    ['question' => 'Can I identify an eye condition from symptoms alone?', 'answer' => 'No. Several eye conditions can cause similar symptoms, and some important problems may not be obvious from symptoms alone. An eye-care professional can assess your history and examination findings.'],
    ['question' => 'Does a topic listed here mean I have that condition?', 'answer' => 'No. The directory explains common terms only. It is not a diagnostic tool, and the presence of a topic does not indicate that you have a condition or need a particular treatment.'],
    ['question' => 'What should I do if my glasses prescription changes?', 'answer' => 'Arrange an eye examination if a change concerns you, particularly if it is sudden or accompanied by other symptoms. Bring previous prescriptions if you have them so the clinician can compare information.'],
    ['question' => 'Should I stop eye drops or start a new medicine?', 'answer' => 'Do not stop prescribed drops, start a medicine or use another person’s treatment based on general website information. Contact the clinician who knows your history for advice.'],
    ['question' => 'When should I seek urgent care?', 'answer' => 'Sudden vision loss, severe eye pain, a new curtain-like shadow, flashes with many new floaters, a significant eye injury or rapidly worsening symptoms need urgent medical assessment. This website is not an emergency service.'],
    ['question' => 'What information is useful at an eye appointment?', 'answer' => 'Share when symptoms began, how they have changed, relevant health conditions, medicines, allergies, previous eye procedures and any reports or prescriptions you can bring.'],
    ['question' => 'Are treatments and prices listed on this site?', 'answer' => 'This page is an educational directory, not a list of confirmed clinic services or prices. Contact Vision Plus directly to confirm availability, provider, location and current fees.'],
    ['question' => 'How do I book an assessment?', 'answer' => 'Use the Vision Plus booking link or contact the clinic. The clinic team can confirm appointment availability, location and any preparation instructions.'],
];

require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<main class="vp-longform treatment-directory condition-directory">
  <section class="page-hero lf-hero">
    <div class="container lf-hero-inner">
      <nav class="lf-crumbs" aria-label="Breadcrumb">
        <a href="<?= APP_URL ?>/">Home</a><span class="lf-separator" aria-hidden="true">/</span><span aria-current="page">Eye Conditions</span>
      </nav>
      <span class="treatment-kicker">EYE HEALTH INFORMATION · NOIDA</span>
      <h1>Eye Conditions: Understand the Terms</h1>
      <p class="lf-intro">Browse general information about common eye-health topics, learn what to discuss at an assessment, and find a relevant next step. This directory cannot diagnose symptoms or recommend treatment for an individual.</p>
      <div class="treatment-hero-actions">
        <a class="btn btn-gold" href="<?= e($bookingUrl) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="eye-conditions-hero">Book an eye assessment</a>
        <a class="btn btn-white" href="#condition-topics">Browse conditions</a>
      </div>
      <div class="treatment-trust-row" aria-label="Important information">
        <span>General education only</span><span>Symptoms need assessment</span><span>Urgent concerns need prompt care</span>
      </div>
    </div>
  </section>

  <section class="section treatment-intro-section">
    <div class="container treatment-intro-grid">
      <div>
        <span class="eyebrow">A guide, not a diagnosis</span>
        <h2 class="section-title">How to use this eye-conditions library</h2>
        <p>An eye condition is identified through a combination of a person’s history and appropriate examination. Symptoms such as blurred vision, redness, watering, glare or discomfort can overlap between different problems. A page title or symptom checklist cannot tell you which condition is present, how serious it is, or what treatment you need.</p>
        <p>Use the topic cards to understand terminology and prepare questions for a qualified eye-care professional. If you already have a diagnosis, your own clinician can explain how it relates to your examination, health history and daily activities. If a new symptom is sudden, severe or getting worse quickly, seek medical help promptly rather than waiting for online information.</p>
        <p>Some detailed condition entries in the site catalogue are awaiting clinical review. They are not presented here as approved medical guidance. The summaries below are deliberately introductory and should not replace a clinical examination, a prescribed care plan or advice from a clinician who knows your case.</p>
      </div>
      <aside class="treatment-review-card">
        <span class="treatment-review-icon" aria-hidden="true">i</span>
        <h2>Use this guide to prepare for an eye examination</h2>
        <p>These pages explain common eye conditions in general terms. They cannot diagnose your symptoms or replace an examination. Sudden loss of vision, severe eye pain, injury or chemical exposure needs urgent medical care.</p>
        <a href="<?= APP_URL ?>/contact/">Contact Vision Plus <span aria-hidden="true">→</span></a>
      </aside>
    </div>
  </section>

  <section class="section soft" id="condition-topics">
    <div class="container">
      <div class="treatment-section-heading">
        <span class="eyebrow">Browse by topic</span>
        <h2 class="section-title">Eye conditions and vision concerns</h2>
        <p class="section-sub">Each card is an introduction to a topic. Its link goes to related general information or clinic contact—not a diagnosis or a promise of a specific service.</p>
      </div>
      <?php foreach ($conditionGroups as $group): ?>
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
            <span class="treatment-card-label">General information</span>
            <h4><?= e($item['title']) ?></h4>
            <p><?= e($item['text']) ?></p>
            <a class="treatment-card-link" href="<?= APP_URL . e($item['url']) ?>"><?= e($item['cta']) ?> <span aria-hidden="true">→</span></a>
          </article>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endforeach; ?>

      <?php if ($reviewedConditions): ?>
      <section class="treatment-approved-list" aria-labelledby="reviewed-condition-title">
        <span class="eyebrow">Clinically reviewed entries</span>
        <h3 id="reviewed-condition-title">Reviewed condition information</h3>
        <div class="treatment-approved-grid">
          <?php foreach ($reviewedConditions as $condition): ?>
          <a class="treatment-approved-card" href="<?= APP_URL ?>/eye-conditions/<?= e($condition['slug']) ?>/">
            <strong><?= e($condition['title']) ?></strong>
            <span><?= e($condition['summary'] ?? '') ?></span>
            <em>Read reviewed information →</em>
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
        <span class="eyebrow">Understanding symptoms</span>
        <h2 class="section-title">What an eye assessment may involve</h2>
        <p>A clinician may begin by asking what you have noticed, when it started, whether it affects one or both eyes, and whether it is changing. Tell them if the symptom follows an injury, infection, medicine change or recent eye procedure. Mention relevant health conditions and family history if known. These details help decide which examination steps are useful.</p>
        <p>The assessment can vary. Depending on the concern, an eye-care professional may check vision or prescription, examine the front of the eye, assess eye movements or pupils, measure eye pressure, or look at the back of the eye. Additional tests are not automatically needed for everyone. Ask what a recommended test is intended to show, whether preparation is required and when you will receive an explanation of the result.</p>
        <p>If you are told a condition name, ask the clinician to explain it in plain language. Find out which findings support that conclusion, whether other explanations were considered, what changes to watch for, and when you should return. If you do not understand a term, ask for it to be repeated or written down. You can bring a family member or support person if that helps you take in the information.</p>
        <h3>Details worth sharing</h3>
        <ul class="treatment-question-list">
          <li>When the symptom began and whether it appeared suddenly or gradually.</li>
          <li>Any pain, injury, redness, light sensitivity or change in vision.</li>
          <li>Current glasses or contact lens use and recent prescription changes.</li>
          <li>Medicines, allergies, general health conditions and previous eye procedures.</li>
          <li>Reports, scans or prescriptions from earlier appointments, if available.</li>
        </ul>
      </article>
      <aside class="treatment-side-note">
        <h3>Do not self-treat a new problem</h3>
        <p>Eye drops are not interchangeable. Do not use another person’s prescription, restart an old medicine or change a clinician’s instructions based on an online article. Ask a qualified professional what is safe for your situation.</p>
        <p>For sudden loss of vision, severe pain, a serious injury, a curtain-like shadow, or flashes with many new floaters, seek urgent medical assessment. Do not wait for a routine booking or an answer from this website.</p>
        <a class="btn btn-outline" href="<?= APP_URL ?>/diagnostics/">Diagnostic test information</a>
      </aside>
    </div>
  </section>

  <section class="section soft">
    <div class="container treatment-process">
      <div class="treatment-section-heading">
        <span class="eyebrow">A practical visit plan</span>
        <h2 class="section-title">Prepare for an eye-care appointment</h2>
        <p class="section-sub">A little preparation can help you use the visit to ask clear questions and understand the plan.</p>
      </div>
      <ol class="treatment-steps">
        <li><span>01</span><div><h3>Write down your concern</h3><p>Note what changed, when you noticed it and which daily tasks are affected. Include questions you do not want to forget.</p></div></li>
        <li><span>02</span><div><h3>Bring relevant records</h3><p>Take your glasses, medicines list and previous eye reports or prescriptions if you have them. Ask the clinic if anything specific is needed.</p></div></li>
        <li><span>03</span><div><h3>Understand the findings</h3><p>Ask what the examination showed, what remains uncertain and whether any test or follow-up is being recommended.</p></div></li>
        <li><span>04</span><div><h3>Confirm next steps</h3><p>Before leaving, clarify instructions, timing of review and whom to contact if symptoms change or you have a concern.</p></div></li>
      </ol>
    </div>
  </section>

  <section class="section">
    <div class="container treatment-faq-wrap">
      <div class="treatment-section-heading">
        <span class="eyebrow">Common questions</span>
        <h2 class="section-title">Eye-condition FAQs</h2>
      </div>
      <div class="faq treatment-faq">
        <?php foreach ($conditionFaqItems as $faq): ?>
        <details><summary><?= e($faq['question']) ?></summary><div class="faq-a"><?= e($faq['answer']) ?></div></details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section treatment-cost-section">
    <div class="container">
      <div class="treatment-cost-card">
        <div>
          <span class="eyebrow">Appointments and current services</span>
          <h2>Confirm details directly with Vision Plus</h2>
          <p>This library does not confirm that a particular test or treatment is offered at a centre, nor does it publish fees. Contact the clinic for current service availability, the clinician’s schedule, location, preparation instructions and an up-to-date estimate where relevant.</p>
        </div>
        <a class="btn btn-primary" href="<?= e(visionplus_tracking_url('https://visionplus.net.in/', 'eye-conditions')) ?>" target="_blank" rel="noopener noreferrer">Visit Vision Plus</a>
      </div>
      <p class="treatment-disclaimer">The information on this page is general education, not a diagnosis or personal treatment advice. This website is not an emergency service.</p>
    </div>
  </section>

  <section class="section soft" id="condition-next-steps">
    <div class="container">
      <div class="band treatment-final-cta">
        <div>
          <span class="eyebrow">Vision Plus Eye Centre</span>
          <h2>Have a concern about your eyes?</h2>
          <p>Contact the clinic to confirm where and when an eye-care assessment is available. For sudden or severe symptoms, seek urgent medical care.</p>
        </div>
        <div class="treatment-cta-actions">
          <a class="btn btn-gold" href="<?= e($bookingUrl) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="eye-conditions-footer">Book through Vision Plus</a>
          <a class="btn btn-outline" href="<?= APP_URL ?>/contact/">Contact the clinic</a>
        </div>
      </div>
    </div>
  </section>
</main>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
