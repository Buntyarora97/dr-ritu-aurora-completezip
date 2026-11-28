<?php
$docxRoute = (string)($docxPage['route'] ?? '/');
$docxH1 = str_replace(['—', '–'], '-', (string)($docxPage['h1'] ?? $seoTitle));
$docxIntro = str_replace(['—', '–'], '-', (string)($docxPage['intro'] ?? ''));
$docxLastUpdated = trim((string)($docxPage['lastUpdated'] ?? ''));
$docxBaseUrl = rtrim(APP_URL, '/');
$docxNodes = is_array($docxPage['nodes'] ?? null) ? $docxPage['nodes'] : [];
$docxHeadings = [];
$docxHeadingIds = [];
$docxHeadingIndex = 0;
foreach ($docxNodes as $node) {
    if (($node['type'] ?? '') === 'heading' && (int)($node['level'] ?? 0) === 2) {
        $docxHeadingIndex++;
        $title = str_replace(['—', '–'], '-', (string)($node['text'] ?? ''));
        $id = docx_heading_id($title, $docxHeadingIndex);
        $docxHeadingIds[] = $id;
        $docxHeadings[] = ['id' => $id, 'title' => $title];
    } else {
        $docxHeadingIds[] = '';
    }
}
$docxHasToc = $docxRoute !== '/' && $docxRoute !== '/patient-guides/' && count($docxHeadings) >= 4;
$docxSourceLinks = is_array($docxPage['internalLinksOut'] ?? null) ? $docxPage['internalLinksOut'] : [];
$docxLinkLabels = [];
foreach ($docxSourceLinks as $sourceLink) {
    if (!isset($sourceLink['label'], $sourceLink['url'])) {
        continue;
    }
    $sourceUrl = trim((string)$sourceLink['url']);
    $sourceLabel = trim((string)$sourceLink['label']);
    if ($sourceUrl !== '' && $sourceLabel !== '') {
        $docxLinkLabels[rtrim($sourceUrl, '.,;:!?')] = $sourceLabel;
    }
}
$docxRelated = $docxSourceLinks;
$docxRelated = array_values(array_filter($docxRelated, static function (array $link): bool {
    return isset($link['label'], $link['url'])
        && str_starts_with((string)$link['url'], '/')
        && !str_contains((string)$link['url'], '..');
}));
$docxRelated = array_slice($docxRelated, 0, 8);

