<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
header('Content-Type: text/plain; charset=utf-8');
$host = strtolower(preg_replace('/:\d+$/', '', (string)($_SERVER['HTTP_HOST'] ?? '')));
if (!in_array($host, ['drrituaurora.com', 'www.drrituaurora.com'], true)) {
    echo "User-agent: *\nDisallow: /\n";
    exit;
}
echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /admin/\n";
echo "Sitemap: https://drrituaurora.com/sitemap.xml\n";
