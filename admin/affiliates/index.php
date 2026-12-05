<?php
require_once __DIR__ . '/../includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_verify_csrf($_POST['_admin_csrf'] ?? '')) {
        admin_flash_set('danger', 'Invalid security token.');
        header('Location: /admin/affiliates/');
        exit;
    }
    $uid = (int) ($_POST['user_id'] ?? 0);
    $enable = !empty($_POST['enable']) ? 1 : 0;
    if ($uid > 0) {
        $pdo->prepare('UPDATE users SET affiliate_enabled = :ae WHERE id = :id')->execute([':ae' => $enable, ':id' => $uid]);
        admin_log_action((int) $adminUser['id'], $enable ? 'affiliate_enabled' : 'affiliate_disabled', 'users', (string) $uid, []);
        admin_flash_set('success', "Affiliate participation updated for User #{$uid}.");
    }
    header('Location: /admin/affiliates/');
    exit;
}

$affiliates = $pdo->query('SELECT a.*, u.username, u.affiliate_enabled, u.created_at FROM affiliate_stats a JOIN users u ON u.id = a.user_id ORDER BY a.total_earnings DESC')->fetchAll(PDO::FETCH_ASSOC);
$payouts = $pdo->query('SELECT p.*, u.username FROM affiliate_payouts p LEFT JOIN users u ON u.id = p.user_id ORDER BY p.id DESC LIMIT 30')->fetchAll(PDO::FETCH_ASSOC);

$adminPageTitle = 'Affiliates Management';
$adminBreadcrumb = 'Growth / Affiliates';
$activeAdminNav = 'affiliates';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-card">
  <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">Affiliate Accounts</h5></div>
  <div class="fgh-adm-table-wrap">
    <table class="fgh-adm-table">
      <thead><tr><th>User</th><th>Referral Code</th><th>Visits</th><th>Registrations</th><th>Referrals</th><th>Total Earnings</th><th>Available</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php if (empty($affiliates)): ?>
          <tr><td colspan="9" style="color:#B9B2CC;">No affiliate records yet.</td></tr>
        <?php else: foreach ($affiliates as $a): ?>
          <tr>
            <td><a href="/admin/users/view.php?id=<?php echo (int) $a['user_id']; ?>"><?php echo admin_e($a['username']); ?></a></td>
            <td><code><?php echo admin_e($a['referral_code']); ?></code></td>
            <td><?php echo (int) $a['visits']; ?></td>
            <td><?php echo (int) $a['registrations']; ?></td>
            <td><?php echo (int) $a['referrals']; ?></td>
            <td>$<?php echo number_format((float) $a['total_earnings'], 2); ?></td>
            <td>$<?php echo number_format((float) $a['available_earnings'], 2); ?></td>
            <td><?php echo !empty($a['affiliate_enabled']) ? admin_status_badge('active') : admin_status_badge('disabled'); ?></td>
            <td>
              <form method="post">
                <?php echo admin_csrf_field(); ?>
                <input type="hidden" name="user_id" value="<?php echo (int) $a['user_id']; ?>">
                <input type="hidden" name="enable" value="<?php echo !empty($a['affiliate_enabled']) ? '0' : '1'; ?>">
                <button type="submit" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm"><?php echo !empty($a['affiliate_enabled']) ? 'Disable' : 'Enable'; ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="fgh-adm-card">
  <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">Affiliate Payouts</h5></div>
  <div class="fgh-adm-table-wrap">
    <table class="fgh-adm-table">
      <thead><tr><th>ID</th><th>User</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        <?php if (empty($payouts)): ?><tr><td colspan="5" style="color:#B9B2CC;">No payout requests recorded.</td></tr><?php else: foreach ($payouts as $p): ?>
          <tr><td>#<?php echo (int) $p['id']; ?></td><td><?php echo admin_e($p['username'] ?? 'N/A'); ?></td><td>$<?php echo number_format((float) $p['amount'], 2); ?></td><td><?php echo admin_status_badge((string) $p['status']); ?></td><td><?php echo admin_e($p['created_at']); ?></td></tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
