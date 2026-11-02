<?php
declare(strict_types=1);
// CLI only: php scripts/create-admin.php "Admin Name" admin@example.com
if (PHP_SAPI !== 'cli') { exit('This script can only be run from the command line.'); }
require __DIR__ . '/../app/config/config.php';
require __DIR__ . '/../app/config/db.php';

[, $name, $email, $pass] = array_pad($argv, 4, null);
if (!$name || strlen($name) > 100 || !$email || strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Usage: php scripts/create-admin.php \"Name\" email@example.com [password]\n");
}

if (!$pass) {
    $readHidden = static function (string $label): string {
        fwrite(STDERR, $label);
        $ttyMode = trim((string)shell_exec('stty -g 2>/dev/null'));
        if ($ttyMode !== '') { shell_exec('stty -echo'); }
        $value = fgets(STDIN);
        if ($ttyMode !== '') { shell_exec('stty ' . escapeshellarg($ttyMode)); }
        fwrite(STDERR, PHP_EOL);
        return rtrim((string)$value, "\r\n");
    };
    $pass = $readHidden('New password (12+ characters): ');
    $confirm = $readHidden('Confirm password: ');
    if (!hash_equals($pass, $confirm)) { exit("Passwords did not match.\n"); }
}
if (strlen($pass) < 12) {
    exit("Password must be at least 12 characters.\n");
}
$roleId = (int) db()->query("SELECT id FROM roles WHERE role_name='Super Admin' LIMIT 1")->fetchColumn();
if (!$roleId) { exit("Roles not found — import database/seed.sql first.\n"); }
db()->prepare('INSERT INTO admin_users (name,email,password_hash,role_id) VALUES (?,?,?,?)
    ON DUPLICATE KEY UPDATE name=VALUES(name), password_hash=VALUES(password_hash), role_id=VALUES(role_id), status="active"')
    ->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT), $roleId]);
echo "Administrator account is ready.\n";
