<?php
declare(strict_types=1);

function docx_site_pages(): array
{
    static $pages = null;
    if (is_array($pages)) {
        return $pages;
    }

    $file = dirname(__DIR__, 2) . '/app/data/docx-site-content.json';
    $raw = is_file($file) ? file_get_contents($file) : false;
    $decoded = is_string($raw) ? json_decode($raw, true) : null;
    $pages = is_array($decoded) && isset($decoded['pages']) && is_array($decoded['pages'])
        ? $decoded['pages']
        : [];
    return $pages;
}

function docx_page_for_route(string $route): ?array
{
    foreach (docx_site_pages() as $page) {
        if (is_array($page) && ($page['route'] ?? null) === $route) {
            return $page;
        }
    }
    return null;
}

function docx_page_faqs(array $nodes): array
{
    $faqStart = null;
    foreach ($nodes as $index => $node) {
        if (($node['type'] ?? '') === 'heading'
            && (int)($node['level'] ?? 0) === 2
            && preg_match('/faq|frequently asked questions/i', (string)($node['text'] ?? '')) === 1) {
            $faqStart = $index;
            break;
        }
    }
    if ($faqStart === null) {
        return [];
    }

    $faqs = [];
    $question = '';
    $answerParts = [];
    $flush = static function () use (&$faqs, &$question, &$answerParts): void {
        $answer = trim(implode(' ', array_filter($answerParts, static fn(string $part): bool => trim($part) !== '')));
        if ($question !== '' && $answer !== '') {
            $faqs[] = ['question' => $question, 'answer' => $answer];
        }
        $question = '';
        $answerParts = [];
    };

    for ($i = $faqStart + 1, $count = count($nodes); $i < $count; $i++) {
        $node = $nodes[$i];
        $type = (string)($node['type'] ?? '');
        $level = (int)($node['level'] ?? 0);
        if ($type === 'heading' && $level <= 2) {
            $flush();
            break;
        }
        if ($type === 'heading' && $level === 3) {
            $flush();
            $question = trim((string)($node['text'] ?? ''));
            continue;
        }
        if ($type === 'paragraph') {
            $answerParts[] = trim((string)($node['text'] ?? ''));
        } elseif ($type === 'list') {
            foreach (($node['items'] ?? []) as $item) {
                $answerParts[] = trim((string)$item);
            }
        } elseif ($type === 'table') {
            foreach (($node['rows'] ?? []) as $row) {
                if (is_array($row)) {
                    $answerParts[] = implode(': ', array_map('trim', array_map('strval', $row)));
                }
            }
        }
    }
    if ($question !== '') {
        $flush();
    }
    return $faqs;
}

function docx_schema_plain_text(string $text): string
{
    $text = str_replace(['—', '–'], '-', $text);
    $text = preg_replace('~\s*\((?:/[a-z0-9-]+(?:/[a-z0-9-]+)*/|https?://[^()\s]+)\)~iu', '', $text) ?? $text;
    $text = preg_replace_callback('~https?://[^\s<>()]+~iu', static function (array $match): string {
        $url = rtrim($match[0], '.,;:!?');
        $suffix = substr($match[0], strlen($url));
        $host = strtolower((string)(parse_url($url, PHP_URL_HOST) ?? ''));
        if (str_contains($host, 'visionplus.net.in')) {
            return 'Vision Plus Eye Centre' . $suffix;
        }
        if (str_contains($host, 'drajayaurora.com')) {
            return 'Dr. Ajay Aurora' . $suffix;
        }
        if (in_array($host, ['drrituaurora.com', 'www.drrituaurora.com'], true)) {
            return 'related page' . $suffix;
        }
        return $match[0];
    }, $text) ?? $text;
    $text = preg_replace('~\s*\(mailto:[^\s<>()]+\)~iu', '', $text) ?? $text;
    $text = preg_replace('~\s*\(tel:\+?[0-9() -]+\)~iu', '', $text) ?? $text;
    $text = preg_replace('~mailto:[^\s<>()]+|tel:\+?[0-9() -]+~iu', '', $text) ?? $text;
    return trim($text);
}

