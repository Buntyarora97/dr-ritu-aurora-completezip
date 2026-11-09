<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/app/config/config.php';
require_once dirname(__DIR__, 2) . '/app/config/db.php';
require_once dirname(__DIR__, 2) . '/app/core/functions.php';
send_security_headers();

$doc = get_doctor();
$path = current_path();
$seoKeywordPath = $path === '/' ? '/' : rtrim($path, '/') . '/';
$seoKeywordMap = require dirname(__DIR__) . '/data/seo-keywords.php';
if (array_key_exists($seoKeywordPath, $seoKeywordMap)) {
    $seoKeywords = (string)$seoKeywordMap[$seoKeywordPath];
} elseif (isset($docxPage) && is_array($docxPage)) {
    $keywordParts = array_merge(
        [trim((string)($docxPage['primaryKeyword'] ?? ''))],
        array_map('trim', explode(';', (string)($docxPage['secondaryKeywords'] ?? '')))
    );
    $keywordParts = array_values(array_filter($keywordParts, static fn(string $keyword): bool => $keyword !== ''));
    $seoKeywords = implode(', ', $keywordParts);
}
$docxCanonicalPath = $path === '/' ? '/' : rtrim($path, '/') . '/';
$isDocxPage = isset($docxPage) && is_array($docxPage);
$isDocxLegalPage = $isDocxPage && in_array($docxCanonicalPath, ['/privacy/', '/disclaimer/'], true);
$isDocxClinicalPage = $isDocxPage && !$isDocxLegalPage;
$meta = page_meta($path);
$standardSeo = [
    '/' => [
        'meta_title' => 'Dr. Ritu Aurora | Cataract & Refractive Surgeon, Noida',
        'meta_description' => 'Dr. Ritu Aurora, MS Ophthalmology, Director of Vision Plus Eye Centre. Phaco cataract, refractive and glaucoma surgery in Noida since 1997. Book a consult.',
    ],
    '/about' => [
        'meta_title' => 'About Dr. Ritu Aurora | Eye Surgeon in Noida',
        'meta_description' => 'Trained at Maulana Azad Medical College and Raghudeep Eye Centre, Dr. Ritu Aurora has practised cataract and refractive surgery in Noida for 30+ years.',
    ],
    '/contact' => [
        'meta_title' => 'Contact & Consult Timings | Dr. Ritu Aurora',
        'meta_description' => 'Consult Dr. Ritu Aurora at Vision Plus Eye Centre, Sector 51 Noida and Noida Extension. Days, timings, address, map and phone.',
    ],
    '/faq' => [
        'meta_title' => 'FAQs | Dr. Ritu Aurora, Eye Surgeon Noida',
        'meta_description' => 'Answers to common questions about consulting Dr. Ritu Aurora: where, when, what to bring, surgeries she performs and how to book at Vision Plus.',
    ],
    '/patient-guides' => [
        'meta_title' => 'Eye Health Guides by Dr. Ritu Aurora',
        'meta_description' => 'Plain-language guides on cataract, glaucoma, children\'s eyes and dry eye, written and reviewed by Dr. Ritu Aurora of Vision Plus Eye Centre, Noida.',
    ],
    '/privacy-policy' => [
        'meta_title' => 'Privacy Policy | Dr. Ritu Aurora',
        'meta_description' => 'How this website collects and uses your information, including appointment enquiries submitted to Vision Plus Eye Centre.',
    ],
    '/medical-disclaimer' => [
        'meta_title' => 'Medical Disclaimer | Dr. Ritu Aurora',
        'meta_description' => 'Information on this website is educational and does not replace a consultation. Read the full medical disclaimer and review policy.',
    ],
    '/locations' => [
        'meta_title' => 'Clinic Locations in Noida | Dr. Ritu Aurora',
        'meta_description' => 'Find Vision Plus Eye Centre locations in Noida, published centre hours, contact details and directions before planning a visit.',
    ],
    '/blogs' => [
        'meta_title' => 'Eye Health Blog | Dr. Ritu Aurora',
        'meta_description' => 'Browse eye-health articles and patient education from Dr. Ritu Aurora and Vision Plus Eye Centre.',
    ],
    '/blog' => [
        'meta_title' => 'Eye Health Blog | Dr. Ritu Aurora',
        'meta_description' => 'Browse eye-health articles and patient education from Dr. Ritu Aurora and Vision Plus Eye Centre.',
    ],
    '/gallery' => [
        'meta_title' => 'Clinic Gallery | Dr. Ritu Aurora',
        'meta_description' => 'Clinic-approved photographs from Vision Plus Eye Centre, published after image consent and verification.',
    ],
    '/videos' => [
        'meta_title' => 'Eye-Care Videos | Dr. Ritu Aurora',
        'meta_description' => 'Watch clinic-approved eye-care videos from Dr. Ritu Aurora and Vision Plus Eye Centre after review and verification.',
    ],
    '/terms' => [
        'meta_title' => 'Terms of Use | Dr. Ritu Aurora',
        'meta_description' => 'Review the terms for using this website, its educational information, external links and Vision Plus appointment booking.',
    ],
    '/diagnostics' => [
        'meta_title' => 'Eye Diagnostic Tests | Vision Plus, Noida',
        'meta_description' => 'Learn about eye diagnostic tests listed by Vision Plus Eye Centre in Noida and what to confirm before an appointment.',
    ],
    '/patient-resources' => [
        'meta_title' => 'Patient Resources | Dr. Ritu Aurora',
        'meta_description' => 'Find practical eye-care resources, appointment preparation tips and questions to discuss with a qualified clinician.',
    ],
    '/qualifications' => [
        'meta_title' => 'Qualifications | Dr. Ritu Aurora',
        'meta_description' => 'Review clinic-verified education and professional qualifications for Dr. Ritu Aurora at Vision Plus Eye Centre.',
    ],
    '/achievements' => [
        'meta_title' => 'Achievements & Contributions | Dr. Ritu Aurora',
        'meta_description' => 'Explore verified professional achievements and contributions associated with Dr. Ritu Aurora.',
    ],
    '/research' => [
        'meta_title' => 'Research & Publications | Dr. Ritu Aurora',
        'meta_description' => 'Browse verified research, publications and academic contributions associated with Dr. Ritu Aurora.',
    ],
    '/education' => [
        'meta_title' => 'Professional Profile | Dr. Ritu Aurora',
        'meta_description' => 'Explore verified professional profile information for Dr. Ritu Aurora at Vision Plus Eye Centre, Noida.',
    ],
];
$meta = array_merge($meta, $standardSeo[$path] ?? []);
$siteOrigin = site_origin();
$pageTitle = $seoTitle ?? ($meta['meta_title'] ?? ($doc['meta_title'] ?? 'Dr. Ritu Aurora | Vision Plus Eye Centre, Noida'));
$pageDesc  = $seoDescription ?? ($meta['meta_description'] ?? 'Dr. Ritu Aurora at Vision Plus Eye Centre, Noida. Book a consultation through the clinic appointment system.');
$canonicalPath = $path === '/' ? '/' : rtrim($path, '/') . '/';
if (rtrim($path, '/') === '/conditions') {
    $canonicalPath = '/eye-conditions/';
} elseif (rtrim($path, '/') === '/blog') {
    $canonicalPath = '/blogs/';
}
$canonical = $siteOrigin . $canonicalPath;
$verifiedLocations = official_clinic_locations();
$sitePhone = (string)($verifiedLocations[0]['phone1'] ?? '');
$telPhone = preg_replace('/[^0-9+]/', '', $sitePhone);
$requestHost = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
$requestHost = preg_replace('/:\d+$/', '', $requestHost);
$isFinalHost = in_array($requestHost, ['drrituaurora.com', 'www.drrituaurora.com'], true);
$requiresLegalReview = in_array($path, ['/privacy-policy', '/medical-disclaimer', '/terms', '/privacy', '/disclaimer'], true);
$requiresClinicalReview = !$requiresLegalReview;
$noindex = !empty($pageNoindex)
    || !$isFinalHost
    || ($requiresClinicalReview && setting('clinical_content_approved') !== '1')
    || ($requiresLegalReview && setting('legal_content_approved') !== '1');
