<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
$slug = (string)($_GET['slug'] ?? '');
$guide = seo_blueprint()['guides'][$slug] ?? null;
$guideCopyBySlug = require dirname(__DIR__) . '/app/data/patient-guides-content.php';
$guideCopy = $guideCopyBySlug[$slug] ?? null;
if (!is_array($guide) || !is_array($guideCopy)) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}
$pageNoindex = false;
$pageNeedsClinicalReview = true;
$useLongFormStyles = true;
$seoTitle = (string)($guide['meta_title'] ?? ($guide['title'] . ' | Dr. Ritu Aurora'));
$guideMetaDescriptions = [
    'how-to-choose-a-cataract-surgeon' => 'Learn how to choose a cataract surgeon: questions about qualifications, care teams, options, safety, follow-up and second opinions.',
    'complicated-cataract-what-makes-it-hard' => 'What can make a cataract complicated? Learn about dense lenses, small pupils, prior injury and why assessment guides planning.',
    'phaco-vs-sics-cataract-surgery' => 'Learn how phaco and small-incision cataract surgery (SICS) differ, what to ask your ophthalmologist and why technique depends on the eye.',
    'cataract-surgery-after-lasik-or-high-myopia' => 'Understand cataract assessment after LASIK or with high myopia, which records may help and questions to discuss with an ophthalmologist.',
    'cataract-surgery-in-diabetes' => 'Questions about cataract surgery and diabetes: health history to share, what an eye-care team may assess and what to ask before planning.',
    'congenital-cataract-signs-parents-miss' => 'Learn signs of cataract in babies and children, why prompt assessment matters and questions parents can ask an eye-care professional.',
    'preparing-your-child-for-eye-surgery' => 'A parent-friendly guide to preparing for a child’s eye-surgery consultation: questions about tests, anaesthesia, recovery and follow-up.',
    'what-is-migs-glaucoma-surgery' => 'Learn what minimally invasive glaucoma surgery (MIGS) means, how it may be discussed alongside other options and what to ask at a consultation.',
    'glaucoma-surgery-vs-drops-vs-laser' => 'Understand how clinicians may compare glaucoma drops, laser and surgery, and which questions to ask about an individual care plan.',
    'atropine-drops-for-myopia-in-children' => 'Learn about low-dose atropine and childhood myopia-management discussions, questions to ask and why follow-up matters.',
    'dry-eye-after-cataract-or-lasik' => 'Learn why dry eye may be discussed after cataract or LASIK surgery, which symptoms to mention and what to ask at follow-up.',
    'who-is-suitable-for-refractive-surgery' => 'Find out what suitability discussions for glasses-removal surgery can involve, which tests may be considered and questions to ask.',
];
$seoDescription = $guideMetaDescriptions[$slug] ?? 'Read this eye-health guide to understand key terms and prepare questions for a discussion with a qualified eye-care professional.';
$guidePracticalSections = [
    [
        'heading' => 'How to use this guide',
        'paragraphs' => [
            'This page introduces a health topic so you can recognise relevant terms and prepare for a conversation. It cannot examine your eyes, confirm a diagnosis, decide whether a procedure is suitable or replace instructions from a clinician who knows your history. People with the same condition can need different assessments and plans.',
            'Read the sections that relate to your question, write down anything you want clarified and bring the page to an appointment if useful. If your clinician gives advice that differs from general information here, ask them to explain the reason and follow the personalised instructions they provide.',
        ],
    ],
    [
        'heading' => 'Prepare for a useful appointment',
        'paragraphs' => [
            'Before a visit, note when the concern began, how it has changed, what affects it and which daily tasks are difficult. Bring current glasses, a list of medicines and relevant past eye records if available. Mention allergies, general health conditions, previous eye procedures and any treatment already tried.',
            'Contact the clinic if you are unsure whether a report is needed or if you have questions about appointment preparation. Do not stop a prescribed medicine or change a dose because of a general article. If an operation or test is planned, request written instructions directly from the treating team.',
        ],
        'list' => [
            'Write down your main concern and the questions you want answered.',
            'Bring previous prescriptions, reports or procedure records if available.',
            'Share current medicines, allergies and relevant health history.',
            'Ask what each recommended examination or test is meant to clarify.',
            'Confirm who to contact if symptoms change or instructions are unclear.',
        ],
    ],
    [
        'heading' => 'Understand choices before agreeing to care',
        'paragraphs' => [
            'If a clinician recommends treatment, ask what finding supports it, what goal it is intended to achieve and what alternatives exist. Ask about relevant benefits, limitations, risks, recovery instructions and follow-up. Find out whether waiting or monitoring is reasonable in your individual situation and what change should prompt earlier contact.',
            'A decision should not depend on a promise of perfect vision or on what happened to another patient. Ask the clinician to connect the recommendation to your own examination and priorities. You can request a written summary or another opinion if you need more time to understand the plan.',
        ],
    ],
    [
        'heading' => 'Follow-up and symptoms that need urgent attention',
        'paragraphs' => [
            'Follow-up appointments help the treating team review findings, explain results and adjust a plan when needed. Keep the dates provided or contact the clinic to rearrange if you cannot attend. If you begin a prescribed treatment, follow its instructions and ask what to do if you miss a dose or experience a possible side effect.',
            'Sudden loss of vision, severe eye pain, significant injury, a curtain-like shadow, or flashes with many new floaters need prompt medical assessment. Do not wait for an online response or a routine appointment when a symptom is sudden or severe. This website is not an emergency service.',
        ],
    ],
    [
        'heading' => 'Separate established information from assumptions',
        'paragraphs' => [
            'During a consultation, ask which parts of the explanation come directly from your examination and which parts remain uncertain. A test can answer one question without answering every question about cause, timing or outcome. It is reasonable to ask what the clinician knows today, what they still need to find out and whether another assessment would change the plan.',
            'Be careful with claims that promise a guaranteed result, a quick fix or one approach that suits everyone. Ask the clinician to explain the evidence and its limits in terms that relate to your own eyes. If information from different sources seems inconsistent, bring the details to your appointment rather than deciding from a headline or a social-media comment.',
        ],
        'list' => [
            'What did the examination show in my case?',
            'What is still uncertain or needs another test?',
            'What alternatives are reasonable for my situation?',
            'What would make you change the current recommendation?',
        ],
    ],
    [
        'heading' => 'Keep a written plan you can follow',
        'paragraphs' => [
            'A written summary can make it easier to remember a diagnosis, a test result, a medicine instruction or the date of a review. Ask the clinic whether it can provide one. Before you leave, confirm the next step, who is responsible for arranging it and how to contact the team if a booking or instruction is unclear.',
            'If more than one clinician is involved, make sure each has the information they need. Keep copies of reports and prescriptions in one place and note when they were issued. At a later visit, tell the clinician if your health, medicines or symptoms have changed. This helps keep the discussion connected to your current situation rather than an old plan.',
        ],
        'list' => [
            'Save the written assessment and any test reports.',
            'Record the clinic contact and follow-up date.',
            'Update your medicine list when it changes.',
            'Ask for clarification before acting on an instruction you do not understand.',
        ],
    ],
    [
        'heading' => 'A short checklist before you leave',
        'list' => [
            'Can I explain the clinician’s main finding in my own words?',
            'Do I know what the next step is and when it should happen?',
            'Have I understood medicine, activity and follow-up instructions?',
            'Do I know which symptoms mean I should call sooner?',
            'Do I know how to contact the clinic with a question?',
        ],
    ],
];
$guideSections = array_merge(
    is_array($guideCopy['sections'] ?? null) ? $guideCopy['sections'] : [],
    $guidePracticalSections
);
$longForm = [
    'title' => (string)$guide['title'],
    'intro' => (string)$guideCopy['intro'],
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => '/'],
        ['label' => 'Patient Guides', 'url' => '/patient-guides/'],
        ['label' => (string)$guide['title']],
    ],
    'sections' => $guideSections,
    'related' => [
        ['label' => (string)($guide['parent'][0] ?? 'Related topic'), 'url' => (string)($guide['parent'][1] ?? '')],
        ['label' => (string)($guide['clinic'][0] ?? 'Vision Plus information'), 'url' => (string)($guide['clinic'][1] ?? ''), 'external' => true],
    ],
    'faqs' => is_array($guideCopy['faqs'] ?? null) ? $guideCopy['faqs'] : [],
    'notice' => [
        'title' => 'This guide is under clinic review',
        'body' => 'This is an educational draft. Clinic review is pending; it is not individual medical advice.',
    ],
    'disclaimer' => 'This guide is general education, is under clinic review and does not diagnose or recommend treatment for an individual. For personal guidance, speak with a qualified eye-care professional.',
    'cta' => [
        'title' => 'Speak with Vision Plus',
        'body' => 'For guidance about your own eye health, please speak with an eye-care professional.',
        'label' => 'Book at Vision Plus',
        'url' => visionplus_booking_url('patient-guide-' . $slug),
        'trackingEvent' => 'booking_start',
        'trackingSource' => 'patient-guide',
    ],
];
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<?php require dirname(__DIR__) . '/app/views/public-long-form.php'; ?>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
