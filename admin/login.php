<?php
require_once __DIR__ . '/includes/admin_auth.php';

if (!headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}

if (admin_current_user() !== null) {
    header('Location: /admin/dashboard.php');
    exit;
}

$loginError = '';
$provisioned = admin_has_provisioned_account();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['_admin_csrf'] ?? '';
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!admin_verify_csrf($csrf)) {
        $loginError = 'Invalid security token. Please refresh and try again.';
    } elseif ($username === '' || $password === '') {
        $loginError = 'Please enter both username and password.';
    } else {
        [$ok, $msg] = admin_authenticate($username, $password);
        if ($ok) {
            header('Location: /admin/dashboard.php');
            exit;
        }
        $loginError = $msg;
    }
}

$cssVer = (int) @filemtime(__DIR__ . '/assets/css/admin.css');
$jsVer = (int) @filemtime(__DIR__ . '/assets/js/admin.js');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login — FameGrowHub</title>
  <link rel="icon" type="image/jpeg" href="/assets/images/famegrowhub-logo.jpg">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
  <link rel="stylesheet" href="/admin/assets/css/admin.css?v=<?php echo $cssVer; ?>">
</head>
<body class="fgh-admin-body">
<div class="fgh-adm-login-wrap">
  <div class="fgh-adm-login-card">
    <div style="text-align:center; margin-bottom:20px;">
      <img src="/assets/images/famegrowhub-logo.jpg" alt="FameGrowHub Logo" style="width:68px; height:68px; border-radius:16px; border:2px solid #FFC928; object-fit:cover; box-shadow:0 0 20px rgba(176,0,255,0.5);">
      <div style="font-size:22px; font-weight:800; margin-top:10px;">FameGrow<span style="color:#FFC928;">Hub</span></div>
      <div style="font-size:12px; color:#B9B2CC; text-transform:uppercase; letter-spacing:0.8px;">Admin Control Center</div>
    </div>

    <?php if (!$provisioned): ?>
      <div class="fgh-adm-alert fgh-adm-alert-warning" role="alert">
        No Super Admin account has been provisioned yet. Run <code>php scripts/create_super_admin.php</code> on the server CLI to provision access.
      </div>
    <?php endif; ?>

    <?php if ($loginError !== ''): ?>
      <div class="fgh-adm-alert fgh-adm-alert-danger" role="alert">
        <?php echo admin_e($loginError); ?>
      </div>
    <?php endif; ?>

    <form method="post" action="/admin/login.php" id="fgh-adm-login-form">
      <?php echo admin_csrf_field(); ?>
      <div style="margin-bottom:14px;">
        <label for="adm-username" style="display:block; margin-bottom:6px; font-size:13px; color:#D8D1EE;">Admin Username</label>
        <div class="fgh-adm-input-wrap">
          <i class="far fa-user fgh-adm-input-icon" aria-hidden="true"></i>
          <input id="adm-username" name="username" type="text" class="fgh-adm-input" placeholder="Username" autocomplete="username" required>
        </div>
      </div>

      <div style="margin-bottom:20px;">
        <label for="adm-password" style="display:block; margin-bottom:6px; font-size:13px; color:#D8D1EE;">Password</label>
        <div class="fgh-adm-input-wrap">
          <i class="far fa-lock fgh-adm-input-icon" aria-hidden="true"></i>
          <input id="adm-password" name="password" type="password" class="fgh-adm-input" placeholder="Password" autocomplete="current-password" required>
          <button type="button" class="fgh-adm-eye-btn" data-toggle-pw="adm-password" aria-label="Toggle password visibility">
            <i class="far fa-eye" aria-hidden="true"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="fgh-adm-btn fgh-adm-btn-primary" style="width:100%; height:44px; font-size:14.5px;" id="fgh-adm-login-btn">
        <i class="fas fa-shield-alt"></i> Sign In to Admin Panel
      </button>
    </form>
  </div>
</div>
<script src="/admin/assets/js/admin.js?v=<?php echo $jsVer; ?>"></script>
<script>
document.getElementById('fgh-adm-login-form').addEventListener('submit', function () {
  var btn = document.getElementById('fgh-adm-login-btn');
  if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing in...'; }
});
</script>
</body>
</html>
