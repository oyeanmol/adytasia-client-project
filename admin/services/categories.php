<?php
require_once __DIR__ . '/../includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_verify_csrf($_POST['_admin_csrf'] ?? '')) {
        admin_flash_set('danger', 'Invalid security token.');
        header('Location: /admin/services/categories.php');
        exit;
    }
    $act = (string) ($_POST['action'] ?? '');
    if ($act === 'create') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $sort = (int) ($_POST['sort_order'] ?? 0);
        if ($name !== '') {
            $nextId = (int) $pdo->query('SELECT COALESCE(MAX(id), 0) + 1 FROM categories')->fetchColumn();
            $pdo->prepare("INSERT INTO categories (id, name, sort_order, status) VALUES (:id, :nm, :so, 'active')")
                ->execute([':id' => $nextId, ':nm' => $name, ':so' => $sort]);
            admin_log_action((int) $adminUser['id'], 'category_created', 'categories', (string) $nextId, ['name' => $name]);
            admin_flash_set('success', "Category #{$nextId} created.");
        }
    } elseif ($act === 'update') {
        $cid = (int) ($_POST['category_id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $sort = (int) ($_POST['sort_order'] ?? 0);
        $status = in_array($_POST['status'] ?? '', ['active', 'disabled', 'archived'], true) ? $_POST['status'] : 'active';
        if ($cid > 0 && $name !== '') {
            $pdo->prepare('UPDATE categories SET name = :nm, sort_order = :so, status = :st WHERE id = :id')
                ->execute([':nm' => $name, ':so' => $sort, ':st' => $status, ':id' => $cid]);
            admin_log_action((int) $adminUser['id'], 'category_updated', 'categories', (string) $cid, ['status' => $status, 'sort_order' => $sort]);
            admin_flash_set('success', "Category #{$cid} updated.");
        }
    }
    header('Location: /admin/services/categories.php');
    exit;
}

$categories = $pdo->query('SELECT c.*, (SELECT COUNT(*) FROM services s WHERE s.category_id = c.id) AS svc_count FROM categories c ORDER BY c.sort_order ASC, c.id ASC')->fetchAll(PDO::FETCH_ASSOC);

$adminPageTitle = 'Categories Management';
$adminBreadcrumb = 'Management / Categories';
$activeAdminNav = 'categories';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-card">
  <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">Create Category</h5></div>
  <form method="post" class="fgh-adm-filter-bar" style="margin-bottom:0;">
    <?php echo admin_csrf_field(); ?>
    <input type="hidden" name="action" value="create">
    <div style="flex:1; min-width:220px;"><input type="text" name="name" class="fgh-adm-input" placeholder="Category name" required></div>
    <div><input type="number" name="sort_order" value="0" class="fgh-adm-input" style="width:120px;" placeholder="Sort order"></div>
    <button type="submit" class="fgh-adm-btn fgh-adm-btn-primary">Create Category</button>
  </form>
</div>

<div class="fgh-adm-card">
  <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">All Categories (<?php echo count($categories); ?>)</h5></div>
  <div class="fgh-adm-table-wrap">
    <table class="fgh-adm-table">
      <thead><tr><th>ID</th><th>Name</th><th>Services</th><th>Sort Order</th><th>Status</th><th>Save</th></tr></thead>
      <tbody>
        <?php foreach ($categories as $c): ?>
          <tr>
            <form method="post">
              <?php echo admin_csrf_field(); ?>
              <input type="hidden" name="action" value="update">
              <input type="hidden" name="category_id" value="<?php echo (int) $c['id']; ?>">
              <td>#<?php echo (int) $c['id']; ?></td>
              <td><input type="text" name="name" value="<?php echo admin_e($c['name']); ?>" class="fgh-adm-input" required></td>
              <td><?php echo (int) $c['svc_count']; ?></td>
              <td><input type="number" name="sort_order" value="<?php echo (int) $c['sort_order']; ?>" class="fgh-adm-input" style="width:90px;"></td>
              <td>
                <select name="status" class="fgh-adm-select" style="width:120px;">
                  <?php foreach (['active','disabled','archived'] as $stOpt): ?>
                    <option value="<?php echo $stOpt; ?>" <?php echo ($c['status'] ?? 'active') === $stOpt ? 'selected' : ''; ?>><?php echo ucfirst($stOpt); ?></option>
                  <?php endforeach; ?>
                </select>
              </td>
              <td><button type="submit" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">Save</button></td>
            </form>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
