<?php
require_once __DIR__ . '/../includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

$q = trim((string) ($_GET['q'] ?? ''));
$type = trim((string) ($_GET['type'] ?? ''));
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 30;
$offset = ($page - 1) * $perPage;

$where = ' WHERE 1=1';
$params = [];
if ($q !== '') {
    $where .= ' AND (u.username LIKE :q OR t.reference_id LIKE :q OR t.description LIKE :q OR CAST(t.id AS TEXT) = :qid)';
    $params[':q'] = '%' . $q . '%';
    $params[':qid'] = $q;
}
if ($type !== '') {
    $where .= ' AND t.type = :tp';
    $params[':tp'] = $type;
}

$cnt = $pdo->prepare("SELECT COUNT(*) FROM transactions t LEFT JOIN users u ON u.id = t.user_id {$where}");
$cnt->execute($params);
$totalRows = (int) $cnt->fetchColumn();
$totalPages = max(1, (int) ceil($totalRows / $perPage));

$stmt = $pdo->prepare("SELECT t.*, u.username FROM transactions t LEFT JOIN users u ON u.id = t.user_id {$where} ORDER BY t.id DESC LIMIT :lim OFFSET :off");
foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
$stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':off', $offset, PDO::PARAM_INT);
$stmt->execute();
$txList = $stmt->fetchAll(PDO::FETCH_ASSOC);

$adminPageTitle = 'Transactions Ledger';
$adminBreadcrumb = 'Finance / Transactions';
$activeAdminNav = 'transactions';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-card">
  <div class="fgh-adm-card-head">
    <h5 class="fgh-adm-card-title">Financial Ledger (<?php echo $totalRows; ?>)</h5>
    <a href="/admin/transactions/adjustment.php" class="fgh-adm-btn fgh-adm-btn-gold fgh-adm-btn-sm"><i class="fas fa-wallet"></i> Manual Adjustment</a>
  </div>
  <form method="get" class="fgh-adm-filter-bar">
    <div style="flex:1; min-width:200px;"><input type="text" name="q" value="<?php echo admin_e($q); ?>" class="fgh-adm-input" placeholder="Search ID, user, reference, description..."></div>
    <div>
      <select name="type" class="fgh-adm-select" style="width:160px;">
        <option value="">All Types</option>
        <?php foreach (['order','deposit','refund','admin_credit','admin_debit'] as $tp): ?>
          <option value="<?php echo admin_e($tp); ?>" <?php echo $type === $tp ? 'selected' : ''; ?>><?php echo admin_e($tp); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="fgh-adm-btn fgh-adm-btn-primary">Filter</button>
  </form>
  <div class="fgh-adm-table-wrap">
    <table class="fgh-adm-table">
      <thead><tr><th>ID</th><th>User</th><th>Type</th><th>Amount</th><th>Before</th><th>After</th><th>Reference</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        <?php if (empty($txList)): ?>
          <tr><td colspan="9" style="color:#B9B2CC;">No transactions recorded.</td></tr>
        <?php else: foreach ($txList as $t): ?>
          <tr>
            <td>#<?php echo (int) $t['id']; ?></td>
            <td><a href="/admin/users/view.php?id=<?php echo (int) $t['user_id']; ?>"><?php echo admin_e($t['username'] ?? 'N/A'); ?></a></td>
            <td><?php echo admin_e($t['type']); ?></td>
            <td><strong>$<?php echo number_format((float) $t['amount'], 4); ?></strong></td>
            <td><?php echo $t['balance_before'] !== null ? '$' . number_format((float) $t['balance_before'], 4) : '—'; ?></td>
            <td><?php echo $t['balance_after'] !== null ? '$' . number_format((float) $t['balance_after'], 4) : '—'; ?></td>
            <td><?php echo admin_e($t['reference_id'] ?: '—'); ?></td>
            <td><?php echo admin_status_badge((string) $t['status']); ?></td>
            <td><?php echo admin_e($t['created_at']); ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
  <?php if ($totalPages > 1): ?>
    <div class="fgh-adm-pagination">
      <?php for ($p = max(1, $page - 4); $p <= min($totalPages, $page + 4); $p++): ?>
        <a href="?q=<?php echo urlencode($q); ?>&type=<?php echo urlencode($type); ?>&page=<?php echo $p; ?>" class="fgh-adm-page-link <?php echo $p === $page ? 'active' : ''; ?>"><?php echo $p; ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
