<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/views/public-header.php';
$videos = published('videos');
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Educational Videos</div>
  <h1>Eye-Care Videos</h1>
  <p>Clinic-approved educational videos. Video links open on their original provider.</p>
</div></section>
<section class="section"><div class="container">
  <?php if ($videos): ?><div class="grid-3">
    <?php foreach ($videos as $video):
      $host = strtolower((string)parse_url((string)$video['video_url'], PHP_URL_HOST));
      if (!in_array($host, ['youtube.com', 'www.youtube.com', 'youtu.be', 'vimeo.com', 'www.vimeo.com'], true)) { continue; }
    ?>
      <article class="card">
        <?php if (!empty($video['thumbnail'])): ?><img src="<?= e(media_url($video['thumbnail'])) ?>" alt="" loading="lazy"><?php endif; ?>
        <span class="eyebrow"><?= e($video['category'] ?? 'Patient Education') ?></span>
        <h2><?= e($video['title']) ?></h2>
        <p><?= e($video['description'] ?? '') ?></p>
        <a class="btn btn-outline" href="<?= e($video['video_url']) ?>" target="_blank" rel="noopener noreferrer">Watch video</a>
      </article>
    <?php endforeach; ?>
  </div><?php else: ?>
    <div class="card"><h2>Videos will appear here</h2><p>Clinic-approved educational videos have not been added yet.</p></div>
  <?php endif; ?>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
