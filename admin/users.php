<?php
declare(strict_types=1);
$pageHeading = 'Users & Roles';
require_once __DIR__ . '/_header.php';
require_role(['Super Admin']);

if (isset($_POST['save_user'])) {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $name = trim((string)$_POST['name']);
    $email = trim((string)$_POST['email']);
    $roleId = (int)$_POST['role_id'];
    $status = (string)$_POST['status'];
    $pass = (string)($_POST['password'] ?? '');
    $validRoles = array_map('intval', db()->query('SELECT id FROM roles')->fetchAll(PDO::FETCH_COLUMN));
    if ($name === '' || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150
        || !in_array($roleId, $validRoles, true) || !in_array($status, ['active', 'disabled'], true)) {
        flash('error', 'Enter a valid name, email, role, and status.');
        redirect(APP_URL . '/admin/users.php');
    }
    if (($id === 0 || $pass !== '') && strlen($pass) < 12) {
        flash('error', 'Passwords must be at least 12 characters.');
        redirect(APP_URL . '/admin/users.php');
    }
    if ($id > 0) {
        if ($pass !== '') {
            db()->prepare('UPDATE admin_users SET name=?, email=?, role_id=?, status=?, password_hash=? WHERE id=?')
                ->execute([$name, $email, $roleId, $status, password_hash($pass, PASSWORD_DEFAULT), $id]);
        } else {
            db()->prepare('UPDATE admin_users SET name=?, email=?, role_id=?, status=? WHERE id=?')
                ->execute([$name, $email, $roleId, $status, $id]);
        }
        audit_log('update','admin_users',$id);
        flash('success','User updated.');
    } else {
        db()->prepare('INSERT INTO admin_users (name,email,password_hash,role_id,status) VALUES (?,?,?,?,?)')
            ->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT), $roleId, $status]);
        audit_log('create','admin_users',(int)db()->lastInsertId());
        flash('success','User created.');
    }
    redirect(APP_URL.'/admin/users.php');
}
if (isset($_POST['delete_id'])) {
    verify_csrf();
    $id = (int)$_POST['delete_id'];
    if ($id !== (int)$u['id']) { db()->prepare('DELETE FROM admin_users WHERE id=?')->execute([$id]); flash('success','User deleted.'); }
    else { flash('error','You cannot delete your own account.'); }
    redirect(APP_URL.'/admin/users.php');
}
$roles = db()->query('SELECT * FROM roles ORDER BY id')->fetchAll();
$users = db()->query('SELECT u.*, r.role_name FROM admin_users u JOIN roles r ON r.id=u.role_id ORDER BY u.id')->fetchAll();
$edit = null;
if (isset($_GET['edit'])) { $s = db()->prepare('SELECT * FROM admin_users WHERE id=?'); $s->execute([(int)$_GET['edit']]); $edit = $s->fetch(); }
if (isset($_GET['add']) || $edit):
?>
<div class="panel">
  <h2><?= $edit ? 'Edit' : 'Add' ?> User</h2>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="save_user" value="1"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
  <div class="form-2">
    <div class="field"><label>Name</label><input name="name" required value="<?= e($edit['name'] ?? '') ?>"></div>
    <div class="field"><label>Email</label><input type="email" name="email" required value="<?= e($edit['email'] ?? '') ?>"></div>
    <div class="field"><label>Role</label><select name="role_id"><?php foreach ($roles as $r): ?><option value="<?= (int)$r['id'] ?>" <?= ($edit['role_id'] ?? 0)==$r['id']?'selected':'' ?>><?= e($r['role_name']) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label>Status</label><select name="status"><option value="active" <?= ($edit['status'] ?? '')==='active'?'selected':'' ?>>Active</option><option value="disabled" <?= ($edit['status'] ?? '')==='disabled'?'selected':'' ?>>Disabled</option></select></div>
    <div class="field"><label>Password <?= $edit ? '(leave blank to keep current)' : '' ?></label><input type="password" name="password" autocomplete="new-password" <?= $edit ? '' : 'required' ?> minlength="12"></div>
  </div>
  <button class="btn btn-primary">Save</button> <a class="btn btn-ghost" href="users.php">Cancel</a></form>
</div>
<?php else: ?>
<div class="panel">
  <div style="display:flex;justify-content:space-between;margin-bottom:16px"><h2 style="margin:0">Admin Users</h2><a class="btn btn-primary" href="?add=1">+ Add User</a></div>
  <table><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last Login</th><th></th></tr>
  <?php foreach ($users as $x): ?>
  <tr>
    <td><strong><?= e($x['name']) ?></strong><?= (int)$x['id'] === (int)$u['id'] ? ' <small style="color:var(--primary)">(you)</small>' : '' ?></td>
    <td><?= e($x['email']) ?></td><td><?= e($x['role_name']) ?></td>
    <td><span class="badge <?= e($x['status']) ?>"><?= e($x['status']) ?></span></td>
    <td style="font-size:.84rem;color:var(--muted)"><?= e($x['last_login'] ?? '—') ?></td>
    <td class="actions">
      <a class="btn btn-ghost btn-sm" href="?edit=<?= (int)$x['id'] ?>">Edit</a>
      <?php if ((int)$x['id'] !== (int)$u['id']): ?>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="delete_id" value="<?= (int)$x['id'] ?>"><button class="btn btn-danger btn-sm">Del</button></form>
      <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
  </table>
</div>
<?php endif; require_once __DIR__ . '/_footer.php'; ?>
