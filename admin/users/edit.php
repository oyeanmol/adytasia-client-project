<?php
require_once __DIR__ . '/../includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

$uid = (int) ($_GET['id'] ?? $_POST['user_id'] ?? 0);
$stmt = $pdo->prepare('SELECT id, username, email, whatsapp, status, api_enabled, affiliate_enabled, language, timezone FROM users WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $uid]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    admin_flash_set('danger', 'User not found.');
    header('Location: /admin/users/');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_verify_csrf($_POST['_admin_csrf'] ?? '')) {
        admin_flash_set('danger', 'Invalid security token.');
        header('Location: /admin/users/edit.php?id=' . $uid);
        exit;
    }
    $email = trim((string) ($_POST['email'] ?? ''));
    $whatsapp = trim((string) ($_POST['whatsapp'] ?? ''));
    $language = trim((string) ($_POST['language'] ?? 'en'));
    $timezone = trim((string) ($_POST['timezone'] ?? 'UTC'));
    $status = in_array($_POST['status'] ?? '', ['active', 'suspended'], true) ? $_POST['status'] : 'active';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        admin_flash_set('danger', 'Please enter a valid email address.');
    } else {
        try {
            $pdo->prepare('UPDATE users SET email = :e, whatsapp = :w, language = :l, timezone = :t, status = :s WHERE id = :id')
                ->execute([':e' => $email, ':w' => $whatsapp, ':l' => $language, ':t' => $timezone, ':s' => $status, ':id' => $uid]);
            admin_log_action((int) $adminUser['id'], 'user_profile_updated', 'users', (string) $uid, ['status' => $status]);
            admin_flash_set('success', 'User profile updated.');
            header('Location: /admin/users/view.php?id=' . $uid);
            exit;
        } catch (Throwable $e) {
            admin_flash_set('danger', 'Unable to update user (email may already be in use).');
        }
    }
}

$adminPageTitle = 'Edit User #' . $uid;
$adminBreadcrumb = 'Management / Users / Edit';
$activeAdminNav = 'users';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-card" style="max-width:620px;">
  <div class="fgh-adm-card-head">
    <h5 class="fgh-adm-card-title">Edit Profile: <?php echo admin_e($user['username']); ?></h5>
    <a href="/admin/users/view.php?id=<?php echo $uid; ?>" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">Back</a>
  </div>
  <form method="post">
    <?php echo admin_csrf_field(); ?>
    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
    <div style="margin-bottom:12px;">
      <label style="display:block; margin-bottom:4px;">Email</label>
      <input type="email" name="email" value="<?php echo admin_e($user['email']); ?>" class="fgh-adm-input" required>
    </div>
    <div style="margin-bottom:12px;">
      <label style="display:block; margin-bottom:4px;">WhatsApp</label>
      <input type="text" name="whatsapp" value="<?php echo admin_e($user['whatsapp']); ?>" class="fgh-adm-input">
    </div>
    <div style="margin-bottom:12px;">
      <label style="display:block; margin-bottom:4px;">Account Status</label>
      <select name="status" class="fgh-adm-select">
        <option value="active" <?php echo $user['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
        <option value="suspended" <?php echo $user['status'] === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
      </select>
    </div>
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:16px;">
      <div>
        <label style="display:block; margin-bottom:4px;">Language</label>
        <input type="text" name="language" value="<?php echo admin_e($user['language']); ?>" class="fgh-adm-input">
      </div>
      <div>
        <label style="display:block; margin-bottom:4px;">Timezone</label>
        <input type="text" name="timezone" value="<?php echo admin_e($user['timezone']); ?>" class="fgh-adm-input">
      </div>
    </div>
    <button type="submit" class="fgh-adm-btn fgh-adm-btn-primary">Save Changes</button>
  </form>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
