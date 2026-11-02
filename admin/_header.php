<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
require_once dirname(__DIR__) . '/app/core/auth.php';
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
  <div class="brand"><span class="brand-mark">RA</span><span><strong>Dr. Ritu Aurora</strong><span>Website Admin</span></span></div>
  <nav>
    <a href="dashboard.php" class="<?= $cur==='dashboard.php'?'active':'' ?>">📊 Dashboard</a>
    <a href="appointments.php" class="<?= $cur==='appointments.php'?'active':'' ?>">📅 Appointments</a>
    <a href="treatments.php" class="<?= $cur==='treatments.php'?'active':'' ?>">💠 Treatments</a>
    <a href="conditions.php" class="<?= $cur==='conditions.php'?'active':'' ?>">🔍 Eye Conditions</a>
    <a href="posts.php" class="<?= $cur==='posts.php'?'active':'' ?>">📝 Blog / Articles</a>
    <a href="faqs.php" class="<?= $cur==='faqs.php'?'active':'' ?>">❓ FAQs</a>
    <a href="testimonials.php" class="<?= $cur==='testimonials.php'?'active':'' ?>">💬 Testimonials</a>
    <a href="doctor.php" class="<?= $cur==='doctor.php'?'active':'' ?>">👩‍⚕️ Doctor Profile</a>
    <a href="enquiries.php" class="<?= $cur==='enquiries.php'?'active':'' ?>">✉️ Contact Enquiries</a>
    <a href="settings.php" class="<?= $cur==='settings.php'?'active':'' ?>">⚙️ Settings &amp; SEO</a>
    <?php if ($u['role'] === 'Super Admin'): ?><a href="users.php" class="<?= $cur==='users.php'?'active':'' ?>">👤 Users &amp; Roles</a><?php endif; ?>
    <a href="<?= APP_URL ?>/" target="_blank">🌐 View Website</a>
    <a href="logout.php">🚪 Logout</a>
  </nav>
</aside>
<main class="main">
<div class="topbar">
  <h1><?= e($pageHeading ?? 'Dashboard') ?></h1>
  <span class="who"><?= e($u['name']) ?> · <?= e($u['role']) ?></span>
</div>
<?php if ($m = flash('success')): ?><div class="alert success"><?= e($m) ?></div><?php endif; ?>
<?php if ($m = flash('error')): ?><div class="alert error"><?= e($m) ?></div><?php endif; ?>