$docxVisionLinks = 0;
$docxRetinaLinks = 0;
$docxRenderText = static function (string $value) use ($docxBaseUrl, $docxLinkLabels, $docxRoute, &$docxVisionLinks, &$docxRetinaLinks): string {
    $value = str_replace(['—', '–'], '-', $value);
    $linkTokens = [];
    $makeToken = static function (string $html) use (&$linkTokens): string {
        $token = '__DOCX_LINK_' . count($linkTokens) . '__';
        $linkTokens[$token] = $html;
        return $token;
    };
    $value = preg_replace_callback(
        '~(\+?\d[\d ()-]{6,})\s+\(tel:(\+?[0-9() -]+)\)~iu',
        static function (array $match) use ($makeToken): string {
            $display = trim($match[1]);
            $phone = preg_replace('/[^0-9+]/', '', $match[2]) ?? '';
            return $makeToken('<a href="tel:' . e($phone) . '">' . e($display) . '</a>');
        },
        $value
    ) ?? $value;
    $value = preg_replace_callback(
        '~\b(Email)\s*\(mailto:([^\s()]+)\)~iu',
        static function (array $match) use ($makeToken): string {
            return $makeToken('<a href="mailto:' . e($match[2]) . '">' . e($match[1]) . '</a>');
        },
        $value
    ) ?? $value;
    $pattern = '~(\(/[a-z0-9-]+(?:/[a-z0-9-]+)*/\)|\((?:https?://[^\s<>()]+)\)|https?://[^\s<>()]+|mailto:[^\s<>()]+|tel:\+?[0-9() -]+|[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,})~iu';
    $parts = preg_split($pattern, $value, -1, PREG_SPLIT_DELIM_CAPTURE);
    if (!is_array($parts)) {
        return e($value);
    }
    $linkText = static function (
        string $prefix,
        string $suffix,
        string $sourceKey,
        string $href,
        string $fallbackLabel,
        bool $stripParens = false,
        bool $external = false
    ) use ($docxLinkLabels): string {
        if ($stripParens) {
            $prefix = preg_replace('/\s*\($/u', '', $prefix) ?? $prefix;
            $suffix = preg_replace('/^\)/u', '', $suffix) ?? $suffix;
        }
        if (preg_match('/\[([^\[\]]+)\]\s*$/u', $prefix, $bracketMatch, PREG_OFFSET_CAPTURE) === 1) {
            $label = (string)$bracketMatch[1][0];
            $labelOffset = (int)$bracketMatch[1][1];
            $before = substr($prefix, 0, max(0, $labelOffset - 1));
            $after = substr($prefix, $labelOffset + strlen($label) + 1);
            $link = '<a href="' . e($href) . '"' . ($external ? ' target="_blank" rel="noopener noreferrer"' : '') . '>' . e($label) . '</a>';
            return e($before) . $link . e($after . $suffix);
        }
        $targetLabel = trim((string)($docxLinkLabels[$sourceKey] ?? $fallbackLabel));
        $label = $targetLabel;
        $offset = null;
        if ($targetLabel !== '' && preg_match_all('~' . preg_quote($targetLabel, '~') . '~iu', $prefix, $matches, PREG_OFFSET_CAPTURE) > 0) {
            $lastMatch = end($matches[0]);
            if (is_array($lastMatch)) {
                $label = (string)$lastMatch[0];
                $offset = (int)$lastMatch[1];
            }
        }
        if ($offset === null) {
            $trimmedPrefix = rtrim($prefix);
            $words = preg_split('/\s+/u', $trimmedPrefix, -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $tailWords = array_slice($words, -8);
            $stopWords = ['a', 'an', 'and', 'about', 'at', 'details', 'for', 'from', 'here', 'in', 'learn', 'more', 'of', 'on', 'page', 'read', 'see', 'the', 'to', 'visit', 'with'];
            while ($tailWords && in_array(strtolower((string)$tailWords[0]), $stopWords, true)) {
                array_shift($tailWords);
            }
            $derivedLabel = trim(implode(' ', $tailWords), " \t\n\r\0\x0B.,;:");
            if ($derivedLabel !== '') {
                $label = $derivedLabel;
                $labelPattern = '~' . preg_quote($derivedLabel, '~') . '\s*$~iu';
                if (preg_match($labelPattern, $prefix, $derivedMatch, PREG_OFFSET_CAPTURE) === 1) {
                    $offset = (int)$derivedMatch[0][1];
                }
            }
        }
        if ($label === '') {
            return e($prefix . $suffix);
        }
        $link = '<a href="' . e($href) . '"' . ($external ? ' target="_blank" rel="noopener noreferrer"' : '') . '>' . e($label) . '</a>';
        if ($offset !== null) {
            $out = e(substr($prefix, 0, $offset)) . $link;
            $out .= e(rtrim(substr($prefix, $offset + strlen($label))));
        } else {
            $out = e($prefix) . $link;
        }
        return $out . e($suffix);
    };
    $out = '';
    for ($i = 0, $count = count($parts); $i < $count; $i++) {
        $part = (string)$parts[$i];
        $token = $parts[$i + 1] ?? null;
        if (is_string($token) && preg_match('~^\(/[a-z0-9-]+(?:/[a-z0-9-]+)*/\)$~i', $token) === 1) {
            $path = trim(substr($token, 1, -1));
            $out .= $linkText($part, '', $path, $docxBaseUrl . $path, $docxLinkLabels[$path] ?? '');
            $i += 1;
            continue;
        }
        if (is_string($token) && preg_match('~^\(?https?://~i', $token) === 1) {
            $parenthesized = str_starts_with($token, '(') && str_ends_with($token, ')');
            $urlToken = $parenthesized ? substr($token, 1, -1) : $token;
            $url = rtrim($urlToken, '.,;:!?');
            $urlSuffix = substr($urlToken, strlen($url));
            $host = strtolower((string)(parse_url($url, PHP_URL_HOST) ?? ''));
            $campaign = trim($docxRoute, '/') ?: 'home';
            if (in_array($host, ['drrituaurora.com', 'www.drrituaurora.com'], true)) {
                $target = $docxBaseUrl . (string)(parse_url($url, PHP_URL_PATH) ?? '/');
                $out .= $linkText($part, $urlSuffix, $url, $target, $docxLinkLabels[$url] ?? 'page information');
            } elseif (str_contains($host, 'visionplus.net.in') && $docxVisionLinks < 2) {
                $docxVisionLinks++;
                $out .= $linkText($part, $urlSuffix, $url, visionplus_tracking_url($url, $campaign), $docxLinkLabels[$url] ?? 'Vision Plus Eye Centre', false, true);
            } elseif (str_contains($host, 'drajayaurora.com') && $docxRetinaLinks < 1) {
                $docxRetinaLinks++;
                $out .= $linkText($part, $urlSuffix, $url, $url, $docxLinkLabels[$url] ?? 'Dr. Ajay Aurora', false, true);
            } elseif (str_contains($host, 'visionplus.net.in') || str_contains($host, 'drajayaurora.com')) {
                $out .= e($part . $urlSuffix);
            } else {
                $out .= $linkText($part, $urlSuffix, $url, $url, $docxLinkLabels[$url] ?? $url, false, true);
            }
            $i += 1;
            continue;
        }
        if (is_string($token) && preg_match('~^mailto:~i', $token) === 1) {
            $out .= e($part) . '<a href="' . e($token) . '">' . e(substr($token, 7)) . '</a>';
            $i += 1;
            continue;
        }
        if (is_string($token) && preg_match('~^tel:~i', $token) === 1) {
            $prefix = preg_replace('/\s*\($/u', '', $part) ?? $part;
            $suffix = (string)($parts[$i + 2] ?? '');
            $suffix = preg_replace('/^\)/u', '', $suffix) ?? $suffix;
            $out .= e($prefix . $suffix);
            $i += 2;
            continue;
        }
        if (is_string($token) && preg_match('/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}$/i', $token) === 1) {
            $out .= e($part) . '<a href="mailto:' . e($token) . '">' . e($token) . '</a>';
            $i += 1;
            continue;
        }
        if ($part !== '') {
            $out .= e($part);
        }
    }
    $out = preg_replace('/\s+([.,;:!?)}\]’”\'।])/u', '$1', $out) ?? $out;
    $out = preg_replace('/([(\[])\s+/u', '$1', $out) ?? $out;
    foreach ($linkTokens as $token => $link) {
        $out = str_replace($token, $link, $out);
    }
    return $out;
};

$docxRenderNode = static function (array $node, bool $listItem = false) use ($docxRenderText, $docxBaseUrl, $docxRoute): string {
    $type = (string)($node['type'] ?? '');
    if ($type === 'paragraph') {
        $text = trim((string)($node['text'] ?? ''));
        return $text === '' ? '' : '<p>' . $docxRenderText($text) . '</p>';
    }
    if ($type === 'list') {
        $tag = !empty($node['ordered']) ? 'ol' : 'ul';
        $items = is_array($node['items'] ?? null) ? $node['items'] : [];
        $isLinkedList = $docxRoute === '/' && count(array_filter($items, static fn($item): bool => is_string($item) && preg_match('~\(/[a-z0-9-]+(?:/[a-z0-9-]+)*/\)~i', $item) === 1)) > 0;
        $html = '<' . $tag . ($isLinkedList ? ' class="docx-treatment-grid"' : '') . '>';
        foreach ($items as $item) {
            $item = trim((string)$item);
            if ($item === '') {
                continue;
            }
            if (preg_match('~^(.+?)\s+\((/[a-z0-9-]+(?:/[a-z0-9-]+)*/)\)(?::\s*(.*))?$~iu', $item, $match) === 1) {
                $label = trim($match[1]);
                $url = trim($match[2]);
                $description = trim((string)($match[3] ?? ''));
                $html .= '<li><a class="docx-inline-card-link" href="' . e($docxBaseUrl . $url) . '">' . e(str_replace(['—', '–'], '-', $label)) . '<span aria-hidden="true">→</span></a>';
                if ($description !== '') {
                    $html .= '<span class="docx-list-description"> ' . $docxRenderText($description) . '</span>';
                }
                $html .= '</li>';
            } else {
                $html .= '<li>' . $docxRenderText($item) . '</li>';
            }
        }
        return $html . '</' . $tag . '>';
    }
    if ($type === 'table') {
        $rows = is_array($node['rows'] ?? null) ? $node['rows'] : [];
        if (!$rows) {
            return '';
        }
        if (count($rows) === 4 && array_reduce($rows, static fn(bool $ok, $row): bool => $ok && is_array($row) && count($row) === 2, true)) {
            $html = '<div class="docx-proof-grid">';
            foreach ($rows as $row) {
                $html .= '<article class="docx-proof-card"><strong>' . $docxRenderText((string)($row[0] ?? '')) . '</strong><span>' . $docxRenderText((string)($row[1] ?? '')) . '</span></article>';
            }
            return $html . '</div>';
        }
        $html = '<div class="docx-table-scroll" role="region" tabindex="0" aria-label="Scroll to read this table"><table class="docx-table">';
        $first = array_shift($rows);
        if (is_array($first)) {
            $html .= '<thead><tr>';
            foreach ($first as $cell) {
                $html .= '<th scope="col">' . $docxRenderText((string)$cell) . '</th>';
            }
            $html .= '</tr></thead>';
        }
        $html .= '<tbody>';
        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            $html .= '<tr>';
            foreach ($row as $cellIndex => $cell) {
                $html .= $cellIndex === 0
                    ? '<th scope="row">' . $docxRenderText((string)$cell) . '</th>'
                    : '<td>' . $docxRenderText((string)$cell) . '</td>';
            }
            $html .= '</tr>';
        }
        return $html . '</tbody></table></div>';
    }
    return '';
};

