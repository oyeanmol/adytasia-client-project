<?php
require_once __DIR__ . '/../includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

$q = trim((string) ($_GET['q'] ?? ''));
$status = trim((string) ($_GET['status'] ?? ''));
$where = ' WHERE 1=1';
$params = [];
if ($q !== '') {
    $where .= ' AND (k.subject LIKE :q OR u.username LIKE :q OR CAST(k.id AS TEXT) = :qid)';
    $params[':q'] = '%' . $q . '%';
    $params[':qid'] = $q;
}
if ($status !== '') {
    $where .= ' AND k.status = :st';
    $params[':st'] = $status;
}

$stmt = $pdo->prepare("SELECT k.*, u.username FROM tickets k LEFT JOIN users u ON u.id = k.user_id {$where} ORDER BY k.id DESC LIMIT 50");
$stmt->execute($params);
$tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);

$adminPageTitle = 'Support Tickets';
$adminBreadcrumb = 'Support / Tickets';
$activeAdminNav = 'tickets';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-card">
  <form method="get" class="fgh-adm-filter-bar">
    <div style="flex:1; min-width:200px;"><input type="text" name="q" value="<?php echo admin_e($q); ?>" class="fgh-adm-input" placeholder="Search ticket ID, subject, user..."></div>
    <div>
      <select name="status" class="fgh-adm-select" style="width:150px;">
        <option value="">All Status</option>
        <?php foreach (['Open','Pending','Answered','Resolved','Closed'] as $s): ?>
          <option value="<?php echo $s; ?>" <?php echo $status === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="fgh-adm-btn fgh-adm-btn-primary">Filter</button>
  </form>
  <div class="fgh-adm-table-wrap">
    <table class="fgh-adm-table">
      <thead><tr><th>ID</th><th>User</th><th>Subject</th><th>Category</th><th>Priority</th><th>Status</th><th>Updated</th><th>Action</th></tr></thead>
      <tbody>
        <?php if (empty($tickets)): ?>
          <tr><td colspan="8" style="color:#B9B2CC;">No support tickets found.</td></tr>
        <?php else: foreach ($tickets as $t): ?>
          <tr>
            <td>#<?php echo (int) $t['id']; ?></td>
            <td><?php echo admin_e($t['username'] ?? 'N/A'); ?></td>
            <td><?php echo admin_e($t['subject']); ?></td>
            <td><?php echo admin_e($t['category'] ?? 'General'); ?></td>
            <td><?php echo admin_e($t['priority'] ?? 'Normal'); ?></td>
            <td><?php echo admin_status_badge((string) $t['status']); ?></td>
            <td><?php echo admin_e($t['updated_at']); ?></td>
            <td><a href="/admin/tickets/view.php?id=<?php echo (int) $t['id']; ?>" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">Open</a></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
