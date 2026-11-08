<?php
declare(strict_types=1);

function e(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

function slugify(string $s): string {
    $s = strtolower(trim($s));
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim($s, '-') ?: 'page';
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void {
    $t = $_POST['csrf'] ?? '';
    if (!is_string($t) || !hash_equals($_SESSION['csrf'] ?? '', $t)) {
        http_response_code(419);
        exit('Security token mismatch. Please go back and try again.');
    }
}

function flash(string $key, ?string $msg = null): ?string {
    if ($msg !== null) { $_SESSION['flash'][$key] = $msg; return null; }
    $m = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $m;
}

function setting(string $key, string $default = ''): string {
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            foreach (db()->query('SELECT setting_key, setting_value FROM website_settings') as $r) {
                $cache[$r['setting_key']] = $r['setting_value'];
            }
        } catch (Throwable $e) { $cache = []; }
    }
    return $cache[$key] ?? $default;
}

function get_doctor(): array {
    static $doc = null;
    if ($doc === null) {
        try {
            $doc = db()->query('SELECT * FROM doctor_profiles WHERE id = 1')->fetch() ?: [];
        } catch (Throwable $e) { $doc = []; }
    }
    return $doc;
}

function page_meta(string $path): array {
    try {
        $st = db()->prepare('SELECT meta_title, meta_description, canonical, og_image FROM seo_metadata WHERE page_path = ?');
        $st->execute([$path]);
        return $st->fetch() ?: [];
    } catch (Throwable $e) { return []; }
}

function seo_blueprint(): array {
    static $blueprint = null;
    if ($blueprint === null) {
        $blueprint = require dirname(__DIR__) . '/data/seo-blueprint.php';
    }
    return $blueprint;
}

function official_clinic_locations(): array {
    static $locations = null;
    if ($locations === null) {
        $locations = require dirname(__DIR__) . '/data/clinic-directory.php';
    }
    return $locations;
}

function visionplus_tracking_url(string $url, string $campaign = 'doctor-site'): string {
    $campaign = preg_replace('/[^a-z0-9_-]/i', '-', trim($campaign)) ?: 'doctor-site';
    $parts = parse_url($url);
    $host = strtolower((string)($parts['host'] ?? ''));
    if (!in_array($host, ['visionplus.net.in', 'www.visionplus.net.in'], true)) {
        return $url;
    }
    $query = [];
    if (!empty($parts['query'])) {
        parse_str((string)$parts['query'], $query);
    }
    $query['utm_source'] = 'drrituaurora';
    $query['utm_medium'] = 'doctor-site';
    $query['utm_campaign'] = $campaign;
    $scheme = (string)($parts['scheme'] ?? 'https');
    $path = (string)($parts['path'] ?? '/');
    $fragment = isset($parts['fragment']) ? '#' . $parts['fragment'] : '';
    return $scheme . '://' . $host . $path . '?' . http_build_query($query) . $fragment;
}

function visionplus_booking_url(string $campaign = 'doctor-site'): string {
    return visionplus_tracking_url(
        'https://visionplus.net.in/appointment.php?' . http_build_query(['doctor' => 'Dr. Ritu Aurora']),
        $campaign
    );
}

function blueprint_page_for_path(string $path): ?array {
    $slug = trim($path, '/');
    $page = seo_blueprint()['pages'][$slug] ?? null;
    return is_array($page) ? $page : null;
}

function page_section(string $pageSlug, string $key, string $default = ''): string {
    try {
        $statement = db()->prepare('SELECT content FROM page_sections WHERE page_slug=? AND section_key=? AND visible=1 LIMIT 1');
        $statement->execute([$pageSlug, $key]);
        $value = $statement->fetchColumn();
        return is_string($value) && trim($value) !== '' ? $value : $default;
    } catch (Throwable $e) { return $default; }
}

function site_origin(): string {
    if (APP_URL !== '') { return APP_URL; }
    $host = (string)($_SERVER['HTTP_X_FORWARDED_HOST'] ?? $_SERVER['HTTP_HOST'] ?? '');
    $host = trim(explode(',', $host)[0]);
    if (!preg_match('/^[a-zA-Z0-9.-]+(?::[0-9]{1,5})?$/', $host)) { return ''; }
    $forwarded = strtolower(trim(explode(',', (string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''))[0]));
    $https = $forwarded === 'https' || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    return ($https ? 'https://' : 'http://') . $host;
}

