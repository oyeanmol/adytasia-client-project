#!/usr/bin/env php
<?php
/**
 * One-time interactive CLI provisioning script for FameGrowHub Super Admin.
 * Strictly CLI-only. Contains NO default credentials.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden: CLI execution only.');
}

require_once __DIR__ . '/../admin/includes/admin_db.php';

function prompt_line(string $label): string
{
    echo $label;
    $line = fgets(STDIN);
    return $line === false ? '' : trim($line);
}

function prompt_hidden(string $label): string
{
    echo $label;
    if (DIRECTORY_SEPARATOR === '\\') {
        $cmd = 'powershell -NoProfile -Command "$p = Read-Host -AsSecureString; [Runtime.InteropServices.Marshal]::PtrToStringAuto([Runtime.InteropServices.Marshal]::SecureStringToBSTR($p))"';
        $val = shell_exec($cmd);
        echo "\n";
        return $val === null ? '' : trim($val);
    }
    if (function_exists('stream_isatty') && stream_isatty(STDIN)) {
        system('stty -echo');
        $line = fgets(STDIN);
        system('stty echo');
        echo "\n";
    } else {
        $line = fgets(STDIN);
        echo "\n";
    }
    return $line === false ? '' : trim($line);
}

$pdo = get_admin_db();
$existing = (int) $pdo->query("SELECT COUNT(*) FROM admin_users WHERE role = 'super_admin'")->fetchColumn();
if ($existing > 0) {
    fwrite(STDERR, "Error: A Super Admin account already exists. Aborting duplicate provisioning.\n");
    exit(1);
}

$username = prompt_line('Super Admin Username (3-32 chars, alphanumeric/_/-): ');
if (!preg_match('/^[a-zA-Z0-9_-]{3,32}$/', $username)) {
    fwrite(STDERR, "Error: Invalid username format.\n");
    exit(1);
}

$email = prompt_line('Super Admin Email: ');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Error: Invalid email address.\n");
    exit(1);
}

$password = prompt_hidden('Super Admin Password (min 12 chars): ');
$confirm = prompt_hidden('Confirm Password: ');

if (strlen($password) < 12) {
    fwrite(STDERR, "Error: Password must be at least 12 characters.\n");
    exit(1);
}
if (!hash_equals($password, $confirm)) {
    fwrite(STDERR, "Error: Passwords do not match.\n");
    exit(1);
}

$stmt = $pdo->prepare(
    "INSERT INTO admin_users (username, email, password_hash, role, status)
     VALUES (:u, :e, :ph, 'super_admin', 'active')"
);
$stmt->execute([
    ':u' => $username,
    ':e' => $email,
    ':ph' => password_hash($password, PASSWORD_DEFAULT),
]);

echo "Super Admin account '{$username}' provisioned successfully.\n";
