<?php
declare(strict_types=1);
$pageNoindex = false;
$pageNeedsClinicalReview = true;
$profilePageKey = 'research';
require_once dirname(__DIR__) . '/app/views/public-header.php';
$rows = db()->query("SELECT * FROM doctor_publications WHERE status='published' AND verification_status='verified' ORDER BY year DESC, id DESC")->fetchAll();
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Research</div>
  <h1>Research &amp; Publications</h1>
  <p>Only verified publications are listed.</p>
</div></section>
<section class="section"><div class="container">
  <?php if ($rows): ?><div class="grid-2">
    <?php foreach ($rows as $item): ?><article class="card">
      <h2><?= e($item['title']) ?></h2>
      <p><?= e($item['journal'] ?? '') ?><?= $item['year'] ? ' · ' . e((string)$item['year']) : '' ?></p>
      <?php if (!empty($item['summary'])): ?><p><?= e($item['summary']) ?></p><?php endif; ?>
      <?php if (!empty($item['source_url']) && parse_url($item['source_url'], PHP_URL_SCHEME) === 'https'): ?><a href="<?= e($item['source_url']) ?>" rel="noopener noreferrer" target="_blank">View source</a><?php endif; ?>
    </article><?php endforeach; ?>
  </div><?php else: ?><div class="card"><h2>No verified publications listed</h2><p>Publications will be added only after their source records are confirmed.</p></div><?php endif; ?>
</div></section>
<?php require dirname(__DIR__) . '/app/views/profile-page-copy.php'; ?>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
