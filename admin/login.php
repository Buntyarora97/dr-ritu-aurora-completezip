<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
require_once dirname(__DIR__) . '/app/core/auth.php';
send_security_headers();

if (admin_user()) { redirect(APP_URL . '/admin/dashboard.php'); }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim((string)($_POST['email'] ?? ''));
    $pass  = (string)($_POST['password'] ?? '');
    if (attempt_login($email, $pass)) {
        db()->prepare('UPDATE admin_users SET last_login = NOW() WHERE email = ?')->execute([$email]);
        redirect(APP_URL . '/admin/dashboard.php');
    }
    $error = ($_SESSION['login_attempts'] ?? 0) >= 5
        ? 'Too many failed attempts. Please wait 15 minutes and try again.'
        : 'Invalid email or password.';
}
?><!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><meta name="robots" content="noindex,nofollow"><title>Admin Login — Dr. Ritu Aurora</title><link rel="icon" type="image/svg+xml" href="<?= APP_URL ?>/assets/favicon.svg"><link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/admin.css"></head>
<body class="login-wrap">
  <form class="login-card" method="post">
    <img class="admin-login-logo" src="<?= APP_URL ?>/assets/images/vision-plus-logo.webp" alt="Vision Plus Eye Centre — See Better, Feel Better" width="250" height="67">
    <h1>Website Administration</h1>
    <p>Dr. Ritu Aurora · Vision Plus Eye Centre, Noida</p>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <div class="field"><label>Email</label><input type="email" name="email" autocomplete="username" required autofocus></div>
    <div class="field"><label>Password</label><input type="password" name="password" autocomplete="current-password" required></div>
    <?= csrf_field() ?>
    <button class="btn btn-primary" style="width:100%;justify-content:center;padding:12px">Sign In</button>
    <p style="font-size:.78rem;color:var(--muted);margin-top:16px;text-align:center">Run <code>php scripts/create-admin.php</code> to create the first administrator.</p>
  </form>
</body></html>
