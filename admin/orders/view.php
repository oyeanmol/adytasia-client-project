<?php
require_once __DIR__ . '/../includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

$oid = (int) ($_GET['id'] ?? $_POST['order_id'] ?? 0);
$stmt = $pdo->prepare('SELECT o.*, u.username, u.email, s.name AS service_name FROM orders o LEFT JOIN users u ON u.id = o.user_id LEFT JOIN services s ON s.id = o.service_id WHERE o.id = :id LIMIT 1');
$stmt->execute([':id' => $oid]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    admin_flash_set('danger', 'Order not found.');
    header('Location: /admin/orders/');
    exit;
}

// Allowed non-financial status transitions (Completed cannot be Canceled)
$allowedTransitions = [
    'Pending' => ['In progress', 'Processing', 'Completed', 'Partial'],
    'In progress' => ['Processing', 'Completed', 'Partial'],
    'Processing' => ['Completed', 'Partial'],
    'Partial' => ['Completed'],
    'Completed' => [],
    'Canceled' => [],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_verify_csrf($_POST['_admin_csrf'] ?? '')) {
        admin_flash_set('danger', 'Invalid security token.');
        header('Location: /admin/orders/view.php?id=' . $oid);
        exit;
    }
    $act = (string) ($_POST['action'] ?? '');

    if ($act === 'update_status') {
        $newSt = (string) ($_POST['status'] ?? '');
        $curSt = (string) $order['status'];
        $allowed = $allowedTransitions[$curSt] ?? [];
        if (!in_array($newSt, $allowed, true)) {
            admin_flash_set('danger', "Invalid status transition from {$curSt} to {$newSt}. Use Cancel & Refund for eligible cancellations.");
        } else {
            $pdo->prepare("UPDATE orders SET status = :st, updated_at = datetime('now') WHERE id = :id")->execute([':st' => $newSt, ':id' => $oid]);
            admin_log_action((int) $adminUser['id'], 'order_status_updated', 'orders', (string) $oid, ['from' => $curSt, 'to' => $newSt]);
            admin_flash_set('success', "Order #{$oid} status updated to {$newSt}.");
        }
    } elseif ($act === 'cancel_refund') {
        $reason = trim((string) ($_POST['reason'] ?? ''));
        if ($reason === '') {
            admin_flash_set('danger', 'A mandatory reason is required to cancel and refund an order.');
        } elseif (in_array($order['status'], ['Completed', 'Canceled', 'Cancelled'], true)) {
            admin_flash_set('danger', 'Completed or already canceled orders cannot be refunded.');
        } else {
            $pdo->exec('BEGIN IMMEDIATE');
            try {
                // Prevent duplicate refund via reference_id check inside lock
                $refKey = 'REFUND-ORD-' . $oid;
                $dup = $pdo->prepare('SELECT id FROM transactions WHERE reference_id = :r LIMIT 1');
                $dup->execute([':r' => $refKey]);
                if ($dup->fetch()) {
                    $pdo->exec('ROLLBACK');
                    admin_flash_set('danger', 'Refund already processed for this order.');
                } else {
                    $updOrd = $pdo->prepare("UPDATE orders SET status = 'Canceled', updated_at = datetime('now') WHERE id = :id AND status NOT IN ('Completed','Canceled','Cancelled')");
                    $updOrd->execute([':id' => $oid]);
                    if ($updOrd->rowCount() !== 1) {
                        $pdo->exec('ROLLBACK');
                        admin_flash_set('danger', 'Order is no longer eligible for cancellation.');
                    } else {
                        $refundAmt = round((float) $order['charge'], 4);
                        $balStmt = $pdo->prepare('SELECT balance FROM users WHERE id = :uid LIMIT 1');
                        $balStmt->execute([':uid' => (int) $order['user_id']]);
                        $balBefore = (float) $balStmt->fetchColumn();
                        $balAfter = round($balBefore + $refundAmt, 4);

                        $pdo->prepare('UPDATE users SET balance = :ba WHERE id = :uid')->execute([':ba' => $balAfter, ':uid' => (int) $order['user_id']]);
                        $pdo->prepare(
                            'INSERT INTO transactions (user_id, type, method, reference_id, amount, balance_before, balance_after, admin_id, description, status)
                             VALUES (:uid, :tp, :m, :ref, :amt, :bb, :ba, :aid, :dsc, :st)'
                        )->execute([
                            ':uid' => (int) $order['user_id'],
                            ':tp' => 'refund',
                            ':m' => 'Admin Refund',
                            ':ref' => $refKey,
                            ':amt' => $refundAmt,
                            ':bb' => $balBefore,
                            ':ba' => $balAfter,
                            ':aid' => (int) $adminUser['id'],
                            ':dsc' => "Refund for Order #{$oid}: {$reason}",
                            ':st' => 'Completed',
                        ]);
                        $pdo->exec('COMMIT');
                        admin_log_action((int) $adminUser['id'], 'order_canceled_refunded', 'orders', (string) $oid, ['amount' => $refundAmt, 'reason' => $reason]);
                        admin_flash_set('success', "Order #{$oid} canceled and \${$refundAmt} refunded atomically.");
                    }
                }
            } catch (Throwable $e) {
                try { $pdo->exec('ROLLBACK'); } catch (Throwable $_) {}
                admin_flash_set('danger', 'Refund transaction failed.');
            }
        }
    } elseif ($act === 'add_note') {
        $note = trim((string) ($_POST['note'] ?? ''));
        if ($note !== '') {
            $pdo->prepare('INSERT INTO order_notes (order_id, admin_id, note) VALUES (:oid, :aid, :n)')
                ->execute([':oid' => $oid, ':aid' => (int) $adminUser['id'], ':n' => $note]);
            admin_log_action((int) $adminUser['id'], 'order_note_added', 'orders', (string) $oid, []);
            admin_flash_set('success', 'Internal note added.');
        }
    }
    header('Location: /admin/orders/view.php?id=' . $oid);
    exit;
}

