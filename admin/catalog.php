<?php
declare(strict_types=1);

$catalogs = [
    'locations' => ['table'=>'clinic_locations','title'=>'Clinic Locations','heading'=>'name','verified'=>true,'fields'=>[
        'name'=>['Clinic name','text',true], 'address'=>['Address','textarea',true], 'phone1'=>['Primary phone','text',true], 'phone2'=>['Secondary phone','text'],
        'email'=>['Email','email'], 'hours_weekday'=>['Weekday hours','text',true], 'hours_sunday'=>['Sunday hours','text',true], 'map_link'=>['Directions URL','url'],
        'image'=>['Clinic image','upload'], 'doctor_availability_note'=>['Doctor availability note','text'], 'verification_status'=>['Clinic confirmation','verification'], 'sort_order'=>['Display order','number'], 'status'=>['Status','status'],
    ]],
    'navigation' => ['table'=>'navigation_items','title'=>'Navigation & Footer','heading'=>'label','fields'=>[
        'menu_area'=>['Menu area','menu_area',true], 'label'=>['Link label','text',true], 'url'=>['Link URL','link',true],
        'sort_order'=>['Display order','number'], 'status'=>['Visibility','nav_status'],
    ]],
    'homepage' => ['table'=>'page_sections','title'=>'Homepage Copy','heading'=>'section_key','fields'=>[
        'page_slug'=>['Page slug','text',true], 'section_key'=>['Section key','text',true], 'title'=>['Section label','text'],
        'content'=>['Copy','textarea'], 'visible'=>['Use custom copy','checkbox'],
    ]],
    'diagnostics' => ['table'=>'diagnostic_tests','title'=>'Diagnostic Tests','heading'=>'title','clinical'=>true,'fields'=>[
        'title'=>['Test name','text',true], 'description'=>['Description','textarea'], 'image'=>['Image','upload'],
        'medical_reviewer'=>['Medical reviewer','text'], 'medical_reviewed_at'=>['Review date and time','datetime'], 'source_references'=>['Source references','textarea'],
        'verification_status'=>['Verification','verification'], 'sort_order'=>['Display order','number'], 'status'=>['Status','clinical_status'],
    ]],
    'gallery' => ['table'=>'galleries','title'=>'Media Gallery','heading'=>'title','consent'=>true,'fields'=>[
        'title'=>['Title','text',true], 'image'=>['Approved image','upload',true], 'caption'=>['Caption','textarea'], 'alt_text'=>['Alternative text','text',true],
        'category'=>['Category','text'], 'consent_verified'=>['Rights confirmed','checkbox'], 'sort_order'=>['Display order','number'], 'status'=>['Status','status'],
    ]],
    'qualifications' => ['table'=>'doctor_qualifications','title'=>'Qualifications','heading'=>'degree','verified'=>true,'fields'=>[
        'degree'=>['Qualification','text',true], 'institution'=>['Institution','text'], 'year'=>['Year','number'], 'description'=>['Notes','textarea'],
        'certificate_image'=>['Certificate','upload'], 'verification_status'=>['Verification','verification'], 'sort_order'=>['Display order','number'], 'status'=>['Status','status'],
    ]],
    'fellowships' => ['table'=>'doctor_fellowships','title'=>'Fellowships','heading'=>'title','verified'=>true,'fields'=>[
        'title'=>['Fellowship','text',true], 'institution'=>['Institution','text',true], 'year'=>['Year','number'], 'description'=>['Notes','textarea'],
        'certificate_image'=>['Certificate','upload'], 'verification_status'=>['Verification','verification'], 'sort_order'=>['Display order','number'], 'status'=>['Status','status'],
    ]],
    'experience' => ['table'=>'doctor_experience','title'=>'Professional Experience','heading'=>'role','verified'=>true,'fields'=>[
        'role'=>['Role','text',true], 'organization'=>['Organization','text',true], 'start_year'=>['Start year','number'], 'end_year'=>['End year','number'],
        'is_current'=>['Current role','checkbox'], 'description'=>['Notes','textarea'], 'verification_status'=>['Verification','verification'], 'sort_order'=>['Display order','number'], 'status'=>['Status','status'],
    ]],
    'memberships' => ['table'=>'doctor_memberships','title'=>'Professional Memberships','heading'=>'organization','verified'=>true,'fields'=>[
        'organization'=>['Organization','text',true], 'membership_type'=>['Membership type','text'], 'verification_status'=>['Verification','verification'],
        'sort_order'=>['Display order','number'], 'status'=>['Status','status'],
    ]],
    'awards' => ['table'=>'doctor_awards','title'=>'Awards & Recognition','heading'=>'title','verified'=>true,'fields'=>[
        'title'=>['Recognition','text',true], 'awarding_body'=>['Awarding body','text'], 'year'=>['Year','number'], 'description'=>['Description','textarea'],
        'category'=>['Category','text'], 'evidence'=>['Evidence notes','textarea'], 'certificate_image'=>['Certificate','upload'],
        'verification_status'=>['Verification','verification'], 'sort_order'=>['Display order','number'], 'status'=>['Status','status'],
    ]],
    'contributions' => ['table'=>'doctor_contributions','title'=>'Professional Contributions','heading'=>'title','verified'=>true,'fields'=>[
        'title'=>['Contribution','text',true], 'body'=>['Short label','text'], 'year'=>['Year','number'], 'description'=>['Description','textarea'],
        'source_url'=>['Source URL','url'], 'verification_status'=>['Verification','verification'], 'sort_order'=>['Display order','number'], 'status'=>['Status','status'],
    ]],
    'publications' => ['table'=>'doctor_publications','title'=>'Research & Publications','heading'=>'title','verified'=>true,'fields'=>[
        'title'=>['Publication title','text',true], 'journal'=>['Journal / organisation','text'], 'year'=>['Year','number'], 'co_authors'=>['Co-authors','textarea'],
        'source_url'=>['Source URL','url'], 'doi'=>['DOI','text'], 'summary'=>['Summary','textarea'], 'category'=>['Category','text'],
        'verification_status'=>['Verification','verification'], 'status'=>['Status','status'],
    ]],
];

