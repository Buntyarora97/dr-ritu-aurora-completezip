<?php
$eyeCareTopics = [
    [
        'title' => 'Cataract & lens questions',
        'summary' => 'Learn what to ask about cloudy vision, cataract evaluation and lens choices. A clinician can explain what may be appropriate after an eye examination.',
    ],
    [
        'title' => 'Refractive vision concerns',
        'summary' => 'Discuss glasses dependence, blurred vision or astigmatism and learn which assessments may help. Any procedure requires individual suitability checks.',
    ],
    [
        'title' => 'Eye health & vision changes',
        'summary' => 'Bring up new or changing vision concerns. A clinician can advise whether an eye assessment, further tests or follow-up may be appropriate.',
    ],
];
foreach ($eyeCareTopics as $index => $topic):
?>
<article class="card treat-card treatment-topic-card">
  <span class="num"><?= sprintf('%02d', $index + 1) ?></span>
  <span class="ic" aria-hidden="true"><?= sprintf('%02d', $index + 1) ?></span>
  <small class="provider-note">Patient information</small>
  <h3><?= e($topic['title']) ?></h3>
  <p><?= e($topic['summary']) ?></p>
  <a class="link" href="<?= APP_URL ?>/book-appointment">Ask about a consultation →</a>
</article>
<?php endforeach; ?>
