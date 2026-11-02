<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/views/public-header.php';
$images = published('galleries');
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Gallery</div>
  <h1>Clinic Gallery</h1>
  <p>Clinic-approved photographs and educational images.</p>
</div></section>
<section class="section"><div class="container">
  <?php if ($images): ?><div class="grid-3">
    <?php foreach ($images as $image): ?>
      <figure class="card">
        <?php if (!empty($image['image'])): ?><img src="<?= e(media_url($image['image'])) ?>" alt="<?= e($image['alt_text'] ?: $image['title']) ?>" loading="lazy"><?php endif; ?>
        <figcaption><strong><?= e($image['title']) ?></strong><?php if (!empty($image['caption'])): ?><p><?= e($image['caption']) ?></p><?php endif; ?><?php if (!empty($image['category'])): ?><p><?= e($image['category']) ?></p><?php endif; ?></figcaption>
      </figure>
    <?php endforeach; ?>
  </div><?php else: ?>
    <div class="card"><h2>Gallery images will appear here</h2><p>No clinic-approved gallery images have been added yet.</p></div>
  <?php endif; ?>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
