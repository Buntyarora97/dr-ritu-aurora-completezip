<?php
declare(strict_types=1);

function loadEnv(string $path): void {
    if (!is_file($path)) { return; }
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) { continue; }
        [$k, $v] = explode('=', $line, 2);
        $key = trim($k);
        if (getenv($key) !== false) { continue; }
        putenv($key . '=' . trim($v));
        $_ENV[$key] = trim($v);
    }
}
loadEnv(dirname(__DIR__, 2) . '/.env');

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'dr_ritu_aurora');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', getenv('DB_CHARSET') ?: 'utf8mb4');
define('APP_URL', rtrim(getenv('APP_URL') ?: '', '/'));
define('APP_ENV', getenv('APP_ENV') ?: 'production');
define('UPLOAD_DIR', dirname(__DIR__, 2) . '/storage/uploads');

date_default_timezone_set('Asia/Kolkata');

if (APP_ENV === 'production' && (
    !getenv('DB_HOST') || !getenv('DB_NAME') || !getenv('DB_USER') || !getenv('DB_PASS')
    || !APP_URL || filter_var(APP_URL, FILTER_VALIDATE_URL) === false
    || parse_url(APP_URL, PHP_URL_SCHEME) !== 'https'
)) {
    throw new RuntimeException('Production configuration is incomplete. Set database credentials and a valid HTTPS APP_URL.');
}

if (APP_ENV === 'production') {
    ini_set('display_errors', '0');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '1');
}