$docxFaqHeadingIndex = null;
foreach ($docxNodes as $index => $node) {
    if (($node['type'] ?? '') === 'heading' && (int)($node['level'] ?? 0) === 2
        && preg_match('/faq|frequently asked questions/i', (string)($node['text'] ?? '')) === 1) {
        $docxFaqHeadingIndex = $index;
        break;
    }
}
?>
<main class="vp-longform docx-page<?= $pageHtmlLang === 'hi' ? ' docx-page-hindi' : '' ?><?= $docxRoute === '/' ? ' docx-page-home' : '' ?>">
  <section class="docx-hero">
    <div class="container">
      <?php if ($longForm['breadcrumbs']): ?>
        <nav class="docx-breadcrumbs" aria-label="Breadcrumb">
          <?php foreach ($longForm['breadcrumbs'] as $index => $crumb): ?>
            <?php if ($index > 0): ?><span aria-hidden="true">/</span><?php endif; ?>
            <?php if (!empty($crumb['url'])): ?>
              <a href="<?= e($docxBaseUrl . $crumb['url']) ?>"><?= e((string)$crumb['label']) ?></a>
            <?php else: ?>
              <span aria-current="page"><?= e((string)$crumb['label']) ?></span>
            <?php endif; ?>
          <?php endforeach; ?>
        </nav>
      <?php endif; ?>
      <div class="docx-hero-grid<?= in_array($docxRoute, ['/privacy/', '/disclaimer/'], true) ? ' docx-hero-text-only' : '' ?>">
        <div class="docx-hero-copy">
          <p class="docx-eyebrow"><span></span><?= e(docx_page_eyebrow($docxPage)) ?></p>
          <h1><?= e($docxH1) ?></h1>
          <?php if ($docxIntro !== ''): ?><p class="docx-lead"><?= $docxRenderText($docxIntro) ?></p><?php endif; ?>
          <?php if (!$isDocxLegalPage): ?>
            <div class="docx-hero-actions">
              <a class="btn btn-primary" href="<?= e(visionplus_booking_url('docx-page')) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="docx-page">Book at Vision Plus <span aria-hidden="true">↗</span></a>
              <a class="docx-call-link" href="tel:+919717417417">Call +91 97174 17417</a>
            </div>
          <?php endif; ?>
          <div class="docx-meta-line">
            <?php if ($docxLastUpdated !== ''): ?><span>Updated <?= e($docxLastUpdated) ?></span><?php endif; ?>
            <?php if (!$isDocxLegalPage): ?><span>Clinical content reviewed by Dr. Ritu Aurora</span><?php endif; ?>
          </div>
        </div>
        <?php if (!in_array($docxRoute, ['/privacy/', '/disclaimer/'], true)): ?>
          <figure class="docx-hero-image">
            <img src="<?= e($docxBaseUrl . $docxHeroImage['src']) ?>" alt="<?= e($docxHeroImage['alt']) ?>" width="720" height="760"<?= $docxRoute === '/' ? ' fetchpriority="high" loading="eager"' : ' loading="lazy"' ?>>
            <figcaption>Vision Plus Eye Centre, Noida</figcaption>
          </figure>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <?php
    $docxLocationCards = [];
    if ($docxRoute === '/contact-dr-ritu-aurora-noida/' || $docxRoute === '/eye-surgeon-greater-noida/') {
        $docxLocationCards = $docxLocations;
    } elseif ($docxRoute === '/eye-surgeon-sector-51-noida/') {
        $docxLocationCards = array_slice($docxLocations, 0, 1);
    } elseif ($docxRoute === '/eye-surgeon-noida-extension-gaur-city/') {
        $docxLocationCards = array_slice($docxLocations, 1, 1);
    }
  ?>
  <?php if ($docxLocationCards): ?>
    <section class="docx-locations-section" aria-labelledby="docx-locations-title">
      <div class="container">
        <div class="docx-location-heading">
          <p class="docx-eyebrow"><span></span>Visit Vision Plus</p>
          <h2 id="docx-locations-title"><?= $docxRoute === '/contact-dr-ritu-aurora-noida/' ? 'Choose the centre that works for you' : 'Clinic address and opening hours' ?></h2>
          <p>These are centre opening hours. Confirm Dr. Aurora’s consultation day with the appointment desk before travelling.</p>
        </div>
        <div class="docx-location-grid">
          <?php foreach ($docxLocationCards as $location): ?>
            <article class="docx-location-card">
              <div class="docx-location-card-top">
                <span class="docx-location-mark" aria-hidden="true">VP</span>
                <div>
                  <h3><?= e(str_replace(['—', '–'], '-', (string)$location['name'])) ?></h3>
                  <address><?= e(str_replace(['—', '–'], '-', (string)$location['address'])) ?></address>
                </div>
              </div>
              <dl class="docx-hours">
                <div><dt>Monday to Saturday</dt><dd><?= e(str_replace(['—', '–'], '-', (string)$location['hours_weekday'])) ?></dd></div>
                <div><dt>Sunday</dt><dd><?= e(str_replace(['—', '–'], '-', (string)$location['hours_sunday'])) ?></dd></div>
              </dl>
              <div class="docx-location-actions">
                <a class="btn btn-outline btn-sm" href="<?= e((string)$location['map_link']) ?>" target="_blank" rel="noopener noreferrer">Directions <span aria-hidden="true">↗</span></a>
                <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string)$location['phone1'])) ?>">Call <?= e((string)$location['phone1']) ?></a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <section class="docx-main-section">
    <div class="container docx-main-grid<?= $docxHasToc ? '' : ' docx-main-grid-no-toc' ?>">
      <?php if ($docxHasToc): ?>
        <aside class="docx-toc" aria-label="On this page">
          <p>On this page</p>
          <ol>
            <?php foreach ($docxHeadings as $item): ?>
              <li><a href="#<?= e($item['id']) ?>"><?= e($item['title']) ?></a></li>
            <?php endforeach; ?>
          </ol>
        </aside>
      <?php endif; ?>

      <article class="lf-content docx-article">
        <?php
        $faqRendered = false;
        $faqOpen = false;
        $emergencyOpen = false;
        foreach ($docxNodes as $index => $node):
            $type = (string)($node['type'] ?? '');
            $level = (int)($node['level'] ?? 0);
            $text = str_replace(['—', '–'], '-', (string)($node['text'] ?? ''));
            if ($emergencyOpen && $type === 'heading' && $level <= 2) {
                echo '</div></section>';
                $emergencyOpen = false;
            }
            if ($faqOpen) {
                if ($type === 'heading' && $level <= 2) {
                    $faqOpen = false;
                } else {
                    continue;
                }
            }
            if ($index === $docxFaqHeadingIndex && $docxPageFaqs):
                $faqOpen = true;
                $faqRendered = true;
                ?>
                <section class="docx-faq-section" aria-labelledby="docx-faq-title">
                  <h2 id="<?= e($docxHeadingIds[$index] ?? 'frequently-asked-questions') ?>"><?= e($text) ?></h2>
                  <div class="lf-faq">
                    <?php foreach ($docxPageFaqs as $faq): ?>
                      <details>
                        <summary><?= e(str_replace(['—', '–'], '-', (string)$faq['question'])) ?></summary>
                        <div class="lf-answer"><p><?= $docxRenderText((string)$faq['answer']) ?></p></div>
                      </details>
                    <?php endforeach; ?>
                  </div>
                </section>
                <?php
                continue;
            endif;
            if ($type === 'heading') {
                if ($level === 2) {
                    $id = $docxHeadingIds[$index] ?? docx_heading_id($text);
                    if (str_contains($docxRoute, 'glaucoma') && preg_match('/when to see a doctor without delay|urgent eye symptoms/i', $text) === 1) {
                        $emergencyOpen = true;
                        echo '<section class="docx-emergency" aria-labelledby="' . e($id) . '"><h2 id="' . e($id) . '">' . e($text) . '</h2><div class="docx-emergency-body">';
                        continue;
                    }
                    echo '<h2 id="' . e($id) . '">' . e($text) . '</h2>';
                } elseif ($level === 3) {
                    echo '<h3>' . e($text) . '</h3>';
                } elseif ($level >= 4) {
                    echo '<h4>' . e($text) . '</h4>';
                }
            } else {
                if (str_contains($docxRoute, 'glaucoma') && $type === 'paragraph'
                    && preg_match('/acute angle closure|that is an emergency|this is an emergency/i', (string)($node['text'] ?? '')) === 1) {
                    echo '<aside class="docx-emergency" role="note"><strong>Seek urgent eye care</strong>' . $docxRenderNode($node) . '</aside>';
                    continue;
                }
                echo $docxRenderNode($node);
            }
        endforeach;
        if ($emergencyOpen) {
            echo '</div></section>';
        }
        ?>
        <?php if (!$faqRendered && $docxPageFaqs): ?>
          <section class="docx-faq-section" aria-labelledby="docx-faq-title">
            <h2 id="docx-faq-title">Frequently asked questions</h2>
            <div class="lf-faq">
              <?php foreach ($docxPageFaqs as $faq): ?>
                <details><summary><?= e((string)$faq['question']) ?></summary><div class="lf-answer"><p><?= $docxRenderText((string)$faq['answer']) ?></p></div></details>
              <?php endforeach; ?>
            </div>
          </section>
        <?php endif; ?>

        <?php if ($docxRelated): ?>
          <section class="docx-related" aria-labelledby="docx-related-title">
            <h2 id="docx-related-title">Related pages</h2>
            <div class="docx-related-grid">
              <?php foreach ($docxRelated as $link): ?>
                <a href="<?= e($docxBaseUrl . (string)$link['url']) ?>"><?= e((string)$link['label']) ?><span aria-hidden="true">→</span></a>
              <?php endforeach; ?>
            </div>
          </section>
        <?php endif; ?>
      </article>
    </div>
  </section>

  <?php if ($docxRoute === '/patient-guides/' && !empty($blueprintNav['guides']) && is_array($blueprintNav['guides'])): ?>
    <section class="docx-workbook-guides" aria-labelledby="docx-workbook-guides-title">
      <div class="container">
        <div class="docx-location-heading">
          <p class="docx-eyebrow"><span></span>More patient education</p>
          <h2 id="docx-workbook-guides-title">Browse more eye-care guides</h2>
          <p>Practical reading on cataract, glaucoma, children's vision and refractive surgery.</p>
        </div>
        <div class="docx-workbook-guide-grid">
          <?php foreach ($blueprintNav['guides'] as $slug => $guideItem): ?>
            <a href="<?= e($docxBaseUrl . '/patient-guides/' . trim((string)$slug, '/') . '/') ?>">
              <span><?= e((string)($guideItem['title'] ?? ucwords(str_replace('-', ' ', (string)$slug)))) ?></span>
              <span aria-hidden="true">→</span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php if (!$isDocxLegalPage): ?>
    <section class="docx-bottom-cta">
      <div class="container docx-bottom-cta-inner">
        <div><p class="docx-eyebrow"><span></span>Vision Plus Eye Centre</p><h2>Speak with the clinic about your eye-care visit</h2><p>Call or WhatsApp the appointment desk to confirm availability and the right centre before you travel.</p></div>
        <div class="docx-bottom-actions">
          <a class="btn btn-primary" href="<?= e(visionplus_booking_url('docx-page-bottom')) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="docx-page-bottom">Book at Vision Plus <span aria-hidden="true">↗</span></a>
          <a href="https://wa.me/918800313134" target="_blank" rel="noopener noreferrer">WhatsApp the clinic</a>
        </div>
      </div>
    </section>
  <?php endif; ?>
</main>
