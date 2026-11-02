<?php
declare(strict_types=1);
// CLI only:  php scripts/create-admin.php "Admin Name" admin@example.com StrongPass123
if (PHP_SAPI !== 'cli') { exit('This script can only be run from the command line.'); }
require __DIR__ . '/../app/config/config.php';
require __DIR__ . '/../app/config/db.php';

[, $name, $email, $pass] = array_pad($argv, 4, null);
if (!$name || !$email || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$pass || strlen($pass) < 8) {
    exit("Usage: php scripts/create-admin.php \"Name\" email@example.com Password8chars+\n");
}
$roleId = (int) db()->query("SELECT id FROM roles WHERE role_name='Super Admin' LIMIT 1")->fetchColumn();
if (!$roleId) { exit("Roles not found — import database/seed.sql first.\n"); }
db()->prepare('INSERT INTO admin_users (name,email,password_hash,role_id) VALUES (?,?,?,?)
    ON DUPLICATE KEY UPDATE name=VALUES(name), password_hash=VALUES(password_hash), role_id=VALUES(role_id), status="active"')
    ->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT), $roleId]);
echo "Admin user ready: {$email}\n";
