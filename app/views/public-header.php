<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/app/config/config.php';
require_once dirname(__DIR__, 2) . '/app/config/db.php';
require_once dirname(__DIR__, 2) . '/app/core/functions.php';
send_security_headers();

$doc = get_doctor();
$meta = page_meta(current_path());
$siteOrigin = site_origin();
$pageTitle = $meta['meta_title'] ?? ($seoTitle ?? ($doc['meta_title'] ?? 'Dr. Ritu Aurora | Cataract & Refractive Specialist in Noida'));
$pageDesc  = $meta['meta_description'] ?? ($seoDescription ?? 'Dr. Ritu Aurora — Medical Director and Cataract & Refractive Consultant at Vision Plus Eye Centre, Noida.');
$canonical = (isset($meta['canonical']) && $meta['canonical']) ? $meta['canonical'] : $siteOrigin . current_path();
$verifiedLocations = published('clinic_locations');
$sitePhone = (string)($verifiedLocations[0]['phone1'] ?? '');
$telPhone = preg_replace('/[^0-9+]/', '', $sitePhone);
$navItems = [];
try { $navItems = db()->query("SELECT * FROM navigation_items WHERE menu_area='header' AND status='published' ORDER BY sort_order")->fetchAll(); } catch (Throwable $e) {}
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
$profilePage = in_array(current_path(), ['/', '/about-dr-ritu-aurora', '/about-dr-ritu-aurora.php'], true);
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
      'url' => $siteOrigin,
      'image' => $siteOrigin . '/assets/images/portrait-of-a-south-asian-female-doctor-1793612074389.webp',
      'worksFor' => ['@type' => 'MedicalClinic', 'name' => 'Vision Plus Eye Centre'],
    ],
    [
      '@type' => $profilePage ? 'ProfilePage' : 'WebPage',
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
?>
</head>
<body>
  <div class="topstrip">
  <div class="container">
    <div><strong><?= e($doc['full_name'] ?? 'Dr. Ritu Aurora') ?></strong> · Cataract &amp; Refractive Consultant · Noida</div>
    <div class="ts-right">
      <?php if ($sitePhone): ?><span><a href="tel:<?= e($telPhone) ?>"><?= e($sitePhone) ?></a></span><?php endif; ?>
      <?php if (!empty($verifiedLocations[0]['hours_weekday'])): ?><span><?= e($verifiedLocations[0]['hours_weekday']) ?></span><?php else: ?><span>Clinic contact and hours are being confirmed</span><?php endif; ?>
    </div>
  </div>
</div>
<header class="site-header">
  <div class="header-inner">
    <a class="brand" href="<?= APP_URL ?>/" aria-label="Dr. Ritu Aurora at Vision Plus Eye Centre">
      <img class="brand-logo" src="<?= APP_URL ?>/assets/images/dr-ritu-aurora-logo.webp" alt="Dr. Ritu Aurora, Cataract and Refractive Ophthalmology, Vision Plus Eye Centre" width="900" height="900">
      <span class="brand-text">
        <strong><?= e($doc['full_name'] ?? 'Dr. Ritu Aurora') ?></strong>
        <span>Ophthalmologist &amp; Eye Surgeon · Noida</span>
      </span>
    </a>
    <input type="checkbox" id="nav-check">
    <label class="nav-toggle" for="nav-check" aria-label="Menu"><span></span><span></span><span></span></label>
    <nav class="main-nav">
      <?php foreach ($navItems as $n): ?>
        <?php $navExternal = str_starts_with((string)$n['url'], 'https://'); $navHref = $navExternal ? (string)$n['url'] : APP_URL . (string)$n['url']; ?>
        <a href="<?= e($navHref) ?>"<?= $navExternal ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= e($n['label']) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="nav-cta">
      <a class="btn btn-primary btn-sm" href="<?= APP_URL ?>/book-appointment">Book Appointment</a>
    </div>
  </div>
</header>
