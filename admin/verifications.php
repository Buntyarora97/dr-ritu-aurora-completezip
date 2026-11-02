<?php
declare(strict_types=1);
$pageHeading = 'Verification Records';
require_once __DIR__ . '/_header.php';
require_role(['Super Admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $status = (string)($_POST['publication_status'] ?? 'internal');
    $wording = trim((string)($_POST['approved_wording'] ?? ''));
    $notes = trim((string)($_POST['notes'] ?? ''));
    if (!in_array($status, ['internal', 'approved'], true)) {
        flash('error', 'Invalid verification status.');
        redirect(APP_URL . '/admin/verifications.php');
    }
    $statement = db()->prepare('SELECT source_url, item FROM verification_records WHERE id=?');
    $statement->execute([$id]);
    $record = $statement->fetch();
    if (!$record) {
        flash('error', 'Verification record not found.');
        redirect(APP_URL . '/admin/verifications.php');
    }
    if ($status === 'approved' && (!$record['source_url'] || $wording === '')) {
        flash('error', 'Approved records need a source URL and approved public wording.');
        redirect(APP_URL . '/admin/verifications.php');
    }
    db()->prepare('UPDATE verification_records SET publication_status=?, approved_wording=?, notes=? WHERE id=?')
        ->execute([$status, $wording ?: null, $notes ?: null, $id]);
    audit_log('verification_update', 'verification_records', $id);
    flash('success', 'Verification record updated.');
    redirect(APP_URL . '/admin/verifications.php');
}

$records = db()->query('SELECT * FROM verification_records ORDER BY publication_status ASC, id ASC')->fetchAll();
?>
<div class="panel">
  <h2>Clinic Confirmation Queue</h2>
  <p class="notice">Keep unresolved credentials, memberships, achievements, and personal images internal. Approve public wording only after the underlying claim is confirmed by an authoritative record.</p>
  <?php foreach ($records as $record): ?>
    <div class="verification-card">
      <h3><?= e($record['item']) ?> <span class="badge <?= e($record['publication_status']) ?>"><?= e($record['publication_status']) ?></span></h3>
      <p><strong>Source:</strong> <?= e($record['source'] ?? 'Not recorded') ?></p>
      <?php if ($record['source_url']): ?><p><strong>Reference:</strong> <a href="<?= e($record['source_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($record['source_url']) ?></a></p><?php endif; ?>
      <p><strong>Confidence:</strong> <?= e($record['confidence']) ?> · <strong>Checked:</strong> <?= e($record['verified_date'] ?? '—') ?></p>
      <p><?= e($record['notes'] ?? '') ?></p>
      <form method="post" class="form-2">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$record['id'] ?>">
        <div class="field"><label>Publication status</label><select name="publication_status"><option value="internal" <?= $record['publication_status'] === 'internal' ? 'selected' : '' ?>>Internal / pending</option><option value="approved" <?= $record['publication_status'] === 'approved' ? 'selected' : '' ?>>Approved</option></select></div>
        <div class="field"><label>Approved public wording</label><input name="approved_wording" value="<?= e($record['approved_wording'] ?? '') ?>"></div>
        <div class="field" style="grid-column:1/-1"><label>Notes</label><textarea name="notes" rows="2"><?= e($record['notes'] ?? '') ?></textarea></div>
        <div><button class="btn btn-primary" type="submit">Save Verification</button></div>
      </form>
    </div>
  <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/_footer.php'; ?>
