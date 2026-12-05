<?php
/**
 * Admin CSRF protection bound strictly to the isolated admin session.
 */

function admin_csrf_token(): string
{
    if (empty($_SESSION['_admin_csrf_token'])) {
        $_SESSION['_admin_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_admin_csrf_token'];
}

function admin_verify_csrf(?string $token): bool
{
    if (empty($token) || empty($_SESSION['_admin_csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['_admin_csrf_token'], $token);
}

function admin_csrf_field(): string
{
    return '<input type="hidden" name="_admin_csrf" value="' . admin_e(admin_csrf_token()) . '">';
}
