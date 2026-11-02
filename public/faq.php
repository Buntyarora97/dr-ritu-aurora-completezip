<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/views/public-header.php';
$faqs = faqs_for('general');
$apptFaqs = faqs_for('appointment');
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / FAQs</div>
  <h1>Frequently Asked Questions</h1><p>Clinic-approved answers are shown after medical review and source verification.</p>
</div></section>
<section class="section"><div class="container" style="max-width:820px">
  <h2 class="section-title" style="margin-bottom:24px">Eye Care Questions</h2>
  <div class="faq"><?php if ($faqs): foreach ($faqs as $f): ?><details><summary><?= e($f['question']) ?></summary><div class="faq-a"><?= e($f['answer']) ?></div></details><?php endforeach; else: ?><p class="empty-state">Eye-care answers are being prepared for clinical review.</p><?php endif; ?></div>
  <h2 class="section-title" style="margin:40px 0 24px">Appointment Questions</h2>
  <div class="faq"><?php if ($apptFaqs): foreach ($apptFaqs as $f): ?><details><summary><?= e($f['question']) ?></summary><div class="faq-a"><?= e($f['answer']) ?></div></details><?php endforeach; else: ?><p class="empty-state">Appointment answers are being prepared for clinic review.</p><?php endif; ?></div>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
