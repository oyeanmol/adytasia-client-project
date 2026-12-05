<?php
require_once __DIR__ . '/includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

$range = trim((string) ($_GET['range'] ?? '30d'));
$fromDate = trim((string) ($_GET['from'] ?? ''));
$toDate = trim((string) ($_GET['to'] ?? ''));
if (!in_array($range, ['today', '7d', '30d', '90d', 'custom', 'all'], true)) {
    $range = '30d';
}

[$ordWhere, $ordParams] = admin_date_range_clause($range === 'all' ? '' : $range, 'created_at', $fromDate, $toDate);
[$usrWhere, $usrParams] = admin_date_range_clause($range === 'all' ? '' : $range, 'created_at', $fromDate, $toDate);

// 12 KPI Cards (real SQLite data)
$totalUsers = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$activeUsers = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn();
$suspendedUsers = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'suspended'")->fetchColumn();

$totalOrders = (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$pendingOrders = (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Pending'")->fetchColumn();
$processingOrders = (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE status IN ('Processing', 'In progress')")->fetchColumn();
$completedOrders = (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Completed'")->fetchColumn();
$canceledOrders = (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE status IN ('Canceled', 'Cancelled')")->fetchColumn();

$totalRevenue = (float) $pdo->query("SELECT COALESCE(SUM(charge), 0) FROM orders WHERE status NOT IN ('Canceled', 'Cancelled')")->fetchColumn();
$totalWalletBal = (float) $pdo->query('SELECT COALESCE(SUM(balance), 0) FROM users')->fetchColumn();
$todayOrders = (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE date(created_at) = date('now')")->fetchColumn();
$todayRevenue = (float) $pdo->query("SELECT COALESCE(SUM(charge), 0) FROM orders WHERE date(created_at) = date('now') AND status NOT IN ('Canceled', 'Cancelled')")->fetchColumn();

// Chart datasets (real data only)
$ordChartStmt = $pdo->prepare("SELECT date(created_at) AS d, COUNT(*) AS cnt, COALESCE(SUM(CASE WHEN status NOT IN ('Canceled','Cancelled') THEN charge ELSE 0 END), 0) AS rev FROM orders WHERE 1=1 {$ordWhere} GROUP BY date(created_at) ORDER BY d ASC LIMIT 90");
$ordChartStmt->execute($ordParams);
$ordSeries = $ordChartStmt->fetchAll(PDO::FETCH_ASSOC);

$usrChartStmt = $pdo->prepare("SELECT date(created_at) AS d, COUNT(*) AS cnt FROM users WHERE 1=1 {$usrWhere} GROUP BY date(created_at) ORDER BY d ASC LIMIT 90");
$usrChartStmt->execute($usrParams);
$usrSeries = $usrChartStmt->fetchAll(PDO::FETCH_ASSOC);

$statusDist = $pdo->query('SELECT status, COUNT(*) AS cnt FROM orders GROUP BY status ORDER BY cnt DESC')->fetchAll(PDO::FETCH_ASSOC);

$topServices = $pdo->query('SELECT s.name, COUNT(o.id) AS cnt, COALESCE(SUM(o.charge), 0) AS rev FROM orders o JOIN services s ON s.id = o.service_id GROUP BY o.service_id ORDER BY cnt DESC LIMIT 6')->fetchAll(PDO::FETCH_ASSOC);

// Recent tables
$recentOrders = $pdo->query('SELECT o.id, u.username, s.name AS service_name, o.quantity, o.charge, o.status, o.created_at FROM orders o LEFT JOIN users u ON u.id = o.user_id LEFT JOIN services s ON s.id = o.service_id ORDER BY o.id DESC LIMIT 8')->fetchAll(PDO::FETCH_ASSOC);
$recentUsers = $pdo->query('SELECT id, username, email, status, balance, created_at FROM users ORDER BY id DESC LIMIT 8')->fetchAll(PDO::FETCH_ASSOC);
$recentTx = $pdo->query('SELECT t.id, u.username, t.type, t.amount, t.status, t.created_at FROM transactions t LEFT JOIN users u ON u.id = t.user_id ORDER BY t.id DESC LIMIT 8')->fetchAll(PDO::FETCH_ASSOC);
$recentTickets = $pdo->query('SELECT k.id, u.username, k.subject, k.status, k.updated_at FROM tickets k LEFT JOIN users u ON u.id = k.user_id ORDER BY k.id DESC LIMIT 8')->fetchAll(PDO::FETCH_ASSOC);
$recentLogs = $pdo->query('SELECT l.id, a.username AS admin_name, l.action, l.entity_type, l.entity_id, l.created_at FROM admin_activity_logs l LEFT JOIN admin_users a ON a.id = l.admin_id ORDER BY l.id DESC LIMIT 8')->fetchAll(PDO::FETCH_ASSOC);

$adminPageTitle = 'Dashboard';
$adminBreadcrumb = 'Overview';
$activeAdminNav = 'dashboard';

require __DIR__ . '/includes/admin_header.php';
?>

<div class="fgh-adm-card">
  <form method="get" action="/admin/dashboard.php" class="fgh-adm-filter-bar" style="margin-bottom:0;">
    <div>
      <label style="display:block; font-size:12px; color:#B9B2CC; margin-bottom:4px;">Date Range</label>
      <select name="range" class="fgh-adm-select" style="width:170px;">
        <option value="today" <?php echo $range === 'today' ? 'selected' : ''; ?>>Today</option>
        <option value="7d" <?php echo $range === '7d' ? 'selected' : ''; ?>>Last 7 Days</option>
        <option value="30d" <?php echo $range === '30d' ? 'selected' : ''; ?>>Last 30 Days</option>
        <option value="90d" <?php echo $range === '90d' ? 'selected' : ''; ?>>Last 90 Days</option>
        <option value="all" <?php echo $range === 'all' ? 'selected' : ''; ?>>All Time</option>
        <option value="custom" <?php echo $range === 'custom' ? 'selected' : ''; ?>>Custom Range</option>
      </select>
    </div>
    <div>
      <label style="display:block; font-size:12px; color:#B9B2CC; margin-bottom:4px;">From</label>
      <input type="date" name="from" value="<?php echo admin_e($fromDate); ?>" class="fgh-adm-input" style="width:155px;">
    </div>
    <div>
      <label style="display:block; font-size:12px; color:#B9B2CC; margin-bottom:4px;">To</label>
      <input type="date" name="to" value="<?php echo admin_e($toDate); ?>" class="fgh-adm-input" style="width:155px;">
    </div>
    <button type="submit" class="fgh-adm-btn fgh-adm-btn-primary"><i class="fas fa-filter"></i> Apply</button>
  </form>
</div>

<div class="fgh-adm-kpi-grid">
  <div class="fgh-adm-kpi"><div class="fgh-adm-kpi-icon kpi-purple"><i class="fas fa-users"></i></div><div><p class="fgh-adm-kpi-label">Total Users</p><h3 class="fgh-adm-kpi-val"><?php echo $totalUsers; ?></h3></div></div>
  <div class="fgh-adm-kpi"><div class="fgh-adm-kpi-icon kpi-green"><i class="fas fa-user-check"></i></div><div><p class="fgh-adm-kpi-label">Active Users</p><h3 class="fgh-adm-kpi-val"><?php echo $activeUsers; ?></h3></div></div>
  <div class="fgh-adm-kpi"><div class="fgh-adm-kpi-icon kpi-red"><i class="fas fa-user-slash"></i></div><div><p class="fgh-adm-kpi-label">Suspended Users</p><h3 class="fgh-adm-kpi-val"><?php echo $suspendedUsers; ?></h3></div></div>
  <div class="fgh-adm-kpi"><div class="fgh-adm-kpi-icon kpi-blue"><i class="fas fa-shopping-bag"></i></div><div><p class="fgh-adm-kpi-label">Total Orders</p><h3 class="fgh-adm-kpi-val"><?php echo $totalOrders; ?></h3></div></div>
  <div class="fgh-adm-kpi"><div class="fgh-adm-kpi-icon kpi-orange"><i class="fas fa-clock"></i></div><div><p class="fgh-adm-kpi-label">Pending Orders</p><h3 class="fgh-adm-kpi-val"><?php echo $pendingOrders; ?></h3></div></div>
  <div class="fgh-adm-kpi"><div class="fgh-adm-kpi-icon kpi-blue"><i class="fas fa-spinner"></i></div><div><p class="fgh-adm-kpi-label">Processing Orders</p><h3 class="fgh-adm-kpi-val"><?php echo $processingOrders; ?></h3></div></div>
  <div class="fgh-adm-kpi"><div class="fgh-adm-kpi-icon kpi-green"><i class="fas fa-check-circle"></i></div><div><p class="fgh-adm-kpi-label">Completed Orders</p><h3 class="fgh-adm-kpi-val"><?php echo $completedOrders; ?></h3></div></div>
  <div class="fgh-adm-kpi"><div class="fgh-adm-kpi-icon kpi-red"><i class="fas fa-times-circle"></i></div><div><p class="fgh-adm-kpi-label">Cancelled Orders</p><h3 class="fgh-adm-kpi-val"><?php echo $canceledOrders; ?></h3></div></div>
  <div class="fgh-adm-kpi"><div class="fgh-adm-kpi-icon kpi-gold"><i class="fas fa-dollar-sign"></i></div><div><p class="fgh-adm-kpi-label">Order Revenue (Non-Canceled)</p><h3 class="fgh-adm-kpi-val">$<?php echo number_format($totalRevenue, 2); ?></h3></div></div>
  <div class="fgh-adm-kpi"><div class="fgh-adm-kpi-icon kpi-purple"><i class="fas fa-wallet"></i></div><div><p class="fgh-adm-kpi-label">Total Wallet Balance</p><h3 class="fgh-adm-kpi-val">$<?php echo number_format($totalWalletBal, 2); ?></h3></div></div>
  <div class="fgh-adm-kpi"><div class="fgh-adm-kpi-icon kpi-blue"><i class="fas fa-calendar-day"></i></div><div><p class="fgh-adm-kpi-label">Today's Orders</p><h3 class="fgh-adm-kpi-val"><?php echo $todayOrders; ?></h3></div></div>
  <div class="fgh-adm-kpi"><div class="fgh-adm-kpi-icon kpi-gold"><i class="fas fa-coins"></i></div><div><p class="fgh-adm-kpi-label">Today's Revenue</p><h3 class="fgh-adm-kpi-val">$<?php echo number_format($todayRevenue, 2); ?></h3></div></div>
</div>

<div class="fgh-adm-grid-2">
  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title"><i class="fas fa-chart-area" style="color:#FFC928;"></i> Revenue &amp; Orders Over Time</h5></div>
    <?php if (empty($ordSeries)): ?>
      <p style="color:#B9B2CC;">No order records in selected date range.</p>
    <?php else: ?>
      <canvas id="chartOrdersRev" height="140"></canvas>
    <?php endif; ?>
  </div>
  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title"><i class="fas fa-chart-pie" style="color:#B000FF;"></i> Order Status &amp; User Growth</h5></div>
    <?php if (empty($statusDist) && empty($usrSeries)): ?>
      <p style="color:#B9B2CC;">No order or registration series in selected date range.</p>
    <?php else: ?>
      <canvas id="chartStatusDist" height="140"></canvas>
    <?php endif; ?>
  </div>
</div>

<div class="fgh-adm-grid-2">
  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head">
      <h5 class="fgh-adm-card-title"><i class="fas fa-shopping-bag" style="color:#FFC928;"></i> Recent Orders</h5>
      <a href="/admin/orders/" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">View All</a>
    </div>
    <div class="fgh-adm-table-wrap">
      <table class="fgh-adm-table">
        <thead><tr><th>ID</th><th>User</th><th>Service</th><th>Charge</th><th>Status</th></tr></thead>
        <tbody>
          <?php if (empty($recentOrders)): ?>
            <tr><td colspan="5" style="color:#B9B2CC;">No orders yet.</td></tr>
          <?php else: foreach ($recentOrders as $ro): ?>
            <tr>
              <td><a href="/admin/orders/view.php?id=<?php echo (int) $ro['id']; ?>">#<?php echo (int) $ro['id']; ?></a></td>
              <td><?php echo admin_e($ro['username'] ?? 'Unknown'); ?></td>
              <td><?php echo admin_e(mb_strimwidth((string) ($ro['service_name'] ?? 'N/A'), 0, 32, '...')); ?></td>
              <td>$<?php echo number_format((float) $ro['charge'], 4); ?></td>
              <td><?php echo admin_status_badge((string) $ro['status']); ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head">
      <h5 class="fgh-adm-card-title"><i class="fas fa-users" style="color:#B000FF;"></i> Recently Registered Users</h5>
      <a href="/admin/users/" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">View All</a>
    </div>
    <div class="fgh-adm-table-wrap">
      <table class="fgh-adm-table">
        <thead><tr><th>ID</th><th>Username</th><th>Balance</th><th>Status</th><th>Joined</th></tr></thead>
        <tbody>
          <?php foreach ($recentUsers as $ru): ?>
            <tr>
              <td><a href="/admin/users/view.php?id=<?php echo (int) $ru['id']; ?>">#<?php echo (int) $ru['id']; ?></a></td>
              <td><?php echo admin_e($ru['username']); ?></td>
              <td>$<?php echo number_format((float) $ru['balance'], 2); ?></td>
              <td><?php echo admin_status_badge((string) ($ru['status'] ?? 'active')); ?></td>
              <td><?php echo admin_e(substr((string) $ru['created_at'], 0, 10)); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="fgh-adm-grid-2">
  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head">
      <h5 class="fgh-adm-card-title"><i class="fas fa-exchange-alt" style="color:#22C55E;"></i> Recent Transactions</h5>
      <a href="/admin/transactions/" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">View All</a>
    </div>
    <div class="fgh-adm-table-wrap">
      <table class="fgh-adm-table">
        <thead><tr><th>ID</th><th>User</th><th>Type</th><th>Amount</th><th>Status</th></tr></thead>
        <tbody>
          <?php if (empty($recentTx)): ?>
            <tr><td colspan="5" style="color:#B9B2CC;">No transactions recorded yet.</td></tr>
          <?php else: foreach ($recentTx as $rt): ?>
            <tr>
              <td>#<?php echo (int) $rt['id']; ?></td>
              <td><?php echo admin_e($rt['username'] ?? 'Unknown'); ?></td>
              <td><?php echo admin_e($rt['type']); ?></td>
              <td>$<?php echo number_format((float) $rt['amount'], 4); ?></td>
              <td><?php echo admin_status_badge((string) $rt['status']); ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head">
      <h5 class="fgh-adm-card-title"><i class="fas fa-clipboard-list" style="color:#FFC928;"></i> Latest Admin Activity</h5>
      <a href="/admin/activity-logs/" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">View All</a>
    </div>
    <div class="fgh-adm-table-wrap">
      <table class="fgh-adm-table">
        <thead><tr><th>Admin</th><th>Action</th><th>Entity</th><th>Time</th></tr></thead>
        <tbody>
          <?php if (empty($recentLogs)): ?>
            <tr><td colspan="4" style="color:#B9B2CC;">No admin activity recorded yet.</td></tr>
          <?php else: foreach ($recentLogs as $rl): ?>
            <tr>
              <td><?php echo admin_e($rl['admin_name'] ?? 'System'); ?></td>
              <td><?php echo admin_e($rl['action']); ?></td>
              <td><?php echo admin_e(trim($rl['entity_type'] . ' #' . $rl['entity_id'], ' #')); ?></td>
              <td><?php echo admin_e($rl['created_at']); ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php
$ordLabels = json_encode(array_column($ordSeries, 'd'));
$ordCounts = json_encode(array_map('intval', array_column($ordSeries, 'cnt')));
$ordRevs   = json_encode(array_map('floatval', array_column($ordSeries, 'rev')));
$stLabels  = json_encode(array_column($statusDist, 'status'));
$stCounts  = json_encode(array_map('intval', array_column($statusDist, 'cnt')));

$adminExtraScripts = <<<HTML
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
if (typeof Chart !== 'undefined') {
  var c1 = document.getElementById('chartOrdersRev');
  if (c1) {
    new Chart(c1, {
      type: 'line',
      data: {
        labels: {$ordLabels},
        datasets: [
          { label: 'Orders', data: {$ordCounts}, borderColor: '#B000FF', backgroundColor: 'rgba(176,0,255,0.18)', tension: 0.3 },
          { label: 'Revenue ($)', data: {$ordRevs}, borderColor: '#FFC928', backgroundColor: 'rgba(255,201,40,0.15)', tension: 0.3 }
        ]
      },
      options: { plugins: { legend: { labels: { color: '#E4DDF7' } } }, scales: { x: { ticks: { color: '#B9B2CC' } }, y: { ticks: { color: '#B9B2CC' } } } }
    });
  }
  var c2 = document.getElementById('chartStatusDist');
  if (c2) {
    new Chart(c2, {
      type: 'doughnut',
      data: {
        labels: {$stLabels},
        datasets: [{ data: {$stCounts}, backgroundColor: ['#22C55E','#F59E0B','#3B82F6','#EF4444','#8500FF'] }]
      },
      options: { plugins: { legend: { labels: { color: '#E4DDF7' } } } }
    });
  }
}
</script>
HTML;
require __DIR__ . '/includes/admin_footer.php';
