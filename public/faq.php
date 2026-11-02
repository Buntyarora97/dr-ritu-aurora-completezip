<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/views/public-header.php';
$faqs = faqs_for('general');
$apptFaqs = faqs_for('appointment');
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / FAQs</div>
  <h1>Frequently Asked Questions</h1><p>Answers about appointments, cataract evaluation, lens selection, LASIK eligibility and follow-up care.</p>
</div></section>
<section class="section"><div class="container" style="max-width:820px">
  <h2 class="section-title" style="margin-bottom:24px">Eye Care Questions</h2>
  <div class="faq"><?php foreach ($faqs as $f): ?><details><summary><?= e($f['question']) ?></summary><div class="faq-a"><?= e($f['answer']) ?></div></details><?php endforeach; ?></div>
  <h2 class="section-title" style="margin:40px 0 24px">Appointment Questions</h2>
  <div class="faq"><?php foreach ($apptFaqs as $f): ?><details><summary><?= e($f['question']) ?></summary><div class="faq-a"><?= e($f['answer']) ?></div></details><?php endforeach; ?></div>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
