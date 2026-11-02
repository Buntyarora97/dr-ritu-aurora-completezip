<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/app/config/config.php';
require_once dirname(__DIR__, 2) . '/app/config/db.php';
require_once dirname(__DIR__, 2) . '/app/core/functions.php';

$doc = get_doctor();
$meta = page_meta(current_path());
$pageTitle = $meta['meta_title'] ?? ($doc['meta_title'] ?? 'Dr. Ritu Aurora | Cataract & Refractive Specialist in Noida');
$pageDesc  = $meta['meta_description'] ?? ($doc['meta_description'] ?? 'Dr. Ritu Aurora — Cataract & Refractive Consultant, Vision Plus Eye Centre, Noida.');
$canonical = (isset($meta['canonical']) && $meta['canonical']) ? $meta['canonical'] : APP_URL . current_path();
$navItems = [];
try { $navItems = db()->query("SELECT * FROM navigation_items WHERE menu_area='header' AND status='published' ORDER BY sort_order")->fetchAll(); } catch (Throwable $e) {}
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:type" content="website">
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%230d7d84'/><text x='50' y='66' font-size='48' text-anchor='middle' fill='white' font-family='Arial' font-weight='bold'>RA</text></svg>">
<?= jsonld([
  '@context' => 'https://schema.org',
  '@type' => 'Physician',
  'name' => 'Dr. Ritu Aurora',
  'medicalSpecialty' => 'Ophthalmology',
  'url' => APP_URL,
  'worksFor' => ['@type' => 'MedicalClinic', 'name' => 'Vision Plus Eye Centre', 'address' => 'Sector 51, Noida, Uttar Pradesh 201301'],
]) ?>
</head>
<body>
<div class="topstrip">
  <div class="container">
    <div>👁 <strong><?= e($doc['full_name'] ?? 'Dr. Ritu Aurora') ?></strong> · Cataract & Refractive Consultant · Noida</div>
    <div class="ts-right">
      <span>📞 <a href="tel:+918800313134">+91 8800313134</a></span>
      <span>🕒 Mon–Sat 9:30 AM – 7:30 PM</span>
    </div>
  </div>
</div>
<header class="site-header">
  <div class="header-inner">
    <a class="brand" href="<?= APP_URL ?>/">
      <span class="brand-mark">RA</span>
      <span class="brand-text">
        <strong><?= e($doc['full_name'] ?? 'Dr. Ritu Aurora') ?></strong>
        <span><?= e($doc['designation'] ?? 'Medical Director | Cataract & Refractive Consultant') ?></span>
      </span>
    </a>
    <input type="checkbox" id="nav-check">
    <label class="nav-toggle" for="nav-check" aria-label="Menu"><span></span><span></span><span></span></label>
    <nav class="main-nav">
      <?php foreach ($navItems as $n): ?>
        <a href="<?= APP_URL . e($n['url']) ?>"><?= e($n['label']) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="nav-cta">
      <a class="btn btn-primary btn-sm" href="<?= APP_URL ?>/appointment.php">Book Appointment</a>
    </div>
  </div>
</header>
