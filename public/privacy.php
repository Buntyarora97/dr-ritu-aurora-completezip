<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/db.php';
require_once dirname(__DIR__) . '/app/core/functions.php';
$legalApproved = setting('legal_content_approved') === '1';
$pageNoindex = !$legalApproved;
$seoTitle = $legalApproved ? 'Privacy Policy | Dr. Ritu Aurora' : 'Privacy policy review draft | Dr. Ritu Aurora';
$seoDescription = $legalApproved
    ? 'How this website collects and uses your information, including appointment enquiries submitted to Vision Plus Eye Centre.'
    : 'Privacy information for this website; clinic and legal review is required before publication.';
require_once dirname(__DIR__) . '/app/views/public-header.php';
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Privacy Policy</div>
  <h1>Privacy Policy</h1>
  <?php if (!$legalApproved): ?><p>This draft must be reviewed and approved by Vision Plus Eye Centre before publication.</p><?php endif; ?>
</div></section>
<section class="section"><div class="container content-body" style="max-width:850px">
  <h2>How this website handles information</h2>
  <p>This website does not collect appointment enquiries through a local form. Selecting a booking link opens the Vision Plus Eye Centre appointment system and includes source-attribution parameters. The clinic’s system handles any details entered there under its own privacy terms.</p>
  <p>Please do not send medical records or detailed health information through general website links or email.</p>

  <h2>Cookies and technical data</h2>
  <p>The application may use an essential session cookie for security and basic site operation. No analytics or advertising tracker is configured in this website code. The hosting provider may process technical access logs as part of operating the service; the clinic must confirm its provider, retention period and any additional services before launch.</p>

  <h2>Information shared with Vision Plus</h2>
  <p>When you follow a booking link, the destination is <a href="https://visionplus.net.in/appointment.php" target="_blank" rel="noopener noreferrer">Vision Plus Eye Centre’s appointment system</a>. UTM parameters identify the referral source; this site does not transmit form answers or medical records.</p>
  <p>Read the <a href="https://visionplus.net.in/privacy.php" target="_blank" rel="noopener noreferrer">Vision Plus privacy policy</a> for how information entered on its website is handled.</p>

  <h2>Your choices and contact</h2>
  <p>For questions about information submitted through Vision Plus, contact the clinic at <a href="mailto:wecare@visionplus.net.in">wecare@visionplus.net.in</a> or call <a href="tel:+918800313134">+91-8800313134</a>.</p>
  <?php if (!$legalApproved): ?><div class="card" style="border-left:5px solid var(--gold);margin-top:24px"><strong>Legal review pending</strong><p style="margin:8px 0 0">The clinic must confirm data retention, hosting and service providers, cookies, user-rights handling and required notices before this policy is published.</p></div><?php endif; ?>
</div></section>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
