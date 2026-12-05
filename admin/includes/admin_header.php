<?php
require_once __DIR__ . '/admin_auth.php';
$adminUser = $adminUser ?? admin_require_auth();
$adminPageTitle = $adminPageTitle ?? 'Admin Dashboard';
$adminBreadcrumb = $adminBreadcrumb ?? 'Overview';
$activeAdminNav = $activeAdminNav ?? 'dashboard';
$cssVer = (int) @filemtime(__DIR__ . '/../assets/css/admin.css');
$flash = admin_flash_get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo admin_e($adminPageTitle); ?> — FameGrowHub Admin</title>
  <link rel="icon" type="image/jpeg" href="/assets/images/famegrowhub-logo.jpg">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
  <link rel="stylesheet" href="/admin/assets/css/admin.css?v=<?php echo $cssVer; ?>">
</head>
<body class="fgh-admin-body">
<div class="fgh-adm-backdrop" id="fgh-adm-backdrop"></div>
<div class="fgh-adm-shell">
  <?php require __DIR__ . '/admin_sidebar.php'; ?>
  <div class="fgh-adm-main">
    <header class="fgh-adm-topbar">
      <div class="fgh-adm-topbar-left">
        <button type="button" id="fgh-adm-toggle" class="fgh-adm-toggle-btn" aria-label="Toggle sidebar">
          <i class="fas fa-bars"></i>
        </button>
        <div>
          <h1 class="fgh-adm-page-title"><?php echo admin_e($adminPageTitle); ?></h1>
          <div class="fgh-adm-breadcrumb">FameGrowHub Admin / <?php echo admin_e($adminBreadcrumb); ?></div>
        </div>
      </div>
      <div class="fgh-adm-topbar-right">
        <div class="fgh-adm-pill">
          <i class="fas fa-user-shield" style="color:#FFC928;"></i>
          <strong><?php echo admin_e($adminUser['username']); ?></strong>
          <span>(Super Admin)</span>
        </div>
        <a href="/admin/logout.php" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </div>
    </header>
    <main class="fgh-adm-content">
      <?php if ($flash): ?>
        <div class="fgh-adm-alert fgh-adm-alert-<?php echo admin_e($flash['type']); ?>" role="alert">
          <?php echo admin_e($flash['message']); ?>
        </div>
      <?php endif; ?>
