<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
require_once dirname(__DIR__) . '/app/core/auth.php';
send_security_headers();
require_login();
$u = admin_user();
$cur = basename($_SERVER['PHP_SELF']);
?><!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex,nofollow">
<title>Admin — Dr. Ritu Aurora Website</title>
<link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/admin.css">
</head><body>
<div class="admin-shell">
<aside class="sidebar">
  <div class="brand">
    <img class="admin-brand-logo" src="<?= APP_URL ?>/assets/images/dr-ritu-aurora-logo.webp" alt="Dr. Ritu Aurora, Vision Plus Eye Centre" width="900" height="900">
    <span><strong>Dr. Ritu Aurora</strong><span>Website Admin</span></span>
  </div>
  <nav>
    <a href="dashboard.php" class="<?= $cur==='dashboard.php'?'active':'' ?>">Dashboard</a>
    <a href="appointments.php" class="<?= $cur==='appointments.php'?'active':'' ?>">Appointments</a>
    <a href="treatments.php" class="<?= $cur==='treatments.php'?'active':'' ?>">Treatments</a>
    <a href="conditions.php" class="<?= $cur==='conditions.php'?'active':'' ?>">Eye Conditions</a>
    <a href="posts.php" class="<?= $cur==='posts.php'?'active':'' ?>">Blog / Articles</a>
    <a href="faqs.php" class="<?= $cur==='faqs.php'?'active':'' ?>">FAQs</a>
    <a href="testimonials.php" class="<?= $cur==='testimonials.php'?'active':'' ?>">Testimonials</a>
    <a href="videos.php" class="<?= $cur==='videos.php'?'active':'' ?>">Educational Videos</a>
    <a href="catalog.php?type=locations">Clinic Locations</a>
    <a href="catalog.php?type=diagnostics">Diagnostic Tests</a>
    <a href="catalog.php?type=gallery">Media Gallery</a>
    <a href="catalog.php?type=qualifications">Professional Records</a>
    <a href="catalog.php?type=navigation">Navigation &amp; Footer</a>
    <a href="catalog.php?type=homepage">Homepage Sections</a>
    <a href="doctor.php" class="<?= $cur==='doctor.php'?'active':'' ?>">Doctor Profile</a>
    <a href="verifications.php" class="<?= $cur==='verifications.php'?'active':'' ?>">Verification Records</a>
    <a href="enquiries.php" class="<?= $cur==='enquiries.php'?'active':'' ?>">Contact Enquiries</a>
    <a href="settings.php" class="<?= $cur==='settings.php'?'active':'' ?>">Settings &amp; SEO</a>
    <?php if ($u['role'] === 'Super Admin'): ?><a href="users.php" class="<?= $cur==='users.php'?'active':'' ?>">Users &amp; Roles</a><?php endif; ?>
    <a href="<?= APP_URL ?>/" target="_blank" rel="noopener">View Website</a>
     <form class="logout-form" action="logout.php" method="post">
       <?= csrf_field() ?>
       <button type="submit">Log out</button>
     </form>
  </nav>
</aside>
<main class="main">
<div class="topbar">
  <h1><?= e($pageHeading ?? 'Dashboard') ?></h1>
  <span class="who"><?= e($u['name']) ?> · <?= e($u['role']) ?></span>
</div>
<?php if ($m = flash('success')): ?><div class="alert success"><?= e($m) ?></div><?php endif; ?>
<?php if ($m = flash('error')): ?><div class="alert error"><?= e($m) ?></div><?php endif; ?>