$robotsDirective = $noindex ? 'noindex,follow' : 'index,follow';
$blueprintNav = seo_blueprint();
$specialtySlugs = [
    'cataract-surgeon-noida',
    'phaco-cataract-surgery-noida',
    'complicated-cataract-surgery',
    'paediatric-cataract-surgery',
    'refractive-surgeon-noida',
    'glaucoma-surgery-migs-noida',
    'child-eye-specialist-noida',
    'dry-eye-specialist-noida',
    'myopia-management-children',
    'second-opinion',
];
$specialtyItems = [
    ['label' => 'Specialist topics overview', 'url' => '/treatments/'],
];
foreach ($specialtySlugs as $slug) {
    if (isset($blueprintNav['pages'][$slug])) {
        $specialtyItems[] = [
            'label' => (string)$blueprintNav['pages'][$slug]['h1'],
            'url' => '/' . $slug . '/',
        ];
    }
}
$specialtyItems = array_merge($specialtyItems, [
    ['label' => 'Cataract surgeon in Noida', 'url' => '/cataract-surgery-noida/'],
    ['label' => 'Complex cataract surgery', 'url' => '/complicated-cataract-surgery-noida/'],
    ['label' => 'Paediatric ophthalmologist in Noida', 'url' => '/pediatric-ophthalmologist-noida/'],
    ['label' => 'Refractive surgery consultation', 'url' => '/refractive-surgery-noida/'],
    ['label' => 'Second opinion for eye surgery', 'url' => '/second-opinion-eye-surgery-noida/'],
]);
$treatmentItems = [
    ['label' => 'All treatments', 'url' => '/treatments/'],
    ['label' => 'Cataract care and consultation', 'url' => '/cataract-surgeon-noida/#treatments'],
];
foreach (published('treatments') as $treatment) {
    $treatmentItems[] = [
        'label' => (string)$treatment['title'],
        'url' => '/treatments/' . (string)$treatment['slug'] . '/',
    ];
}
$docxTreatmentItems = [
    ['Cataract surgery in Noida', '/cataract-surgery-noida/'],
    ['Phacoemulsification cataract surgery', '/phacoemulsification-surgery-noida/'],
    ['Complicated cataract surgery', '/complicated-cataract-surgery-noida/'],
    ['Child cataract surgery', '/child-cataract-surgery-noida/'],
    ['Multifocal and toric lens cataract surgery', '/multifocal-toric-lens-cataract-surgery-noida/'],
    ['Motiyabind ka operation', '/motiyabind-ka-operation-noida/'],
    ['Secondary cataract and PCO laser', '/secondary-cataract-pco-laser-noida/'],
    ['LASIK surgery in Noida', '/lasik-surgery-noida/'],
    ['ICL surgery in Noida', '/icl-surgery-noida/'],
    ['Chashma hatane ka operation', '/chashma-hatane-ka-operation-noida/'],
    ['Refractive surgery', '/refractive-surgery-noida/'],
    ['Squint surgery', '/squint-surgery-noida/'],
    ['Lazy eye treatment', '/lazy-eye-treatment-noida/'],
    ['Myopia control for children', '/myopia-control-children-noida/'],
    ['Glaucoma surgery', '/glaucoma-surgery-noida/'],
    ['Dry eye treatment', '/dry-eye-treatment-noida/'],
    ['Pterygium surgery', '/pterygium-surgery-noida/'],
    ['Eye check-up in Noida', '/eye-checkup-noida/'],
];
foreach ($docxTreatmentItems as [$label, $url]) {
    $treatmentItems[] = ['label' => $label, 'url' => $url];
}
$diseaseItems = [
    ['label' => 'All eye conditions', 'url' => '/eye-conditions/'],
];
foreach (published('eye_conditions') as $condition) {
    $diseaseItems[] = [
        'label' => (string)$condition['title'],
        'url' => '/eye-conditions/' . (string)$condition['slug'] . '/',
    ];
}
$blogItems = [
    ['label' => 'All blog articles', 'url' => '/blogs/'],
    ['label' => 'Patient guides', 'url' => '/patient-guides/'],
    ['label' => 'Patient resources', 'url' => '/patient-resources/'],
];
foreach (array_slice(published('blog_posts'), 0, 5) as $post) {
    $blogItems[] = [
        'label' => (string)$post['title'],
        'url' => '/blog/' . (string)$post['slug'] . '/',
    ];
}
$guideItems = [];
foreach ($blueprintNav['guides'] as $slug => $guide) {
    $guideItems[] = [
        'label' => (string)($guide['title'] ?? ucwords(str_replace('-', ' ', (string)$slug))),
        'url' => '/patient-guides/' . $slug . '/',
    ];
}
$docxGuideItems = [
    ['How to choose a cataract surgeon in Noida', '/patient-guides/how-to-choose-a-cataract-surgeon-noida/'],
    ['Questions to ask before cataract surgery', '/patient-guides/questions-to-ask-before-cataract-surgery/'],
    ['LASIK eligibility and tests', '/patient-guides/lasik-eligibility-noida/'],
    ['LASIK vs ICL', '/patient-guides/lasik-vs-icl-noida/'],
    ['When to have motiyabind surgery', '/patient-guides/motiyabind-kab-karayen/'],
    ['When a child should see an eye doctor', '/patient-guides/when-to-take-child-to-eye-doctor-noida/'],
    ['When glaucoma needs surgery', '/patient-guides/when-glaucoma-needs-surgery/'],
    ['Dry eye after eye surgery', '/patient-guides/dry-eye-after-eye-surgery/'],
    ['School eye screening and myopia', '/patient-guides/school-eye-screening-and-myopia-noida/'],
];
foreach ($docxGuideItems as [$label, $url]) {
    $guideItems[] = ['label' => $label, 'url' => $url];
}
$navDropdowns = [
    ['label' => 'About', 'groups' => [[
        'title' => 'Dr. Ritu Aurora',
        'items' => [
            ['label' => 'About Dr. Ritu Aurora', 'url' => '/about-dr-ritu-aurora/'],
            ['label' => 'Professional profile', 'url' => '/about/#profile'],
            ['label' => 'Qualifications', 'url' => '/qualifications/'],
            ['label' => 'Professional experience', 'url' => '/professional-experience/'],
            ['label' => 'Achievements & contributions', 'url' => '/achievements/'],
            ['label' => 'Research & publications', 'url' => '/research/'],
            ['label' => 'Teaching & talks', 'url' => '/teaching-and-talks/'],
            ['label' => 'Community eye camps', 'url' => '/community-eye-camps/'],
            ['label' => 'Clinic gallery', 'url' => '/gallery/'],
            ['label' => 'Educational videos', 'url' => '/videos/'],
        ],
    ]]],
    ['label' => 'Specialties', 'groups' => [['title' => 'Specialist eye care', 'items' => $specialtyItems]]],
    ['label' => 'Treatments', 'groups' => [['title' => 'Treatments & procedures', 'items' => $treatmentItems]]],
    ['label' => 'Diseases', 'groups' => [['title' => 'Eye conditions', 'items' => $diseaseItems]]],
    ['label' => 'Blogs', 'groups' => [
        ['title' => 'Blog & resources', 'items' => $blogItems],
        ['title' => 'Patient guide topics', 'items' => $guideItems],
    ]],
    ['label' => 'Contact', 'groups' => [[
        'title' => 'Contact & clinic locations',
        'items' => [
            ['label' => 'Contact Dr. Ritu Aurora', 'url' => '/contact-dr-ritu-aurora-noida/'],
            ['label' => 'Contact the clinic', 'url' => '/contact/'],
            ['label' => 'Clinic locations', 'url' => '/locations/'],
            ['label' => 'Sector 51, Noida centre', 'url' => '/eye-surgeon-sector-51-noida/'],
            ['label' => 'Noida Extension and Gaur City', 'url' => '/eye-surgeon-noida-extension-gaur-city/'],
            ['label' => 'Greater Noida', 'url' => '/eye-surgeon-greater-noida/'],
            ['label' => 'Second opinion for eye surgery', 'url' => '/second-opinion-eye-surgery-noida/'],
        ],
    ]]],
];
$brandColor = static function (string $key, string $default): string {
    $value = setting($key, $default);
    return preg_match('/^#[0-9a-fA-F]{6}$/', $value) ? $value : $default;
};
$brandTokens = [
    '--teal:' . $brandColor('primary_color', '#174783'),
    '--primary:' . $brandColor('primary_color', '#174783'),
    '--primary-dark:' . $brandColor('primary_dark', '#103762'),
    '--navy:' . $brandColor('brand_navy', '#174783'),
    '--gold:' . $brandColor('brand_gold', '#ed741e'),
    '--mist:' . $brandColor('brand_soft', '#f1f6fb'),
    '--bg-soft:' . $brandColor('brand_soft', '#f1f6fb'),
];
?><!DOCTYPE html>
<html lang="<?= e((string)($pageHtmlLang ?? 'en-IN')) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<?php if (isset($seoKeywords) && trim((string)$seoKeywords) !== ''): ?><meta name="keywords" content="<?= e((string)$seoKeywords) ?>"><?php endif; ?>
<meta name="robots" content="<?= e($robotsDirective) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="<?= e(str_starts_with((string)($pageHtmlLang ?? 'en-IN'), 'hi') ? 'hi_IN' : 'en_IN') ?>">
<meta property="og:site_name" content="Dr. Ritu Aurora | Vision Plus Eye Centre">
<meta property="og:image" content="<?= e($siteOrigin) ?>/assets/images/og-dr-ritu-aurora.jpg">
<meta property="og:image:alt" content="Dr. Ritu Aurora and Vision Plus Eye Centre">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($pageTitle) ?>">
<meta name="twitter:description" content="<?= e($pageDesc) ?>">
<meta name="twitter:image" content="<?= e($siteOrigin) ?>/assets/images/og-dr-ritu-aurora.jpg">
<meta name="theme-color" content="#174783">
<link rel="icon" type="image/svg+xml" href="<?= APP_URL ?>/assets/favicon.svg">
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/vision-plus-theme.css">
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/public-pages.css">
<?php if (!empty($useLongFormStyles)): ?><link rel="stylesheet" href="<?= APP_URL ?>/assets/css/long-form.css"><?php endif; ?>
<?php if ($isDocxPage): ?><link rel="stylesheet" href="<?= APP_URL ?>/assets/css/docx-pages.css"><?php endif; ?>
<style>:root{<?= e(implode(';', $brandTokens)) ?>}</style>
<?php
$physicianId = $siteOrigin . ($isDocxPage ? '/#ritu' : '/#physician');
$websiteId = $siteOrigin . ($isDocxPage ? '/#site' : '/#website');
$clinicId = 'https://visionplus.net.in/' . ($isDocxPage ? '#visionplus' : '#clinic');
$profilePage = in_array($path, ['/', '/about', '/about-dr-ritu-aurora'], true);
$clinicalSchemaApproved = setting('clinical_content_approved') === '1';
$isProfessionalProfilePage = $path === '/teaching-and-talks';
$isMedicalContentPage = (blueprint_page_for_path($path) !== null
    && !in_array($path, ['/community-eye-camps', '/teaching-and-talks'], true))
    || preg_match('#^/patient-guides/[^/]+$#', $path) === 1
    || $isDocxClinicalPage;
