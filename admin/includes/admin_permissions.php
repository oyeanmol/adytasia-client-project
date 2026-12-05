<?php
/**
 * Admin role & permission checks.
 * Currently supports single 'super_admin' role.
 */

function admin_has_role(array $admin, string $role = 'super_admin'): bool
{
    return ($admin['role'] ?? '') === $role && ($admin['status'] ?? '') === 'active';
}

function admin_require_super_admin(array $admin): void
{
    if (!admin_has_role($admin, 'super_admin')) {
        http_response_code(403);
        exit('Forbidden: Super Admin privileges required.');
    }
}
