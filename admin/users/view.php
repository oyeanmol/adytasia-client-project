<?php
require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../../includes/functions.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

$uid = (int) ($_GET['id'] ?? $_POST['user_id'] ?? 0);
$stmt = $pdo->prepare('SELECT id, username, email, whatsapp, balance, status, api_enabled, affiliate_enabled, language, timezone, twofa_enabled, created_at, last_activity_at FROM users WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $uid]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    admin_flash_set('danger', 'User not found.');
    header('Location: /admin/users/');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_verify_csrf($_POST['_admin_csrf'] ?? '')) {
        admin_flash_set('danger', 'Invalid security token.');
    } else {
        $act = (string) ($_POST['action'] ?? '');
        if ($act === 'suspend' || $act === 'reactivate') {
            $st = $act === 'suspend' ? 'suspended' : 'active';
            $pdo->prepare('UPDATE users SET status = :st WHERE id = :id')->execute([':st' => $st, ':id' => $uid]);
            admin_log_action((int) $adminUser['id'], 'user_' . $act, 'users', (string) $uid, ['new_status' => $st]);
            admin_flash_set('success', "User status updated to {$st}.");
        } elseif ($act === 'initiate_reset') {
            $rawTok = create_password_reset_token((string) $user['email']);
            admin_log_action((int) $adminUser['id'], 'user_password_reset_initiated', 'users', (string) $uid, []);
            admin_flash_set('info', $rawTok ? 'Password reset token generated in password_resets table (token not displayed in logs).' : 'Unable to initiate password reset.');
        }
    }
    header('Location: /admin/users/view.php?id=' . $uid);
    exit;
}

$orders = $pdo->prepare('SELECT o.*, s.name AS service_name FROM orders o LEFT JOIN services s ON s.id = o.service_id WHERE o.user_id = :uid ORDER BY o.id DESC LIMIT 20');
$orders->execute([':uid' => $uid]);
$userOrders = $orders->fetchAll(PDO::FETCH_ASSOC);

$tx = $pdo->prepare('SELECT * FROM transactions WHERE user_id = :uid ORDER BY id DESC LIMIT 20');
$tx->execute([':uid' => $uid]);
$userTx = $tx->fetchAll(PDO::FETCH_ASSOC);

$tk = $pdo->prepare('SELECT * FROM tickets WHERE user_id = :uid ORDER BY id DESC LIMIT 20');
$tk->execute([':uid' => $uid]);
$userTickets = $tk->fetchAll(PDO::FETCH_ASSOC);

$aff = $pdo->prepare('SELECT * FROM affiliate_stats WHERE user_id = :uid LIMIT 1');
$aff->execute([':uid' => $uid]);
$userAff = $aff->fetch(PDO::FETCH_ASSOC);

$cp = $pdo->prepare('SELECT id, domain, currency, admin_username, price, status, created_at FROM child_panels WHERE user_id = :uid ORDER BY id DESC');
$cp->execute([':uid' => $uid]);
$userPanels = $cp->fetchAll(PDO::FETCH_ASSOC);

