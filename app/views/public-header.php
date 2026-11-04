<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/app/config/config.php';
require_once dirname(__DIR__, 2) . '/app/config/db.php';
require_once dirname(__DIR__, 2) . '/app/core/functions.php';
send_security_headers();

$doc = get_doctor();
$path = current_path();
$meta = page_meta($path);
$standardSeo = [
    '/' => [
        'meta_title' => 'Dr. Ritu Aurora | Cataract & Refractive Consultant, Noida',
        'meta_description' => 'Dr. Ritu Aurora is Medical Director and Cataract & Refractive Consultant at Vision Plus Eye Centre, Noida. Book through the Vision Plus appointment system.',
    ],
    '/about' => [
        'meta_title' => 'About Dr. Ritu Aurora | Vision Plus Eye Centre',
        'meta_description' => 'View Dr. Ritu Aurora’s professional profile and verified information from Vision Plus Eye Centre, Noida.',
    ],
    '/contact' => [
        'meta_title' => 'Contact & Centre Timings | Dr. Ritu Aurora',
        'meta_description' => 'Contact Vision Plus Eye Centre in Sector 51, Noida or Noida Extension. Check centre hours, directions and book Dr. Ritu Aurora.',
    ],
    '/faq' => [
        'meta_title' => 'FAQs | Dr. Ritu Aurora, Vision Plus Eye Centre',
        'meta_description' => 'Answers to common questions about contacting Vision Plus Eye Centre and booking a consultation with Dr. Ritu Aurora.',
    ],
    '/patient-guides' => [
        'meta_title' => 'Eye Health Guides | Dr. Ritu Aurora',
        'meta_description' => 'Patient guide topics planned for review by Dr. Ritu Aurora at Vision Plus Eye Centre, Noida.',
    ],
    '/privacy-policy' => [
        'meta_title' => 'Privacy Policy | Dr. Ritu Aurora',
        'meta_description' => 'How this website handles essential session data and links appointment enquiries to Vision Plus Eye Centre.',
    ],
    '/medical-disclaimer' => [
        'meta_title' => 'Medical Disclaimer | Dr. Ritu Aurora',
        'meta_description' => 'Important information about educational content and contacting a qualified eye-care professional.',
    ],
];
$meta = array_merge($meta, $standardSeo[$path] ?? []);
$siteOrigin = site_origin();
$pageTitle = $seoTitle ?? ($meta['meta_title'] ?? ($doc['meta_title'] ?? 'Dr. Ritu Aurora | Vision Plus Eye Centre, Noida'));
$pageDesc  = $seoDescription ?? ($meta['meta_description'] ?? 'Dr. Ritu Aurora at Vision Plus Eye Centre, Noida. Book a consultation through the clinic appointment system.');
$canonicalPath = $path === '/' ? '/' : rtrim($path, '/') . '/';
$canonical = (isset($meta['canonical']) && $meta['canonical']) ? $meta['canonical'] : $siteOrigin . $canonicalPath;
$verifiedLocations = official_clinic_locations();
$sitePhone = (string)($verifiedLocations[0]['phone1'] ?? '');
$telPhone = preg_replace('/[^0-9+]/', '', $sitePhone);
$requestHost = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
$requestHost = preg_replace('/:\d+$/', '', $requestHost);
$isFinalHost = in_array($requestHost, ['drrituaurora.com', 'www.drrituaurora.com'], true);
$requiresClinicalReview = !empty($pageNeedsClinicalReview)
    || in_array($path, ['/', '/about', '/faq', '/patient-guides'], true)
    || blueprint_page_for_path($path) !== null;
$requiresLegalReview = in_array($path, ['/privacy-policy', '/medical-disclaimer'], true);
$noindex = !empty($pageNoindex)
    || !$isFinalHost
    || ($requiresClinicalReview && setting('clinical_content_approved') !== '1')
    || ($requiresLegalReview && setting('legal_content_approved') !== '1');
