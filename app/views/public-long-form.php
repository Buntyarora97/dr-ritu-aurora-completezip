<?php
declare(strict_types=1);

/**
 * Shared, escaped long-form page presentation.
 *
 * Expected input: $longForm with title, intro, breadcrumbs, sections, related,
 * faqs, costEstimate, review, sources, disclaimer, notice, and cta.
 * Section paragraphs and list items are plain text, never trusted HTML.
 */
$lf = is_array($longForm ?? null) ? $longForm : [];
$lfSections = is_array($lf['sections'] ?? null) ? $lf['sections'] : [];
$lfFaqs = is_array($lf['faqs'] ?? null) ? $lf['faqs'] : [];
$lfRelated = is_array($lf['related'] ?? null) ? $lf['related'] : [];
$lfBreadcrumbs = is_array($lf['breadcrumbs'] ?? null) ? $lf['breadcrumbs'] : [];
$lfCostEstimate = $lf['costEstimate'] ?? $lf['cost_estimate'] ?? null;
$lfSafeUrl = static function (string $url, bool $external = false): string {
    $url = trim($url);
    if ($url === '') {
        return '';
    }
    if (!$external && str_starts_with($url, '/') && !str_starts_with($url, '//')) {
        return rtrim(APP_URL, '/') . $url;
    }
    return preg_match('~^https?://~i', $url) ? $url : '';
};
$lfSlug = static function (string $value): string {
    $slug = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $value), '-'));
    return $slug !== '' ? $slug : 'section';
};
$lfSectionIds = [];
foreach ($lfSections as $lfIndex => $lfSection) {
    if (!is_array($lfSection) || trim((string)($lfSection['heading'] ?? '')) === '') {
        continue;
    }
    $baseId = $lfSlug((string)($lfSection['id'] ?? $lfSection['heading']));
    $occurrence = ($lfSectionIds[$baseId] ?? 0) + 1;
    $lfSectionIds[$baseId] = $occurrence;
    $lfSections[$lfIndex]['_render_id'] = $baseId . ($occurrence > 1 ? '-' . $occurrence : '');
}
?>
<main class="vp-longform">
  <section class="page-hero lf-hero">
    <div class="container lf-hero-inner">
      <?php if ($lfBreadcrumbs): ?>
        <nav class="lf-crumbs" aria-label="Breadcrumb">
          <?php foreach ($lfBreadcrumbs as $lfIndex => $lfCrumb):
            if (!is_array($lfCrumb) || trim((string)($lfCrumb['label'] ?? '')) === '') continue;
            $lfCrumbLabel = (string)$lfCrumb['label'];
            $lfCrumbUrl = isset($lfCrumb['url']) ? $lfSafeUrl((string)$lfCrumb['url']) : '';
          ?>
            <?php if ($lfIndex > 0): ?><span class="lf-separator" aria-hidden="true">/</span><?php endif; ?>
            <?php if ($lfCrumbUrl !== '' && $lfIndex < count($lfBreadcrumbs) - 1): ?>
              <a href="<?= e($lfCrumbUrl) ?>"><?= e($lfCrumbLabel) ?></a>
            <?php else: ?>
              <span<?= $lfIndex === count($lfBreadcrumbs) - 1 ? ' aria-current="page"' : '' ?>><?= e($lfCrumbLabel) ?></span>
            <?php endif; ?>
          <?php endforeach; ?>
        </nav>
      <?php endif; ?>
      <h1><?= e((string)($lf['title'] ?? '')) ?></h1>
      <?php if (trim((string)($lf['intro'] ?? '')) !== ''): ?>
        <p class="lf-intro"><?= nl2br(e((string)$lf['intro'])) ?></p>
      <?php endif; ?>
    </div>
  </section>

  <section class="section" aria-label="Page information">
    <div class="container lf-layout<?= $lfSections ? '' : ' lf-layout-no-toc' ?>">
      <aside class="lf-rail" aria-label="Page navigation and notes">
        <?php if ($lfSections): ?>
          <nav class="lf-toc" aria-label="On this page">
            <h2>On this page</h2>
            <ol>
              <?php foreach ($lfSections as $lfSection): ?>
                <?php if (is_array($lfSection) && !empty($lfSection['_render_id']) && trim((string)($lfSection['heading'] ?? '')) !== ''): ?>
                  <li><a href="#<?= e((string)$lfSection['_render_id']) ?>"><?= e((string)$lfSection['heading']) ?></a></li>
                <?php endif; ?>
              <?php endforeach; ?>
              <?php if ($lfFaqs): ?><li><a href="#lf-frequently-asked">Frequently asked questions</a></li><?php endif; ?>
            </ol>
          </nav>
        <?php endif; ?>
        <?php if (is_array($lf['notice'] ?? null)): ?>
          <aside class="lf-notice">
            <strong><?= e((string)($lf['notice']['title'] ?? '')) ?></strong>
            <?php if (trim((string)($lf['notice']['body'] ?? '')) !== ''): ?>
              <p><?= nl2br(e((string)$lf['notice']['body'])) ?></p>
            <?php endif; ?>
          </aside>
        <?php endif; ?>
      </aside>

      <article class="lf-content" aria-label="<?= e((string)($lf['title'] ?? 'Eye care information')) ?>">
        <?php foreach ($lfSections as $lfSection): ?>
          <?php if (!is_array($lfSection) || empty($lfSection['_render_id']) || trim((string)($lfSection['heading'] ?? '')) === '') continue; ?>
          <section aria-labelledby="<?= e((string)$lfSection['_render_id']) ?>">
            <h2 id="<?= e((string)$lfSection['_render_id']) ?>"><?= e((string)$lfSection['heading']) ?></h2>
            <?php foreach (($lfSection['subsections'] ?? []) as $lfSubIndex => $lfSubsection): ?>
              <?php if (!is_array($lfSubsection)) continue; ?>
              <?php if (trim((string)($lfSubsection['heading'] ?? '')) !== ''): ?>
                <h3><?= e((string)$lfSubsection['heading']) ?></h3>
              <?php endif; ?>
              <?php foreach (($lfSubsection['paragraphs'] ?? []) as $lfParagraph): ?>
                <?php if (trim((string)$lfParagraph) !== ''): ?><p><?= nl2br(e((string)$lfParagraph)) ?></p><?php endif; ?>
              <?php endforeach; ?>
              <?php if (!empty($lfSubsection['list']) && is_array($lfSubsection['list'])): ?>
                <ul>
                  <?php foreach ($lfSubsection['list'] as $lfListItem): ?>
                    <?php if (trim((string)$lfListItem) !== ''): ?><li><?= nl2br(e((string)$lfListItem)) ?></li><?php endif; ?>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            <?php endforeach; ?>
            <?php foreach (($lfSection['paragraphs'] ?? []) as $lfParagraph): ?>
              <?php if (trim((string)$lfParagraph) !== ''): ?><p><?= nl2br(e((string)$lfParagraph)) ?></p><?php endif; ?>
            <?php endforeach; ?>
            <?php if (!empty($lfSection['list']) && is_array($lfSection['list'])): ?>
              <ul>
                <?php foreach ($lfSection['list'] as $lfListItem): ?>
                  <?php if (trim((string)$lfListItem) !== ''): ?><li><?= nl2br(e((string)$lfListItem)) ?></li><?php endif; ?>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </section>
        <?php endforeach; ?>

        <?php if (is_array($lfCostEstimate)): $lfCost = $lfCostEstimate; ?>
          <section class="lf-cost" aria-labelledby="lf-cost-title">
            <p class="lf-cost-label">Cost information</p>
            <h2 id="lf-cost-title"><?= e((string)($lfCost['title'] ?? 'Estimate')) ?></h2>
            <?php if (trim((string)($lfCost['amount'] ?? '')) !== ''): ?>
              <span class="lf-amount"><?= e((string)$lfCost['amount']) ?><?php if (trim((string)($lfCost['unit'] ?? '')) !== ''): ?> <span class="lf-unit"><?= e((string)$lfCost['unit']) ?></span><?php endif; ?></span>
            <?php endif; ?>
            <?php if (trim((string)($lfCost['caveat'] ?? '')) !== ''): ?><p class="lf-cost-caveat"><?= nl2br(e((string)$lfCost['caveat'])) ?></p><?php endif; ?>
            <?php $lfCheckedDate = (string)($lfCost['checkedDate'] ?? $lfCost['checked_date'] ?? ''); ?>
            <?php if (trim($lfCheckedDate) !== ''): ?><p class="lf-cost-meta">Checked <?= e($lfCheckedDate) ?></p><?php endif; ?>
            <?php $lfCostSources = $lfCost['sources'] ?? $lfCost['source_links'] ?? []; ?>
            <?php if (!empty($lfCostSources) && is_array($lfCostSources)): ?>
              <ul class="lf-source-links" aria-label="Cost information sources">
                <?php foreach ($lfCostSources as $lfSource):
                  if (!is_array($lfSource)) continue;
                  $lfSourceLabel = trim((string)($lfSource['label'] ?? ''));
                  $lfSourceUrl = $lfSafeUrl((string)($lfSource['url'] ?? ''), true);
                  if ($lfSourceLabel === '' || $lfSourceUrl === '') continue;
                ?>
                  <li><a href="<?= e($lfSourceUrl) ?>" target="_blank" rel="noopener noreferrer"><?= e($lfSourceLabel) ?> <span aria-hidden="true">↗</span></a></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </section>
        <?php endif; ?>

        <?php if ($lfFaqs): ?>
          <section class="lf-faq" id="lf-frequently-asked" aria-labelledby="lf-faq-title">
            <h2 id="lf-faq-title">Frequently asked questions</h2>
            <?php foreach ($lfFaqs as $lfFaq): ?>
              <?php if (!is_array($lfFaq) || trim((string)($lfFaq['question'] ?? '')) === '') continue; ?>
              <details>
                <summary><?= e((string)$lfFaq['question']) ?></summary>
                <div class="lf-answer"><?= nl2br(e((string)($lfFaq['answer'] ?? ''))) ?></div>
              </details>
            <?php endforeach; ?>
          </section>
        <?php endif; ?>

        <?php if (is_array($lf['review'] ?? null) || !empty($lf['sources'])): ?>
          <div class="lf-review">
            <?php if (is_array($lf['review'] ?? null)): ?>
              <?php if (trim((string)($lf['review']['reviewer'] ?? '')) !== ''): ?><strong>Medical review:</strong> <?= e((string)$lf['review']['reviewer']) ?><?php endif; ?>
              <?php if (trim((string)($lf['review']['checkedDate'] ?? '')) !== ''): ?> · Reviewed <?= e((string)$lf['review']['checkedDate']) ?><?php endif; ?>
            <?php endif; ?>
            <?php if (!empty($lf['sources'])): ?><div><strong>Sources:</strong><br><?= nl2br(e(is_array($lf['sources']) ? implode("\n", array_map('strval', $lf['sources'])) : (string)$lf['sources'])) ?></div><?php endif; ?>
          </div>
        <?php endif; ?>

        <?php if (trim((string)($lf['disclaimer'] ?? '')) !== ''): ?>
          <div class="disclaimer-box lf-disclaimer"><?= nl2br(e((string)$lf['disclaimer'])) ?></div>
        <?php endif; ?>

        <?php if ($lfRelated): ?>
          <section class="lf-related" aria-labelledby="lf-related-title">
            <h2 id="lf-related-title">Related information</h2>
            <ul class="lf-related-list">
              <?php foreach ($lfRelated as $lfLink):
                if (!is_array($lfLink)) continue;
                $lfLinkLabel = trim((string)($lfLink['label'] ?? ''));
                $lfLinkUrl = $lfSafeUrl((string)($lfLink['url'] ?? ''), !empty($lfLink['external']));
                if ($lfLinkLabel === '' || $lfLinkUrl === '') continue;
                $lfExternal = !empty($lfLink['external']) || (bool)preg_match('~^https?://~i', $lfLinkUrl);
              ?>
                <li><a class="lf-related-card" href="<?= e($lfLinkUrl) ?>"<?= $lfExternal ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><span><?= e($lfLinkLabel) ?></span><span aria-hidden="true"><?= $lfExternal ? '↗' : '→' ?></span></a></li>
              <?php endforeach; ?>
            </ul>
          </section>
        <?php endif; ?>
      </article>
    </div>
  </section>

  <?php if (is_array($lf['cta'] ?? null)): ?>
    <section class="section lf-cta-wrap">
      <div class="container">
        <div class="band lf-cta">
          <div>
            <h2><?= e((string)($lf['cta']['title'] ?? '')) ?></h2>
            <?php if (trim((string)($lf['cta']['body'] ?? '')) !== ''): ?><p><?= e((string)$lf['cta']['body']) ?></p><?php endif; ?>
          </div>
          <?php
            $lfCtaUrl = $lfSafeUrl((string)($lf['cta']['url'] ?? ''), true);
            $lfCtaExternal = (bool)preg_match('~^https?://~i', $lfCtaUrl);
          ?>
          <?php if ($lfCtaUrl !== '' && trim((string)($lf['cta']['label'] ?? '')) !== ''): ?>
            <a class="btn btn-gold" href="<?= e($lfCtaUrl) ?>"<?= $lfCtaExternal ? ' target="_blank" rel="noopener noreferrer"' : '' ?><?= !empty($lf['cta']['trackingEvent']) ? ' data-track-event="' . e((string)$lf['cta']['trackingEvent']) . '"' : '' ?><?= !empty($lf['cta']['trackingSource']) ? ' data-track-source="' . e((string)$lf['cta']['trackingSource']) . '"' : '' ?>><?= e((string)$lf['cta']['label']) ?></a>
          <?php endif; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>
</main>
