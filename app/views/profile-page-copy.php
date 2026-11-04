<?php
declare(strict_types=1);

$profileCopyPages = require dirname(__DIR__) . '/data/profile-page-content.php';
$profileCopyExpansionPages = require dirname(__DIR__) . '/data/profile-page-expansions.php';
$profileCopyDepthPages = require dirname(__DIR__) . '/data/profile-page-depth.php';
$profileCopy = $profileCopyPages[$profilePageKey ?? ''] ?? null;
$profileCopyExpansions = $profileCopyExpansionPages[$profilePageKey ?? ''] ?? [];
$profileCopyDepth = $profileCopyDepthPages[$profilePageKey ?? ''] ?? [];
if (is_array($profileCopy)) {
    $profileCopy['sections'] = array_merge(
        $profileCopy['sections'] ?? [],
        is_array($profileCopyExpansions) ? $profileCopyExpansions : [],
        is_array($profileCopyDepth) ? $profileCopyDepth : []
    );
}
if (is_array($profileCopy)):
?>
<section class="section soft profile-copy-section">
  <div class="container profile-copy-container">
    <?php if (!empty($profileCopy['intro'])): ?>
    <div class="profile-copy-intro">
      <span class="eyebrow">Profile information</span>
      <p><?= e((string)$profileCopy['intro']) ?></p>
    </div>
    <?php endif; ?>

    <?php if (!empty($profileCopy['sections'])): ?>
    <nav class="profile-copy-toc" aria-label="On this page">
      <strong>On this page</strong>
      <div>
        <?php foreach ($profileCopy['sections'] as $index => $section): ?>
        <?php if (!empty($section['heading'])): ?>
        <a href="#profile-section-<?= (int)$index + 1 ?>"><?= e((string)$section['heading']) ?></a>
        <?php endif; ?>
        <?php endforeach; ?>
        <?php if (!empty($profileCopy['faqs'])): ?><a href="#profile-copy-faq-title">Common questions</a><?php endif; ?>
      </div>
    </nav>
    <?php endif; ?>

    <div class="profile-copy-sections">
      <?php foreach (($profileCopy['sections'] ?? []) as $index => $section): ?>
      <?php if (!is_array($section) || empty($section['heading'])) continue; ?>
      <article class="profile-copy-block" id="profile-section-<?= (int)$index + 1 ?>">
        <span class="profile-copy-number"><?= sprintf('%02d', $index + 1) ?></span>
        <div>
          <h2><?= e((string)$section['heading']) ?></h2>
          <?php foreach (($section['paragraphs'] ?? []) as $paragraph): ?>
          <p><?= nl2br(e((string)$paragraph)) ?></p>
          <?php endforeach; ?>
          <?php if (!empty($section['list']) && is_array($section['list'])): ?>
          <ul class="profile-copy-list">
            <?php foreach ($section['list'] as $item): ?><li><?= e((string)$item) ?></li><?php endforeach; ?>
          </ul>
          <?php endif; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <?php if (!empty($profileCopy['faqs'])): ?>
    <section class="profile-copy-faq" aria-labelledby="profile-copy-faq-title">
      <span class="eyebrow">Common questions</span>
      <h2 id="profile-copy-faq-title">Questions about this profile page</h2>
      <div class="faq">
        <?php foreach ($profileCopy['faqs'] as $faq): ?>
        <details>
          <summary><?= e((string)$faq['question']) ?></summary>
          <div class="faq-a"><?= e((string)$faq['answer']) ?></div>
        </details>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>

    <?php if (!empty($profileCopy['links'])): ?>
    <nav class="profile-copy-related" aria-label="Related profile pages">
      <h2>Explore related pages</h2>
      <div>
        <?php foreach ($profileCopy['links'] as $link): ?>
        <a href="<?= APP_URL . e((string)$link['url']) ?>"><?= e((string)$link['label']) ?><span aria-hidden="true">→</span></a>
        <?php endforeach; ?>
      </div>
    </nav>
    <?php endif; ?>

    <p class="profile-copy-review-note">Profile details and media remain subject to clinic verification. This page is general information, not personal medical advice.</p>
  </div>
</section>
<?php endif; ?>