function docx_page_breadcrumbs(array $page): array
{
    $route = (string)($page['route'] ?? '/');
    $h1 = (string)($page['h1'] ?? 'Page');
    if ($route === '/') {
        return [];
    }
    $crumbs = [['label' => 'Home', 'url' => '/']];
    if (str_starts_with($route, '/patient-guides/')) {
        $crumbs[] = ['label' => 'Patient guides', 'url' => '/patient-guides/'];
    } elseif (str_starts_with($route, '/eye-surgeon-')) {
        $crumbs[] = ['label' => 'Clinic locations', 'url' => '/contact-dr-ritu-aurora-noida/'];
    } elseif (str_contains($route, 'cataract') || str_contains($route, 'lasik') || str_contains($route, 'surgery')
        || str_contains($route, 'ophthalmologist') || str_contains($route, 'treatment') || str_contains($route, 'myopia')) {
        $crumbs[] = ['label' => 'Specialist eye care', 'url' => '/treatments/'];
    }
    $crumbs[] = ['label' => str_replace(['—', '–'], '-', $h1)];
    return $crumbs;
}

function docx_page_eyebrow(array $page): string
{
    $route = (string)($page['route'] ?? '');
    if ($route === '/') {
        return 'Cataract and refractive eye care in Noida';
    }
    if ($route === '/about-dr-ritu-aurora/') {
        return 'Professional profile';
    }
    if ($route === '/contact-dr-ritu-aurora-noida/') {
        return 'Contact and appointments';
    }
    if ($route === '/second-opinion-eye-surgery-noida/') {
        return 'Second opinion';
    }
    if ($route === '/patient-guides/') {
        return 'Patient guides and resources';
    }
    if (str_starts_with($route, '/patient-guides/')) {
        return 'Patient guide';
    }
    if (in_array($route, ['/privacy/', '/disclaimer/'], true)) {
        return $route === '/privacy/' ? 'Privacy information' : 'Medical information';
    }
    if (str_starts_with($route, '/eye-surgeon-')) {
        return 'Clinic locations';
    }
    if (preg_match('/child|paediatric|pediatric|squint|lazy-eye|myopia/i', $route) === 1) {
        return "Children's eye care";
    }
    if (str_contains($route, 'glaucoma')) {
        return 'Glaucoma care';
    }
    if (str_contains($route, 'dry-eye')) {
        return 'Dry eye care';
    }
    if (preg_match('/lasik|icl|refractive|chashma/i', $route) === 1) {
        return 'Refractive eye care';
    }
    if (preg_match('/cataract|phaco|motiyabind|pco/i', $route) === 1) {
        return 'Cataract care';
    }
    return 'Specialist eye care';
}

function docx_page_hero_image(array $page): array
{
    $imageRoot = dirname(__DIR__, 2) . '/public/assets/images/';
    $route = (string)($page['route'] ?? '');
    $h1 = (string)($page['h1'] ?? '');
    if (preg_match('/sector-51|gaur-city|greater-noida|contact/i', $route) === 1) {
        $file = 'professional-eye-clinic-examination-room-1793612074389.webp';
        $alt = 'Eye examination room at Vision Plus Eye Centre, Noida';
    } elseif (preg_match('/cataract|phaco|glaucoma|squint|pterygium|lasik|icl|refractive|dry-eye|eye-checkup/i', $route) === 1) {
        $file = 'ophthalmologist-at-the-slit-lamp-workstation-1793612074387.webp';
        $alt = 'Dr. Ritu Aurora at a slit-lamp examination workstation';
    } else {
        $file = 'friendly-eye-doctor-in-modern-clinic-1793612074386.webp';
        $alt = 'Dr. Ritu Aurora at Vision Plus Eye Centre, Noida';
    }

    if (!is_file($imageRoot . $file)) {
        $file = 'portrait-of-a-south-asian-female-doctor-1793612074389.webp';
        $alt = 'Dr. Ritu Aurora, ophthalmologist at Vision Plus Eye Centre, Noida';
    }
    return ['src' => '/assets/images/' . $file, 'alt' => $alt];
}

function docx_heading_id(string $heading, int $index = 0): string
{
    $slug = strtolower(trim($heading));
    $slug = preg_replace('/[^\p{L}\p{N}]+/u', '-', $slug) ?? '';
    $slug = trim($slug, '-');
    return 'section-' . ($slug !== '' ? $slug : 'content') . ($index > 0 ? '-' . $index : '');
}
