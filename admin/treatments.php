<?php
declare(strict_types=1);
$pageHeading = 'Treatments';
require_once __DIR__ . '/_header.php';
require_role(['Super Admin', 'Content Editor']);
$T = 'treatments';
$fields = {"title": "text", "slug": "text", "category_id": "select", "summary": "textarea", "overview": "textarea", "symptoms": "textarea", "indications": "textarea", "diagnostics": "textarea", "procedure_details": "textarea", "benefits": "textarea", "risks": "textarea", "recovery": "textarea", "cost_notes": "textarea", "provider_type": "select", "medical_reviewer": "text", "status": "select", "sort_order": "text", "meta_title": "text", "meta_description": "textarea"};
$isTreatment = '1' === '1';

// ---- delete ----
if (isset($_POST['delete_id'])) {
    verify_csrf();
    db()->prepare("DELETE FROM $T WHERE id=?")->execute([(int)$_POST['delete_id']]);
    audit_log('delete', $T, (int)$_POST['delete_id']);
    flash('success', 'Record deleted.');
    redirect(APP_URL . "/admin/$T.php");
}

// ---- save (add/edit) ----
if (isset($_POST['save'])) {
    verify_csrf();
    $data = [];
    foreach ($fields as $f => $type) {
        $v = $_POST[$f] ?? ($type === 'select' || $type === 'textarea' ? (array_key_exists($f, $_POST) ? $_POST[$f] : '') : '');
        if ($type === 'slug' && trim((string)$v) === '' && !empty($_POST[array_key_first($fields)])) {
            $v = slugify((string)$_POST[array_key_first($fields)]);
        }
        $data[$f] = is_string($v) ? trim($v) : $v;
    }
    if (empty($data['title']) && isset($data['title'])) { flash('error', 'Title is required.'); redirect(APP_URL . "/admin/$T.php"); }
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $sets = implode(', ', array_map(fn($f) => "$f = ?", array_keys($fields)));
        db()->prepare("UPDATE $T SET $sets WHERE id=?")->execute([...array_values($data), $id]);
        audit_log('update', $T, $id);
        flash('success', 'Record updated.');
    } else {
        $cols = implode(', ', array_keys($fields));
        $ph = implode(', ', array_fill(0, count($fields), '?'));
        db()->prepare("INSERT INTO $T ($cols) VALUES ($ph)")->execute(array_values($data));
        audit_log('create', $T, (int)db()->lastInsertId());
        flash('success', 'Record added.');
    }
    redirect(APP_URL . "/admin/$T.php");
}

// ---- edit form ----
$edit = null;
if (isset($_GET['edit'])) {
    $st = db()->prepare("SELECT * FROM $T WHERE id=?"); $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch();
}
if (isset($_GET['add']) || $edit):
?>
<div class="panel">
  <h2><?= $edit ? 'Edit' : 'Add' ?> Record</h2>
  <form method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="save" value="1">
    <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="form-2">
      <?php foreach ($fields as $f => $type):
          $val = $edit[$f] ?? '';
          $label = ucwords(str_replace('_', ' ', $f));
          if ($f === 'category_id' && $isTreatment): ?>
      <div class="field"><label><?= $label ?></label>
        <select name="<?= $f ?>"><?php foreach (db()->query('SELECT id,name FROM treatment_categories ORDER BY sort_order') as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= (string)$val === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <?php elseif ($f === 'category_id'): ?>
      <div class="field"><label><?= $label ?></label>
        <select name="<?= $f ?>"><?php foreach (db()->query('SELECT id,name FROM condition_categories ORDER BY sort_order') as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= (string)$val === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <?php elseif ($type === 'select'): $opts = explode(',', 'draft:Draft,published:Published,archived:Archived'); $cur = (string)$val; ?>
      <div class="field"><label><?= $label ?></label>
        <select name="<?= $f ?>">
          <?php foreach ($opts as $pair): [$ov,$ol] = array_pad(explode(':', $pair, 2), 2, $pair); ?>
          <option value="<?= e($ov) ?>" <?= $cur === $ov ? 'selected' : '' ?>><?= e($ol) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php elseif ($type === 'textarea'): ?>
      <div class="field" style="grid-column:1/-1"><label><?= $label ?></label><textarea name="<?= $f ?>" rows="4"><?= e((string)$val) ?></textarea></div>
      <?php else: ?>
      <div class="field"><label><?= $label ?></label><input type="text" name="<?= $f ?>" value="<?= e((string)$val) ?>" <?= $f==='slug'?'placeholder="auto-generated if empty"':'' ?>></div>
      <?php endif; ?>
      <?php endforeach; ?>
    </div>
    <button class="btn btn-primary">Save</button>
    <a class="btn btn-ghost" href="<?= APP_URL ?>/admin/<?= $T ?>.php">Cancel</a>
  </form>
</div>
<?php else:
    $rows = db()->query("SELECT * FROM $T ORDER BY sort_order, id DESC")->fetchAll();
?>
<div class="panel">
  <div style="display:flex;justify-content:space-between;margin-bottom:16px">
    <h2 style="margin:0"><?= $pageHeading ?></h2>
    <a class="btn btn-primary" href="?add=1">+ Add New</a>
  </div>
  <table>
    <tr><th>Title</th><th>Slug</th><th>Status</th><th>Order</th><th>Actions</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><strong><?= e($r['title']) ?></strong><?= !empty($r['provider_type']) && $r['provider_type'] !== 'doctor' ? '<br><small style="color:var(--muted)">Provider: ' . e($r['provider_type']) . '</small>' : '' ?></td>
      <td style="font-size:.82rem;color:var(--muted)"><?= e($r['slug']) ?></td>
      <td><span class="badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
      <td><?= (int)$r['sort_order'] ?></td>
      <td class="actions">
        <a class="btn btn-ghost btn-sm" href="?edit=<?= (int)$r['id'] ?>">Edit</a>
        <form method="post" onsubmit="return confirm('Delete this record permanently?')">
          <?= csrf_field() ?><input type="hidden" name="delete_id" value="<?= (int)$r['id'] ?>">
          <button class="btn btn-danger btn-sm">Delete</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="5" style="text-align:center;color:var(--muted)">No records yet. Click "Add New".</td></tr><?php endif; ?>
  </table>
</div>
<?php endif; require_once __DIR__ . '/_footer.php'; ?>
