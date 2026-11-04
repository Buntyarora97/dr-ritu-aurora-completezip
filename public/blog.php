<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
$page = max(1, (int)($_GET['page'] ?? 1));
$per = 6; $off = ($page-1)*$per;
$approved = "status='published' AND medical_reviewer IS NOT NULL AND medical_reviewer<>'' AND medical_reviewed_at IS NOT NULL AND source_references IS NOT NULL AND source_references<>''";
$total = (int)db()->query("SELECT COUNT(*) FROM blog_posts WHERE $approved")->fetchColumn();
$st = db()->prepare("SELECT p.*, c.name AS cat FROM blog_posts p LEFT JOIN blog_categories c ON c.id=p.category_id WHERE p.$approved ORDER BY p.published_at DESC LIMIT $per OFFSET $off");
$st->execute(); $posts = $st->fetchAll();
$pages = max(1, (int)ceil($total/$per));
$pageNoindex = $total === 0 || current_path() === '/blog';
$pageNeedsClinicalReview = true;
$pageStructuredType = 'CollectionPage';
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Blog</div>
  <h1>Eye Health Blog &amp; Patient Education</h1>
  <p>Patient education articles will appear here after clinic medical review and source verification.</p>
</div></section>
<section class="section"><div class="container">
  <?php if (!$posts): ?>
    <article class="empty-state blog-empty-state">
      <div>
        <span class="eyebrow">Patient information</span>
        <h2>No articles published yet.</h2>
      </div>
      <nav class="blog-empty-actions" aria-label="More patient information">
        <a class="btn btn-outline btn-sm" href="<?= APP_URL ?>/patient-guides/">Browse patient guides</a>
        <a class="btn btn-primary btn-sm" href="<?= APP_URL ?>/contact/">Contact the clinic</a>
      </nav>
    </article>
  <?php endif; ?>
  <div class="grid-3">
    <?php foreach ($posts as $p): ?>
    <a class="card post-card" href="<?= APP_URL ?>/blog/<?= e($p['slug']) ?>" style="color:inherit">
      <span class="date"><?= e($p['cat'] ?? 'Eye Health') ?> · <?= e(date('d M Y', strtotime($p['published_at'] ?? 'now'))) ?></span>
      <h3 style="margin-top:8px"><?= e($p['title']) ?></h3>
      <p><?= e($p['excerpt']) ?></p>
      <span class="link">Read article →</span>
    </a>
    <?php endforeach; ?>
  </div>
  <?php if ($pages > 1): ?>
  <div class="pagination">
    <?php for ($i=1;$i<=$pages;$i++): ?>
      <?php if ($i==$page): ?><span class="current"><?= $i ?></span>
      <?php else: ?><a href="?page=<?= $i ?>"><?= $i ?></a><?php endif; ?>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
