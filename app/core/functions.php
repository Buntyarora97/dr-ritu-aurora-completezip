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

function published(string $table): array {
    $allowed = ['treatments', 'eye_conditions', 'blog_posts', 'faqs', 'testimonials', 'clinic_locations', 'videos', 'galleries'];
    if (!in_array($table, $allowed, true)) { return []; }
    try {
        return db()->query("SELECT * FROM {$table} WHERE status = 'published' ORDER BY sort_order, id")->fetchAll();
    } catch (Throwable $e) { return []; }
}

function faqs_for(string $type, int $refId = 0): array {
    try {
        if ($refId > 0) {
            $st = db()->prepare("SELECT * FROM faqs WHERE status = 'published' AND page_type = ? AND ref_id = ? ORDER BY sort_order, id");
            $st->execute([$type, $refId]);
        } else {
            $st = db()->prepare("SELECT * FROM faqs WHERE status = 'published' AND page_type = ? AND ref_id = 0 ORDER BY sort_order, id");
            $st->execute([$type]);
        }
        return $st->fetchAll();
    } catch (Throwable $e) { return []; }
}

function jsonld(array $data): string {
    return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_SLASHES) . '</script>';
}

function current_path(): string {
    $p = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    return rtrim($p, '/') ?: '/';
}
