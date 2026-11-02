<?php
declare(strict_types=1);
$pageHeading = 'Dashboard';
require_once __DIR__ . '/_header.php';

$count = fn(string $sql) => (int)db()->query($sql)->fetchColumn();
$stats = [
    'Total Enquiries'    => $count("SELECT COUNT(*) FROM appointments"),
    'New Enquiries'      => $count("SELECT COUNT(*) FROM appointments WHERE status='new'"),
    'Confirmed'          => $count("SELECT COUNT(*) FROM appointments WHERE status='confirmed'"),
    'Pending Follow-up'  => $count("SELECT COUNT(*) FROM appointments WHERE status IN ('contacted','pending_confirmation')"),
    'Published Treatments' => $count("SELECT COUNT(*) FROM treatments WHERE status='published'"),
    'Published Conditions' => $count("SELECT COUNT(*) FROM eye_conditions WHERE status='published'"),
    'Published Articles' => $count("SELECT COUNT(*) FROM blog_posts WHERE status='published'"),
    'Draft Content'      => $count("SELECT (SELECT COUNT(*) FROM treatments WHERE status='draft') + (SELECT COUNT(*) FROM eye_conditions WHERE status='draft') + (SELECT COUNT(*) FROM blog_posts WHERE status='draft')"),
];
$recent = db()->query("SELECT * FROM appointments ORDER BY created_at DESC LIMIT 8")->fetchAll();
$logs = db()->query("SELECT l.*, u.name FROM admin_audit_logs l LEFT JOIN admin_users u ON u.id=l.user_id ORDER BY l.id DESC LIMIT 8")->fetchAll();
?>
<div class="cards">
  <?php foreach ($stats as $label => $n): ?>
  <div class="stat"><div class="n"><?= $n ?></div><div class="l"><?= e($label) ?></div></div>
  <?php endforeach; ?>
</div>
<div class="panel">
  <h2>Recent Appointment Enquiries</h2>
  <table><tr><th>Reference</th><th>Patient</th><th>Category</th><th>Date</th><th>Status</th><th></th></tr>
  <?php foreach ($recent as $a): ?>
    <tr><td><?= e($a['reference']) ?></td><td><?= e($a['patient_name']) ?><br><small style="color:var(--muted)"><?= e($a['mobile']) ?></small></td><td><?= e($a['category']) ?></td><td><?= e($a['preferred_date']) ?></td><td><span class="badge <?= e($a['status']) ?>"><?= e(str_replace('_',' ',$a['status'])) ?></span></td><td><a class="btn btn-ghost btn-sm" href="appointments.php?view=<?= (int)$a['id'] ?>">Open</a></td></tr>
  <?php endforeach; ?>
  <?php if (!$recent): ?><tr><td colspan="6" style="text-align:center;color:var(--muted)">No enquiries yet.</td></tr><?php endif; ?>
  </table>
</div>
<div class="panel">
  <h2>Recent Admin Activity</h2>
  <table><tr><th>User</th><th>Action</th><th>Entity</th><th>Time</th></tr>
  <?php foreach ($logs as $l): ?>
    <tr><td><?= e($l['name'] ?? 'System') ?></td><td><?= e($l['action']) ?></td><td><?= e($l['entity']) ?> #<?= (int)$l['entity_id'] ?></td><td><?= e($l['created_at']) ?></td></tr>
  <?php endforeach; ?>
  <?php if (!$logs): ?><tr><td colspan="4" style="text-align:center;color:var(--muted)">No activity logged yet.</td></tr><?php endif; ?>
  </table>
</div>
<?php require_once __DIR__ . '/_footer.php'; ?>