function published(string $table): array {
    $allowed = ['treatments', 'eye_conditions', 'blog_posts', 'faqs', 'testimonials', 'clinic_locations', 'videos', 'galleries', 'diagnostic_tests'];
    if (!in_array($table, $allowed, true)) { return []; }
    try {
        $condition = match ($table) {
            'testimonials' => "status = 'published' AND consent_verified = 1",
            'galleries' => "status = 'published' AND consent_verified = 1",
            'clinic_locations' => "status = 'published' AND verification_status = 'verified'",
            'treatments', 'eye_conditions', 'blog_posts' => "status = 'published' AND medical_reviewer IS NOT NULL AND medical_reviewer <> '' AND medical_reviewed_at IS NOT NULL AND source_references IS NOT NULL AND source_references <> ''",
            'faqs', 'videos' => "status = 'published' AND medical_reviewer IS NOT NULL AND medical_reviewer <> '' AND medical_reviewed_at IS NOT NULL AND source_references IS NOT NULL AND source_references <> ''",
            'diagnostic_tests' => "status = 'published' AND verification_status = 'verified' AND medical_reviewer IS NOT NULL AND medical_reviewed_at IS NOT NULL AND source_references IS NOT NULL AND source_references <> ''",
            default => "status = 'published'",
        };
        $order = in_array($table, ['videos', 'testimonials'], true) ? 'id DESC' : 'sort_order, id';
        return db()->query("SELECT * FROM {$table} WHERE {$condition} ORDER BY {$order}")->fetchAll();
    } catch (Throwable $e) { return []; }
}

function faqs_for(string $type, int $refId = 0): array {
    try {
        if ($refId > 0) {
            $st = db()->prepare("SELECT * FROM faqs WHERE status = 'published' AND medical_reviewer IS NOT NULL AND medical_reviewer <> '' AND medical_reviewed_at IS NOT NULL AND source_references IS NOT NULL AND source_references <> '' AND page_type = ? AND ref_id = ? ORDER BY sort_order, id");
            $st->execute([$type, $refId]);
        } else {
            $st = db()->prepare("SELECT * FROM faqs WHERE status = 'published' AND medical_reviewer IS NOT NULL AND medical_reviewer <> '' AND medical_reviewed_at IS NOT NULL AND source_references IS NOT NULL AND source_references <> '' AND page_type = ? AND COALESCE(ref_id,0) = 0 ORDER BY sort_order, id");
            $st->execute([$type]);
        }
        return $st->fetchAll();
    } catch (Throwable $e) { return []; }
}

function all_approved_faqs(): array {
    try {
        return db()->query("SELECT * FROM faqs WHERE status = 'published' AND medical_reviewer IS NOT NULL AND medical_reviewer <> '' AND medical_reviewed_at IS NOT NULL AND source_references IS NOT NULL AND source_references <> '' ORDER BY page_type, sort_order, id")->fetchAll();
    } catch (Throwable $e) { return []; }
}

function jsonld(array $data): string {
    return '<script type="application/ld+json">' . json_encode(
        $data,
        JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    ) . '</script>';
}

function media_url(?string $path): string {
    $path = trim((string)$path);
    if ($path === '') { return ''; }
    if (filter_var($path, FILTER_VALIDATE_URL)) {
        return parse_url($path, PHP_URL_SCHEME) === 'https' ? $path : '';
    }
    if (str_contains($path, '..') || str_contains($path, "\0")) { return ''; }
    $prefix = 'storage/uploads/';
    if (!str_starts_with($path, $prefix)) { return APP_URL . '/' . ltrim($path, '/'); }
    return APP_URL . '/media.php?f=' . rawurlencode(substr($path, strlen($prefix)));
}

function form_rate_limit(string $key, int $limit = 3, int $windowSeconds = 900): bool {
    $now = time();
    $events = $_SESSION['form_rate_limits'][$key] ?? [];
    $events = array_values(array_filter($events, static fn($timestamp) => is_int($timestamp) && $timestamp > $now - $windowSeconds));
    if (count($events) >= $limit) {
        $_SESSION['form_rate_limits'][$key] = $events;
        return false;
    }
    $events[] = $now;
    $_SESSION['form_rate_limits'][$key] = $events;
    return true;
}

function send_security_headers(): void {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    if ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

function current_path(): string {
    $p = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    return rtrim($p, '/') ?: '/';
}
