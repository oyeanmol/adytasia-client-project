<?php
require_once __DIR__ . '/../includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

$actionFilter = trim((string) ($_GET['action'] ?? ''));
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 30;
$offset = ($page - 1) * $perPage;

$where = ' WHERE 1=1';
$params = [];
if ($actionFilter !== '') {
    $where .= ' AND l.action LIKE :act';
    $params[':act'] = '%' . $actionFilter . '%';
}

$cnt = $pdo->prepare("SELECT COUNT(*) FROM admin_activity_logs l {$where}");
$cnt->execute($params);
$totalRows = (int) $cnt->fetchColumn();
$totalPages = max(1, (int) ceil($totalRows / $perPage));

$stmt = $pdo->prepare("SELECT l.*, a.username AS admin_name FROM admin_activity_logs l LEFT JOIN admin_users a ON a.id = l.admin_id {$where} ORDER BY l.id DESC LIMIT :lim OFFSET :off");
foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
$stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':off', $offset, PDO::PARAM_INT);
$stmt->execute();
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$adminPageTitle = 'Admin Activity Logs';
$adminBreadcrumb = 'Platform / Activity Logs';
$activeAdminNav = 'activity_logs';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-card">
  <div class="fgh-adm-card-head">
    <h5 class="fgh-adm-card-title">Immutable Audit Log (<?php echo $totalRows; ?>)</h5>
  </div>
  <form method="get" class="fgh-adm-filter-bar">
    <div style="flex:1; min-width:200px;"><input type="text" name="action" value="<?php echo admin_e($actionFilter); ?>" class="fgh-adm-input" placeholder="Filter by action (e.g., wallet_credit, user_suspend)..."></div>
    <button type="submit" class="fgh-adm-btn fgh-adm-btn-primary">Filter</button>
  </form>
  <div class="fgh-adm-table-wrap">
    <table class="fgh-adm-table">
      <thead><tr><th>ID</th><th>Admin</th><th>Action</th><th>Entity</th><th>Record ID</th><th>Metadata</th><th>IP</th><th>Timestamp</th></tr></thead>
      <tbody>
        <?php if (empty($logs)): ?>
          <tr><td colspan="8" style="color:#B9B2CC;">No activity logs recorded.</td></tr>
        <?php else: foreach ($logs as $l): ?>
          <tr>
            <td>#<?php echo (int) $l['id']; ?></td>
            <td><?php echo admin_e($l['admin_name'] ?? 'System'); ?></td>
            <td><code><?php echo admin_e($l['action']); ?></code></td>
            <td><?php echo admin_e($l['entity_type']); ?></td>
            <td><?php echo admin_e($l['entity_id'] ?: '—'); ?></td>
            <td style="max-width:260px; word-break:break-word; font-size:12px; color:#B9B2CC;"><?php echo admin_e($l['metadata_json']); ?></td>
            <td><?php echo admin_e($l['ip_address']); ?></td>
            <td><?php echo admin_e($l['created_at']); ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
  <?php if ($totalPages > 1): ?>
    <div class="fgh-adm-pagination">
      <?php for ($p = max(1, $page - 4); $p <= min($totalPages, $page + 4); $p++): ?>
        <a href="?action=<?php echo urlencode($actionFilter); ?>&page=<?php echo $p; ?>" class="fgh-adm-page-link <?php echo $p === $page ? 'active' : ''; ?>"><?php echo $p; ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
