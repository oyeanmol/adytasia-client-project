<?php
require_once __DIR__ . '/../includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_verify_csrf($_POST['_admin_csrf'] ?? '')) {
        admin_flash_set('danger', 'Invalid security token.');
        header('Location: /admin/users/');
        exit;
    }
    $uid = (int) ($_POST['user_id'] ?? 0);
    $act = (string) ($_POST['action'] ?? '');
    if ($uid > 0 && in_array($act, ['suspend', 'reactivate'], true)) {
        $newStatus = $act === 'suspend' ? 'suspended' : 'active';
        $pdo->prepare('UPDATE users SET status = :st WHERE id = :id')->execute([':st' => $newStatus, ':id' => $uid]);
        admin_log_action((int) $adminUser['id'], 'user_' . $act, 'users', (string) $uid, ['new_status' => $newStatus]);
        admin_flash_set('success', "User #{$uid} status updated to {$newStatus}.");
    }
    header('Location: /admin/users/');
    exit;
}

$q = trim((string) ($_GET['q'] ?? ''));
$status = trim((string) ($_GET['status'] ?? ''));
$dateFrom = trim((string) ($_GET['from'] ?? ''));
$sort = (string) ($_GET['sort'] ?? 'id_desc');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

$sortMap = [
    'id_desc' => 'u.id DESC',
    'id_asc' => 'u.id ASC',
    'bal_desc' => 'u.balance DESC',
    'orders_desc' => 'total_orders DESC',
];
$orderBy = $sortMap[$sort] ?? 'u.id DESC';

$where = ' WHERE 1=1';
$params = [];
if ($q !== '') {
    $where .= ' AND (u.username LIKE :q OR u.email LIKE :q OR CAST(u.id AS TEXT) = :qid)';
    $params[':q'] = '%' . $q . '%';
    $params[':qid'] = $q;
}
if (in_array($status, ['active', 'suspended'], true)) {
    $where .= ' AND u.status = :st';
    $params[':st'] = $status;
}
if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
    $where .= ' AND date(u.created_at) >= :df';
    $params[':df'] = $dateFrom;
}

$cntStmt = $pdo->prepare("SELECT COUNT(*) FROM users u {$where}");
$cntStmt->execute($params);
$totalRows = (int) $cntStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalRows / $perPage));

$sql = "SELECT u.id, u.username, u.email, u.status, u.balance, u.created_at, u.last_activity_at,
               (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS total_orders,
               (SELECT COALESCE(SUM(o.charge), 0) FROM orders o WHERE o.user_id = u.id AND o.status NOT IN ('Canceled','Cancelled')) AS total_spent
        FROM users u {$where}
        ORDER BY {$orderBy}
        LIMIT :lim OFFSET :off";
$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}
$stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':off', $offset, PDO::PARAM_INT);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$adminPageTitle = 'Users Management';
$adminBreadcrumb = 'Management / Users';
$activeAdminNav = 'users';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-card">
  <form method="get" class="fgh-adm-filter-bar">
    <div style="flex:1; min-width:200px;">
      <label style="display:block; font-size:12px; color:#B9B2CC; margin-bottom:4px;">Search (ID, Username, Email)</label>
      <input type="text" name="q" value="<?php echo admin_e($q); ?>" class="fgh-adm-input" placeholder="Search users...">
    </div>
    <div>
      <label style="display:block; font-size:12px; color:#B9B2CC; margin-bottom:4px;">Status</label>
      <select name="status" class="fgh-adm-select" style="width:140px;">
        <option value="">All</option>
        <option value="active" <?php echo $status === 'active' ? 'selected' : ''; ?>>Active</option>
        <option value="suspended" <?php echo $status === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
      </select>
    </div>
    <div>
      <label style="display:block; font-size:12px; color:#B9B2CC; margin-bottom:4px;">Registered From</label>
      <input type="date" name="from" value="<?php echo admin_e($dateFrom); ?>" class="fgh-adm-input" style="width:150px;">
    </div>
    <div>
      <label style="display:block; font-size:12px; color:#B9B2CC; margin-bottom:4px;">Sort</label>
      <select name="sort" class="fgh-adm-select" style="width:155px;">
        <option value="id_desc" <?php echo $sort === 'id_desc' ? 'selected' : ''; ?>>Newest First</option>
        <option value="id_asc" <?php echo $sort === 'id_asc' ? 'selected' : ''; ?>>Oldest First</option>
        <option value="bal_desc" <?php echo $sort === 'bal_desc' ? 'selected' : ''; ?>>Highest Balance</option>
        <option value="orders_desc" <?php echo $sort === 'orders_desc' ? 'selected' : ''; ?>>Most Orders</option>
      </select>
    </div>
    <button type="submit" class="fgh-adm-btn fgh-adm-btn-primary"><i class="fas fa-search"></i> Filter</button>
  </form>

  <div class="fgh-adm-table-wrap">
    <table class="fgh-adm-table">
      <thead>
        <tr>
          <th>ID</th><th>Username</th><th>Email</th><th>Status</th><th>Balance</th><th>Orders</th><th>Spent</th><th>Registered</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($users)): ?>
          <tr><td colspan="9" style="color:#B9B2CC;">No users matched your filter.</td></tr>
        <?php else: foreach ($users as $u): ?>
          <tr>
            <td>#<?php echo (int) $u['id']; ?></td>
            <td><a href="/admin/users/view.php?id=<?php echo (int) $u['id']; ?>"><strong><?php echo admin_e($u['username']); ?></strong></a></td>
            <td><?php echo admin_e($u['email']); ?></td>
            <td><?php echo admin_status_badge((string) $u['status']); ?></td>
            <td>$<?php echo number_format((float) $u['balance'], 4); ?></td>
            <td><?php echo (int) $u['total_orders']; ?></td>
            <td>$<?php echo number_format((float) $u['total_spent'], 4); ?></td>
            <td><?php echo admin_e(substr((string) $u['created_at'], 0, 10)); ?></td>
            <td style="white-space:nowrap;">
              <a href="/admin/users/view.php?id=<?php echo (int) $u['id']; ?>" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">View</a>
              <a href="/admin/users/edit.php?id=<?php echo (int) $u['id']; ?>" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">Edit</a>
              <form method="post" style="display:inline;" data-confirm="Confirm status change for user #<?php echo (int) $u['id']; ?>?">
                <?php echo admin_csrf_field(); ?>
                <input type="hidden" name="user_id" value="<?php echo (int) $u['id']; ?>">
                <?php if (($u['status'] ?? 'active') === 'active'): ?>
                  <input type="hidden" name="action" value="suspend">
                  <button type="submit" class="fgh-adm-btn fgh-adm-btn-danger fgh-adm-btn-sm">Suspend</button>
                <?php else: ?>
                  <input type="hidden" name="action" value="reactivate">
                  <button type="submit" class="fgh-adm-btn fgh-adm-btn-gold fgh-adm-btn-sm">Reactivate</button>
                <?php endif; ?>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($totalPages > 1): ?>
    <div class="fgh-adm-pagination">
      <?php for ($p = 1; $p <= $totalPages; $p++): ?>
        <a href="?q=<?php echo urlencode($q); ?>&status=<?php echo urlencode($status); ?>&from=<?php echo urlencode($dateFrom); ?>&sort=<?php echo urlencode($sort); ?>&page=<?php echo $p; ?>" class="fgh-adm-page-link <?php echo $p === $page ? 'active' : ''; ?>"><?php echo $p; ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
