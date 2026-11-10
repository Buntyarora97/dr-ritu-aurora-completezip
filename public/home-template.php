<?php
declare(strict_types=1);

if (!defined('DOCX_HOME_RENDER')) {
    http_response_code(404);
    exit;
}

$useLongFormStyles = false;
$homeNodes = is_array($docxPage['nodes'] ?? null) ? $docxPage['nodes'] : [];
$homeBaseUrl = rtrim(APP_URL, '/');
$homeSections = [];
$homeActiveSection = null;
$homeTopNote = '';

foreach ($homeNodes as $homeNode) {
    if (($homeNode['type'] ?? '') === 'heading' && (int)($homeNode['level'] ?? 0) === 2) {
        $homeActiveSection = (string)($homeNode['text'] ?? '');
        $homeSections[$homeActiveSection] = [];
        continue;
    }
    if ($homeActiveSection === null) {
        if (($homeNode['type'] ?? '') === 'paragraph' && $homeTopNote === '') {
            $homeTopNote = (string)($homeNode['text'] ?? '');
        }
        continue;
    }
    $homeSections[$homeActiveSection][] = $homeNode;
}

$homeSection = static fn(string $title): array => $homeSections[$title] ?? [];
$homeFind = static function (string $title, string $type, int $offset = 0) use ($homeSection): ?array {
    $found = array_values(array_filter(
        $homeSection($title),
        static fn(array $node): bool => ($node['type'] ?? '') === $type
    ));
    return $found[$offset] ?? null;
};
$homeGlanceRows = $homeFind('Dr. Ritu Aurora at a glance', 'table')['rows'] ?? [];
$homeTreatmentNodes = $homeSection('What does Dr. Ritu Aurora treat?');
$homeTreatmentGroups = [];
$homeTreatmentGroup = null;
foreach ($homeTreatmentNodes as $node) {
    if (($node['type'] ?? '') === 'heading' && (int)($node['level'] ?? 0) === 3) {
        $homeTreatmentGroup = (string)($node['text'] ?? '');
        $homeTreatmentGroups[$homeTreatmentGroup] = [];
    } elseif (($node['type'] ?? '') === 'list' && is_array($node['items'] ?? null) && $homeTreatmentGroup !== null) {
        foreach ($node['items'] as $item) {
            if (preg_match('~^(.+?)\s+\((/[^()\s]+/)\):\s*(.*)$~u', (string)$item, $match) === 1) {
                $homeTreatmentGroups[$homeTreatmentGroup][] = [
                    'title' => trim($match[1]),
                    'url' => trim($match[2]),
                    'description' => trim($match[3]),
                ];
            }
        }
    }
}
$homeTreatmentImage = static function (string $text): array {
    $search = mb_strtolower($text, 'UTF-8');
    $photos = [
        'squint' => ['src' => '/assets/images/clinical-eye-examination-in-progress-1793612074379.webp', 'alt' => 'Dr. Ritu Aurora carrying out a clinical eye examination', 'position' => 'center 30%'],
        'lazy eye' => ['src' => '/assets/images/slit-lamp-eye-examination-1793612074389.webp', 'alt' => 'Dr. Ritu Aurora examining a patient at the slit lamp', 'position' => 'center 45%'],
        'myopia' => ['src' => '/assets/images/eye-clinic-consultation-with-document-1793612074385.webp', 'alt' => 'Dr. Ritu Aurora discussing eye care with a patient', 'position' => 'center 45%'],
        'child' => ['src' => '/assets/images/paediatric-eye-examination-with-slit-lamp-1793612074388.webp', 'alt' => 'Paediatric eye examination at the clinic'],
        'paediatric' => ['src' => '/assets/images/paediatric-eye-examination-with-slit-lamp-1793612074388.webp', 'alt' => 'Paediatric eye examination at the clinic'],
        'glaucoma' => ['src' => '/assets/images/slit-lamp-eye-examination-1793612074389.webp', 'alt' => 'Dr. Ritu Aurora examining a patient at the slit lamp', 'position' => 'center 35%'],
        'dry eye' => ['src' => '/assets/images/eye-clinic-consultation-with-document-1793612074385.webp', 'alt' => 'Dr. Ritu Aurora consulting with a patient', 'position' => 'center 35%'],
        'pterygium' => ['src' => '/assets/images/focused-ophthalmologist-in-clinical-exam-room-1793612074386.webp', 'alt' => 'Dr. Ritu Aurora using clinical examination equipment', 'position' => 'center 18%'],
        'check-up' => ['src' => '/assets/images/friendly-eye-doctor-in-modern-clinic-1793612074386.webp', 'alt' => 'Dr. Ritu Aurora at the eye examination workstation', 'position' => 'center 30%'],
        'refractive' => ['src' => '/assets/images/focused-ophthalmologist-in-clinical-exam-room-1793612074386.webp', 'alt' => 'Dr. Ritu Aurora using clinical eye-examination equipment', 'position' => 'center 18%'],
        'lasik' => ['src' => '/assets/images/friendly-eye-doctor-in-modern-clinic-1793612074386.webp', 'alt' => 'Dr. Ritu Aurora at the eye clinic', 'position' => 'center 48%'],
        'icl' => ['src' => '/assets/images/eye-clinic-consultation-with-document-1793612074385.webp', 'alt' => 'Dr. Ritu Aurora discussing eye care with a patient', 'position' => 'center 45%'],
        'chashma' => ['src' => '/assets/images/slit-lamp-eye-examination-1793612074389.webp', 'alt' => 'Dr. Ritu Aurora examining a patient at the slit lamp', 'position' => 'center 45%'],
        'glasses' => ['src' => '/assets/images/slit-lamp-eye-examination-1793612074389.webp', 'alt' => 'Dr. Ritu Aurora examining a patient at the slit lamp', 'position' => 'center 45%'],
        'phaco' => ['src' => '/assets/images/slit-lamp-eye-examination-1793612074389.webp', 'alt' => 'Slit-lamp eye examination'],
        'complicated' => ['src' => '/assets/images/ophthalmologist-with-magnifying-loupe-1793612074387.webp', 'alt' => 'Ophthalmologist using magnifying examination equipment', 'position' => 'center 40%'],
        'premium lens' => ['src' => '/assets/images/optometrist-portrait-in-clinical-office-1793612074387.webp', 'alt' => 'Dr. Ritu Aurora in her clinical office', 'position' => 'center 18%'],
        'secondary' => ['src' => '/assets/images/professional-eye-clinic-examination-room-1793612074389.webp', 'alt' => 'Professional eye clinic examination room', 'position' => 'center 12%'],
        'cataract' => ['src' => '/assets/images/eye-clinic-consultation-with-document-1793612074385.webp', 'alt' => 'Eye clinic consultation with a patient'],
        'motiyabind' => ['src' => '/assets/images/friendly-eye-doctor-in-modern-clinic-1793612074386.webp', 'alt' => 'Dr. Ritu Aurora at the eye clinic', 'position' => 'center 35%'],
        'default' => ['src' => '/assets/images/friendly-eye-doctor-in-modern-clinic-1793612074386.webp', 'alt' => 'Eye doctor at the clinic'],
    ];
    foreach (array_slice($photos, 0, -1, true) as $keyword => $photo) {
        if (str_contains($search, $keyword)) {
            return $photo;
        }
    }
    return $photos['default'];
};
$homeLocationList = $homeFind('Where in Noida does she see patients?', 'list')['items'] ?? [];
$homeLocationItems = [];
foreach ($homeLocationList as $item) {
    if (preg_match('~^(.+?)\s+\((/[^()\s]+/)\)$~u', (string)$item, $match) === 1) {
        $homeLocationItems[] = ['title' => trim($match[1]), 'url' => trim($match[2])];
    }
}
$homeConsultationSteps = [];
foreach ($homeSection('How does a consultation with Dr. Ritu Aurora work?') as $node) {
    if (($node['type'] ?? '') !== 'paragraph') {
        continue;
    }
    $text = (string)($node['text'] ?? '');
    if (preg_match('/^\d+\.\s*(.+?)\.\s+(.*)$/u', $text, $match) === 1) {
        $homeConsultationSteps[] = ['title' => trim($match[1]) . '.', 'text' => trim($match[2])];
    }
}
$homeTrainingRows = $homeFind('Where did she train?', 'table')['rows'] ?? [];
$homeTeachingParagraph = (string)($homeFind('Teaching and community work', 'paragraph')['text'] ?? '');
$homeIdentityParagraph = (string)($homeFind('Dr. Ritu Aurora or Dr. Ritu Arora?', 'paragraph')['text'] ?? '');
$homeFaqs = $docxPageFaqs;
$homeBookingParagraph = (string)($homeFind('Book a consultation with Dr. Ritu Aurora', 'paragraph')['text'] ?? '');
$homeReviewLine = (string)($homeFind('Book a consultation with Dr. Ritu Aurora', 'paragraph', 1)['text'] ?? '');
$homeKeywords = array_filter(array_merge(
    [trim((string)($docxPage['primaryKeyword'] ?? ''))],
    array_map('trim', explode(';', (string)($docxPage['secondaryKeywords'] ?? '')))
));
$seoKeywords = implode(', ', $homeKeywords);
$pageStructuredType = 'ProfilePage';
$pageFaqSchemaItems = array_map(static fn(array $faq): array => [
    'question' => docx_schema_plain_text((string)$faq['question']),
    'answer' => docx_schema_plain_text((string)$faq['answer']),
], $homeFaqs);
$pageNoindex = false;
$docxHeroImage = docx_page_hero_image($docxPage);

