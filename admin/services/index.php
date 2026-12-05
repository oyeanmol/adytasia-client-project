<?php
require_once __DIR__ . '/../includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_verify_csrf($_POST['_admin_csrf'] ?? '')) {
        admin_flash_set('danger', 'Invalid security token.');
        header('Location: /admin/services/');
        exit;
    }
    $sid = (int) ($_POST['service_id'] ?? 0);
    $act = (string) ($_POST['action'] ?? '');
    $map = ['enable' => 'active', 'disable' => 'disabled', 'archive' => 'archived', 'restore' => 'active'];
    if ($sid > 0 && isset($map[$act])) {
        $pdo->prepare('UPDATE services SET status = :st WHERE id = :id')->execute([':st' => $map[$act], ':id' => $sid]);
        admin_log_action((int) $adminUser['id'], 'service_' . $act, 'services', (string) $sid, ['status' => $map[$act]]);
        admin_flash_set('success', "Service #{$sid} updated to {$map[$act]}.");
    }
    header('Location: /admin/services/');
    exit;
}

$q = trim((string) ($_GET['q'] ?? ''));
$catId = (int) ($_GET['category'] ?? 0);
$status = trim((string) ($_GET['status'] ?? ''));
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 30;
$offset = ($page - 1) * $perPage;

$where = ' WHERE 1=1';
$params = [];
if ($q !== '') {
    $where .= ' AND (s.name LIKE :q OR CAST(s.id AS TEXT) = :qid)';
    $params[':q'] = '%' . $q . '%';
    $params[':qid'] = $q;
}
if ($catId > 0) {
    $where .= ' AND s.category_id = :cid';
    $params[':cid'] = $catId;
}
if (in_array($status, ['active', 'disabled', 'archived'], true)) {
    $where .= ' AND s.status = :st';
    $params[':st'] = $status;
}

$cnt = $pdo->prepare("SELECT COUNT(*) FROM services s {$where}");
$cnt->execute($params);
$totalRows = (int) $cnt->fetchColumn();
$totalPages = max(1, (int) ceil($totalRows / $perPage));

$stmt = $pdo->prepare("SELECT s.*, c.name AS category_name FROM services s LEFT JOIN categories c ON c.id = s.category_id {$where} ORDER BY s.id ASC LIMIT :lim OFFSET :off");
foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
$stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':off', $offset, PDO::PARAM_INT);
$stmt->execute();
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY sort_order ASC, id ASC')->fetchAll(PDO::FETCH_ASSOC);

$adminPageTitle = 'Services Management';
$adminBreadcrumb = 'Management / Services';
$activeAdminNav = 'services';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-card">
  <div class="fgh-adm-card-head">
    <h5 class="fgh-adm-card-title">Services Catalogue (<?php echo $totalRows; ?>)</h5>
    <div style="display:flex; gap:8px;">
      <a href="/admin/services/categories.php" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">Manage Categories</a>
      <a href="/admin/services/create.php" class="fgh-adm-btn fgh-adm-btn-primary fgh-adm-btn-sm"><i class="fas fa-plus"></i> Add Service</a>
    </div>
  </div>

  <form method="get" class="fgh-adm-filter-bar">
    <div style="flex:1; min-width:180px;">
      <input type="text" name="q" value="<?php echo admin_e($q); ?>" class="fgh-adm-input" placeholder="Search Service ID or name...">
    </div>
    <div>
      <select name="category" class="fgh-adm-select" style="width:220px;">
        <option value="0">All Categories</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?php echo (int) $c['id']; ?>" <?php echo $catId === (int) $c['id'] ? 'selected' : ''; ?>><?php echo admin_e($c['name']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <select name="status" class="fgh-adm-select" style="width:140px;">
        <option value="">All Status</option>
        <option value="active" <?php echo $status === 'active' ? 'selected' : ''; ?>>Active</option>
        <option value="disabled" <?php echo $status === 'disabled' ? 'selected' : ''; ?>>Disabled</option>
        <option value="archived" <?php echo $status === 'archived' ? 'selected' : ''; ?>>Archived</option>
      </select>
    </div>
    <button type="submit" class="fgh-adm-btn fgh-adm-btn-primary">Filter</button>
  </form>

  <div class="fgh-adm-table-wrap">
    <table class="fgh-adm-table">
      <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Rate / 1k</th><th>Min / Max</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($services as $s): ?>
          <tr>
            <td>#<?php echo (int) $s['id']; ?></td>
            <td><?php echo admin_e(mb_strimwidth((string) $s['name'], 0, 44, '...')); ?></td>
            <td><?php echo admin_e(mb_strimwidth((string) ($s['category_name'] ?? 'N/A'), 0, 26, '...')); ?></td>
            <td>$<?php echo number_format((float) $s['rate'], 4); ?></td>
            <td><?php echo (int) $s['min_order']; ?> / <?php echo (int) $s['max_order']; ?></td>
            <td><?php echo admin_status_badge((string) ($s['status'] ?? 'active')); ?></td>
            <td style="white-space:nowrap;">
              <a href="/admin/services/edit.php?id=<?php echo (int) $s['id']; ?>" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">Edit</a>
              <form method="post" style="display:inline;">
                <?php echo admin_csrf_field(); ?>
                <input type="hidden" name="service_id" value="<?php echo (int) $s['id']; ?>">
                <?php if (($s['status'] ?? 'active') === 'active'): ?>
                  <input type="hidden" name="action" value="disable">
                  <button type="submit" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">Disable</button>
                <?php elseif (($s['status'] ?? 'active') === 'disabled'): ?>
                  <input type="hidden" name="action" value="enable">
                  <button type="submit" class="fgh-adm-btn fgh-adm-btn-gold fgh-adm-btn-sm">Enable</button>
                  <button type="submit" name="action" value="archive" class="fgh-adm-btn fgh-adm-btn-danger fgh-adm-btn-sm">Archive</button>
                <?php else: ?>
                  <input type="hidden" name="action" value="restore">
                  <button type="submit" class="fgh-adm-btn fgh-adm-btn-gold fgh-adm-btn-sm">Restore</button>
                <?php endif; ?>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php if ($totalPages > 1): ?>
    <div class="fgh-adm-pagination">
      <?php for ($p = max(1, $page - 4); $p <= min($totalPages, $page + 4); $p++): ?>
        <a href="?q=<?php echo urlencode($q); ?>&category=<?php echo $catId; ?>&status=<?php echo urlencode($status); ?>&page=<?php echo $p; ?>" class="fgh-adm-page-link <?php echo $p === $page ? 'active' : ''; ?>"><?php echo $p; ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
