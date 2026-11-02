<?php
declare(strict_types=1);

$modules = [
    'faqs' => [
        'table' => 'faqs',
        'heading' => 'FAQs',
        'roles' => ['Super Admin', 'Content Editor', 'Doctor Admin'],
        'fields' => [
            'page_type' => ['label' => 'Page Type', 'type' => 'select', 'options' => ['homepage' => 'Homepage', 'general' => 'General', 'treatment' => 'Treatment', 'condition' => 'Condition', 'appointment' => 'Appointment']],
            'ref_id' => ['label' => 'Related Record ID', 'type' => 'number'],
            'question' => ['label' => 'Question', 'type' => 'text', 'required' => true],
            'answer' => ['label' => 'Answer', 'type' => 'textarea', 'required' => true],
            'sort_order' => ['label' => 'Display Order', 'type' => 'number'],
            'medical_reviewer' => ['label' => 'Medical reviewer', 'type' => 'text'],
            'medical_reviewed_at' => ['label' => 'Medical review date and time', 'type' => 'datetime'],
            'source_references' => ['label' => 'Source references', 'type' => 'textarea'],
            'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['draft' => 'Draft', 'review' => 'Medical Review Pending', 'published' => 'Published', 'archived' => 'Archived']],
        ],
        'columns' => ['question' => 'Question', 'page_type' => 'Page', 'status' => 'Status'],
        'search' => ['question', 'answer'],
        'order' => 'sort_order ASC, id DESC',
    ],
    'testimonials' => [
        'table' => 'testimonials',
        'heading' => 'Testimonials',
        'roles' => ['Super Admin', 'Content Editor', 'Doctor Admin'],
        'fields' => [
            'reviewer_name' => ['label' => 'Approved Display Name', 'type' => 'text', 'required' => true],
            'review_text' => ['label' => 'Review', 'type' => 'textarea', 'required' => true],
            'source' => ['label' => 'Source', 'type' => 'text'],
            'review_date' => ['label' => 'Review Date', 'type' => 'date'],
            'consent_verified' => ['label' => 'Patient consent verified', 'type' => 'checkbox'],
            'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived']],
        ],
        'columns' => ['reviewer_name' => 'Display Name', 'source' => 'Source', 'status' => 'Status'],
        'search' => ['reviewer_name', 'review_text', 'source'],
        'order' => 'id DESC',
    ],
    'videos' => [
        'table' => 'videos',
        'heading' => 'Educational Videos',
        'roles' => ['Super Admin', 'Content Editor', 'Doctor Admin'],
        'fields' => [
            'title' => ['label' => 'Title', 'type' => 'text', 'required' => true],
            'category' => ['label' => 'Category', 'type' => 'text'],
            'description' => ['label' => 'Description', 'type' => 'textarea'],
            'thumbnail' => ['label' => 'Thumbnail URL', 'type' => 'url'],
            'video_url' => ['label' => 'Video URL', 'type' => 'url', 'required' => true],
            'featured' => ['label' => 'Featured', 'type' => 'checkbox'],
            'medical_reviewer' => ['label' => 'Medical reviewer', 'type' => 'text'],
            'medical_reviewed_at' => ['label' => 'Medical review date and time', 'type' => 'datetime'],
            'source_references' => ['label' => 'Source references', 'type' => 'textarea'],
            'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['draft' => 'Draft', 'review' => 'Medical Review Pending', 'published' => 'Published', 'archived' => 'Archived']],
        ],
        'columns' => ['title' => 'Title', 'category' => 'Category', 'status' => 'Status'],
        'search' => ['title', 'category'],
        'order' => 'featured DESC, id DESC',
    ],
];