$robotsDirective = $noindex ? 'noindex,follow' : 'index,follow';
$blueprintNav = seo_blueprint();
$primaryNavItems = [
    ['label' => 'Home', 'url' => '/'],
    ['label' => 'About', 'url' => '/about/#profile'],
    ['label' => 'Treatments', 'url' => '/#treatments'],
    ['label' => 'Guides', 'url' => '/patient-guides/'],
    ['label' => 'Contact', 'url' => '/contact/'],
];
$primaryPageUrls = ['/', '/about/#profile', '/#treatments', '/patient-guides/', '/contact/', '/book-appointment/'];
$headerPageGroups = [
    [
        'title' => 'More website pages',
        'items' => [
            ['label' => 'Home', 'url' => '/'],
            ['label' => 'About & professional profile', 'url' => '/about/#profile'],
            ['label' => 'Qualifications & experience', 'url' => '/about/#qualifications'],
            ['label' => 'Achievements & contributions', 'url' => '/about/#achievements'],
            ['label' => 'Treatments overview', 'url' => '/#treatments'],
            ['label' => 'Eye conditions', 'url' => '/eye-conditions/'],
            ['label' => 'Diagnostic tests', 'url' => '/diagnostics/'],
            ['label' => 'Patient guides & resources', 'url' => '/patient-guides/'],
            ['label' => 'FAQs', 'url' => '/faq/'],
            ['label' => 'Clinic gallery', 'url' => '/gallery/'],
            ['label' => 'Community eye camps', 'url' => '/community-eye-camps/'],
            ['label' => 'Research & publications', 'url' => '/research/'],
            ['label' => 'Teaching & talks', 'url' => '/teaching-and-talks/'],
            ['label' => 'Educational videos', 'url' => '/videos/'],
            ['label' => 'Contact & locations', 'url' => '/contact/'],
            ['label' => 'Book appointment', 'url' => '/book-appointment/'],
            ['label' => 'Privacy policy', 'url' => '/privacy-policy/'],
            ['label' => 'Medical disclaimer', 'url' => '/medical-disclaimer/'],
            ['label' => 'Terms of use', 'url' => '/terms/'],
        ],
    ],
    ['title' => 'All specialist pages', 'items' => []],
    ['title' => 'All patient guide articles', 'items' => []],
];
foreach ($blueprintNav['pages'] as $slug => $page) {
    $headerPageGroups[1]['items'][] = [
        'label' => (string)($page['h1'] ?? ucwords(str_replace('-', ' ', (string)$slug))),
        'url' => '/' . $slug . '/',
    ];
}
foreach ($blueprintNav['guides'] as $slug => $guide) {
    $headerPageGroups[2]['items'][] = [
        'label' => (string)($guide['title'] ?? ucwords(str_replace('-', ' ', (string)$slug))),
        'url' => '/patient-guides/' . $slug . '/',
    ];
}
$headerPageGroups[0]['items'] = array_values(array_filter(
    $headerPageGroups[0]['items'],
    static fn(array $item): bool => !in_array($item['url'], $primaryPageUrls, true)
));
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
<html lang="en-IN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<meta name="robots" content="<?= e($robotsDirective) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:type" content="website">
<meta property="og:image" content="<?= e($siteOrigin) ?>/assets/images/dr-ritu-aurora-logo.webp">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" type="image/svg+xml" href="<?= APP_URL ?>/assets/favicon.svg">
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/vision-plus-theme.css">
<style>:root{<?= e(implode(';', $brandTokens)) ?>}</style>
<?php
$physicianId = $siteOrigin . '/#physician';
$websiteId = $siteOrigin . '/#website';
$clinicId = 'https://visionplus.net.in/#clinic';
$profilePage = in_array($path, ['/', '/about'], true);
$schemaPageType = $pageStructuredType ?? ($profilePage ? 'ProfilePage' : 'WebPage');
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
      'inLanguage' => 'en-IN',
    ],
    [
      '@type' => 'Physician',
      '@id' => $physicianId,
      'name' => $doc['full_name'] ?? 'Dr. Ritu Aurora',
      'medicalSpecialty' => 'Ophthalmology',
      'url' => $siteOrigin . '/about/',
      'image' => $siteOrigin . '/assets/images/portrait-of-a-south-asian-female-doctor-1793612074389.webp',
      'worksFor' => ['@id' => $clinicId],
    ],
    [
      '@type' => 'MedicalClinic',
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
      'inLanguage' => 'en-IN',
      'isPartOf' => ['@id' => $websiteId],
      'mainEntity' => ['@id' => $physicianId],
    ],
  ],
]);
$faqItems = match ($path) {
  '/' => faqs_for('homepage'),
  '/faq' => all_approved_faqs(),
  default => [],
};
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
  $label = match ($path) {
    '/about' => 'About Dr. Ritu Aurora',
    '/contact' => 'Contact',
    '/faq' => 'FAQs',
    '/patient-guides' => 'Patient Guides',
    '/privacy-policy' => 'Privacy Policy',
    '/medical-disclaimer' => 'Medical Disclaimer',
    default => ucwords(str_replace('-', ' ', basename($path))),
  };
  echo jsonld([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
      ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $siteOrigin . '/'],
      ['@type' => 'ListItem', 'position' => 2, 'name' => $label, 'item' => $canonical],
    ],
  ]);
}
?>
</head>
<body>
  <div class="topstrip">
  <div class="container">
    <div><strong><?= e($doc['full_name'] ?? 'Dr. Ritu Aurora') ?></strong> · Cataract &amp; Refractive Consultant · Vision Plus Eye Centre</div>
    <div class="ts-right">
      <?php if ($sitePhone): ?><span><a href="tel:<?= e($telPhone) ?>"><?= e($sitePhone) ?></a></span><?php endif; ?>
      <span>Sector 51 centre hours: <?= e($verifiedLocations[0]['hours_weekday'] ?? '') ?> · <?= e($verifiedLocations[0]['hours_sunday'] ?? '') ?></span>
    </div>
  </div>