$type = (string)($_GET['type'] ?? 'locations');
if (!isset($catalogs[$type])) { http_response_code(404); exit('Not found.'); }
$config = $catalogs[$type];
$table = $config['table'];
$pageHeading = $config['title'];
require_once __DIR__ . '/_header.php';
require_role(['Super Admin', 'Content Editor', 'Doctor Admin']);

$columns = array_keys($config['fields']);
$errors = [];
if (isset($_POST['delete_id'])) {
    verify_csrf();
    $id = (int)$_POST['delete_id'];
    db()->prepare("DELETE FROM `$table` WHERE id=?")->execute([$id]);
    audit_log('delete', $table, $id);
    flash('success', 'Record deleted.');
    redirect(APP_URL . '/admin/catalog.php?type=' . rawurlencode($type));
}
if (isset($_POST['save'])) {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $data = [];
    foreach ($config['fields'] as $column => [$label, $fieldType]) {
        $value = $_POST[$column] ?? '';
        if ($fieldType === 'upload') {
            $value = save_upload($column, 'catalog') ?: (string)($_POST['existing_' . $column] ?? '');
            $value = $value !== '' ? $value : null;
        } elseif ($fieldType === 'checkbox') {
            $value = isset($_POST[$column]) ? 1 : 0;
        } elseif ($fieldType === 'number') {
            $rawNumber = $value;
            $value = $value === '' ? null : (filter_var($value, FILTER_VALIDATE_INT) !== false ? (int)$value : null);
            if ($rawNumber !== '' && $value === null) { $errors[] = "$label must be a whole number."; }
            if ($value !== null && ($value < 0 || $value > 9999)) { $errors[] = "$label must be between 0 and 9999."; }
        } elseif ($fieldType === 'datetime') {
            $value = trim((string)$value);
            if ($value !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $value)) { $errors[] = "Enter a valid $label."; }
            $value = $value === '' ? null : str_replace('T', ' ', $value) . ':00';
        } elseif ($fieldType === 'url') {
            $value = trim((string)$value);
            if ($value !== '' && (!filter_var($value, FILTER_VALIDATE_URL) || parse_url($value, PHP_URL_SCHEME) !== 'https')) { $errors[] = "$label must be a valid HTTPS URL."; }
            $value = $value === '' ? null : $value;
        } elseif ($fieldType === 'link') {
            $value = trim((string)$value);
            if ($value !== '' && !preg_match('~^/(?!/)[a-zA-Z0-9/_\-.?=&%#]*$~', $value)
                && (!filter_var($value, FILTER_VALIDATE_URL) || parse_url($value, PHP_URL_SCHEME) !== 'https')) {
                $errors[] = 'Links must be site-relative or use HTTPS.';
            }
        } elseif ($fieldType === 'menu_area') {
            $value = (string)$value;
            if (!in_array($value, ['header','footer'], true)) { $errors[] = 'Choose a valid menu area.'; }
        } elseif ($fieldType === 'nav_status') {
            $value = (string)$value;
            if (!in_array($value, ['published','hidden'], true)) { $errors[] = 'Choose a valid visibility status.'; }
        } elseif ($fieldType === 'email') {
            $value = trim((string)$value);
            if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Enter a valid email address.'; }
            $value = $value === '' ? null : $value;
        } else {
            $value = is_scalar($value) ? trim((string)$value) : '';
            if (($config['fields'][$column][2] ?? false) && $value === '') { $errors[] = "$label is required."; }
            if ($value === '' && in_array($column, ['verification_status'], true)) { $value = 'unverified'; }
        }
        if (($config['fields'][$column][2] ?? false) && ($value === '' || $value === null)) { $errors[] = "$label is required."; }
        $data[$column] = $value;
    }

    if (!$errors && isset($config['verified']) && $data['status'] === 'published' && $data['verification_status'] !== 'verified') {
        $errors[] = 'Only clinic-confirmed records can be published.';
    }
    if (!$errors && isset($config['verified']) && $data['verification_status'] === 'verified' && !has_role(['Super Admin'])) {
        $errors[] = 'Only a Super Admin can confirm clinic details.';
    }
    if (!$errors && isset($config['verified']) && $data['status'] === 'published' && !has_role(['Super Admin'])) {
        $errors[] = 'Only a Super Admin can publish verified records.';
    }
    if (!$errors && !empty($config['clinical']) && $data['status'] === 'published' && !has_role(['Super Admin', 'Doctor Admin'])) {
        $errors[] = 'Only a Doctor Admin or Super Admin can approve clinical information for publication.';
    }
    if (!$errors && !empty($config['clinical']) && $data['status'] === 'published'
        && ($data['verification_status'] !== 'verified' || empty($data['medical_reviewer']) || empty($data['medical_reviewed_at']) || empty($data['source_references']))) {
        $errors[] = 'Publishing requires verified availability, a medical reviewer, a review date, and source references.';
    }
    if (!$errors && !empty($config['consent']) && $data['status'] === 'published'
        && (empty($data['consent_verified']) || empty($data['image']) || empty($data['alt_text']))) {
        $errors[] = 'Publishing requires an approved image, alternative text, and confirmed usage rights.';
    }
    if (!$errors && isset($data['status']) && in_array('status', array_keys($config['fields']), true)
        && !in_array($data['status'], ['draft','review','published','archived','hidden'], true)) {
        $errors[] = 'Choose a valid status.';
    }
    if (!$errors && $type === 'homepage' && ($data['page_slug'] !== 'homepage' || !in_array($data['section_key'], ['hero_claim','hero_lead','treatment_heading','appointment_heading'], true))) {
        $errors[] = 'Homepage copy must use one of the supported section keys.';
    }
    if (!$errors) {
        if ($id > 0) {
            $sets = implode(', ', array_map(static fn($column) => "`$column`=?", $columns));
            db()->prepare("UPDATE `$table` SET $sets WHERE id=?")->execute([...array_values($data), $id]);
            audit_log('update', $table, $id);
            flash('success', 'Record updated.');
        } else {
            $names = implode(', ', array_map(static fn($column) => "`$column`", $columns));
            $marks = implode(', ', array_fill(0, count($columns), '?'));
            db()->prepare("INSERT INTO `$table` ($names) VALUES ($marks)")->execute(array_values($data));
            audit_log('create', $table, (int)db()->lastInsertId());
            flash('success', 'Record added.');
        }
        redirect(APP_URL . '/admin/catalog.php?type=' . rawurlencode($type));
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $statement = db()->prepare("SELECT * FROM `$table` WHERE id=?");
    $statement->execute([(int)$_GET['edit']]);
    $edit = $statement->fetch() ?: null;
}
$orderBy = array_key_exists('sort_order', $config['fields']) ? 'sort_order, id DESC' : 'id DESC';
$rows = db()->query("SELECT * FROM `$table` ORDER BY $orderBy")->fetchAll();
?>
<div class="tabs">
  <?php foreach ($catalogs as $key=>$item): ?><a class="<?= $key===$type?'on':'' ?>" href="?type=<?= e($key) ?>"><?= e($item['title']) ?></a><?php endforeach; ?>
