<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';

$path = (string)($_GET['blueprint_path'] ?? '');
$page = blueprint_page_for_path($path);
if (!$page) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pathSlug = trim($path, '/');
$specialistDrafts = require dirname(__DIR__) . '/app/data/specialist-content.php';
$hasSpecialistDraft = is_array($specialistDrafts[$pathSlug] ?? null);
if ($hasSpecialistDraft) {
    $page = array_replace($page, $specialistDrafts[$pathSlug]);
}

$pageNoindex = false;
$pageNeedsClinicalReview = true;
$useLongFormStyles = true;
$seoTitle = (string)($page['meta_title'] ?? 'Eye Care Information | Dr. Ritu Aurora');
$safeDescriptions = [
    'cataract-surgeon-noida' => 'Learn about cataract assessment in Noida, questions to discuss with an eye surgeon, lens choices and why recommendations are individual.',
    'phaco-cataract-surgery-noida' => 'What phaco cataract surgery means, how it differs from other approaches and questions to discuss with an eye-care clinician in Noida.',
    'complicated-cataract-surgery' => 'Learn what can make a cataract assessment complex, which records to bring and questions to ask about an individual care plan.',
    'paediatric-cataract-surgery' => 'A parent guide to child cataract signs, assessment, treatment discussions and follow-up questions for an eye-care professional.',
    'refractive-surgeon-noida' => 'Explore refractive surgery assessments, suitability questions, eye measurements and expectations before discussing glasses-free vision options.',
    'glaucoma-surgery-migs-noida' => 'Learn how glaucoma discussions may include drops, laser or MIGS, what to ask and why follow-up depends on clinical findings in Noida.',
    'child-eye-specialist-noida' => 'Parent guide to a child eye specialist in Noida: signs to notice, what an eye check may involve and how to prepare for a visit.',
    'dry-eye-specialist-noida' => 'General dry eye information for Noida: symptoms, possible contributing factors, assessment questions and care around eye surgery.',
    'myopia-management-children' => 'Parent guide to children’s myopia management: prescription changes, assessment, options to discuss and follow-up questions in Noida.',
    'second-opinion' => 'How to prepare for a second opinion on eye surgery in Noida: records to bring, questions to ask and ways to compare recommendations.',
    'community-eye-camps' => 'Learn about community eye camps, what screening can and cannot tell you, how events are confirmed and where to ask about participation.',
    'teaching-and-talks' => 'Professional information about teaching, talks and memberships. Contact Vision Plus to verify events, participation and clinic details.',
];
$seoDescription = $safeDescriptions[$pathSlug] ?? 'Learn about this eye-care topic and prepare questions for a discussion with a qualified clinician.';
$specialistPracticalSections = [
    [
        'heading' => 'How to use this specialist information',
        'paragraphs' => [
            'Use this page about ' . (string)$page['h1'] . ' to understand common terms and prepare questions. It cannot examine your eyes, confirm a diagnosis, decide which treatment is right for you or verify a clinic service. The same symptom or condition can require different assessments for different people.',
            'If you have a diagnosis or recommendation, ask the clinician who examined you how the information applies to your history and test results. If a personal instruction differs from general website copy, request clarification and follow the plan from the clinician responsible for your care.',
        ],
    ],
    [
        'heading' => 'Prepare for a specialist appointment',
        'paragraphs' => [
            'Write down what you have noticed, when it began, whether it is changing and how it affects daily activities. Bring current glasses, earlier prescriptions, eye reports and a list of medicines or drops if available. Tell the team about allergies, health conditions, previous eye procedures and any sudden changes.',
            'Ask the clinic whether it needs records or preparation before your visit. Do not stop a prescribed medicine or start a new eye product based on a general page. If the appointment includes testing or a procedure, request written instructions directly from the treating team.',
        ],
        'list' => [
            'Bring available reports, scans, prescriptions and operation notes.',
            'Keep a current list of medicines, drops and allergies.',
            'Note your main concern and the questions you want answered.',
            'Tell the clinician about changes since the last examination.',
            'Confirm appointment location, timing and any preparation with the clinic.',
        ],
    ],
    [
        'heading' => 'Ask how the recommendation follows from your examination',
        'paragraphs' => [
            'A useful discussion connects the examination with the next step. Ask what the clinician found, what remains uncertain, whether more testing is needed and how the results could affect the plan. Ask what alternatives exist, including monitoring or waiting when appropriate.',
            'If a treatment or procedure is suggested, ask about intended benefits, limitations, relevant risks, recovery instructions and follow-up. A clinician should explain why a choice fits your own findings rather than relying on a general claim or another patient’s experience.',
        ],
    ],
    [
        'heading' => 'Confirm services, clinician and costs directly',
        'paragraphs' => [
            'A page about a specialist topic is educational and does not guarantee that a named clinician personally performs a procedure or that a service is available at a particular centre. Contact Vision Plus to confirm the current clinician schedule, location, service availability and appointment format.',
            'For an estimate, insurance or CGHS question, request current written information from the clinic. Confirm eligibility, what is included and whether any step requires pre-authorisation. Do not rely on old listings, another patient’s bill or an unverified online claim.',
        ],
    ],
    [
        'heading' => 'Plan follow-up and keep your records',
        'paragraphs' => [
            'Before leaving an appointment, make sure you understand the next step, when it should happen and who will arrange it. Ask whom to contact if instructions are unclear, a visit needs to be moved or symptoms change. Keep reports and written instructions together so they can be shared with another clinician if needed.',
            'Attend the reviews advised by your care team. If you cannot make an appointment, contact the clinic to reschedule rather than silently missing follow-up. Do not alter prescribed drops, medicines or activity instructions without checking with the clinician who knows your case.',
        ],
    ],
    [
        'heading' => 'Separate verified findings from assumptions',
        'paragraphs' => [
            'A test can answer one clinical question without explaining every symptom or predicting an exact outcome. Ask which conclusions come from your examination, what is still uncertain and whether another assessment could change the recommendation. You can request a written summary or another qualified opinion if you need more clarity.',
            'Be cautious about guarantees, dramatic claims or a single approach said to suit everyone. Ask the clinician to explain the evidence and its limits in relation to your eyes. Clinic-specific facts such as procedure volumes, equipment, schedules and results should be confirmed from approved records.',
        ],
    ],
    [
        'heading' => 'Know when not to wait for an online answer',
        'paragraphs' => [
            'Sudden loss of vision, severe eye pain, a significant injury, a curtain-like shadow, or flashes with many new floaters need prompt medical assessment. Do not wait for an online answer or a routine appointment if a symptom is sudden, severe or rapidly worsening.',
            'This website is not an emergency service. If you are uncertain about the urgency of a new symptom, contact a qualified medical service promptly. For non-urgent questions about an existing plan, use the contact route given by your treating clinic.',
        ],
    ],
];
$pageSections = is_array($page['sections'] ?? null) ? $page['sections'] : [];
if ($hasSpecialistDraft) {
    $pageSections = array_merge($pageSections, $specialistPracticalSections);
}
$longFormRelated = [];
foreach (($page['internal'] ?? []) as $label => $url) {
    $longFormRelated[] = ['label' => (string)$label, 'url' => (string)$url];
}
foreach (($page['external'] ?? []) as $label => $url) {
    $longFormRelated[] = ['label' => (string)$label, 'url' => (string)$url, 'external' => true];
}
$longForm = [
    'title' => (string)$page['h1'],
    'intro' => (string)($page['intro'] ?? 'This specialist topic page is an educational draft under clinic review. Contact the clinic for current services and personalised guidance.'),
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => '/'],
        ['label' => 'Specialist topics', 'url' => '/treatments/'],
        ['label' => (string)$page['h1']],
    ],
    'sections' => $pageSections,
    'related' => $longFormRelated,
    'faqs' => is_array($page['faqs'] ?? null) ? $page['faqs'] : [],
    'notice' => [
        'title' => 'This information is under clinic review',
        'body' => 'This educational draft does not confirm doctor-specific services or a personal care plan. Contact Vision Plus for current availability and clinic details.',
    ],
    'disclaimer' => (string)($page['disclaimer'] ?? 'General education only; not a diagnosis or personal medical advice. Clinic-specific and clinician-specific details require verification before publication.'),
    'cta' => [
        'title' => 'Book through Vision Plus',
        'body' => 'Dr. Aurora’s clinic availability is confirmed by the Vision Plus appointment team.',
        'label' => 'Book at Vision Plus',
        'url' => visionplus_booking_url('specialist-' . slugify($path)),
        'trackingEvent' => 'booking_start',
        'trackingSource' => 'specialist-page',
    ],
];
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<?php require dirname(__DIR__) . '/app/views/public-long-form.php'; ?>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
