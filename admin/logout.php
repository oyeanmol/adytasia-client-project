<?php
require_once __DIR__ . '/includes/admin_auth.php';

admin_logout_session(true);
header('Location: /admin/login.php');
exit;