</div>
<header class="site-header">
  <div class="header-inner">
    <a class="brand" href="<?= APP_URL ?>/" aria-label="Dr. Ritu Aurora at Vision Plus Eye Centre">
      <img class="brand-logo" src="<?= APP_URL ?>/assets/images/dr-ritu-aurora-logo.webp" alt="Dr. Ritu Aurora, Cataract and Refractive Ophthalmology, Vision Plus Eye Centre" width="900" height="900">
      <span class="brand-text">
        <strong><?= e($doc['full_name'] ?? 'Dr. Ritu Aurora') ?></strong>
      <span>Cataract &amp; Refractive Consultant · Vision Plus Eye Centre</span>
      </span>
    </a>
    <input type="checkbox" id="nav-check">
    <label class="nav-toggle" for="nav-check" aria-label="Toggle menu" aria-controls="site-navigation"><span></span><span></span><span></span></label>
    <nav class="main-nav" id="site-navigation" aria-label="Main navigation">
      <?php foreach ($primaryNavItems as $navItem): ?>
        <a class="nav-primary-link" href="<?= e(rtrim(APP_URL, '/') . $navItem['url']) ?>"><?= e($navItem['label']) ?></a>
      <?php endforeach; ?>
      <details class="nav-dropdown">
        <summary>More pages</summary>
        <div class="nav-pages-menu">
          <?php foreach ($headerPageGroups as $group): ?>
            <section class="nav-pages-group">
              <h2><?= e($group['title']) ?></h2>
              <div class="nav-pages-links">
                <?php foreach ($group['items'] as $pageLink): ?>
                  <a href="<?= e(rtrim(APP_URL, '/') . $pageLink['url']) ?>"><?= e($pageLink['label']) ?></a>
                <?php endforeach; ?>
              </div>
            </section>
          <?php endforeach; ?>
        </div>
      </details>
    </nav>
    <div class="nav-cta">
      <a class="btn btn-primary btn-sm" href="<?= e(visionplus_booking_url('header')) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="header">Book at Vision Plus</a>
    </div>
  </div>
</header>
