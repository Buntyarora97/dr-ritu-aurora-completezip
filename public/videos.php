<?php
declare(strict_types=1);
$pageNoindex = true;
$pageNeedsClinicalReview = true;
$profilePageKey = 'videos';
require_once dirname(__DIR__) . '/app/views/public-header.php';
$videos = published('videos');
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Educational Videos</div>
  <h1>Eye-Care Videos</h1>
  <p>Written guides to common eye-care topics, with video links shown only after clinic verification.</p>
</div></section>
<section class="section video-library-section"><div class="container">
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
    <div class="card">
      <span class="eyebrow">Written learning resources</span>
      <h2>No clinic-approved videos are published yet</h2>
      <p>Explore the written topic guides below while the clinic-approved video library is unavailable. We do not attribute third-party videos to Dr. Aurora or Vision Plus without verification.</p>
      <a class="btn btn-outline" href="<?= APP_URL ?>/patient-guides/">Browse patient guides</a>
    </div>
  <?php endif; ?>
</div></section>
<?php require dirname(__DIR__) . '/app/views/profile-page-copy.php'; ?>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
