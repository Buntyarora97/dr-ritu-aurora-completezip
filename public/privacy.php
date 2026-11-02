<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/views/public-header.php';
$locations = published('clinic_locations');
$sitePhone = (string)($locations[0]['phone1'] ?? '');
$siteEmail = (string)($locations[0]['email'] ?? '');
$siteTel = preg_replace('/[^0-9+]/', '', $sitePhone);
$clinicAddress = (string)($locations[0]['address'] ?? '');
?>
<section class="page-hero"><div class="container"><h1>Privacy Policy</h1><p>How Vision Plus Eye Centre and this website handle your information.</p></div></section>
<section class="section"><div class="container content-body" style="max-width:800px">
<p>This website collects personal information (name, contact details and appointment preferences) only when you voluntarily submit an appointment request or contact form. This information is used solely to respond to your enquiry, schedule your consultation and coordinate your care at Vision Plus Eye Centre.</p>
<h2>What we collect</h2>
<ul><li>Identity details: name and contact information you provide.</li><li>Appointment preferences: preferred clinic, date, time and the nature of your eye concern.</li><li>Communication consent: your agreement to be contacted regarding your request.</li></ul>
<h2>How we use it</h2>
<ul><li>To contact you and respond to appointment requests.</li><li>To maintain internal records of enquiries and their status.</li></ul>
<h2>Data security</h2>
<p>The website uses role-based access to limit administration functions. Before launch, the clinic should confirm the hosting provider, backup process, retention period, and any service providers that process submitted data.</p>
<h2>Your rights</h2>
<p>You may request access to, correction of, or deletion of your personal data using the <a href="<?= APP_URL ?>/contact.php">contact form</a><?php if ($siteEmail): ?> or by emailing <a href="mailto:<?= e($siteEmail) ?>"><?= e($siteEmail) ?></a><?php endif; ?>. Medical concerns submitted through general forms are limited to brief descriptions; please do not submit detailed medical files through this website.</p>
<h2>Contact</h2>
<p><?php if ($clinicAddress): ?><?= e($clinicAddress) ?><?php endif; ?><?php if ($siteEmail): ?> · <a href="mailto:<?= e($siteEmail) ?>"><?= e($siteEmail) ?></a><?php endif; ?><?php if ($sitePhone): ?> · <a href="tel:<?= e($siteTel) ?>"><?= e($sitePhone) ?></a><?php endif; ?><?php if (!$clinicAddress && !$siteEmail && !$sitePhone): ?>Contact details are being confirmed. Use the <a href="<?= APP_URL ?>/contact.php">contact form</a>.<?php endif; ?></p>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
