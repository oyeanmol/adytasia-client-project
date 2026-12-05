<?php
require_once __DIR__ . '/../includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY sort_order ASC, id ASC')->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_verify_csrf($_POST['_admin_csrf'] ?? '')) {
        admin_flash_set('danger', 'Invalid security token.');
        header('Location: /admin/services/create.php');
        exit;
    }
    $name = trim((string) ($_POST['name'] ?? ''));
    $catId = (int) ($_POST['category_id'] ?? 0);
    $type = trim((string) ($_POST['type'] ?? 'Default'));
    $rate = (float) ($_POST['rate'] ?? 0);
    $min = (int) ($_POST['min_order'] ?? 1);
    $max = (int) ($_POST['max_order'] ?? 1000);
    $avgTime = trim((string) ($_POST['average_time'] ?? ''));
    $desc = trim((string) ($_POST['description'] ?? ''));
    $refill = !empty($_POST['refill']) ? 1 : 0;
    $cancel = !empty($_POST['cancel']) ? 1 : 0;

    if ($name === '' || $catId <= 0 || !is_finite($rate) || $rate < 0 || $min < 1 || $max < $min) {
        admin_flash_set('danger', 'Invalid service inputs. Ensure name, category, non-negative rate, and min <= max.');
    } else {
        $nextId = (int) $pdo->query('SELECT COALESCE(MAX(id), 0) + 1 FROM services')->fetchColumn();
        $pdo->prepare(
            "INSERT INTO services (id, category_id, name, type, rate, min_order, max_order, average_time, description, refill, cancel, status)
             VALUES (:id, :cid, :nm, :tp, :rt, :mn, :mx, :at, :ds, :rf, :cn, 'active')"
        )->execute([
            ':id' => $nextId, ':cid' => $catId, ':nm' => $name, ':tp' => $type,
            ':rt' => round($rate, 4), ':mn' => $min, ':mx' => $max, ':at' => $avgTime,
            ':ds' => $desc, ':rf' => $refill, ':cn' => $cancel,
        ]);
        admin_log_action((int) $adminUser['id'], 'service_created', 'services', (string) $nextId, ['name' => $name]);
        admin_flash_set('success', "Service #{$nextId} created.");
        header('Location: /admin/services/');
        exit;
    }
}

$adminPageTitle = 'Create Service';
$adminBreadcrumb = 'Management / Services / Create';
$activeAdminNav = 'services';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-card" style="max-width:720px;">
  <div class="fgh-adm-card-head">
    <h5 class="fgh-adm-card-title">Add New Service</h5>
    <a href="/admin/services/" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">Back</a>
  </div>
  <form method="post">
    <?php echo admin_csrf_field(); ?>
    <div style="margin-bottom:12px;"><label>Service Name</label><input type="text" name="name" class="fgh-adm-input" required></div>
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
      <div>
        <label>Category</label>
        <select name="category_id" class="fgh-adm-select" required>
          <?php foreach ($categories as $c): ?><option value="<?php echo (int) $c['id']; ?>"><?php echo admin_e($c['name']); ?></option><?php endforeach; ?>
        </select>
      </div>
      <div>
        <label>Type</label>
        <select name="type" class="fgh-adm-select">
          <?php foreach (['Default','Custom Comments','Package','Mentions Custom List','Poll'] as $t): ?><option value="<?php echo admin_e($t); ?>"><?php echo admin_e($t); ?></option><?php endforeach; ?>
        </select>
      </div>
    </div>
    <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px; margin-bottom:12px;">
      <div><label>Rate per 1000 ($)</label><input type="number" step="0.0001" min="0" name="rate" class="fgh-adm-input" required></div>
      <div><label>Min Quantity</label><input type="number" min="1" name="min_order" value="10" class="fgh-adm-input" required></div>
      <div><label>Max Quantity</label><input type="number" min="1" name="max_order" value="10000" class="fgh-adm-input" required></div>
    </div>
    <div style="margin-bottom:12px;"><label>Average Time</label><input type="text" name="average_time" class="fgh-adm-input" placeholder="e.g. 1 hour"></div>
    <div style="margin-bottom:12px;"><label>Description</label><textarea name="description" rows="4" class="fgh-adm-textarea"></textarea></div>
    <div style="display:flex; gap:18px; margin-bottom:16px;">
      <label><input type="checkbox" name="refill" value="1"> Refill Enabled</label>
      <label><input type="checkbox" name="cancel" value="1"> Cancel Enabled</label>
    </div>
    <button type="submit" class="fgh-adm-btn fgh-adm-btn-primary">Create Service</button>
  </form>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
