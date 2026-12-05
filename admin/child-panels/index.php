<?php
require_once __DIR__ . '/../includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_verify_csrf($_POST['_admin_csrf'] ?? '')) {
        admin_flash_set('danger', 'Invalid security token.');
        header('Location: /admin/child-panels/');
        exit;
    }
    $pid = (int) ($_POST['panel_id'] ?? 0);
    $st = (string) ($_POST['status'] ?? '');
    if ($pid > 0 && in_array($st, ['Active', 'Disabled', 'Pending (Local Simulation)'], true)) {
        $pdo->prepare('UPDATE child_panels SET status = :st WHERE id = :id')->execute([':st' => $st, ':id' => $pid]);
        admin_log_action((int) $adminUser['id'], 'child_panel_status_updated', 'child_panels', (string) $pid, ['status' => $st]);
        admin_flash_set('success', "Child Panel #{$pid} updated to {$st}.");
    }
    header('Location: /admin/child-panels/');
    exit;
}

$panels = $pdo->query('SELECT c.id, c.user_id, c.domain, c.currency, c.admin_username, c.price, c.status, c.created_at, u.username FROM child_panels c LEFT JOIN users u ON u.id = c.user_id ORDER BY c.id DESC')->fetchAll(PDO::FETCH_ASSOC);

$adminPageTitle = 'Child Panels';
$adminBreadcrumb = 'Growth / Child Panels';
$activeAdminNav = 'child_panels';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-card">
  <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">Child Panel Requests</h5></div>
  <div class="fgh-adm-table-wrap">
    <table class="fgh-adm-table">
      <thead><tr><th>ID</th><th>Owner</th><th>Domain</th><th>Currency</th><th>Admin User</th><th>Price</th><th>Status</th><th>Created</th><th>Action</th></tr></thead>
      <tbody>
        <?php if (empty($panels)): ?>
          <tr><td colspan="9" style="color:#B9B2CC;">No child panels recorded.</td></tr>
        <?php else: foreach ($panels as $p): ?>
          <tr>
            <td>#<?php echo (int) $p['id']; ?></td>
            <td><a href="/admin/users/view.php?id=<?php echo (int) $p['user_id']; ?>"><?php echo admin_e($p['username'] ?? 'N/A'); ?></a></td>
            <td><?php echo admin_e($p['domain']); ?></td>
            <td><?php echo admin_e($p['currency']); ?></td>
            <td><?php echo admin_e($p['admin_username']); ?></td>
            <td>$<?php echo number_format((float) $p['price'], 2); ?></td>
            <td><?php echo admin_status_badge((string) $p['status']); ?></td>
            <td><?php echo admin_e($p['created_at']); ?></td>
            <td>
              <form method="post" style="display:flex; gap:6px;">
                <?php echo admin_csrf_field(); ?>
                <input type="hidden" name="panel_id" value="<?php echo (int) $p['id']; ?>">
                <select name="status" class="fgh-adm-select" style="width:150px;">
                  <?php foreach (['Pending (Local Simulation)','Active','Disabled'] as $stOpt): ?>
                    <option value="<?php echo admin_e($stOpt); ?>" <?php echo $p['status'] === $stOpt ? 'selected' : ''; ?>><?php echo admin_e($stOpt); ?></option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">Save</button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
