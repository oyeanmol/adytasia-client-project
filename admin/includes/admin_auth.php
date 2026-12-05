<?php
/**
 * Isolated Admin Authentication & Session Management.
 * Uses dedicated session cookie FGH_ADMIN_SESSID scoped to /admin.
 * Completely independent from customer PHPSESSID.
 */

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/admin_db.php';
require_once __DIR__ . '/admin_functions.php';
require_once __DIR__ . '/admin_csrf.php';
require_once __DIR__ . '/admin_permissions.php';

@ini_set('display_errors', '0');
@ini_set('log_errors', '1');

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower(trim(explode(',', (string) $_SERVER['HTTP_X_FORWARDED_PROTO'])[0])) === 'https');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    session_name('FGH_ADMIN_SESSID');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/admin',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function admin_has_provisioned_account(): bool
{
    $pdo = get_admin_db();
    return (int) $pdo->query("SELECT COUNT(*) FROM admin_users WHERE role = 'super_admin' AND status = 'active'")->fetchColumn() > 0;
}

function admin_rate_limit_ok(string $bucket, int $maxAttempts = 8): bool
{
    $pdo = get_admin_db();
    $stmt = $pdo->prepare('SELECT attempts, reset_at FROM rate_limits WHERE bucket = :b LIMIT 1');
    $stmt->execute([':b' => $bucket]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        return true;
    }
    if ((int) $row['reset_at'] < time()) {
        $pdo->prepare('DELETE FROM rate_limits WHERE bucket = :b')->execute([':b' => $bucket]);
        return true;
    }
    return (int) $row['attempts'] < $maxAttempts;
}

function admin_rate_limit_hit(string $bucket, int $windowSeconds = 900): void
{
    $pdo = get_admin_db();
    $now = time();
    $stmt = $pdo->prepare('SELECT attempts, reset_at FROM rate_limits WHERE bucket = :b LIMIT 1');
    $stmt->execute([':b' => $bucket]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row || (int) $row['reset_at'] < $now) {
        $pdo->prepare('INSERT OR REPLACE INTO rate_limits (bucket, attempts, reset_at) VALUES (:b, 1, :r)')
            ->execute([':b' => $bucket, ':r' => $now + $windowSeconds]);
    } else {
        $pdo->prepare('UPDATE rate_limits SET attempts = attempts + 1 WHERE bucket = :b')->execute([':b' => $bucket]);
    }
}

function admin_authenticate(string $username, string $password): array
{
    $username = trim($username);
    $ip = admin_client_ip();
    $bucket = 'admin_login:' . $ip . ':' . strtolower($username);

    if (!admin_rate_limit_ok($bucket, 8)) {
        admin_log_action(null, 'admin_login_rate_limited', 'admin_users', '', ['username_hash' => hash('sha256', strtolower($username))]);
        return [false, 'Too many failed login attempts. Please wait 15 minutes and try again.'];
    }

    $pdo = get_admin_db();
    if (!admin_has_provisioned_account()) {
        admin_log_action(null, 'admin_login_unprovisioned', 'admin_users', '', []);
        return [false, 'Invalid username or password.'];
    }

    $stmt = $pdo->prepare('SELECT id, username, email, password_hash, role, status, failed_attempts, locked_until FROM admin_users WHERE username = :u LIMIT 1');
    $stmt->execute([':u' => $username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$admin || !password_verify($password, $admin['password_hash'])) {
        admin_rate_limit_hit($bucket, 900);
        if ($admin) {
            $pdo->prepare("UPDATE admin_users SET failed_attempts = failed_attempts + 1, updated_at = datetime('now') WHERE id = :id")
                ->execute([':id' => (int) $admin['id']]);
        }
        admin_log_action($admin ? (int) $admin['id'] : null, 'admin_login_failed', 'admin_users', $admin ? (string) $admin['id'] : '', []);
        return [false, 'Invalid username or password.'];
    }

    if (($admin['status'] ?? '') !== 'active' || ($admin['role'] ?? '') !== 'super_admin') {
        admin_log_action((int) $admin['id'], 'admin_login_disabled', 'admin_users', (string) $admin['id'], []);
        return [false, 'This administrator account is disabled.'];
    }

    $pdo->prepare('DELETE FROM rate_limits WHERE bucket = :b')->execute([':b' => $bucket]);
    $pdo->prepare("UPDATE admin_users SET failed_attempts = 0, locked_until = NULL, last_login_at = datetime('now'), last_login_ip = :ip, updated_at = datetime('now') WHERE id = :id")
        ->execute([':ip' => $ip, ':id' => (int) $admin['id']]);

    session_regenerate_id(true);
    $_SESSION['admin_user'] = [
        'id' => (int) $admin['id'],
        'username' => $admin['username'],
        'email' => $admin['email'],
        'role' => $admin['role'],
    ];
    $_SESSION['admin_last_activity'] = time();
    $_SESSION['_admin_csrf_token'] = bin2hex(random_bytes(32));

    admin_log_action((int) $admin['id'], 'admin_login_success', 'admin_users', (string) $admin['id'], []);
    return [true, 'Signed in successfully.'];
}

function admin_current_user(): ?array
{
    if (!isset($_SESSION['admin_user']) || !is_array($_SESSION['admin_user'])) {
        return null;
    }
    $maxIdle = 3600; // 1 hour idle timeout for admin
    if (isset($_SESSION['admin_last_activity']) && (time() - (int) $_SESSION['admin_last_activity']) > $maxIdle) {
        admin_logout_session(false);
        return null;
    }
    $_SESSION['admin_last_activity'] = time();
    return $_SESSION['admin_user'];
}

function admin_require_auth(): array
{
    if (!headers_sent()) {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');
    }
    $sess = admin_current_user();
    if ($sess === null || empty($sess['id'])) {
        header('Location: /admin/login.php');
        exit;
    }
    $pdo = get_admin_db();
    $stmt = $pdo->prepare('SELECT id, username, email, role, status, last_login_at, created_at FROM admin_users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => (int) $sess['id']]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$admin || ($admin['status'] ?? '') !== 'active' || ($admin['role'] ?? '') !== 'super_admin') {
        admin_logout_session(false);
        header('Location: /admin/login.php');
        exit;
    }
    return $admin;
}

function admin_logout_session(bool $log = true): void
{
    $aid = isset($_SESSION['admin_user']['id']) ? (int) $_SESSION['admin_user']['id'] : null;
    if ($log && $aid) {
        admin_log_action($aid, 'admin_logout', 'admin_users', (string) $aid, []);
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}
