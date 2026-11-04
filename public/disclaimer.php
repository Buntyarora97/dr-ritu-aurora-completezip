<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
$legalApproved = setting('legal_content_approved') === '1';
$pageNoindex = !$legalApproved;
$seoTitle = $legalApproved ? 'Medical Disclaimer | Dr. Ritu Aurora' : 'Medical disclaimer review draft | Dr. Ritu Aurora';
$seoDescription = $legalApproved
    ? 'Information on this website is educational and does not replace a consultation. Read the full medical disclaimer and review policy.'
    : 'Educational-use and emergency information. Clinic and legal review is required before publication.';
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero"><div class="container"><h1>Medical Disclaimer</h1><p>Important information about the content on this website.</p></div></section>
<section class="section"><div class="container content-body" style="max-width:800px">
<p>The content on this website — including treatment descriptions, condition information and articles — is provided for general educational purposes only. It is not a substitute for professional medical advice, diagnosis or treatment, and it may not apply to your individual situation.</p>
<h2>No guarantees</h2>
<ul><li>Individual care and expected outcomes depend on a clinician's assessment.</li><li>No treatment outcome can be guaranteed.</li><li>Discuss benefits, risks and alternatives with a qualified clinician before making a medical decision.</li></ul>
<h2>Emergencies</h2>
<p>This website is not an emergency service. If you need urgent medical attention, contact local emergency services or seek urgent care.</p>
<h2>Advice</h2>
<p>Always seek the advice of a qualified ophthalmologist with any questions you may have regarding a medical condition. Never disregard professional medical advice because of something you have read on this website.</p>
<h2>Review and update policy</h2>
<p>Clinical information must be reviewed by an authorised medical reviewer before publication and updated when the underlying guidance or clinic services change. The clinic must approve the reviewer name and review date shown on each page.</p>
<h2>Advertising-rule statement</h2>
<p>This website is informational and does not guarantee outcomes, promise that a procedure is suitable for you, or replace a personal consultation. Treatment availability and suitability must be confirmed by the clinic and treating clinician.</p>
<?php if (!$legalApproved): ?><div class="card" style="border-left:5px solid var(--gold);margin-top:24px"><strong>Legal review pending</strong><p style="margin:8px 0 0">The clinic must approve emergency wording, review dates and applicable advertising language before launch.</p></div><?php endif; ?>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