$notes = $pdo->prepare('SELECT n.*, a.username AS admin_name FROM order_notes n LEFT JOIN admin_users a ON a.id = n.admin_id WHERE n.order_id = :oid ORDER BY n.id DESC');
$notes->execute([':oid' => $oid]);
$orderNotes = $notes->fetchAll(PDO::FETCH_ASSOC);

$txStmt = $pdo->prepare('SELECT * FROM transactions WHERE user_id = :uid AND (reference_id = :r1 OR reference_id = :r2) ORDER BY id DESC');
$txStmt->execute([':uid' => (int) $order['user_id'], ':r1' => 'ORD-' . $oid, ':r2' => 'REFUND-ORD-' . $oid]);
$relTx = $txStmt->fetchAll(PDO::FETCH_ASSOC);

$adminPageTitle = 'Order #' . $oid;
$adminBreadcrumb = 'Management / Orders / View';
$activeAdminNav = 'orders';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-grid-2">
  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head">
      <h5 class="fgh-adm-card-title">Order #<?php echo $oid; ?> Details</h5>
      <a href="/admin/orders/" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm">Back</a>
    </div>
    <table class="fgh-adm-table">
      <tr><th>User</th><td><a href="/admin/users/view.php?id=<?php echo (int) $order['user_id']; ?>"><?php echo admin_e($order['username'] ?? 'N/A'); ?></a></td></tr>
      <tr><th>Service</th><td>#<?php echo (int) $order['service_id']; ?> — <?php echo admin_e($order['service_name'] ?? 'N/A'); ?></td></tr>
      <tr><th>Link</th><td style="word-break:break-all;"><?php echo admin_e($order['link']); ?></td></tr>
      <tr><th>Quantity</th><td><?php echo (int) $order['quantity']; ?></td></tr>
      <tr><th>Charge</th><td><strong>$<?php echo number_format((float) $order['charge'], 4); ?></strong></td></tr>
      <tr><th>Start / Remains</th><td><?php echo (int) $order['start_count']; ?> / <?php echo (int) $order['remains']; ?></td></tr>
      <tr><th>Status</th><td><?php echo admin_status_badge((string) $order['status']); ?></td></tr>
      <tr><th>Created / Updated</th><td><?php echo admin_e($order['created_at']); ?> / <?php echo admin_e($order['updated_at'] ?? '—'); ?></td></tr>
    </table>
  </div>

  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">Admin Order Actions</h5></div>
    <?php $nextStatuses = $allowedTransitions[$order['status']] ?? []; ?>
    <?php if (!empty($nextStatuses)): ?>
      <form method="post" style="margin-bottom:16px;">
        <?php echo admin_csrf_field(); ?>
        <input type="hidden" name="order_id" value="<?php echo $oid; ?>">
        <input type="hidden" name="action" value="update_status">
        <label style="display:block; margin-bottom:4px;">Update Status</label>
        <div style="display:flex; gap:10px;">
          <select name="status" class="fgh-adm-select">
            <?php foreach ($nextStatuses as $ns): ?>
              <option value="<?php echo admin_e($ns); ?>"><?php echo admin_e($ns); ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="fgh-adm-btn fgh-adm-btn-primary">Update</button>
        </div>
      </form>
    <?php endif; ?>

    <?php if (!in_array($order['status'], ['Completed', 'Canceled', 'Cancelled'], true)): ?>
      <form method="post" data-confirm="Cancel Order #<?php echo $oid; ?> and refund $<?php echo number_format((float) $order['charge'], 4); ?> to user wallet?" style="margin-bottom:16px; padding-top:12px; border-top:1px solid rgba(84,32,160,0.35);">
        <?php echo admin_csrf_field(); ?>
        <input type="hidden" name="order_id" value="<?php echo $oid; ?>">
        <input type="hidden" name="action" value="cancel_refund">
        <label style="display:block; margin-bottom:4px;">Cancel &amp; Atomic Refund Reason</label>
        <div style="display:flex; gap:10px;">
          <input type="text" name="reason" class="fgh-adm-input" placeholder="Mandatory refund reason" required>
          <button type="submit" class="fgh-adm-btn fgh-adm-btn-danger">Cancel &amp; Refund</button>
        </div>
      </form>
    <?php endif; ?>

    <form method="post" style="padding-top:12px; border-top:1px solid rgba(84,32,160,0.35);">
      <?php echo admin_csrf_field(); ?>
      <input type="hidden" name="order_id" value="<?php echo $oid; ?>">
      <input type="hidden" name="action" value="add_note">
      <label style="display:block; margin-bottom:4px;">Add Internal Admin Note</label>
      <textarea name="note" rows="2" class="fgh-adm-textarea" placeholder="Internal note..." required></textarea>
      <button type="submit" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm" style="margin-top:8px;">Save Note</button>
    </form>
  </div>
