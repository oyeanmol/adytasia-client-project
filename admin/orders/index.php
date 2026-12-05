<?php
require_once __DIR__ . '/../includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

$q = trim((string) ($_GET['q'] ?? ''));
$status = trim((string) ($_GET['status'] ?? ''));
$from = trim((string) ($_GET['from'] ?? ''));
$to = trim((string) ($_GET['to'] ?? ''));
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 25;
$offset = ($page - 1) * $perPage;

$where = ' WHERE 1=1';
$params = [];
if ($q !== '') {
    $where .= ' AND (CAST(o.id AS TEXT) = :qid OR u.username LIKE :q OR s.name LIKE :q OR o.link LIKE :q)';
    $params[':qid'] = $q;
    $params[':q'] = '%' . $q . '%';
}
if ($status !== '') {
    $where .= ' AND o.status = :st';
    $params[':st'] = $status;
}
if ($from !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
    $where .= ' AND date(o.created_at) >= :df';
    $params[':df'] = $from;
}
if ($to !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
    $where .= ' AND date(o.created_at) <= :dt';
    $params[':dt'] = $to;
}

$cnt = $pdo->prepare("SELECT COUNT(*) FROM orders o LEFT JOIN users u ON u.id = o.user_id LEFT JOIN services s ON s.id = o.service_id {$where}");
$cnt->execute($params);
$totalRows = (int) $cnt->fetchColumn();
$totalPages = max(1, (int) ceil($totalRows / $perPage));

$stmt = $pdo->prepare("SELECT o.*, u.username, s.name AS service_name FROM orders o LEFT JOIN users u ON u.id = o.user_id LEFT JOIN services s ON s.id = o.service_id {$where} ORDER BY o.id DESC LIMIT :lim OFFSET :off");
foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
$stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':off', $offset, PDO::PARAM_INT);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$adminPageTitle = 'Orders Management';
$adminBreadcrumb = 'Management / Orders';
$activeAdminNav = 'orders';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-card">
  <form method="get" class="fgh-adm-filter-bar">
    <div style="flex:1; min-width:200px;">
      <label style="display:block; font-size:12px; color:#B9B2CC; margin-bottom:4px;">Search (Order ID, User, Service, Link)</label>
      <input type="text" name="q" value="<?php echo admin_e($q); ?>" class="fgh-adm-input" placeholder="Search orders...">
    </div>
    <div>
      <label style="display:block; font-size:12px; color:#B9B2CC; margin-bottom:4px;">Status</label>
      <select name="status" class="fgh-adm-select" style="width:150px;">
        <option value="">All</option>
        <?php foreach (['Pending','In progress','Processing','Completed','Partial','Canceled'] as $stOpt): ?>
          <option value="<?php echo admin_e($stOpt); ?>" <?php echo $status === $stOpt ? 'selected' : ''; ?>><?php echo admin_e($stOpt); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div><label style="display:block; font-size:12px; color:#B9B2CC; margin-bottom:4px;">From</label><input type="date" name="from" value="<?php echo admin_e($from); ?>" class="fgh-adm-input"></div>
    <div><label style="display:block; font-size:12px; color:#B9B2CC; margin-bottom:4px;">To</label><input type="date" name="to" value="<?php echo admin_e($to); ?>" class="fgh-adm-input"></div>
    <button type="submit" class="fgh-adm-btn fgh-adm-btn-primary">Filter</button>
  </form>

  <div class="fgh-adm-table-wrap">
    <table class="fgh-adm-table">
      <thead><tr><th>ID</th><th>User</th><th>Service</th><th>Qty</th><th>Charge</th><th>Link</th><th>Status</th><th>Created</th><th>Action</th></tr></thead>
      <tbody>
        <?php if (empty($orders)): ?>
          <tr><td colspan="9" style="color:#B9B2CC;">No orders found.</td></tr>
        <?php else: foreach ($orders as $o): ?>
          <tr>
            <td>#<?php echo (int) $o['id']; ?></td>
            <td><a href="/admin/users/view.php?id=<?php echo (int) $o['user_id']; ?>"><?php echo admin_e($o['username'] ?? 'N/A'); ?></a></td>
            <td><?php echo admin_e(mb_strimwidth((string) ($o['service_name'] ?? 'N/A'), 0, 30, '...')); ?></td>
            <td><?php echo (int) $o['quantity']; ?></td>
            <td>$<?php echo number_format((float) $o['charge'], 4); ?></td>
            <td><?php echo admin_e(mb_strimwidth((string) $o['link'], 0, 28, '...')); ?></td>
            <td><?php echo admin_status_badge((string) $o['status']); ?></td>
            <td><?php echo admin_e($o['created_at']); ?></td>
            <td><a href="/admin/orders/view.php?id=<?php echo (int) $o['id']; ?>" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">View</a></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($totalPages > 1): ?>
    <div class="fgh-adm-pagination">
      <?php for ($p = 1; $p <= $totalPages; $p++): ?>
        <a href="?q=<?php echo urlencode($q); ?>&status=<?php echo urlencode($status); ?>&from=<?php echo urlencode($from); ?>&to=<?php echo urlencode($to); ?>&page=<?php echo $p; ?>" class="fgh-adm-page-link <?php echo $p === $page ? 'active' : ''; ?>"><?php echo $p; ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
