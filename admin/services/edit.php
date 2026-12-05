<?php
require_once __DIR__ . '/../includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

$sid = (int) ($_GET['id'] ?? $_POST['service_id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM services WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $sid]);
$svc = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$svc) {
    admin_flash_set('danger', 'Service not found.');
    header('Location: /admin/services/');
    exit;
}

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY sort_order ASC, id ASC')->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_verify_csrf($_POST['_admin_csrf'] ?? '')) {
        admin_flash_set('danger', 'Invalid security token.');
        header('Location: /admin/services/edit.php?id=' . $sid);
        exit;
    }
    $name = trim((string) ($_POST['name'] ?? ''));
    $catId = (int) ($_POST['category_id'] ?? 0);
    $rate = (float) ($_POST['rate'] ?? 0);
    $min = (int) ($_POST['min_order'] ?? 1);
    $max = (int) ($_POST['max_order'] ?? 1000);
    $avgTime = trim((string) ($_POST['average_time'] ?? ''));
    $desc = trim((string) ($_POST['description'] ?? ''));
    $status = in_array($_POST['status'] ?? '', ['active', 'disabled', 'archived'], true) ? $_POST['status'] : 'active';
    $refill = !empty($_POST['refill']) ? 1 : 0;
    $cancel = !empty($_POST['cancel']) ? 1 : 0;

    if ($name === '' || $catId <= 0 || !is_finite($rate) || $rate < 0 || $min < 1 || $max < $min) {
        admin_flash_set('danger', 'Invalid service inputs.');
    } else {
        $pdo->prepare('UPDATE services SET category_id = :cid, name = :nm, rate = :rt, min_order = :mn, max_order = :mx, average_time = :at, description = :ds, refill = :rf, cancel = :cn, status = :st WHERE id = :id')
            ->execute([':cid' => $catId, ':nm' => $name, ':rt' => round($rate, 4), ':mn' => $min, ':mx' => $max, ':at' => $avgTime, ':ds' => $desc, ':rf' => $refill, ':cn' => $cancel, ':st' => $status, ':id' => $sid]);
        admin_log_action((int) $adminUser['id'], 'service_updated', 'services', (string) $sid, ['rate' => round($rate, 4), 'status' => $status]);
        admin_flash_set('success', "Service #{$sid} updated.");
        header('Location: /admin/services/edit.php?id=' . $sid);
        exit;
    }
}

$adminPageTitle = 'Edit Service #' . $sid;
$adminBreadcrumb = 'Management / Services / Edit';
$activeAdminNav = 'services';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-card" style="max-width:720px;">
  <div class="fgh-adm-card-head">
    <h5 class="fgh-adm-card-title">Edit Service #<?php echo $sid; ?></h5>
    <a href="/admin/services/" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">Back</a>
  </div>
  <form method="post">
    <?php echo admin_csrf_field(); ?>
    <input type="hidden" name="service_id" value="<?php echo $sid; ?>">
    <div style="margin-bottom:12px;"><label>Service Name</label><input type="text" name="name" value="<?php echo admin_e($svc['name']); ?>" class="fgh-adm-input" required></div>
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
      <div>
        <label>Category</label>
        <select name="category_id" class="fgh-adm-select">
          <?php foreach ($categories as $c): ?><option value="<?php echo (int) $c['id']; ?>" <?php echo (int) $svc['category_id'] === (int) $c['id'] ? 'selected' : ''; ?>><?php echo admin_e($c['name']); ?></option><?php endforeach; ?>
        </select>
      </div>
      <div>
        <label>Status</label>
        <select name="status" class="fgh-adm-select">
          <?php foreach (['active','disabled','archived'] as $stOpt): ?><option value="<?php echo $stOpt; ?>" <?php echo ($svc['status'] ?? 'active') === $stOpt ? 'selected' : ''; ?>><?php echo ucfirst($stOpt); ?></option><?php endforeach; ?>
        </select>
      </div>
    </div>
    <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px; margin-bottom:12px;">
      <div><label>Rate ($)</label><input type="number" step="0.0001" min="0" name="rate" value="<?php echo admin_e((string) $svc['rate']); ?>" class="fgh-adm-input" required></div>
      <div><label>Min</label><input type="number" min="1" name="min_order" value="<?php echo (int) $svc['min_order']; ?>" class="fgh-adm-input" required></div>
      <div><label>Max</label><input type="number" min="1" name="max_order" value="<?php echo (int) $svc['max_order']; ?>" class="fgh-adm-input" required></div>
    </div>
    <div style="margin-bottom:12px;"><label>Average Time</label><input type="text" name="average_time" value="<?php echo admin_e($svc['average_time']); ?>" class="fgh-adm-input"></div>
    <div style="margin-bottom:12px;"><label>Description</label><textarea name="description" rows="5" class="fgh-adm-textarea"><?php echo admin_e($svc['description']); ?></textarea></div>
    <div style="display:flex; gap:18px; margin-bottom:16px;">
      <label><input type="checkbox" name="refill" value="1" <?php echo !empty($svc['refill']) ? 'checked' : ''; ?>> Refill Enabled</label>
      <label><input type="checkbox" name="cancel" value="1" <?php echo !empty($svc['cancel']) ? 'checked' : ''; ?>> Cancel Enabled</label>
    </div>
    <button type="submit" class="fgh-adm-btn fgh-adm-btn-primary">Save Service</button>
  </form>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