</div>

<div class="fgh-adm-grid-2">
  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">Related Transactions</h5></div>
    <table class="fgh-adm-table">
      <thead><tr><th>ID</th><th>Type</th><th>Ref</th><th>Amount</th><th>Status</th></tr></thead>
      <tbody>
        <?php if (empty($relTx)): ?><tr><td colspan="5" style="color:#B9B2CC;">None</td></tr><?php else: foreach ($relTx as $t): ?>
          <tr><td>#<?php echo (int) $t['id']; ?></td><td><?php echo admin_e($t['type']); ?></td><td><?php echo admin_e($t['reference_id']); ?></td><td>$<?php echo number_format((float) $t['amount'], 4); ?></td><td><?php echo admin_status_badge((string) $t['status']); ?></td></tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">Internal Notes</h5></div>
    <?php if (empty($orderNotes)): ?><p style="color:#B9B2CC;">No notes yet.</p><?php else: foreach ($orderNotes as $n): ?>
      <div style="padding:8px 0; border-bottom:1px solid rgba(84,32,160,0.25);">
        <strong><?php echo admin_e($n['admin_name'] ?? 'Admin'); ?></strong> <span style="font-size:11.5px; color:#B9B2CC;">(<?php echo admin_e($n['created_at']); ?>)</span>
        <div><?php echo admin_e($n['note']); ?></div>
      </div>
    <?php endforeach; endif; ?>
  </div>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
