<?php
declare(strict_types=1);
$pageHeading = 'Contact Enquiries';
require_once __DIR__ . '/_header.php';
require_role(['Super Admin','Appointment Manager']);
if (isset($_POST['status'])) {
    verify_csrf();
    db()->prepare('UPDATE contact_enquiries SET status=? WHERE id=?')->execute([(string)$_POST['status'], (int)$_POST['id']]);
    flash('success','Enquiry updated.');
    redirect(APP_URL.'/admin/enquiries.php');
}
if (isset($_POST['delete_id'])) {
    verify_csrf();
    db()->prepare('DELETE FROM contact_enquiries WHERE id=?')->execute([(int)$_POST['delete_id']]);
    flash('success','Enquiry deleted.');
    redirect(APP_URL.'/admin/enquiries.php');
}
$rows = db()->query('SELECT * FROM contact_enquiries ORDER BY id DESC LIMIT 200')->fetchAll();
?>
<div class="panel">
  <h2>Website Contact Messages</h2>
  <table><tr><th>Name</th><th>Contact</th><th>Message</th><th>Status</th><th></th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><strong><?= e($r['name']) ?></strong><br><small style="color:var(--muted)"><?= e($r['created_at']) ?></small></td>
    <td><?= e($r['email'] ?? '') ?><br><?= e($r['phone'] ?? '') ?></td>
    <td style="max-width:380px"><?= e($r['message']) ?></td>
    <td><span class="badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
    <td class="actions">
      <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
        <select name="status"><option value="replied" <?= $r['status']==='replied'?'selected':'' ?>>Replied</option><option value="closed" <?= $r['status']==='closed'?'selected':'' ?>>Closed</option></select>
        <button class="btn btn-ghost btn-sm">Set</button>
      </form>
      <form method="post" onsubmit="return confirm('Delete?')"><?= csrf_field() ?><input type="hidden" name="delete_id" value="<?= (int)$r['id'] ?>"><button class="btn btn-danger btn-sm">Del</button></form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="5" style="text-align:center;color:var(--muted)">No enquiries yet.</td></tr><?php endif; ?>
  </table>
</div>
<?php require_once __DIR__ . '/_footer.php'; ?>
