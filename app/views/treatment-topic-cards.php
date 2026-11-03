<?php
$eyeCareTopics = [
    [
        'title' => 'Cataract surgeon',
        'summary' => 'Page structure is mapped to the approved blueprint. Procedure details are held for clinician review.',
        'url' => '/cataract-surgeon-noida/',
    ],
    [
        'title' => 'Refractive surgery',
        'summary' => 'The page will list only procedures confirmed by Dr. Aurora and the clinic.',
        'url' => '/refractive-surgeon-noida/',
    ],
    [
        'title' => 'Glaucoma and MIGS',
        'summary' => 'Device and procedure details are withheld until the clinic confirms them.',
        'url' => '/glaucoma-surgery-migs-noida/',
    ],
    [
        'title' => 'Children’s eye care',
        'summary' => 'The clinic will confirm age range, services and consultation availability before publication.',
        'url' => '/child-eye-specialist-noida/',
    ],
    [
        'title' => 'Dry eye management',
        'summary' => 'Treatment options will be listed after the clinic confirms what is available.',
        'url' => '/dry-eye-specialist-noida/',
    ],
    [
        'title' => 'Myopia management for children',
        'summary' => 'Methods and follow-up details require confirmation from the treating clinician.',
        'url' => '/myopia-management-children/',
    ],
];
foreach ($eyeCareTopics as $index => $topic):
?>
<article class="card treat-card treatment-topic-card">
  <span class="num"><?= sprintf('%02d', $index + 1) ?></span>
  <span class="ic" aria-hidden="true"><?= sprintf('%02d', $index + 1) ?></span>
  <small class="provider-note">Clinical review required</small>
  <h3><?= e($topic['title']) ?></h3>
  <p><?= e($topic['summary']) ?></p>
  <a class="link" href="<?= APP_URL . e($topic['url']) ?>">Review page outline →</a>
</article>
<?php endforeach; ?>