$schemaPageType = $pageStructuredType ?? ($profilePage ? 'ProfilePage' : 'WebPage');
if ($isProfessionalProfilePage) {
  $schemaPageType = 'ProfilePage';
} elseif ($isMedicalContentPage && $clinicalSchemaApproved) {
  $schemaPageType = 'MedicalWebPage';
}
if ($path === '/patient-guides') {
  $schemaPageType = 'CollectionPage';
}
$pageMainEntity = $path === '/patient-guides'
  ? ['@id' => $canonical . '#guide-list']
  : ['@id' => $physicianId];
$pageMedicalTopic = $clinicalSchemaApproved ? match ($path) {
  '/phaco-cataract-surgery-noida' => [
    '@type' => 'MedicalProcedure',
    'name' => 'Phacoemulsification cataract surgery',
  ],
  '/complicated-cataract-surgery' => [
    '@type' => 'MedicalProcedure',
    'name' => 'Cataract surgery for complex cases',
  ],
  '/paediatric-cataract-surgery' => [
    '@type' => 'MedicalCondition',
    'name' => 'Congenital cataract',
  ],
  '/glaucoma-surgery-migs-noida' => [
    '@type' => 'MedicalProcedure',
    'name' => 'Minimally invasive glaucoma surgery',
  ],
  default => null,
} : null;
if ($clinicalSchemaApproved && $isDocxClinicalPage) {
  $docxSchemaRequirements = (string)($docxPage['schemaRequirements'] ?? '');
  if (str_contains($docxSchemaRequirements, 'MedicalProcedure')) {
    $pageMedicalTopic = ['@type' => 'MedicalProcedure', 'name' => (string)($docxPage['h1'] ?? $pageTitle)];
  } elseif (str_contains($docxSchemaRequirements, 'MedicalCondition')) {
    $pageMedicalTopic = ['@type' => 'MedicalCondition', 'name' => (string)($docxPage['h1'] ?? $pageTitle)];
  }
}
$guideListItems = [];
if ($path === '/patient-guides' && isset($guides) && is_array($guides)) {
  foreach ($guides as $slug => $guideItem) {
    $guideListItems[] = [
      '@type' => 'ListItem',
      'position' => count($guideListItems) + 1,
      'name' => (string)($guideItem['title'] ?? ucwords(str_replace('-', ' ', (string)$slug))),
      'url' => $siteOrigin . '/patient-guides/' . trim((string)$slug, '/') . '/',
    ];
  }
}
$clinicAddresses = [];
foreach ($verifiedLocations as $location) {
  $clinicAddresses[] = [
    '@type' => 'PostalAddress',
    'streetAddress' => $location['address'],
    'addressLocality' => str_contains($location['name'], 'Sector 51') ? 'Noida' : 'Greater Noida West',
    'addressRegion' => 'Uttar Pradesh',
    'postalCode' => str_contains($location['name'], 'Sector 51') ? '201301' : '201309',
    'addressCountry' => 'IN',
  ];
}
echo jsonld([
  '@context' => 'https://schema.org',
  '@graph' => [
    [
      '@type' => 'WebSite',
      '@id' => $websiteId,
      'url' => $siteOrigin,
      'name' => 'Dr. Ritu Aurora',
      'inLanguage' => (string)($pageHtmlLang ?? 'en-IN'),
    ],
    [
      '@type' => $isDocxPage ? ['Physician', 'Person'] : 'Physician',
      '@id' => $physicianId,
      'name' => $doc['full_name'] ?? 'Dr. Ritu Aurora',
      'medicalSpecialty' => 'Ophthalmology',
      'url' => $siteOrigin . ($isDocxPage ? '/about-dr-ritu-aurora/' : '/about/'),
      'image' => $siteOrigin . '/assets/images/portrait-of-a-south-asian-female-doctor-1793612074389.webp',
      'worksFor' => ['@id' => $clinicId],
      ...($isDocxPage ? [
        'alternateName' => ['Dr Ritu Aurora', 'Ritu Aurora'],
        'jobTitle' => 'Cataract and Refractive Surgeon, Co-founder and Medical Director',
        'description' => 'Cataract and refractive surgeon at Vision Plus Eye Centre, Noida.',
        'alumniOf' => [
          ['@type' => 'CollegeOrUniversity', 'name' => 'Maulana Azad Medical College, New Delhi'],
          ['@type' => 'Organization', 'name' => 'Raghudeep Eye Centre, Ahmedabad'],
        ],
        'sameAs' => [
          'https://www.practo.com/noida/doctor/ritu-aurora-ophthalmologist',
          'https://in.linkedin.com/in/ritu-aurora-b8a71b36',
          'https://visionplus.net.in/doctors.php',
        ],
      ] : []),
    ],
    [
      '@type' => $isDocxPage
        ? ($path === '/' ? ['Organization', 'MedicalBusiness'] : 'Organization')
        : 'MedicalClinic',
      '@id' => $clinicId,
      'name' => 'Vision Plus Eye Centre',
      'url' => 'https://visionplus.net.in/',
      'telephone' => '+91-8800313134',
      'email' => 'wecare@visionplus.net.in',
      'address' => $clinicAddresses,
    ],
    [
      '@type' => $schemaPageType,
      '@id' => $canonical . '#webpage',
      'url' => $canonical,
      'name' => $pageTitle,
      'description' => $pageDesc,
      'inLanguage' => (string)($pageHtmlLang ?? 'en-IN'),
      'isPartOf' => ['@id' => $websiteId],
      'mainEntity' => $pageMainEntity,
       ...($pageMedicalTopic ? ['about' => $pageMedicalTopic] : []),
      ...($isMedicalContentPage && $clinicalSchemaApproved ? [
        'author' => ['@id' => $physicianId],
        'reviewedBy' => ['@id' => $physicianId],
      ] : []),
    ],
  ],
]);
if ($guideListItems) {
  echo jsonld([
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    '@id' => $canonical . '#guide-list',
    'itemListElement' => $guideListItems,
  ]);
}
$faqItems = match ($path) {
  '/' => isset($pageFaqSchemaItems) && is_array($pageFaqSchemaItems)
    ? $pageFaqSchemaItems
    : faqs_for('homepage'),
  '/faq' => isset($pageFaqSchemaItems) && is_array($pageFaqSchemaItems) ? $pageFaqSchemaItems : all_approved_faqs(),
  default => isset($pageFaqSchemaItems) && is_array($pageFaqSchemaItems) ? $pageFaqSchemaItems : [],
};
if ($clinicalSchemaApproved && $isMedicalContentPage) {
  $pageFaqs = $isDocxPage && isset($pageFaqSchemaItems) && is_array($pageFaqSchemaItems)
      ? $pageFaqSchemaItems
      : ($path !== '/patient-guides' && isset($page['faqs']) && is_array($page['faqs'])
          ? $page['faqs']
          : (isset($guideCopy['faqs']) && is_array($guideCopy['faqs']) ? $guideCopy['faqs'] : []));
  if ($pageFaqs) {
    $faqItems = $pageFaqs;
  }
}
$faqItems = array_values(array_filter(array_map(static function (array $faq): array {
  return [
    'question' => trim((string)($faq['question'] ?? $faq['q'] ?? '')),
    'answer' => trim((string)($faq['answer'] ?? $faq['a'] ?? '')),
  ];
}, array_filter($faqItems, 'is_array')), static fn(array $faq): bool => $faq['question'] !== '' && $faq['answer'] !== ''));
if ($faqItems) {
  echo jsonld([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static fn(array $faq): array => [
      '@type' => 'Question',
      'name' => $faq['question'],
      'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
    ], $faqItems),
  ]);
}
if ($path !== '/') {
  $crumbs = [];
  if (isset($longForm['breadcrumbs']) && is_array($longForm['breadcrumbs'])) {
    $crumbs = $longForm['breadcrumbs'];
  } elseif (preg_match('#^/patient-guides/([^/]+)$#', $path, $match) === 1) {
    $guideTitle = (string)($guide['title'] ?? ucwords(str_replace('-', ' ', $match[1])));
    $crumbs = [
      ['label' => 'Home', 'url' => '/'],
      ['label' => 'Patient Guides', 'url' => '/patient-guides/'],
      ['label' => $guideTitle],
    ];
  } else {
    $label = match ($path) {
      '/about' => 'About Dr. Ritu Aurora',
      '/contact' => 'Contact',
      '/faq' => 'FAQs',
      '/patient-guides' => 'Patient Guides',
      '/privacy-policy' => 'Privacy Policy',
      '/medical-disclaimer' => 'Medical Disclaimer',
      '/terms' => 'Terms of Use',
      '/locations' => 'Clinic Locations',
      '/treatments' => 'Treatments',
      '/eye-conditions' => 'Eye Conditions',
      default => ucwords(str_replace('-', ' ', basename($path))),
    };
    $crumbs = [
      ['label' => 'Home', 'url' => '/'],
      ['label' => $label],
    ];
  }
  $breadcrumbItems = [];
  foreach ($crumbs as $index => $crumb) {
    if (!is_array($crumb) || empty($crumb['label'])) {
      continue;
    }
    $crumbUrl = !empty($crumb['url'])
      ? (str_starts_with((string)$crumb['url'], 'http') ? (string)$crumb['url'] : $siteOrigin . '/' . ltrim((string)$crumb['url'], '/'))
      : $canonical;
    $breadcrumbItems[] = [
      '@type' => 'ListItem',
      'position' => count($breadcrumbItems) + 1,
      'name' => (string)$crumb['label'],
      'item' => $crumbUrl,
    ];
  }
  echo jsonld([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => $breadcrumbItems,
  ]);
}
?>
</head>
<body>
  <div class="topstrip">
  <div class="container">
    <div class="ts-brand"><strong><?= e($doc['full_name'] ?? 'Dr. Ritu Aurora') ?></strong> · Cataract &amp; Refractive Consultant</div>
    <div class="ts-right">
      <?php if ($sitePhone): ?><span><a href="tel:<?= e($telPhone) ?>"><?= e($sitePhone) ?></a></span><?php endif; ?>
      <span>Sector 51 hours: <?= e($isDocxPage ? str_replace(['—', '–'], '-', (string)($verifiedLocations[0]['hours_weekday'] ?? '')) : (string)($verifiedLocations[0]['hours_weekday'] ?? '')) ?> · <?= e($isDocxPage ? str_replace(['—', '–'], '-', (string)($verifiedLocations[0]['hours_sunday'] ?? '')) : (string)($verifiedLocations[0]['hours_sunday'] ?? '')) ?></span>
    </div>
  </div>
