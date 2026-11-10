<?php
declare(strict_types=1);
$pageNoindex = true;
$pageNeedsClinicalReview = true;
$profilePageKey = 'gallery';
require_once dirname(__DIR__) . '/app/views/public-header.php';
$images = published('galleries');
$providedImages = [
    ['file' => 'friendly-eye-doctor-in-modern-clinic-1793612074386.webp', 'width' => 1536, 'height' => 1024, 'alt' => 'Dr. Ritu Aurora at Vision Plus Eye Centre', 'title' => 'Dr. Ritu Aurora', 'caption' => 'Dr. Ritu Aurora at the clinic.'],
    ['file' => 'portrait-of-a-south-asian-female-doctor-1793612074389.webp', 'width' => 1024, 'height' => 1536, 'alt' => 'Portrait of Dr. Ritu Aurora at the clinic', 'title' => 'Doctor Portrait', 'caption' => 'Dr. Ritu Aurora at Vision Plus Eye Centre.'],
    ['file' => 'eye-clinic-consultation-with-document-1793612074385.webp', 'width' => 1536, 'height' => 1024, 'alt' => 'Dr. Ritu Aurora speaking with a patient during an eye-care consultation', 'title' => 'Patient Consultation', 'caption' => 'A one-to-one conversation about eye-care questions and next steps.'],
    ['file' => 'clinical-eye-examination-in-progress-1793612074379.webp', 'width' => 1024, 'height' => 1536, 'alt' => 'Eye examination taking place at Vision Plus Eye Centre', 'title' => 'Clinical Eye Examination', 'caption' => 'An examination in progress in the clinic.'],
    ['file' => 'focused-ophthalmologist-in-clinical-exam-room-1793612074386.webp', 'width' => 1024, 'height' => 1536, 'alt' => 'Dr. Ritu Aurora using examination equipment in the clinic', 'title' => 'Eye Examination', 'caption' => 'Clinical assessment with ophthalmic examination equipment.'],
    ['file' => 'ophthalmologist-at-the-slit-lamp-workstation-1793612074387.webp', 'width' => 1024, 'height' => 1536, 'alt' => 'Ophthalmologist at a slit-lamp workstation', 'title' => 'Slit-Lamp Workstation', 'caption' => 'A slit-lamp is one of the instruments used during eye examinations.'],
    ['file' => 'ophthalmologist-with-magnifying-loupe-1793612074387.webp', 'width' => 1024, 'height' => 1536, 'alt' => 'Ophthalmologist using magnifying examination equipment', 'title' => 'Clinical Examination', 'caption' => 'An eye-care professional using magnifying examination equipment.'],
    ['file' => 'paediatric-eye-examination-with-slit-lamp-1793612074388.webp', 'width' => 1536, 'height' => 1024, 'alt' => 'Child receiving an eye examination with a slit-lamp instrument', 'title' => 'Paediatric Eye Examination', 'caption' => 'A child’s eye examination in a clinical setting.'],
    ['file' => 'slit-lamp-eye-examination-1793612074389.webp', 'width' => 1536, 'height' => 1024, 'alt' => 'Slit-lamp eye examination in progress', 'title' => 'Slit-Lamp Examination', 'caption' => 'A close-up view of an eye examination.'],
    ['file' => 'professional-eye-clinic-examination-room-1793612074389.webp', 'width' => 1024, 'height' => 1536, 'alt' => 'Dr. Ritu Aurora in the eye examination room', 'title' => 'The Examination Room', 'caption' => 'Dr. Ritu Aurora in a Vision Plus Eye Centre examination room.'],
    ['file' => 'optometrist-portrait-in-clinical-office-1793612074387.webp', 'width' => 1024, 'height' => 1536, 'alt' => 'Eye-care professional in a clinical office', 'title' => 'Eye-Care Team', 'caption' => 'An eye-care professional in the clinic.'],
    ['file' => 'optometrist-with-surgical-loupes-at-work-1793612074388.webp', 'width' => 1024, 'height' => 1536, 'alt' => 'Eye-care professional wearing magnifying loupes at work', 'title' => 'Eye-Care Team at Work', 'caption' => 'A professional using magnifying loupes at a clinical workstation.'],
];
?>
<section class="page-hero"><div class="container">
  <div class="crumbs"><a href="<?= APP_URL ?>/">Home</a> / Gallery</div>
  <h1>Clinic Gallery</h1>
  <p>Photographs of eye-care conversations, clinical settings and examination activity.</p>
</div></section>
<section class="section"><div class="container">
  <div class="gallery-grid">
    <?php foreach ($providedImages as $image): ?>
      <figure class="card gallery-card">
        <img class="gallery-image" src="<?= APP_URL ?>/assets/images/<?= e($image['file']) ?>" alt="<?= e($image['alt']) ?>" width="<?= (int)$image['width'] ?>" height="<?= (int)$image['height'] ?>" loading="lazy">
        <figcaption><strong><?= e($image['title']) ?></strong><p><?= e($image['caption']) ?></p></figcaption>
      </figure>
    <?php endforeach; ?>
    <?php foreach ($images as $image): ?>
      <figure class="card gallery-card">
        <?php if (!empty($image['image'])): ?><img class="gallery-image" src="<?= e(media_url($image['image'])) ?>" alt="<?= e($image['alt_text'] ?: $image['title']) ?>" loading="lazy"><?php endif; ?>
        <figcaption><strong><?= e($image['title']) ?></strong><?php if (!empty($image['caption'])): ?><p><?= e($image['caption']) ?></p><?php endif; ?><?php if (!empty($image['category'])): ?><p><?= e($image['category']) ?></p><?php endif; ?></figcaption>
      </figure>
    <?php endforeach; ?>
  </div>
</div></section>
<?php require dirname(__DIR__) . '/app/views/profile-page-copy.php'; ?>
<?php require_once dirname(__DIR__) . '/app/views/public-footer.php'; ?>
