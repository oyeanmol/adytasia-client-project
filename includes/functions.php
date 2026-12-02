<?php
/**
 * Shared helper functions for session, CSRF protection, SQLite auth, and rendering.
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Return or generate a per-session CSRF token.
 */
function get_csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = base64_encode(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

/**
 * Verify a submitted CSRF token against the session token.
 */
function verify_csrf_token(?string $token): bool
{
    if (empty($token) || empty($_SESSION['_csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['_csrf_token'], $token);
}

/**
 * Escape HTML special characters safely.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Return active navbar CSS class when route matches.
 */
function nav_active_class(string $activeNav, string $item): string
{
    return $activeNav === $item ? 'component-navbar-nav-link-active__navbar-public' : '';
}

/**
 * Verify Google reCAPTCHA token server-side when configured via env vars.
 */
function verify_recaptcha_if_configured(?string $responseToken): bool
{
    if (RECAPTCHA_SECRET_KEY === '' || RECAPTCHA_SITE_KEY === '') {
        return true;
    }
    if (empty($responseToken)) {
        return false;
    }
    $ctx = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => http_build_query([
                'secret' => RECAPTCHA_SECRET_KEY,
                'response' => $responseToken,
                'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
            ]),
            'timeout' => 5,
        ],
    ]);
    $raw = @file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, $ctx);
    if ($raw === false) {
        return false;
    }
    $decoded = json_decode($raw, true);
    return !empty($decoded['success']);
}

/**
 * Register a new local user in SQLite with password_hash().
 */
function register_local_user(string $username, string $email, string $whatsapp, string $password): array
{
    $pdo = get_db();
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :u OR email = :e LIMIT 1');
    $stmt->execute([':u' => $username, ':e' => $email]);
    if ($stmt->fetch()) {
        return [false, 'An account with this username or email already exists.'];
    }

    $apiKey = bin2hex(random_bytes(32));
    $ins = $pdo->prepare(
        'INSERT INTO users (username, email, whatsapp, password_hash, balance, api_key)
         VALUES (:u, :e, :w, :p, 0.00, :k)'
    );
    $ins->execute([
        ':u' => $username,
        ':e' => $email,
        ':w' => $whatsapp,
        ':p' => password_hash($password, PASSWORD_DEFAULT),
        ':k' => $apiKey,
    ]);

    return [true, 'Account created successfully.'];
}

/**
 * Authenticate a local user against SQLite with password_verify().
 */
function authenticate_local_user(string $username, string $password): array
{
    $pdo = get_db();
    $stmt = $pdo->prepare('SELECT id, username, email, password_hash, balance, api_key FROM users WHERE username = :u OR email = :u LIMIT 1');
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return [false, 'Invalid username or password.'];
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'username' => $user['username'],
        'email' => $user['email'],
        'api_key' => $user['api_key'],
    ];

    return [true, 'Signed in successfully.'];
}

/**
 * Create a 1-hour password reset token in SQLite.
 */
function create_password_reset_token(string $email): ?string
{
    $pdo = get_db();
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :e LIMIT 1');
    $stmt->execute([':e' => $email]);
    $user = $stmt->fetch();
    if (!$user) {
        return null;
    }

    $rawToken = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $rawToken);
    $expiresAt = gmdate('Y-m-d H:i:s', time() + 3600);

    $ins = $pdo->prepare('INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (:uid, :th, :exp)');
    $ins->execute([
        ':uid' => (int) $user['id'],
        ':th' => $tokenHash,
        ':exp' => $expiresAt,
    ]);

    return $rawToken;
}

/**
 * Verify and consume a password reset token, updating the user password.
 */
function complete_password_reset(string $rawToken, string $newPassword): array
{
    $pdo = get_db();
    $tokenHash = hash('sha256', $rawToken);
    $stmt = $pdo->prepare(
        'SELECT id, user_id, expires_at, used_at FROM password_resets WHERE token_hash = :th LIMIT 1'
    );
    $stmt->execute([':th' => $tokenHash]);
    $row = $stmt->fetch();

    if (!$row || $row['used_at'] !== null || strtotime($row['expires_at'] . ' UTC') < time()) {
        return [false, 'This password reset link is invalid or has expired.'];
    }

    $pdo->beginTransaction();
    try {
        $updUser = $pdo->prepare('UPDATE users SET password_hash = :ph WHERE id = :uid');
        $updUser->execute([
            ':ph' => password_hash($newPassword, PASSWORD_DEFAULT),
            ':uid' => (int) $row['user_id'],
        ]);

        $updToken = $pdo->prepare("UPDATE password_resets SET used_at = datetime('now') WHERE id = :id");
        $updToken->execute([':id' => (int) $row['id']]);
        $pdo->commit();
        return [true, 'Password updated successfully. You can now sign in.'];
    } catch (Throwable $e) {
        $pdo->rollBack();
        return [false, 'Unable to update password. Please try again.'];
    }
}

/**
 * Return currently signed-in local user, or null.
 */
function current_local_user(): ?array
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
}

/**
 * Redirect unauthenticated visitors to the local login page.
 */
function require_local_auth(): array
{
    $sessionUser = current_local_user();
    if ($sessionUser === null || empty($sessionUser['id'])) {
        header('Location: /');
        exit;
    }
    $record = get_user_record((int) $sessionUser['id']);
    if ($record === null) {
        $_SESSION = [];
        header('Location: /');
        exit;
    }
    return $record;
}

/**
 * Fetch fresh user row from SQLite.
 */
function get_user_record(int $userId): ?array
{
    $pdo = get_db();
    $stmt = $pdo->prepare('SELECT id, username, email, whatsapp, balance, api_key, language, timezone, twofa_secret, twofa_enabled, created_at FROM users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $userId]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Currency definitions for the authenticated header switcher.
 */
function get_supported_currencies(): array
{
    return [
        'USD' => ['symbol' => '$', 'rate' => 1.0],
        'BDT' => ['symbol' => '৳', 'rate' => 120.0],
        'EUR' => ['symbol' => '€', 'rate' => 0.92],
        'INR' => ['symbol' => '₹', 'rate' => 84.0],
        'PKR' => ['symbol' => 'Rs', 'rate' => 278.0],
    ];
}

/**
 * Handle currency selection via ?currency= and return active currency code.
 */
function get_selected_currency(): string
{
    $currencies = get_supported_currencies();
    if (isset($_GET['currency'])) {
        $req = strtoupper(trim((string) $_GET['currency']));
        if (isset($currencies[$req])) {
            $_SESSION['currency'] = $req;
        }
    }
    $cur = $_SESSION['currency'] ?? 'USD';
    return isset($currencies[$cur]) ? $cur : 'USD';
}

/**
 * Format a USD amount in the active currency.
 */
function format_currency_amount(float $usdAmount, ?string $currency = null): string
{
    $currencies = get_supported_currencies();
    $cur = $currency ?? get_selected_currency();
    $cfg = $currencies[$cur] ?? $currencies['USD'];
    $val = $usdAmount * $cfg['rate'];
    $formatted = ($val == floor($val)) ? number_format($val, 0) : number_format($val, 2);
    return $cfg['symbol'] . $formatted;
}

/**
 * Return active class for authenticated sidebar navigation links.
 */
function auth_nav_active(string $activeNav, string $item): string
{
    return $activeNav === $item ? 'component-navbar-nav-link-active__navbar-private' : '';
}