</div>
<header class="site-header">
  <div class="header-inner">
    <a class="brand" href="<?= APP_URL ?>/" aria-label="Dr. Ritu Aurora at Vision Plus Eye Centre">
      <img class="brand-logo" src="<?= APP_URL ?>/assets/images/dr-ritu-aurora-logo.webp" alt="Dr. Ritu Aurora, Cataract and Refractive Ophthalmology, Vision Plus Eye Centre" width="900" height="900">
      <span class="brand-text">
        <strong><?= e($doc['full_name'] ?? 'Dr. Ritu Aurora') ?></strong>
        <span>Cataract &amp; Refractive Consultant</span>
        <span>Vision Plus Eye Centre</span>
      </span>
    </a>
    <input type="checkbox" id="nav-check">
    <label class="nav-toggle" for="nav-check" aria-label="Toggle menu" aria-controls="site-navigation"><span></span><span></span><span></span></label>
    <nav class="main-nav" id="site-navigation" aria-label="Main navigation">
      <a class="nav-primary-link" href="<?= e(rtrim(APP_URL, '/') . '/') ?>">Home</a>
      <?php foreach ($navDropdowns as $dropdown): ?>
        <details class="nav-dropdown" name="site-header-menus">
          <summary class="nav-primary-link"><?= e($dropdown['label']) ?></summary>
          <div class="nav-menu-panel<?= count($dropdown['groups']) > 1 ? ' nav-menu-panel-wide' : '' ?>">
            <?php foreach ($dropdown['groups'] as $group): ?>
              <section class="nav-menu-section">
                <h2><?= e($group['title']) ?></h2>
                <div class="nav-menu-links">
                  <?php foreach ($group['items'] as $menuLink): ?>
                    <a href="<?= e(rtrim(APP_URL, '/') . $menuLink['url']) ?>"><?= e($menuLink['label']) ?></a>
                  <?php endforeach; ?>
                </div>
              </section>
            <?php endforeach; ?>
          </div>
        </details>
      <?php endforeach; ?>
      <a class="nav-primary-link" href="<?= e(rtrim(APP_URL, '/') . '/faq/') ?>">FAQ</a>
    </nav>
    <div class="nav-cta">
      <a class="btn btn-primary btn-sm" href="<?= e(visionplus_booking_url('header')) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="header">Book at Vision Plus</a>
    </div>
  </div>
</header>
