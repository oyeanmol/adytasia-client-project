<?php
require_once __DIR__ . '/../includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

$range = trim((string) ($_GET['range'] ?? '30d'));
$from = trim((string) ($_GET['from'] ?? ''));
$to = trim((string) ($_GET['to'] ?? ''));
if (!in_array($range, ['today', '7d', '30d', '90d', 'all', 'custom'], true)) {
    $range = '30d';
}
[$oWhere, $oParams] = admin_date_range_clause($range === 'all' ? '' : $range, 'o.created_at', $from, $to);
[$uWhere, $uParams] = admin_date_range_clause($range === 'all' ? '' : $range, 'created_at', $from, $to);
[$tWhere, $tParams] = admin_date_range_clause($range === 'all' ? '' : $range, 'created_at', $from, $to);

$regStmt = $pdo->prepare("SELECT date(created_at) AS d, COUNT(*) AS cnt FROM users WHERE 1=1 {$uWhere} GROUP BY date(created_at) ORDER BY d DESC LIMIT 30");
$regStmt->execute($uParams);
$regTrends = $regStmt->fetchAll(PDO::FETCH_ASSOC);

$svcStmt = $pdo->prepare("SELECT s.id, s.name, COUNT(o.id) AS orders_cnt, COALESCE(SUM(o.charge), 0) AS revenue FROM services s JOIN orders o ON o.service_id = s.id WHERE o.status NOT IN ('Canceled','Cancelled') {$oWhere} GROUP BY s.id ORDER BY revenue DESC LIMIT 10");
$svcStmt->execute($oParams);
$svcPerf = $svcStmt->fetchAll(PDO::FETCH_ASSOC);

$catStmt = $pdo->prepare("SELECT c.name, COUNT(o.id) AS orders_cnt, COALESCE(SUM(o.charge), 0) AS revenue FROM categories c JOIN services s ON s.category_id = c.id JOIN orders o ON o.service_id = s.id WHERE o.status NOT IN ('Canceled','Cancelled') {$oWhere} GROUP BY c.id ORDER BY revenue DESC LIMIT 10");
$catStmt->execute($oParams);
$catPerf = $catStmt->fetchAll(PDO::FETCH_ASSOC);

$txStmt = $pdo->prepare("SELECT type, COUNT(*) AS cnt, COALESCE(SUM(amount), 0) AS total_amt FROM transactions WHERE 1=1 {$tWhere} GROUP BY type");
$txStmt->execute($tParams);
$txSummary = $txStmt->fetchAll(PDO::FETCH_ASSOC);

$ticketStats = $pdo->query('SELECT status, COUNT(*) AS cnt FROM tickets GROUP BY status')->fetchAll(PDO::FETCH_ASSOC);

$adminPageTitle = 'Analytics & Reporting';
$adminBreadcrumb = 'Platform / Analytics';
$activeAdminNav = 'analytics';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-card">
  <form method="get" class="fgh-adm-filter-bar" style="margin-bottom:0;">
    <select name="range" class="fgh-adm-select" style="width:170px;">
      <option value="today" <?php echo $range === 'today' ? 'selected' : ''; ?>>Today</option>
      <option value="7d" <?php echo $range === '7d' ? 'selected' : ''; ?>>Last 7 Days</option>
      <option value="30d" <?php echo $range === '30d' ? 'selected' : ''; ?>>Last 30 Days</option>
      <option value="90d" <?php echo $range === '90d' ? 'selected' : ''; ?>>Last 90 Days</option>
      <option value="all" <?php echo $range === 'all' ? 'selected' : ''; ?>>All Time</option>
      <option value="custom" <?php echo $range === 'custom' ? 'selected' : ''; ?>>Custom</option>
    </select>
    <input type="date" name="from" value="<?php echo admin_e($from); ?>" class="fgh-adm-input" style="width:155px;">
    <input type="date" name="to" value="<?php echo admin_e($to); ?>" class="fgh-adm-input" style="width:155px;">
    <button type="submit" class="fgh-adm-btn fgh-adm-btn-primary">Apply</button>
  </form>
</div>

<div class="fgh-adm-grid-2">
  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">Service Performance (Non-Canceled)</h5></div>
    <table class="fgh-adm-table">
      <thead><tr><th>Service</th><th>Orders</th><th>Revenue</th></tr></thead>
      <tbody>
        <?php if (empty($svcPerf)): ?><tr><td colspan="3" style="color:#B9B2CC;">No order data in range.</td></tr><?php else: foreach ($svcPerf as $r): ?>
          <tr><td>#<?php echo (int) $r['id']; ?> <?php echo admin_e(mb_strimwidth((string) $r['name'], 0, 34, '...')); ?></td><td><?php echo (int) $r['orders_cnt']; ?></td><td>$<?php echo number_format((float) $r['revenue'], 4); ?></td></tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">Category Performance (Non-Canceled)</h5></div>
    <table class="fgh-adm-table">
      <thead><tr><th>Category</th><th>Orders</th><th>Revenue</th></tr></thead>
      <tbody>
        <?php if (empty($catPerf)): ?><tr><td colspan="3" style="color:#B9B2CC;">No category data in range.</td></tr><?php else: foreach ($catPerf as $r): ?>
          <tr><td><?php echo admin_e($r['name']); ?></td><td><?php echo (int) $r['orders_cnt']; ?></td><td>$<?php echo number_format((float) $r['revenue'], 4); ?></td></tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="fgh-adm-grid-2">
  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">Transaction Summary</h5></div>
    <table class="fgh-adm-table">
      <thead><tr><th>Type</th><th>Count</th><th>Net Amount</th></tr></thead>
      <tbody>
        <?php if (empty($txSummary)): ?><tr><td colspan="3" style="color:#B9B2CC;">No transactions in range.</td></tr><?php else: foreach ($txSummary as $r): ?>
          <tr><td><?php echo admin_e($r['type']); ?></td><td><?php echo (int) $r['cnt']; ?></td><td>$<?php echo number_format((float) $r['total_amt'], 4); ?></td></tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">Support Ticket Statistics &amp; User Growth</h5></div>
    <table class="fgh-adm-table">
      <thead><tr><th>Ticket Status</th><th>Count</th></tr></thead>
      <tbody>
        <?php if (empty($ticketStats)): ?><tr><td colspan="2" style="color:#B9B2CC;">No tickets recorded.</td></tr><?php else: foreach ($ticketStats as $r): ?>
          <tr><td><?php echo admin_status_badge((string) $r['status']); ?></td><td><?php echo (int) $r['cnt']; ?></td></tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
    <h6 style="margin:14px 0 8px; color:#FFC928;">User Registrations by Date</h6>
    <?php if (empty($regTrends)): ?><p style="color:#B9B2CC;">No registrations in range.</p><?php else: foreach ($regTrends as $rt): ?>
      <div style="font-size:12.5px;"><?php echo admin_e($rt['d']); ?>: <strong><?php echo (int) $rt['cnt']; ?></strong> users</div>
    <?php endforeach; endif; ?>
  </div>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
