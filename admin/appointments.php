<?php
declare(strict_types=1);
$pageHeading = 'Appointment Manager';
require_once __DIR__ . '/_header.php';
require_role(['Super Admin', 'Appointment Manager']);

// --- status update ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($_POST['action'] === 'status') {
        $new = (string)($_POST['status'] ?? '');
        $allowed = ['new','contacted','pending_confirmation','confirmed','rescheduled','completed','cancelled','no_response'];
        if ($id && in_array($new, $allowed, true)) {
            $cur = db()->prepare('SELECT status FROM appointments WHERE id=?'); $cur->execute([$id]);
            $old = $cur->fetchColumn();
            db()->prepare('UPDATE appointments SET status=? WHERE id=?')->execute([$new, $id]);
            db()->prepare('INSERT INTO appointment_status_history (appointment_id, old_status, new_status, changed_by, note) VALUES (?,?,?,?,?)')
               ->execute([$id, $old, $new, $u['id'], trim((string)($_POST['note'] ?? '')) ?: null]);
            audit_log('status_change', 'appointments', $id);
            flash('success', 'Appointment status updated.');
        }
    }
    if ($_POST['action'] === 'note') {
        $note = trim((string)($_POST['note_text'] ?? ''));
        if ($id && $note !== '') {
            db()->prepare('INSERT INTO appointment_notes (appointment_id, note, added_by) VALUES (?,?,?)')->execute([$id, $note, $u['id']]);
            audit_log('add_note', 'appointments', $id);
            flash('success', 'Note added.');
        }
    }
    redirect(APP_URL . '/admin/appointments.php' . (isset($_GET['view']) ? '?view=' . (int)$_GET['view'] : ''));
}

// --- detail view ---
if (isset($_GET['view'])):
    $id = (int)$_GET['view'];
    $st = db()->prepare('SELECT a.*, l.name AS loc_name FROM appointments a LEFT JOIN clinic_locations l ON l.id=a.location_id WHERE a.id=?');
    $st->execute([$id]); $a = $st->fetch();
    if (!$a) { echo '<div class="panel">Enquiry not found.</div>'; require __DIR__ . '/_footer.php'; exit; }
    $hist = db()->prepare('SELECT h.*, au.name FROM appointment_status_history h LEFT JOIN admin_users au ON au.id=h.changed_by WHERE h.appointment_id=? ORDER BY h.id DESC');
    $hist->execute([$id]); $hist = $hist->fetchAll();
    $notes = db()->prepare('SELECT n.*, au.name FROM appointment_notes n LEFT JOIN admin_users au ON au.id=n.added_by WHERE n.appointment_id=? ORDER BY n.id DESC');
    $notes->execute([$id]); $notes = $notes->fetchAll();
?>
<div class="panel">
  <h2><?= e($a['reference']) ?> — <?= e($a['patient_name']) ?></h2>
  <table>
    <tr><th style="width:200px">Mobile</th><td><?= e($a['mobile']) ?></td></tr>
    <tr><th>Email</th><td><?= e($a['email'] ?? '—') ?></td></tr>
    <tr><th>Clinic</th><td><?= e($a['loc_name'] ?? '—') ?></td></tr>
    <tr><th>Doctor</th><td><?= e($a['requested_doctor']) ?></td></tr>
    <tr><th>Category</th><td><?= e($a['category']) ?></td></tr>
    <tr><th>Preferred</th><td><?= e($a['preferred_date']) ?> <?= e($a['preferred_time'] ?? '') ?></td></tr>
    <tr><th>Message</th><td><?= nl2br(e($a['message'] ?? '—')) ?></td></tr>
    <tr><th>Status</th><td><span class="badge <?= e($a['status']) ?>"><?= e(str_replace('_',' ',$a['status'])) ?></span></td></tr>
    <tr><th>Submitted</th><td><?= e($a['created_at']) ?></td></tr>
  </table>
</div>
<div class="panel">
  <h2>Update Status</h2>
  <form method="post" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><input type="hidden" name="action" value="status">
    <select name="status">
      <?php foreach (['new','contacted','pending_confirmation','confirmed','rescheduled','completed','cancelled','no_response'] as $s): ?>
      <option value="<?= $s ?>" <?= $a['status']===$s?'selected':'' ?>><?= ucwords(str_replace('_',' ',$s)) ?></option>
      <?php endforeach; ?>
    </select>
    <input type="text" name="note" placeholder="Note (optional)" style="flex:1;min-width:220px;padding:9px 12px;border:1.5px solid var(--line);border-radius:8px">
    <button class="btn btn-primary">Update</button>
  </form>