$homeVisibleText = static function (string $text): string {
    $text = preg_replace('~\s*\((?:/[a-z0-9-]+(?:/[a-z0-9-]+)*/|tel:\+?[0-9]+|https?://[^()\s]+)\)~iu', '', $text) ?? $text;
    return e(trim($text));
};
$homeContactLine = static function (string $text) use ($homeBaseUrl): string {
    $text = preg_replace('~\s*\(tel:\+?[0-9]+\)~i', '', $text) ?? $text;
    $text = e($text);
    $text = str_replace(
        '+91 8800313134',
        '<a href="tel:+918800313134">+91 8800313134</a>',
        $text
    );
    $text = str_replace(
        '+91 9717417417',
        '<a href="tel:+919717417417">+91 9717417417</a>',
        $text
    );
    $text = str_replace(
        'wecare@visionplus.net.in',
        '<a href="mailto:wecare@visionplus.net.in">wecare@visionplus.net.in</a>',
        $text
    );
    $text = str_replace(
        'Vision Plus Eye Centre (https://visionplus.net.in)',
        '<a href="https://visionplus.net.in/" target="_blank" rel="noopener noreferrer">Vision Plus Eye Centre</a>',
        $text
    );
    return $text;
};

require dirname(__DIR__) . '/app/views/public-header.php';
?>
<main class="vp-home home-from-source">
  <section class="hero home-source-hero">
    <div class="container hero-grid">
      <div class="hero-copy">
        <span class="eyebrow">Cataract and Refractive Surgeon in Noida</span>
        <h1><?= e((string)($docxPage['h1'] ?? '')) ?></h1>
        <p class="lead"><?= e((string)($docxPage['intro'] ?? '')) ?></p>
        <div class="hero-actions">
          <a class="btn btn-primary" href="<?= e(visionplus_booking_url('home')) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="home">Book a consultation</a>
        </div>
        <p class="home-source-contact"><a href="https://wa.me/918800313134" target="_blank" rel="noopener noreferrer">Call or WhatsApp +91 8800313134</a> | <a href="<?= e($homeBaseUrl . '/contact-dr-ritu-aurora-noida/') ?>">Contact page</a></p>
      </div>
      <div class="hero-photo">
        <div class="frame">
          <img src="<?= e($homeBaseUrl . (string)($docxHeroImage['src'] ?? '')) ?>"
               alt="<?= e((string)($docxHeroImage['alt'] ?? 'Dr. Ritu Aurora at Vision Plus Eye Centre, Noida')) ?>"
               width="720" height="760" fetchpriority="high">
        </div>
        <div class="badge">
          <span class="ic" aria-hidden="true">VP</span>
          <span><strong>Vision Plus Eye Centre</strong><span>Noida</span></span>
        </div>
      </div>
    </div>
  </section>

  <section class="qual-strip home-source-proof" aria-labelledby="home-glance-title">
    <div class="container home-source-proof-grid">
      <h2 id="home-glance-title">Dr. Ritu Aurora at a glance</h2>
      <?php foreach ($homeGlanceRows as $row): ?>
        <div class="q"><strong><?= e((string)($row[0] ?? '')) ?></strong><span><?= e((string)($row[1] ?? '')) ?></span></div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="section">
    <div class="container split home-source-profile">
      <div>
        <h2 class="section-title"><?= e('Who is Dr. Ritu Aurora?') ?></h2>
        <?php foreach ($homeSection('Who is Dr. Ritu Aurora?') as $node): ?>
          <?php if (($node['type'] ?? '') === 'paragraph'): ?>
            <p><?= $homeVisibleText((string)($node['text'] ?? '')) ?></p>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
      <div class="home-source-profile-image">
        <img src="<?= e($homeBaseUrl . '/assets/images/portrait-of-a-south-asian-female-doctor-1793612074389.webp') ?>"
             alt="Dr. Ritu Aurora at Vision Plus Eye Centre" width="1024" height="1536" loading="eager" decoding="async">
      </div>
    </div>
  </section>

  <section class="section soft home-source-treatments" id="treatments">
    <div class="container">
      <div class="center home-source-heading">
        <h2 class="section-title"><?= e('What does Dr. Ritu Aurora treat?') ?></h2>
        <p class="section-sub"><?= e((string)($homeFind('What does Dr. Ritu Aurora treat?', 'paragraph')['text'] ?? '')) ?></p>
      </div>
      <div class="home-topic-groups">
        <?php foreach ($homeTreatmentGroups as $groupTitle => $items): ?>
          <section class="home-topic-group" aria-label="<?= e($groupTitle) ?>">
            <div class="home-topic-group-heading">
              <h3><?= e($groupTitle) ?></h3>
              <div class="home-topic-controls" aria-label="<?= e($groupTitle) ?> carousel controls">
                <button class="home-topic-control" type="button" data-carousel-prev aria-label="Previous topics">‹</button>
                <button class="home-topic-control" type="button" data-carousel-next aria-label="Next topics">›</button>
              </div>
            </div>
            <div class="home-topic-carousel" data-home-carousel role="region" aria-roledescription="carousel" aria-label="<?= e($groupTitle) ?> topics" tabindex="0">
              <div class="home-topic-track">
                <?php foreach ($items as $item): $photo = $homeTreatmentImage((string)$item['title']); ?>
                  <a class="home-topic-card" href="<?= e($homeBaseUrl . $item['url']) ?>">
                  <img class="home-topic-image" src="<?= e($homeBaseUrl . $photo['src']) ?>" alt="<?= e($photo['alt']) ?>" style="object-position: <?= e($photo['position'] ?? 'center 50%') ?>" loading="lazy" decoding="async">
                    <div class="home-topic-copy">
                      <span><?= e($item['title']) ?>:</span>
                      <p><?= e($item['description']) ?></p>
                      <span class="home-topic-arrow" aria-hidden="true">→</span>
                    </div>
                  </a>
                <?php endforeach; ?>
              </div>
            </div>
          </section>
        <?php endforeach; ?>
      </div>
      <?php
        $homeRetinaText = (string)($homeFind('What does Dr. Ritu Aurora treat?', 'paragraph', 1)['text'] ?? '');
        $homeRetinaText = str_replace('(https://drajayaurora.com)', '', $homeRetinaText);
        $homeRetinaText = preg_replace('/\s+,/u', ',', $homeRetinaText) ?? $homeRetinaText;
        $homeRetinaText = str_replace(
            'Dr. Ritu&#039;s colleague Dr. Ajay Aurora',
            'Dr. Ritu&#039;s colleague <a href="https://drajayaurora.com/" target="_blank" rel="noopener noreferrer">Dr. Ajay Aurora</a>',
            e($homeRetinaText)
        );
      ?>
      <?php if ($homeRetinaText !== ''): ?><p class="home-source-note"><?= $homeRetinaText ?></p><?php endif; ?>
    </div>
  </section>

  <section class="section home-source-locations">
    <div class="container">
      <div class="center home-source-heading">
        <h2 class="section-title"><?= e('Where in Noida does she see patients?') ?></h2>
        <p class="section-sub"><?= $homeVisibleText((string)($homeFind('Where in Noida does she see patients?', 'paragraph')['text'] ?? '')) ?></p>
      </div>
      <div class="home-location-grid">
        <?php foreach ($homeLocationItems as $item): ?>
          <a class="home-location-card" href="<?= e($homeBaseUrl . $item['url']) ?>">
            <span><?= e($item['title']) ?></span>
            <span class="home-topic-arrow" aria-hidden="true">→</span>
          </a>
        <?php endforeach; ?>
      </div>
      <?php $homeLocalContext = (string)($homeFind('Where in Noida does she see patients?', 'paragraph', 1)['text'] ?? ''); ?>
      <?php if ($homeLocalContext !== ''): ?><p class="home-source-note"><?= $homeVisibleText($homeLocalContext) ?></p><?php endif; ?>
    </div>
  </section>

  <section class="section soft home-source-consult">
    <div class="container">
      <div class="center home-source-heading">
        <h2 class="section-title"><?= e('How does a consultation with Dr. Ritu Aurora work?') ?></h2>
        <p class="section-sub"><?= e((string)($homeFind('How does a consultation with Dr. Ritu Aurora work?', 'paragraph')['text'] ?? '')) ?></p>
      </div>
      <div class="home-consult-grid">
        <?php foreach ($homeConsultationSteps as $index => $step): ?>
          <article class="home-consult-card">
            <span class="home-consult-number"><?= e((string)($index + 1)) ?>.</span>
            <h3><?= e($step['title']) ?></h3>
            <p><?= e($step['text']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
      <p class="home-source-note">
        Want another view on advice you have already been given?
        <a href="<?= e($homeBaseUrl . '/second-opinion-eye-surgery-noida/') ?>">See the second opinion page</a>.
      </p>
    </div>
  </section>

  <section class="section home-source-training" id="training">
    <div class="container">
      <div class="center home-source-heading">
        <h2 class="section-title"><?= e('Where did she train?') ?></h2>
      </div>
      <?php
        $homeTrainingHeaders = array_values($homeTrainingRows[0] ?? []);
        $homeTrainingEntries = array_slice($homeTrainingRows, 1);
      ?>
      <?php if ($homeTrainingEntries): ?>
        <ol class="home-training-timeline">
          <?php foreach ($homeTrainingEntries as $row): $row = array_values($row); ?>
            <li class="home-training-entry">
              <div class="home-training-year"><?= e((string)($row[0] ?? '')) ?></div>
              <article class="home-training-record">
                <?php foreach (array_slice($row, 1, null, true) as $column => $cell): ?>
                  <?php if ((string)$cell !== ''): ?>
                    <div class="home-training-detail">
                      <?php if (isset($homeTrainingHeaders[$column])): ?>
                        <span class="home-training-label"><?= e((string)$homeTrainingHeaders[$column]) ?></span>
                      <?php endif; ?>
                      <span class="home-training-value"><?= e((string)$cell) ?></span>
                    </div>
                  <?php endif; ?>
                <?php endforeach; ?>
              </article>
            </li>
          <?php endforeach; ?>
        </ol>
      <?php endif; ?>
    </div>
  </section>

  <section class="section soft home-source-community" id="teaching-community">
    <div class="container">
      <article class="home-source-community-card">
        <h2 class="section-title"><?= e('Teaching and community work') ?></h2>
        <p><?= $homeVisibleText($homeTeachingParagraph) ?></p>
      </article>
    </div>
  </section>

  <section class="section home-source-identity-section" id="name-clarification">
    <div class="container">
      <article class="card home-source-identity">
        <h2><?= e('Dr. Ritu Aurora or Dr. Ritu Arora?') ?></h2>
        <p><?= $homeVisibleText($homeIdentityParagraph) ?></p>
      </article>
    </div>
  </section>

  <?php if ($homeFaqs): ?>
    <section class="section home-source-faq">
      <div class="container" style="max-width:900px">
        <div class="center home-source-heading">
          <h2 class="section-title"><?= e('Frequently asked questions') ?></h2>
        </div>
        <div class="faq">
          <?php foreach ($homeFaqs as $faq): ?>
            <details>
              <summary><?= e((string)$faq['question']) ?></summary>
              <div class="faq-a"><p><?= $homeContactLine((string)$faq['answer']) ?></p></div>
            </details>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <section class="section">
    <div class="container">
      <div class="band home-source-booking">
        <div>
          <h2><?= e('Book a consultation with Dr. Ritu Aurora') ?></h2>
          <p><?= $homeContactLine($homeBookingParagraph) ?></p>
        </div>
        <div class="home-booking-actions">
          <a class="btn btn-gold" href="<?= e(visionplus_booking_url('home-bottom')) ?>" target="_blank" rel="noopener noreferrer" data-track-event="booking_start" data-track-source="home-bottom">Book a consultation</a>
          <a class="btn btn-outline" href="tel:+918800313134">Call or WhatsApp +91 8800313134</a>
        </div>
      </div>
      <?php if ($homeReviewLine !== ''): ?><p class="home-review-line"><?= e($homeReviewLine) ?></p><?php endif; ?>
    </div>
  </section>
</main>
<script src="<?= e($homeBaseUrl) ?>/assets/js/home-treatment-carousel.js" defer></script>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
