<?php
declare(strict_types=1);
$pageHeading = 'Doctor Profile';
require_once __DIR__ . '/_header.php';
require_role(['Super Admin', 'Doctor Admin']);

$profile = get_doctor();
$editable = [
    'full_name' => ['label' => 'Full Name', 'type' => 'text'],
    'designation' => ['label' => 'Professional Designation', 'type' => 'text'],
    'subtitle' => ['label' => 'Subtitle', 'type' => 'text'],
    'short_bio' => ['label' => 'Short Biography', 'type' => 'textarea'],
    'full_bio' => ['label' => 'Full Biography', 'type' => 'textarea'],
    'experience_statement' => ['label' => 'Experience Statement', 'type' => 'text'],
    'clinical_expertise' => ['label' => 'Clinical Expertise', 'type' => 'textarea'],
    'phone' => ['label' => 'Contact Phone', 'type' => 'tel'],
    'email' => ['label' => 'Contact Email', 'type' => 'email'],
    'registration_council' => ['label' => 'Medical Council (enter after verification)', 'type' => 'text'],
    'registration_number' => ['label' => 'Registration Number (enter after verification)', 'type' => 'text'],
    'registration_year' => ['label' => 'Registration Year (enter after verification)', 'type' => 'number'],
    'meta_title' => ['label' => 'SEO Title', 'type' => 'text'],
    'meta_description' => ['label' => 'SEO Description', 'type' => 'textarea'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $data = [];
    foreach ($editable as $field => $definition) {
        $value = trim((string)($_POST[$field] ?? ''));
        if (in_array($field, ['full_name', 'designation'], true) && $value === '') {
            flash('error', $definition['label'] . ' is required.');
            redirect(APP_URL . '/admin/doctor.php');
        }
        if ($field === 'email' && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Enter a valid contact email address.');
            redirect(APP_URL . '/admin/doctor.php');
        }
        $data[$field] = $value === '' ? null : $value;
    }
    foreach (['photo', 'hero_photo'] as $field) {
        $upload = save_upload($field, 'doctor');
        if (!empty($_FILES[$field]['name']) && $upload === null) {
            flash('error', 'Upload a JPG, PNG, or WebP image under 3 MB.');
            redirect(APP_URL . '/admin/doctor.php');
        }
        if ($upload !== null) { $data[$field] = $upload; }
    }
    $set = implode(', ', array_map(static fn($field) => "{$field}=?", array_keys($data)));
    db()->prepare("UPDATE doctor_profiles SET {$set} WHERE id=1")->execute(array_values($data));
    audit_log('update', 'doctor_profiles', 1);
    flash('success', 'Doctor profile saved.');
    redirect(APP_URL . '/admin/doctor.php');
}

$profile = get_doctor();
?>
<div class="panel">
  <h2>Public Profile</h2>
  <p class="notice">Only enter qualifications, registration details, memberships, or experience after checking clinic records. Items awaiting confirmation are listed in Verification Records.</p>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="form-2">
      <?php foreach ($editable as $field => $definition): ?>
        <div class="field" <?= $definition['type'] === 'textarea' ? 'style="grid-column:1/-1"' : '' ?>>
          <label for="<?= e($field) ?>"><?= e($definition['label']) ?></label>
          <?php if ($definition['type'] === 'textarea'): ?>
            <textarea id="<?= e($field) ?>" name="<?= e($field) ?>" rows="5"><?= e((string)($profile[$field] ?? '')) ?></textarea>
          <?php else: ?>
            <input id="<?= e($field) ?>" type="<?= e($definition['type']) ?>" name="<?= e($field) ?>" value="<?= e((string)($profile[$field] ?? '')) ?>">
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      <?php foreach (['photo' => 'Profile Photograph', 'hero_photo' => 'Hero Photograph'] as $field => $label): ?>
        <div class="field">
          <label for="<?= e($field) ?>"><?= e($label) ?> (JPG, PNG, or WebP; max 3 MB)</label>
          <input id="<?= e($field) ?>" type="file" name="<?= e($field) ?>" accept="image/jpeg,image/png,image/webp">
          <?php if (!empty($profile[$field])): ?><img src="<?= e(media_url($profile[$field])) ?>" alt="Current <?= e(strtolower($label)) ?>" style="max-width:180px;max-height:180px;object-fit:cover;margin-top:10px;border-radius:12px"><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <button class="btn btn-primary" type="submit">Save Profile</button>
  </form>
</div>
<?php require_once __DIR__ . '/_footer.php'; ?>
