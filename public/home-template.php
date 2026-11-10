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
$homeFeatureTreatmentOrder = [
    '/cataract-surgery-noida/',
    '/lasik-surgery-noida/',
    '/pediatric-ophthalmologist-noida/',
];
$homeTreatmentItemsByUrl = [];
foreach ($homeTreatmentGroups as $items) {
    foreach ($items as $item) {
        $homeTreatmentItemsByUrl[(string)$item['url']] = $item;
    }
}
$homeFeatureTreatments = [];
foreach ($homeFeatureTreatmentOrder as $url) {
    if (isset($homeTreatmentItemsByUrl[$url])) {
        $homeFeatureTreatments[] = $homeTreatmentItemsByUrl[$url];
    }
}
$homeFeatureImages = [
    '/cataract-surgery-noida/' => [
        'src' => '/assets/images/eye-care-optics.webp',
        'alt' => 'Illustrative image of eye-care optics equipment',
    ],
    '/lasik-surgery-noida/' => [
        'src' => '/assets/images/adult-vision-care.webp',
        'alt' => 'Illustrative portrait of an adult wearing glasses',
    ],
    '/pediatric-ophthalmologist-noida/' => [
        'src' => '/assets/images/child-vision-care.webp',
        'alt' => 'Illustrative portrait of a child wearing glasses',
    ],
];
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
$homeFaqs = $docxPageFaqs;
$homeBookingParagraph = (string)($homeFind('Book a consultation with Dr. Ritu Aurora', 'paragraph')['text'] ?? '');
$homeReviewLine = (string)($homeFind('Book a consultation with Dr. Ritu Aurora', 'paragraph', 1)['text'] ?? '');
$homeArticleRoutes = [
    '/patient-guides/how-to-choose-a-cataract-surgeon-noida/',
    '/patient-guides/lasik-vs-icl-noida/',
    '/patient-guides/when-to-take-child-to-eye-doctor-noida/',
    '/patient-guides/when-glaucoma-needs-surgery/',
];
$homeArticlePages = [];
foreach (docx_site_pages() as $page) {
    if (is_array($page) && in_array((string)($page['route'] ?? ''), $homeArticleRoutes, true)) {
        $homeArticlePages[(string)$page['route']] = $page;
    }
}
$homeArticleImages = [
    '/patient-guides/how-to-choose-a-cataract-surgeon-noida/' => [
        'src' => '/assets/images/eye-clinic-consultation-with-document-1793612074385.webp',
        'alt' => 'Dr. Ritu Aurora discussing eye care with a patient',
    ],
    '/patient-guides/lasik-vs-icl-noida/' => [
        'src' => '/assets/images/friendly-eye-doctor-in-modern-clinic-1793612074386.webp',
        'alt' => 'Dr. Ritu Aurora at the eye examination workstation',
    ],
    '/patient-guides/when-to-take-child-to-eye-doctor-noida/' => [
        'src' => '/assets/images/paediatric-eye-examination-with-slit-lamp-1793612074388.webp',
        'alt' => 'Dr. Ritu Aurora examining a child at a slit lamp',
    ],
    '/patient-guides/when-glaucoma-needs-surgery/' => [
        'src' => '/assets/images/slit-lamp-eye-examination-1793612074389.webp',
        'alt' => 'Dr. Ritu Aurora examining a patient at a slit lamp',
    ],
];
$homeArticlePreviews = [];
foreach ($homeArticleRoutes as $route) {
    $page = $homeArticlePages[$route] ?? null;
    if (!is_array($page) || trim((string)($page['h1'] ?? '')) === '') {
        continue;
    }
    $homeArticlePreviews[] = [
        'route' => $route,
        'title' => (string)$page['h1'],
        'intro' => (string)($page['intro'] ?? ''),
        'image' => $homeArticleImages[$route],
    ];
}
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

  <section class="home-services-strip" id="services-strip" aria-labelledby="home-services-title">
    <div class="container home-services-container">
      <div class="home-services-heading">
        <h2 id="home-services-title">Our services</h2>
        <button class="home-services-toggle" type="button" data-services-toggle aria-pressed="false" aria-label="Pause automatic service movement" hidden>
          <svg viewBox="0 0 20 20" aria-hidden="true" focusable="false" data-services-pause-icon><path d="M7 4v12M13 4v12"></path></svg>
          <svg viewBox="0 0 20 20" aria-hidden="true" focusable="false" data-services-play-icon hidden><path d="m7 4 9 6-9 6z"></path></svg>
          <span data-services-toggle-label>Pause</span>
        </button>
      </div>
      <div class="home-services-marquee" data-services-marquee>
        <div class="home-services-viewport" data-services-viewport role="region" aria-label="Eye-care services" tabindex="0">
          <div class="home-services-track" data-services-track>
            <div class="home-services-group">
              <?php foreach ($homeTreatmentGroups as $serviceItems): ?>
                <?php foreach ($serviceItems as $service): ?>
                  <a class="home-service-link" href="<?= e($homeBaseUrl . $service['url']) ?>">
                    <span class="home-service-icon" aria-hidden="true">
                      <svg viewBox="0 0 24 24" focusable="false"><path d="M2.5 12s3.3-6.2 9.5-6.2 9.5 6.2 9.5 6.2-3.3 6.2-9.5 6.2S2.5 12 2.5 12Z"></path><circle cx="12" cy="12" r="2.7"></circle></svg>
                    </span>
                    <span><?= e($service['title']) ?></span>
                  </a>
                <?php endforeach; ?>
              <?php endforeach; ?>
            </div>
            <div class="home-services-group home-services-group-copy" aria-hidden="true">
              <?php foreach ($homeTreatmentGroups as $serviceItems): ?>
                <?php foreach ($serviceItems as $service): ?>
                  <a class="home-service-link" href="<?= e($homeBaseUrl . $service['url']) ?>" tabindex="-1">
                    <span class="home-service-icon" aria-hidden="true">
                      <svg viewBox="0 0 24 24" focusable="false"><path d="M2.5 12s3.3-6.2 9.5-6.2 9.5 6.2 9.5 6.2-3.3 6.2-9.5 6.2S2.5 12 2.5 12Z"></path><circle cx="12" cy="12" r="2.7"></circle></svg>
                    </span>
                    <span><?= e($service['title']) ?></span>
                  </a>
                <?php endforeach; ?>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <script>
    (() => {
      const strip = document.getElementById('services-strip');
      if (!strip) return;
      const track = strip.querySelector('[data-services-track]');
      const viewport = strip.querySelector('[data-services-viewport]');
      const button = strip.querySelector('[data-services-toggle]');
      const label = strip.querySelector('[data-services-toggle-label]');
      const pauseIcon = strip.querySelector('[data-services-pause-icon]');
      const playIcon = strip.querySelector('[data-services-play-icon]');
      if (!track || !viewport || !button || !label || !pauseIcon || !playIcon) return;
      if (typeof window.matchMedia !== 'function') return;

      const motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');
      let paused = motionPreference.matches;
      const syncControls = () => {
        strip.classList.add('is-enhanced');
        strip.classList.toggle('is-paused', paused);
        strip.classList.toggle('is-motion-opt-in', motionPreference.matches && !paused);
        button.setAttribute('aria-pressed', String(paused));
        button.setAttribute('aria-label', paused ? 'Resume automatic service movement' : 'Pause automatic service movement');
        label.textContent = paused ? 'Resume' : 'Pause';
        pauseIcon.hidden = paused;
        playIcon.hidden = !paused;
        button.hidden = false;
      };

      button.addEventListener('click', () => {
        paused = !paused;
        syncControls();
      });
      const onMotionPreferenceChange = (event) => {
        if (event.matches) paused = true;
        syncControls();
      };
      if (typeof motionPreference.addEventListener === 'function') {
        motionPreference.addEventListener('change', onMotionPreferenceChange);
      } else if (typeof motionPreference.addListener === 'function') {
        motionPreference.addListener(onMotionPreferenceChange);
      }
      syncControls();
    })();
  </script>

  <section class="section home-source-profile-section" id="doctor-profile">
    <div class="container">
      <div class="home-profile-layout">
        <div class="home-profile-visual">
          <figure class="home-profile-main-photo">
            <img src="<?= e($homeBaseUrl . '/assets/images/portrait-of-a-south-asian-female-doctor-1793612074389.webp') ?>"
                 alt="Dr. Ritu Aurora at Vision Plus Eye Centre" width="1024" height="1536" loading="eager" decoding="async">
          </figure>
          <figure class="home-profile-inset-photo">
            <img src="<?= e($homeBaseUrl . '/assets/images/eye-clinic-consultation-with-document-1793612074385.webp') ?>"
                 alt="Dr. Ritu Aurora consulting with a patient" width="1536" height="1024" loading="lazy" decoding="async">
          </figure>
        </div>
        <div class="home-profile-content">
          <h2 class="section-title"><?= e('Who is Dr. Ritu Aurora?') ?></h2>
          <div class="home-profile-copy">
            <?php foreach ($homeSection('Who is Dr. Ritu Aurora?') as $node): ?>
              <?php if (($node['type'] ?? '') === 'paragraph'): ?>
                <p><?= $homeVisibleText((string)($node['text'] ?? '')) ?></p>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
          <div class="home-profile-facts">
            <?php foreach ($homeGlanceRows as $row): ?>
              <div class="home-profile-fact">
                <strong><?= e((string)($row[0] ?? '')) ?></strong>
                <span><?= e((string)($row[1] ?? '')) ?></span>
              </div>
            <?php endforeach; ?>
          </div>
          <a class="home-profile-read-more" href="<?= e($homeBaseUrl . '/about-dr-ritu-aurora/') ?>">
            <span>Read more</span><span aria-hidden="true">→</span>
          </a>
        </div>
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
                <button class="home-topic-control home-topic-toggle" type="button" data-carousel-toggle aria-pressed="false" aria-label="Pause automatic movement">
                  <svg viewBox="0 0 20 20" aria-hidden="true" focusable="false" data-carousel-pause-icon><path d="M7 4v12M13 4v12"></path></svg>
                  <svg viewBox="0 0 20 20" aria-hidden="true" focusable="false" data-carousel-play-icon hidden><path d="m7 4 9 6-9 6z"></path></svg>
                  <span data-carousel-toggle-label>Pause</span>
                </button>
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

  <section class="section home-source-locations" id="locations">
    <div class="home-location-banner">
      <div class="home-location-copy">
        <h2 class="section-title"><?= e('Where in Noida does she see patients?') ?></h2>
        <div class="home-location-content">
          <p><?= e((string)($homeFind('Where in Noida does she see patients?', 'paragraph')['text'] ?? '')) ?></p>
          <p><?= e((string)($homeFind('Where in Noida does she see patients?', 'paragraph', 1)['text'] ?? '')) ?></p>
        </div>
        <div class="home-location-links">
          <?php foreach ($homeLocationItems as $item): ?>
            <a class="home-location-link" href="<?= e($homeBaseUrl . $item['url']) ?>">
              <span><?= e($item['title']) ?></span>
              <span class="home-location-link-arrow" aria-hidden="true">→</span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="home-location-photo">
        <img src="<?= e($homeBaseUrl . '/assets/images/slit-lamp-eye-examination-1793612074389.webp') ?>"
             alt="Dr. Ritu Aurora examining a patient at the slit lamp"
             width="1536" height="1024" loading="lazy" decoding="async">
      </div>
    </div>
  </section>

  <section class="section soft home-source-consult" id="consultation">
    <div class="container home-consult-layout">
      <div class="home-consult-content">
        <div class="home-consult-heading">
          <h2 class="section-title"><?= e('How does a consultation with Dr. Ritu Aurora work?') ?></h2>
          <p class="section-sub"><?= e((string)($homeFind('How does a consultation with Dr. Ritu Aurora work?', 'paragraph')['text'] ?? '')) ?></p>
        </div>
        <div class="home-consult-grid">
          <?php foreach ($homeConsultationSteps as $index => $step): ?>
            <article class="home-consult-card">
              <div class="home-consult-card-topline">
                <span class="home-consult-icon" aria-hidden="true">
                  <?php if ($index === 0): ?>
                    <svg viewBox="0 0 24 24" focusable="false"><path d="M4 5.5h16v11H9l-5 3v-14Z"></path><path d="M8 9h8M8 13h5"></path></svg>
                  <?php elseif ($index === 1): ?>
                    <svg viewBox="0 0 24 24" focusable="false"><path d="M2.8 12s3.2-6 9.2-6 9.2 6 9.2 6-3.2 6-9.2 6-9.2-6-9.2-6Z"></path><circle cx="12" cy="12" r="2.5"></circle></svg>
                  <?php elseif ($index === 2): ?>
                    <svg viewBox="0 0 24 24" focusable="false"><path d="M6 3.5h8l4 4v13H6z"></path><path d="M14 3.5v4h4M9 12h6M9 15.5h6"></path></svg>
                  <?php elseif ($index === 3): ?>
                    <svg viewBox="0 0 24 24" focusable="false"><circle cx="6" cy="12" r="2"></circle><circle cx="18" cy="6" r="2"></circle><circle cx="18" cy="18" r="2"></circle><path d="M8 12h4l4-5M12 12l4 5"></path></svg>
                  <?php else: ?>
                    <svg viewBox="0 0 24 24" focusable="false"><path d="M6 4h12v17H6zM9 4V2.5h6V4M9 9h6M9 13h6M9 17h3"></path></svg>
                  <?php endif; ?>
                </span>
                <span class="home-consult-step-number" aria-hidden="true"><?= e(sprintf('%02d', (int)$index + 1)) ?></span>
              </div>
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
      <div class="home-consult-visual">
        <figure class="home-consult-photo-main">
          <img src="<?= e($homeBaseUrl . '/assets/images/eye-clinic-consultation-with-document-1793612074385.webp') ?>"
               alt="Dr. Ritu Aurora consulting with a patient"
               width="1536" height="1024" loading="lazy" decoding="async">
        </figure>
        <figure class="home-consult-photo-inset">
          <img src="<?= e($homeBaseUrl . '/assets/images/paediatric-eye-examination-with-slit-lamp-1793612074388.webp') ?>"
               alt="Dr. Ritu Aurora examining a child at a slit lamp"
               width="1536" height="1024" loading="lazy" decoding="async">
        </figure>
      </div>
    </div>
  </section>

  <section class="section home-source-training" id="training">
    <div class="container">
      <div class="center home-source-heading">
        <h2 class="section-title"><?= e('Where did she train?') ?></h2>
      </div>
      <div class="home-training-layout">
        <figure class="home-training-video">
          <img
            src="<?= e($homeBaseUrl . '/assets/images/friendly-eye-doctor-in-modern-clinic-1793612074386.webp') ?>"
            alt="Dr. Ritu Aurora at Vision Plus Eye Centre"
            width="1536" height="1024" loading="lazy" decoding="async">
          <figcaption class="home-training-video-label">Video coming soon</figcaption>
        </figure>
        <?php if ($homeTrainingRows): ?>
          <div class="home-training-table-wrap">
            <table class="home-training-table">
              <thead>
                <tr><?php foreach (($homeTrainingRows[0] ?? []) as $cell): ?><th scope="col"><?= e((string)$cell) ?></th><?php endforeach; ?></tr>
              </thead>
              <tbody>
                <?php foreach (array_slice($homeTrainingRows, 1) as $row): ?>
                    <tr>
                      <?php foreach ($row as $columnIndex => $cell): ?>
                        <td data-label="<?= e((string)(($homeTrainingRows[0] ?? [])[$columnIndex] ?? '')) ?>"><?= e((string)$cell) ?></td>
                      <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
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
      <div class="home-name-feature-strip">
        <div class="home-name-feature-meta"><span>Illustrative images</span></div>
        <div class="home-name-feature-grid">
          <?php foreach ($homeFeatureTreatments as $item): $image = $homeFeatureImages[$item['url']]; ?>
            <article class="home-name-feature-card">
              <div class="home-name-feature-copy">
                <h3><?= e($item['title']) ?></h3>
                <p><?= e($item['description']) ?></p>
                <a class="home-name-feature-link" href="<?= e($homeBaseUrl . $item['url']) ?>">
                  <span>Read more</span><span aria-hidden="true">→</span>
                </a>
              </div>
              <div class="home-name-feature-image">
                <img src="<?= e($homeBaseUrl . $image['src']) ?>" alt="<?= e($image['alt']) ?>" width="640" height="640" loading="lazy" decoding="async">
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <?php if ($homeArticlePreviews): ?>
    <section class="section home-source-articles" id="home-articles" aria-labelledby="home-articles-title">
      <div class="container home-articles-container">
        <div class="home-articles-heading">
          <h2 class="section-title" id="home-articles-title"><?= e('Blog & patient guides') ?></h2>
        </div>
        <div class="home-articles-layout">
          <?php $homeFeaturedArticle = $homeArticlePreviews[0]; ?>
          <a class="home-article-feature" href="<?= e($homeBaseUrl . $homeFeaturedArticle['route']) ?>">
            <span class="home-article-feature-image">
              <img src="<?= e($homeBaseUrl . $homeFeaturedArticle['image']['src']) ?>"
                   alt="<?= e($homeFeaturedArticle['image']['alt']) ?>"
                   width="1536" height="1024" loading="lazy" decoding="async">
            </span>
            <span class="home-article-feature-copy">
              <strong><?= e($homeFeaturedArticle['title']) ?></strong>
              <?php if ($homeFeaturedArticle['intro'] !== ''): ?>
                <span class="home-article-feature-intro"><?= e($homeFeaturedArticle['intro']) ?></span>
              <?php endif; ?>
              <span class="home-article-open" aria-hidden="true">→</span>
            </span>
          </a>
          <div class="home-article-list">
            <?php foreach (array_slice($homeArticlePreviews, 1) as $article): ?>
              <a class="home-article-row" href="<?= e($homeBaseUrl . $article['route']) ?>">
                <span class="home-article-row-image">
                  <img src="<?= e($homeBaseUrl . $article['image']['src']) ?>"
                       alt="<?= e($article['image']['alt']) ?>"
                       width="1536" height="1024" loading="lazy" decoding="async">
                </span>
                <span class="home-article-row-copy">
                  <strong><?= e($article['title']) ?></strong>
                  <span class="home-article-row-arrow" aria-hidden="true">→</span>
                </span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="home-articles-footer">
          <a class="home-articles-all" href="<?= e($homeBaseUrl . '/patient-guides/') ?>">View all blogs <span aria-hidden="true">→</span></a>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php if ($homeFaqs): ?>
    <section class="section home-source-faq" id="home-faq" aria-labelledby="home-faq-title">
      <div class="container">
        <div class="center home-source-heading">
          <h2 class="section-title" id="home-faq-title"><?= e('Frequently asked questions') ?></h2>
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
