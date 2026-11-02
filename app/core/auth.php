<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_start();
}

function admin_user(): ?array {
    return $_SESSION['admin'] ?? null;
}

function require_login(): void {
    if (!admin_user()) {
        flash('error', 'Please log in to continue.');
        redirect(APP_URL . '/admin/login.php');
    }
}

function has_role(array $roles): bool {
    $u = admin_user();
    return $u && in_array($u['role'], $roles, true);
}

function require_role(array $roles): void {
    require_login();
    if (!has_role($roles)) {
        http_response_code(403);
        exit('Access denied: insufficient permissions.');
    }
}

function attempt_login(string $email, string $password): bool {
    // simple in-session throttling
    $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0);
    if ($_SESSION['login_attempts'] >= 5 && (time() - ($_SESSION['last_attempt'] ?? 0)) < 900) {
        return false;
    }
    $st = db()->prepare('SELECT u.*, r.role_name FROM admin_users u JOIN roles r ON r.id = u.role_id WHERE u.email = ? AND u.status = "active"');
    $st->execute([$email]);
    $u = $st->fetch();
    if ($u && password_verify($password, $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = [
            'id'    => (int)$u['id'],
            'name'  => $u['name'],
            'email' => $u['email'],
            'role'  => $u['role_name'],
        ];
        $_SESSION['login_attempts'] = 0;
        audit_log('login', 'admin_users', (int)$u['id']);
        return true;
    }
    $_SESSION['login_attempts']++;
    $_SESSION['last_attempt'] = time();
    return false;
}

function audit_log(string $action, string $entity = '', int $entityId = 0): void {
    try {
        $st = db()->prepare('INSERT INTO admin_audit_logs (user_id, action, entity, entity_id, created_at) VALUES (?,?,?,?,NOW())');
        $st->execute([admin_user()['id'] ?? null, $action, $entity, $entityId]);
    } catch (Throwable $e) { /* fail silently */ }
}

function save_upload(string $field, string $subdir = ''): ?string {
    if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) { return null; }
    $f = $_FILES[$field];
    if ($f['size'] > 3 * 1024 * 1024) { return null; }
    $info = new finfo(FILEINFO_MIME_TYPE);
    $mime = $info->file($f['tmp_name']);
    $exts = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($exts[$mime])) { return null; }
    $dir = UPLOAD_DIR . ($subdir ? '/' . $subdir : '');
    if (!is_dir($dir)) { mkdir($dir, 0755, true); }
    $name = bin2hex(random_bytes(12)) . '.' . $exts[$mime];
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) { return null; }
    return 'storage/uploads' . ($subdir ? '/' . $subdir : '') . '/' . $name;
}