</div>
<?php if ($errors): ?><div class="alert error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
<div class="panel">
  <div class="toolbar"><a class="btn btn-primary btn-sm" href="?type=<?= e($type) ?>&amp;add=1">Add <?= e(rtrim($config['title'], 's')) ?></a></div>
  <?php if (isset($_GET['add']) || $edit): ?>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?><input type="hidden" name="save" value="1"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="form-2">
      <?php foreach ($config['fields'] as $column=>[$label,$fieldType]): $value=$edit[$column] ?? ($fieldType==='checkbox' ? 0 : ''); ?>
      <div class="field" <?= in_array($fieldType,['textarea'],true)?'style="grid-column:1/-1"':'' ?>>
        <label><?= e($label) ?></label>
        <?php if ($fieldType === 'textarea'): ?><textarea name="<?= e($column) ?>" rows="4"><?= e((string)$value) ?></textarea>
        <?php elseif ($fieldType === 'menu_area'): ?>
          <select name="<?= e($column) ?>"><?php foreach (['header'=>'Header menu','footer'=>'Footer menu'] as $v=>$labelOption): ?><option value="<?= e($v) ?>" <?= (string)$value===$v?'selected':'' ?>><?= e($labelOption) ?></option><?php endforeach; ?></select>
        <?php elseif ($fieldType === 'status' || $fieldType === 'clinical_status' || $fieldType === 'nav_status'): ?>
          <select name="<?= e($column) ?>"><?php foreach (($fieldType==='clinical_status'?['draft'=>'Draft','review'=>'Medical Review Pending','published'=>'Published','archived'=>'Archived']:($fieldType==='nav_status'?['published'=>'Visible','hidden'=>'Hidden']:['draft'=>'Draft','published'=>'Published','archived'=>'Archived'])) as $v=>$labelOption): ?><option value="<?= e($v) ?>" <?= (string)$value===$v?'selected':'' ?>><?= e($labelOption) ?></option><?php endforeach; ?></select>
        <?php elseif ($fieldType === 'verification'): ?>
          <select name="<?= e($column) ?>"><?php foreach (['unverified'=>'Unverified','verified'=>'Verified'] as $v=>$labelOption): ?><option value="<?= e($v) ?>" <?= (string)$value===$v?'selected':'' ?>><?= e($labelOption) ?></option><?php endforeach; ?></select>
        <?php elseif ($fieldType === 'checkbox'): ?>
          <label class="checkbox-row"><input type="checkbox" name="<?= e($column) ?>" value="1" <?= $value?'checked':'' ?>> <?= e($label) ?></label>
        <?php elseif ($fieldType === 'upload'): ?>
          <input type="file" name="<?= e($column) ?>" accept="image/jpeg,image/png,image/webp,image/gif">
          <input type="hidden" name="existing_<?= e($column) ?>" value="<?= e((string)$value) ?>">
          <?php if ($value): ?><small>Current file: <?= e(basename((string)$value)) ?></small><?php endif; ?>
        <?php elseif ($fieldType === 'datetime'): ?>
          <input type="datetime-local" name="<?= e($column) ?>" value="<?= $value ? e(date('Y-m-d\TH:i', strtotime((string)$value))) : '' ?>">
        <?php else: ?>
          <input type="<?= $fieldType==='link'?'text':e($fieldType) ?>" name="<?= e($column) ?>" value="<?= e((string)$value) ?>" <?= ($config['fields'][$column][2] ?? false)?'required':'' ?>>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <button class="btn btn-primary" name="save" value="1">Save record</button>
    <a class="btn btn-ghost" href="?type=<?= e($type) ?>">Cancel</a>
  </form>
  <?php else: ?>
  <table><tr><th><?= e(ucwords(str_replace('_',' ',$config['heading']))) ?></th><th>Status / Visibility</th><?php if (isset($config['verified']) || !empty($config['clinical'])): ?><th>Verification</th><?php endif; ?><th></th></tr>
    <?php foreach ($rows as $row): ?><tr>
      <td><strong><?= e($row[$config['heading']] ?? '') ?></strong></td>
      <?php $rowStatus = $row['status'] ?? (!empty($row['visible']) ? 'visible' : 'hidden'); ?>
      <td><span class="badge <?= e($rowStatus) ?>"><?= e($rowStatus) ?></span></td>
      <?php if (isset($config['verified']) || !empty($config['clinical'])): ?><td><?= e($row['verification_status'] ?? '—') ?></td><?php endif; ?>
      <td class="actions"><a class="btn btn-ghost btn-sm" href="?type=<?= e($type) ?>&amp;edit=<?= (int)$row['id'] ?>">Edit</a>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="delete_id" value="<?= (int)$row['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form>
      </td>
    </tr><?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="4">No records yet.</td></tr><?php endif; ?>
  </table>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/_footer.php'; ?>
