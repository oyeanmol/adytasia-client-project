<?php
require_once __DIR__ . '/../includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_verify_csrf($_POST['_admin_csrf'] ?? '')) {
        admin_flash_set('danger', 'Invalid security token.');
        header('Location: /admin/api/');
        exit;
    }
    $uid = (int) ($_POST['user_id'] ?? 0);
    $enable = !empty($_POST['enable']) ? 1 : 0;
    if ($uid > 0) {
        $pdo->prepare('UPDATE users SET api_enabled = :ae WHERE id = :id')->execute([':ae' => $enable, ':id' => $uid]);
        admin_log_action((int) $adminUser['id'], $enable ? 'api_access_enabled' : 'api_access_disabled', 'users', (string) $uid, []);
        admin_flash_set('success', "API access updated for User #{$uid}.");
    }
    header('Location: /admin/api/');
    exit;
}

$users = $pdo->query("SELECT id, username, api_enabled, substr(api_key, 1, 6) AS key_prefix, created_at, (SELECT COUNT(*) FROM orders o WHERE o.user_id = users.id) AS total_orders FROM users ORDER BY id DESC LIMIT 100")->fetchAll(PDO::FETCH_ASSOC);
$rateEvents = $pdo->query("SELECT bucket, attempts, datetime(reset_at, 'unixepoch') AS reset_utc FROM rate_limits WHERE bucket LIKE 'apiv2:%' ORDER BY reset_at DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);

$adminPageTitle = 'API Management';
$adminBreadcrumb = 'Platform / API Management';
$activeAdminNav = 'api';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-card">
  <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">User API Access (Keys Masked)</h5></div>
  <div class="fgh-adm-table-wrap">
    <table class="fgh-adm-table">
      <thead><tr><th>User</th><th>Key Prefix</th><th>Orders</th><th>Status</th><th>Registered</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><a href="/admin/users/view.php?id=<?php echo (int) $u['id']; ?>"><?php echo admin_e($u['username']); ?></a></td>
            <td><code><?php echo admin_e($u['key_prefix']); ?>••••••••</code></td>
            <td><?php echo (int) $u['total_orders']; ?></td>
            <td><?php echo !empty($u['api_enabled']) ? admin_status_badge('active') : admin_status_badge('disabled'); ?></td>
            <td><?php echo admin_e($u['created_at']); ?></td>
            <td>
              <form method="post">
                <?php echo admin_csrf_field(); ?>
                <input type="hidden" name="user_id" value="<?php echo (int) $u['id']; ?>">
                <input type="hidden" name="enable" value="<?php echo !empty($u['api_enabled']) ? '0' : '1'; ?>">
                <button type="submit" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm"><?php echo !empty($u['api_enabled']) ? 'Disable API' : 'Enable API'; ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="fgh-adm-card">
  <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">API Rate-Limit Events</h5></div>
  <div class="fgh-adm-table-wrap">
    <table class="fgh-adm-table">
      <thead><tr><th>Bucket</th><th>Failed Attempts</th><th>Window Reset (UTC)</th></tr></thead>
      <tbody>
        <?php if (empty($rateEvents)): ?>
          <tr><td colspan="3" style="color:#B9B2CC;">No active API rate-limit events.</td></tr>
        <?php else: foreach ($rateEvents as $re): ?>
          <tr><td><?php echo admin_e($re['bucket']); ?></td><td><?php echo (int) $re['attempts']; ?></td><td><?php echo admin_e($re['reset_utc']); ?></td></tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