if (!isset($managedModule) || !isset($modules[$managedModule])) {
    http_response_code(404);
    exit('Content module not found.');
}
$module = $modules[$managedModule];
$T = $module['table'];
$pageHeading = $module['heading'];
require_once __DIR__ . '/_header.php';
require_role($module['roles']);
$returnUrl = basename($_SERVER['PHP_SELF']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (isset($_POST['delete_id'])) {
        $deleteId = (int)$_POST['delete_id'];
        db()->prepare("DELETE FROM {$T} WHERE id=?")->execute([$deleteId]);
        audit_log('delete', $T, $deleteId);
        flash('success', 'Record deleted.');
        redirect(APP_URL . '/admin/' . $returnUrl);
    }
    if (isset($_POST['save'])) {
        $data = [];
        foreach ($module['fields'] as $field => $definition) {
            $value = $definition['type'] === 'checkbox' ? (!empty($_POST[$field]) ? 1 : 0) : trim((string)($_POST[$field] ?? ''));
            if ($definition['type'] === 'number') {
                $value = $value === '' ? null : max(0, (int)$value);
            } elseif ($definition['type'] === 'datetime') {
                if ($value !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $value)) {
                    flash('error', 'Enter a valid medical review date and time.');
                    redirect(APP_URL . '/admin/' . $returnUrl);
                }
                $value = $value === '' ? null : str_replace('T', ' ', $value) . ':00';
            } elseif ($value === '') {
                $value = null;
            }
            if (!empty($definition['required']) && ($value === null || $value === '')) {
                flash('error', $definition['label'] . ' is required.');
                redirect(APP_URL . '/admin/' . $returnUrl . '?add=1');
            }
            if ($definition['type'] === 'select' && !array_key_exists((string)$value, $definition['options'])) {
                flash('error', 'Invalid value for ' . $definition['label'] . '.');
                redirect(APP_URL . '/admin/' . $returnUrl);
            }
            if ($definition['type'] === 'url' && $value !== null) {
                $parsed = parse_url((string)$value);
                $host = strtolower((string)($parsed['host'] ?? ''));
                $allowedHosts = ['youtube.com', 'www.youtube.com', 'youtu.be', 'vimeo.com', 'www.vimeo.com', 'i.ytimg.com', 'img.youtube.com'];
                if (!filter_var($value, FILTER_VALIDATE_URL) || ($parsed['scheme'] ?? '') !== 'https' || !in_array($host, $allowedHosts, true)) {
                    flash('error', 'Use a valid HTTPS link from YouTube or Vimeo.');
                    redirect(APP_URL . '/admin/' . $returnUrl);
                }
            }
            $data[$field] = $value;
        }

        if (in_array($managedModule, ['faqs', 'videos'], true) && $data['status'] === 'published'
            && (empty($data['medical_reviewer']) || empty($data['medical_reviewed_at']) || empty($data['source_references']))) {
            flash('error', 'Publishing requires a medical reviewer, review date, and source references.');
            redirect(APP_URL . '/admin/' . $returnUrl);
        }
        if (in_array($managedModule, ['faqs', 'videos'], true) && $data['status'] === 'published' && !has_role(['Super Admin', 'Doctor Admin'])) {
            flash('error', 'Only a Doctor Admin or Super Admin can publish reviewed educational content.');
            redirect(APP_URL . '/admin/' . $returnUrl);
        }
        if ($managedModule === 'faqs') {
            if (in_array($data['page_type'], ['treatment','condition'], true) && (int)($data['ref_id'] ?? 0) < 1) {
                flash('error', 'Treatment and condition FAQs need a related record ID.');
                redirect(APP_URL . '/admin/' . $returnUrl);
            }
            if (!in_array($data['page_type'], ['treatment','condition'], true)) { $data['ref_id'] = 0; }
        }
        if ($managedModule === 'testimonials' && $data['status'] === 'published' && (int)$data['consent_verified'] !== 1) {
            flash('error', 'A testimonial cannot be published until patient consent is verified.');
            redirect(APP_URL . '/admin/' . $returnUrl);
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $set = implode(', ', array_map(static fn($field) => "{$field}=?", array_keys($data)));
            db()->prepare("UPDATE {$T} SET {$set} WHERE id=?")->execute([...array_values($data), $id]);
            audit_log('update', $T, $id);
            flash('success', 'Record updated.');
        } else {
            $columns = implode(', ', array_keys($data));
            $marks = implode(', ', array_fill(0, count($data), '?'));
            db()->prepare("INSERT INTO {$T} ({$columns}) VALUES ({$marks})")->execute(array_values($data));
            audit_log('create', $T, (int)db()->lastInsertId());
            flash('success', 'Record created.');
        }
        redirect(APP_URL . '/admin/' . $returnUrl);
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $statement = db()->prepare("SELECT * FROM {$T} WHERE id=?");
    $statement->execute([(int)$_GET['edit']]);
    $edit = $statement->fetch() ?: null;
}