</div>
<div class="panel">
  <h2>Internal Notes</h2>
  <?php foreach ($notes as $n): ?><p style="font-size:.9rem;border-bottom:1px solid var(--line);padding:8px 0"><strong><?= e($n['name'] ?? 'Staff') ?>:</strong> <?= e($n['note']) ?> <small style="color:var(--muted)">(<?= e($n['created_at']) ?>)</small></p><?php endforeach; ?>
  <?php if (!$notes): ?><p style="color:var(--muted);font-size:.9rem">No notes yet.</p><?php endif; ?>
  <form method="post" style="margin-top:12px;display:flex;gap:10px">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><input type="hidden" name="action" value="note">
    <input type="text" name="note_text" placeholder="Add an internal note…" required style="flex:1;padding:9px 12px;border:1.5px solid var(--line);border-radius:8px">
    <button class="btn btn-ghost">Add Note</button>
  </form>
</div>
<div class="panel">
  <h2>Status History</h2>
  <table><tr><th>From</th><th>To</th><th>By</th><th>Note</th><th>Time</th></tr>
  <?php foreach ($hist as $h): ?><tr><td><?= e($h['old_status'] ?? '—') ?></td><td><?= e($h['new_status']) ?></td><td><?= e($h['name'] ?? 'System') ?></td><td><?= e($h['note'] ?? '') ?></td><td><?= e($h['created_at']) ?></td></tr><?php endforeach; ?>
  </table>
</div>
<?php
// --- list view ---
else:
    $status = (string)($_GET['status'] ?? '');
    $q = trim((string)($_GET['q'] ?? ''));
    $where = '1=1'; $params = [];
    if ($status) { $where .= ' AND a.status = ?'; $params[] = $status; }
    if ($q) { $where .= ' AND (a.reference LIKE ? OR a.patient_name LIKE ? OR a.mobile LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; $params[] = "%$q%"; }
    $page = max(1,(int)($_GET['page'] ?? 1)); $per = 15; $off = ($page-1)*$per;
    $st = db()->prepare("SELECT SQL_CALC_FOUND_ROWS a.*, l.name AS loc_name FROM appointments a LEFT JOIN clinic_locations l ON l.id=a.location_id WHERE $where ORDER BY a.created_at DESC LIMIT $per OFFSET $off");
    $st->execute($params);
    $rows = $st->fetchAll();
    $total = (int)db()->query('SELECT FOUND_ROWS()')->fetchColumn();
    $pages = max(1,(int)ceil($total/$per));
?>
<div class="panel">
  <form class="toolbar" method="get">
    <input type="text" name="q" placeholder="Search reference / name / mobile" value="<?= e($q) ?>">
    <select name="status"><option value="">All statuses</option>
      <?php foreach (['new','contacted','pending_confirmation','confirmed','rescheduled','completed','cancelled','no_response'] as $s): ?>
      <option value="<?= $s ?>" <?= $status===$s?'selected':'' ?>><?= ucwords(str_replace('_',' ',$s)) ?></option><?php endforeach; ?>
    </select>
    <button class="btn btn-primary btn-sm">Filter</button>
    <span style="margin-left:auto;font-size:.85rem;color:var(--muted)"><?= $total ?> enquiries</span>
  </form>
  <table>
    <tr><th>Reference</th><th>Patient</th><th>Clinic</th><th>Category</th><th>Preferred Date</th><th>Status</th><th></th></tr>
    <?php foreach ($rows as $a): ?>
    <tr>
      <td><?= e($a['reference']) ?></td>
      <td><?= e($a['patient_name']) ?><br><small style="color:var(--muted)"><?= e($a['mobile']) ?></small></td>
      <td><?= e($a['loc_name'] ?? '—') ?></td><td><?= e($a['category']) ?></td><td><?= e($a['preferred_date']) ?></td>
      <td><span class="badge <?= e($a['status']) ?>"><?= e(str_replace('_',' ',$a['status'])) ?></span></td>
      <td><a class="btn btn-ghost btn-sm" href="?view=<?= (int)$a['id'] ?>">Manage</a></td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="7" style="text-align:center;color:var(--muted)">No enquiries found.</td></tr><?php endif; ?>
  </table>
  <?php if ($pages>1): ?><div class="pagination"><?php for($i=1;$i<=$pages;$i++): ?><?= $i===$page?'<span class="current">'.$i.'</span>':'<a href="?page='.$i.'&status='.e($status).'&q='.e($q).'">'.$i.'</a>' ?><?php endfor; ?></div><?php endif; ?>
</div>
<?php endif; require_once __DIR__ . '/_footer.php'; ?>
