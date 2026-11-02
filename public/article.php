<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/views/public-header.php';
$slug = preg_replace('/[^a-z0-9\-]/', '', (string)($_GET['slug'] ?? ''));
$st = db()->prepare("SELECT p.*, c.name AS cat FROM blog_posts p LEFT JOIN blog_categories c ON c.id=p.category_id WHERE p.slug=? AND p.status='published'");
$st->execute([$slug]); $p = $st->fetch();
if (!$p) { http_response_code(404); require dirname(__DIR__) . '/public/404.php'; exit; }
$more = db()->query("SELECT title, slug FROM blog_posts WHERE status='published' AND id != {$p['id']} ORDER BY published_at DESC LIMIT 3")->fetchAll();
?>
<?= jsonld(['@context'=>'https://schema.org','@type'=>'Article','headline'=>$p['title'],'author'=>['@type'=>'Person','name'=>$p['author']],'datePublished'=>$p['published_at']]) ?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / <a href="<?= APP_URL ?>/blog.php">Blog</a> / <?= e($p['title']) ?></div>
  <h1><?= e($p['title']) ?></h1>
  <p><?= e($p['cat'] ?? 'Eye Health') ?> · By <?= e($p['author']) ?><?= $p['medical_reviewer'] ? ' · Medically reviewed by ' . e($p['medical_reviewer']) : '' ?> · <?= e(date('d M Y', strtotime($p['published_at'] ?? 'now'))) ?></p>
</div></section>
<section class="section"><div class="container" style="max-width:800px">
  <div class="content-body"><p class="multiline" style="font-size:1.06rem"><?= nl2br(e($p['body'])) ?></p></div>
  <div class="disclaimer-box">This article is for general education only and is not a substitute for professional medical advice. Please consult an ophthalmologist for concerns about your eyes.</div>
</div></section>
<?php if ($more): ?>
<section class="section soft"><div class="container">
  <h2 class="section-title" style="margin-bottom:26px">Read Next</h2>
  <div class="grid-3"><?php foreach ($more as $m): ?>
    <a class="card" href="<?= APP_URL ?>/article.php?slug=<?= e($m['slug']) ?>" style="color:inherit"><h3><?= e($m['title']) ?></h3><span class="link">Read →</span></a>
  <?php endforeach; ?></div>
</div></section>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