if (isset($_GET['add']) || $edit):
?>
<div class="panel">
  <h2><?= $edit ? 'Edit' : 'Add' ?> <?= e($module['heading']) ?> Entry</h2>
  <?php if ($managedModule === 'testimonials'): ?><p class="notice">Publish only reviews with documented permission and a verified source.</p><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="save" value="1">
    <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="form-2">
      <?php foreach ($module['fields'] as $field => $definition):
          $value = $edit[$field] ?? ($field === 'page_type' ? 'general' : ($field === 'status' ? 'draft' : ''));
          $type = $definition['type'];
      ?>
        <div class="field" <?= $type === 'textarea' ? 'style="grid-column:1/-1"' : '' ?>>
          <?php if ($type === 'checkbox'): ?>
            <label><input type="checkbox" name="<?= e($field) ?>" value="1" <?= !empty($value) ? 'checked' : '' ?>> <?= e($definition['label']) ?></label>
          <?php else: ?>
            <label for="<?= e($field) ?>"><?= e($definition['label']) ?></label>
            <?php if ($type === 'select'): ?>
              <select id="<?= e($field) ?>" name="<?= e($field) ?>" required>
                <?php foreach ($definition['options'] as $option => $label): ?>
                  <option value="<?= e($option) ?>" <?= (string)$value === (string)$option ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
              </select>
          <?php elseif ($type === 'textarea'): ?>
              <textarea id="<?= e($field) ?>" name="<?= e($field) ?>" rows="5" <?= !empty($definition['required']) ? 'required' : '' ?>><?= e((string)$value) ?></textarea>
            <?php elseif ($type === 'datetime'): ?>
              <input id="<?= e($field) ?>" type="datetime-local" name="<?= e($field) ?>" value="<?= $value ? e(date('Y-m-d\TH:i', strtotime((string)$value))) : '' ?>">
            <?php else: ?>
              <input id="<?= e($field) ?>" type="<?= e($type) ?>" name="<?= e($field) ?>" value="<?= e((string)$value) ?>" <?= !empty($definition['required']) ? 'required' : '' ?>>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <button class="btn btn-primary" type="submit">Save</button>
    <a class="btn btn-ghost" href="<?= e($returnUrl) ?>">Cancel</a>
  </form>
</div>
<?php else:
    $query = trim((string)($_GET['q'] ?? ''));
    $where = '';
    $params = [];
    if ($query !== '' && $module['search']) {
        $where = ' WHERE (' . implode(' OR ', array_map(static fn($field) => "{$field} LIKE ?", $module['search'])) . ')';
        $params = array_fill(0, count($module['search']), '%' . $query . '%');
    }
    $statement = db()->prepare("SELECT * FROM {$T}{$where} ORDER BY {$module['order']} LIMIT 200");
    $statement->execute($params);
    $rows = $statement->fetchAll();
?>
<div class="panel">
  <div class="toolbar">
    <form method="get" class="toolbar">
      <input type="search" name="q" value="<?= e($query) ?>" placeholder="Search <?= e(strtolower($module['heading'])) ?>">
      <button class="btn btn-ghost btn-sm">Search</button>
    </form>
    <a class="btn btn-primary" href="?add=1">Add New</a>
  </div>
  <table>
    <tr><?php foreach ($module['columns'] as $label): ?><th><?= e($label) ?></th><?php endforeach; ?><th>Actions</th></tr>
    <?php foreach ($rows as $row): ?>
      <tr>
        <?php foreach ($module['columns'] as $field => $label): ?>
          <td><?= e((string)($row[$field] ?? '—')) ?></td>
        <?php endforeach; ?>
        <td class="actions">
          <a class="btn btn-ghost btn-sm" href="?edit=<?= (int)$row['id'] ?>">Edit</a>
          <form method="post">
            <?= csrf_field() ?><input type="hidden" name="delete_id" value="<?= (int)$row['id'] ?>">
            <button class="btn btn-danger btn-sm" type="submit">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="<?= count($module['columns']) + 1 ?>">No entries found.</td></tr><?php endif; ?>
  </table>
</div>
<?php endif; require_once __DIR__ . '/_footer.php'; ?>