$adminPageTitle = 'User #' . $uid . ' — ' . $user['username'];
$adminBreadcrumb = 'Management / Users / View';
$activeAdminNav = 'users';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-grid-2">
  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head">
      <h5 class="fgh-adm-card-title"><i class="fas fa-user" style="color:#FFC928;"></i> Profile Overview</h5>
      <div>
        <a href="/admin/users/edit.php?id=<?php echo $uid; ?>" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">Edit Profile</a>
        <a href="/admin/transactions/adjustment.php?user_id=<?php echo $uid; ?>" class="fgh-adm-btn fgh-adm-btn-gold fgh-adm-btn-sm">Adjust Wallet</a>
      </div>
    </div>
    <table class="fgh-adm-table">
      <tr><th>User ID</th><td>#<?php echo $uid; ?></td></tr>
      <tr><th>Username</th><td><?php echo admin_e($user['username']); ?></td></tr>
      <tr><th>Email</th><td><?php echo admin_e($user['email']); ?></td></tr>
      <tr><th>WhatsApp</th><td><?php echo admin_e($user['whatsapp'] ?: '—'); ?></td></tr>
      <tr><th>Status</th><td><?php echo admin_status_badge((string) $user['status']); ?></td></tr>
      <tr><th>Wallet Balance</th><td><strong>$<?php echo number_format((float) $user['balance'], 4); ?></strong></td></tr>
      <tr><th>API Access</th><td><?php echo (int) $user['api_enabled'] === 1 ? admin_status_badge('active') : admin_status_badge('disabled'); ?></td></tr>
      <tr><th>Language / TZ</th><td><?php echo admin_e($user['language'] . ' / ' . $user['timezone']); ?></td></tr>
      <tr><th>Registered</th><td><?php echo admin_e($user['created_at']); ?></td></tr>
    </table>
    <div style="margin-top:14px; display:flex; gap:10px; flex-wrap:wrap;">
      <form method="post" data-confirm="Confirm status change?">
        <?php echo admin_csrf_field(); ?>
        <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
        <?php if (($user['status'] ?? 'active') === 'active'): ?>
          <input type="hidden" name="action" value="suspend">
          <button type="submit" class="fgh-adm-btn fgh-adm-btn-danger fgh-adm-btn-sm">Suspend User</button>
        <?php else: ?>
          <input type="hidden" name="action" value="reactivate">
          <button type="submit" class="fgh-adm-btn fgh-adm-btn-gold fgh-adm-btn-sm">Reactivate User</button>
        <?php endif; ?>
      </form>
      <form method="post" data-confirm="Initiate a password reset token for this user?">
        <?php echo admin_csrf_field(); ?>
        <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
        <input type="hidden" name="action" value="initiate_reset">
        <button type="submit" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">Initiate Password Reset</button>
      </form>
    </div>
  </div>

  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title"><i class="fas fa-percentage" style="color:#B000FF;"></i> Affiliate &amp; Child Panels</h5></div>
    <?php if ($userAff): ?>
      <p>Referral Code: <strong><?php echo admin_e($userAff['referral_code']); ?></strong> | Visits: <?php echo (int) $userAff['visits']; ?> | Referrals: <?php echo (int) $userAff['referrals']; ?> | Earnings: $<?php echo number_format((float) $userAff['total_earnings'], 2); ?></p>
    <?php else: ?>
      <p style="color:#B9B2CC;">No affiliate stats recorded.</p>
    <?php endif; ?>
    <hr style="border-color:rgba(84,32,160,0.35);">
    <?php if (empty($userPanels)): ?>
      <p style="color:#B9B2CC;">No child panels requested.</p>
    <?php else: foreach ($userPanels as $p): ?>
      <div style="margin-bottom:8px;">Panel #<?php echo (int) $p['id']; ?>: <strong><?php echo admin_e($p['domain']); ?></strong> (<?php echo admin_status_badge((string) $p['status']); ?>)</div>
    <?php endforeach; endif; ?>
  </div>
</div>

<div class="fgh-adm-card">
  <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">Recent Orders</h5></div>
  <div class="fgh-adm-table-wrap">
    <table class="fgh-adm-table">
      <thead><tr><th>ID</th><th>Service</th><th>Qty</th><th>Charge</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        <?php if (empty($userOrders)): ?><tr><td colspan="6" style="color:#B9B2CC;">No orders.</td></tr><?php else: foreach ($userOrders as $o): ?>
          <tr>
            <td><a href="/admin/orders/view.php?id=<?php echo (int) $o['id']; ?>">#<?php echo (int) $o['id']; ?></a></td>
            <td><?php echo admin_e($o['service_name'] ?? 'N/A'); ?></td>
            <td><?php echo (int) $o['quantity']; ?></td>
            <td>$<?php echo number_format((float) $o['charge'], 4); ?></td>
            <td><?php echo admin_status_badge((string) $o['status']); ?></td>
            <td><?php echo admin_e($o['created_at']); ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="fgh-adm-grid-2">
  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">Transactions</h5></div>
    <div class="fgh-adm-table-wrap">
      <table class="fgh-adm-table">
        <thead><tr><th>ID</th><th>Type</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
          <?php if (empty($userTx)): ?><tr><td colspan="5" style="color:#B9B2CC;">No transactions.</td></tr><?php else: foreach ($userTx as $t): ?>
            <tr><td>#<?php echo (int) $t['id']; ?></td><td><?php echo admin_e($t['type']); ?></td><td>$<?php echo number_format((float) $t['amount'], 4); ?></td><td><?php echo admin_status_badge((string) $t['status']); ?></td><td><?php echo admin_e($t['created_at']); ?></td></tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">Support Tickets</h5></div>
    <div class="fgh-adm-table-wrap">
      <table class="fgh-adm-table">
        <thead><tr><th>ID</th><th>Subject</th><th>Status</th><th>Updated</th></tr></thead>
        <tbody>
          <?php if (empty($userTickets)): ?><tr><td colspan="4" style="color:#B9B2CC;">No tickets.</td></tr><?php else: foreach ($userTickets as $t): ?>
            <tr><td><a href="/admin/tickets/view.php?id=<?php echo (int) $t['id']; ?>">#<?php echo (int) $t['id']; ?></a></td><td><?php echo admin_e($t['subject']); ?></td><td><?php echo admin_status_badge((string) $t['status']); ?></td><td><?php echo admin_e($t['updated_at']); ?></td></tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
