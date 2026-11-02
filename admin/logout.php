<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
require_once dirname(__DIR__) . '/app/core/auth.php';
audit_log('logout', 'admin_users', admin_user()['id'] ?? 0);
$_SESSION = [];
session_destroy();
redirect(APP_URL . '/admin/login.php');
