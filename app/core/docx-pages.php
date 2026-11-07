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
    $crumbs[] = ['label' => $h1];
    return $crumbs;
}

function docx_page_hero_image(array $page): array
{
    $imageRoot = dirname(__DIR__, 2) . '/public/assets/images/';
    $specs = is_array($page['images'] ?? null) ? $page['images'] : [];
    foreach ($specs as $spec) {
        $file = basename((string)($spec['file'] ?? ''));
        if ($file !== '' && is_file($imageRoot . $file)) {
            return [
                'src' => '/assets/images/' . $file,
                'alt' => trim((string)($spec['alt'] ?? 'Dr. Ritu Aurora at Vision Plus Eye Centre, Noida')),
            ];
        }
    }

    $route = (string)($page['route'] ?? '');
    $h1 = (string)($page['h1'] ?? '');
    if (preg_match('/child|paediatric|pediatric|school|myopia/i', $route . ' ' . $h1) === 1) {
        $file = 'paediatric-eye-examination-with-slit-lamp-1793612074388.webp';
        $alt = 'Paediatric eye examination at Vision Plus Eye Centre, Noida';
    } elseif (preg_match('/cataract|phaco|glaucoma|squint|pterygium|lasik|icl|refractive|dry-eye|eye-checkup/i', $route) === 1) {
        $file = 'ophthalmologist-at-the-slit-lamp-workstation-1793612074387.webp';
        $alt = 'Ophthalmologist examining a patient at a slit lamp in an eye clinic';
    } elseif (preg_match('/contact|sector-51|gaur-city|greater-noida|second-opinion/i', $route) === 1) {
        $file = 'eye-clinic-consultation-with-document-1793612074385.webp';
        $alt = 'Eye doctor discussing a consultation with a patient at Vision Plus Eye Centre';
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
