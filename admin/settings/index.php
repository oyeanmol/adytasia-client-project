<?php
require_once __DIR__ . '/../includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_verify_csrf($_POST['_admin_csrf'] ?? '')) {
        admin_flash_set('danger', 'Invalid security token.');
        header('Location: /admin/settings/');
        exit;
    }
    $platformName = trim((string) ($_POST['platform_name'] ?? 'FameGrowHub'));
    $siteTitle = trim((string) ($_POST['site_title'] ?? ''));
    $supportEmail = trim((string) ($_POST['support_email'] ?? ''));
    $defaultCurrency = strtoupper(trim((string) ($_POST['default_currency'] ?? 'USD')));
    $maintenance = !empty($_POST['maintenance_mode']) ? '1' : '0';
    $registration = !empty($_POST['registration_enabled']) ? '1' : '0';

    if ($platformName === '' || !filter_var($supportEmail, FILTER_VALIDATE_EMAIL) || !in_array($defaultCurrency, ['USD','INR','EUR','BDT','PKR'], true)) {
        admin_flash_set('danger', 'Please enter valid platform name, support email, and currency.');
    } else {
        admin_set_setting('platform_name', $platformName);
        admin_set_setting('site_title', $siteTitle);
        admin_set_setting('support_email', $supportEmail);
        admin_set_setting('default_currency', $defaultCurrency);
        admin_set_setting('maintenance_mode', $maintenance);
        admin_set_setting('registration_enabled', $registration);
        admin_log_action((int) $adminUser['id'], 'settings_updated', 'app_settings', '', ['maintenance_mode' => $maintenance, 'registration_enabled' => $registration]);
        admin_flash_set('success', 'Platform settings saved.');
    }
    header('Location: /admin/settings/');
    exit;
}

$sName = admin_get_setting('platform_name', 'FameGrowHub');
$sTitle = admin_get_setting('site_title', 'FameGrowHub — Premium SMM Panel');
$sEmail = admin_get_setting('support_email', 'support@famegrowhub.com');
$sCurr = admin_get_setting('default_currency', 'USD');
$sMaint = admin_get_setting('maintenance_mode', '0');
$sReg = admin_get_setting('registration_enabled', '1');

$adminPageTitle = 'Platform Settings';
$adminBreadcrumb = 'Platform / Settings';
$activeAdminNav = 'settings';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-card" style="max-width:680px;">
  <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title"><i class="fas fa-cog" style="color:#FFC928;"></i> Application Preferences</h5></div>
  <form method="post">
    <?php echo admin_csrf_field(); ?>
    <div style="margin-bottom:12px;"><label>Platform Name</label><input type="text" name="platform_name" value="<?php echo admin_e($sName); ?>" class="fgh-adm-input" required></div>
    <div style="margin-bottom:12px;"><label>Website Title</label><input type="text" name="site_title" value="<?php echo admin_e($sTitle); ?>" class="fgh-adm-input" required></div>
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:14px;">
      <div><label>Support Contact Email</label><input type="email" name="support_email" value="<?php echo admin_e($sEmail); ?>" class="fgh-adm-input" required></div>
      <div>
        <label>Default Currency</label>
        <select name="default_currency" class="fgh-adm-select">
          <?php foreach (['USD','INR','EUR','BDT','PKR'] as $c): ?>
            <option value="<?php echo $c; ?>" <?php echo $sCurr === $c ? 'selected' : ''; ?>><?php echo $c; ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div style="display:flex; gap:20px; margin-bottom:18px; flex-wrap:wrap;">
      <label><input type="checkbox" name="registration_enabled" value="1" <?php echo $sReg === '1' ? 'checked' : ''; ?>> Allow Customer Registration</label>
      <label><input type="checkbox" name="maintenance_mode" value="1" <?php echo $sMaint === '1' ? 'checked' : ''; ?>> Maintenance Mode</label>
    </div>
    <button type="submit" class="fgh-adm-btn fgh-adm-btn-primary">Save Settings</button>
  </form>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
