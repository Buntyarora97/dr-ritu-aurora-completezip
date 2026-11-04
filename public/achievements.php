<?php
declare(strict_types=1);
$pageNoindex = false;
$pageNeedsClinicalReview = true;
$profilePageKey = 'achievements';
require_once dirname(__DIR__) . '/app/views/public-header.php';
$awards = db()->query("SELECT * FROM doctor_awards WHERE status='published' AND verification_status='verified' ORDER BY sort_order, year DESC")->fetchAll();
$contributions = db()->query("SELECT * FROM doctor_contributions WHERE status='published' AND verification_status='verified' ORDER BY sort_order, year DESC")->fetchAll();
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Professional Contributions</div>
  <h1>Awards &amp; Professional Contributions</h1>
  <p>Only items supported by verified clinic records are shown.</p>
</div></section>
<section class="section"><div class="container">
  <h2 class="section-title">Awards &amp; Recognition</h2>
  <?php if ($awards): ?><div class="grid-2"><?php foreach ($awards as $item): ?><article class="card">
    <h3><?= e($item['title']) ?></h3>
    <?php if ($item['awarding_body']): ?><p><?= e($item['awarding_body']) ?><?= $item['year'] ? ' · ' . e((string)$item['year']) : '' ?></p><?php endif; ?>
    <?php if ($item['description']): ?><p><?= e($item['description']) ?></p><?php endif; ?>
  </article><?php endforeach; ?></div>
  <?php else: ?><div class="card"><p>No verified awards or recognitions are listed yet.</p></div><?php endif; ?>

  <h2 class="section-title" style="margin-top:48px">Professional Contributions</h2>
  <?php if ($contributions): ?><div class="grid-2"><?php foreach ($contributions as $item): ?><article class="card">
    <h3><?= e($item['title']) ?></h3>
    <?php if ($item['body']): ?><p><?= e($item['body']) ?></p><?php endif; ?>
    <?php if ($item['year']): ?><p><?= e((string)$item['year']) ?></p><?php endif; ?>
    <?php if ($item['description']): ?><p><?= e($item['description']) ?></p><?php endif; ?>
    <?php if ($item['source_url'] && parse_url($item['source_url'], PHP_URL_SCHEME)==='https'): ?><a href="<?= e($item['source_url']) ?>" rel="noopener noreferrer" target="_blank">View source</a><?php endif; ?>
  </article><?php endforeach; ?></div>
  <?php else: ?><div class="card"><p>Professional contributions will be listed after their sources and attribution are verified.</p></div><?php endif; ?>
</div></section>
<?php require dirname(__DIR__) . '/app/views/profile-page-copy.php'; ?>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
