<?php
require_once __DIR__ . '/includes/admin_auth.php';

if (admin_current_user() !== null) {
    header('Location: /admin/dashboard.php');
    exit;
}
header('Location: /admin/login.php');
exit;
