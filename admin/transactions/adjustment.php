<?php
require_once __DIR__ . '/../includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

$preUserId = (int) ($_GET['user_id'] ?? $_POST['user_id'] ?? 0);

if (empty($_SESSION['_adj_nonce'])) {
    $_SESSION['_adj_nonce'] = bin2hex(random_bytes(16));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['_admin_csrf'] ?? '';
    $nonce = (string) ($_POST['_adj_nonce'] ?? '');
    $uid = (int) ($_POST['user_id'] ?? 0);
    $adjType = (string) ($_POST['adj_type'] ?? '');
    $amount = round((float) ($_POST['amount'] ?? 0), 4);
    $reason = trim((string) ($_POST['reason'] ?? ''));

    if (!admin_verify_csrf($csrf)) {
        admin_flash_set('danger', 'Invalid security token.');
    } elseif ($nonce === '' || !hash_equals((string) $_SESSION['_adj_nonce'], $nonce)) {
        admin_flash_set('danger', 'Duplicate or expired adjustment submission prevented.');
    } elseif ($uid <= 0 || !in_array($adjType, ['credit', 'debit'], true) || !is_finite($amount) || $amount <= 0 || $amount > 100000 || $reason === '') {
        admin_flash_set('danger', 'Please select a user, valid amount ($0.0001 - $100,000), type, and mandatory reason.');
    } else {
        $_SESSION['_adj_nonce'] = bin2hex(random_bytes(16));
        $refId = 'ADJ-' . strtoupper(substr($nonce, 0, 12));

        $pdo->exec('BEGIN IMMEDIATE');
        try {
            $dup = $pdo->prepare('SELECT id FROM transactions WHERE reference_id = :r LIMIT 1');
            $dup->execute([':r' => $refId]);
            if ($dup->fetch()) {
                $pdo->exec('ROLLBACK');
                admin_flash_set('danger', 'Duplicate adjustment reference detected.');
            } else {
                $uStmt = $pdo->prepare('SELECT id, username, balance FROM users WHERE id = :uid LIMIT 1');
                $uStmt->execute([':uid' => $uid]);
                $targetUser = $uStmt->fetch(PDO::FETCH_ASSOC);
                if (!$targetUser) {
                    $pdo->exec('ROLLBACK');
                    admin_flash_set('danger', 'Target user not found.');
                } else {
                    $balBefore = round((float) $targetUser['balance'], 4);
                    if ($adjType === 'debit') {
                        $upd = $pdo->prepare('UPDATE users SET balance = ROUND(balance - :amt, 4) WHERE id = :uid AND balance >= :amt');
                        $upd->execute([':amt' => $amount, ':uid' => $uid]);
                        if ($upd->rowCount() !== 1) {
                            $pdo->exec('ROLLBACK');
                            admin_flash_set('danger', "Insufficient balance (\${$balBefore} available) for debit of \${$amount}.");
                            header('Location: /admin/transactions/adjustment.php?user_id=' . $uid);
                            exit;
                        }
                        $balAfter = round($balBefore - $amount, 4);
                        $signedAmt = -$amount;
                        $txType = 'admin_debit';
                    } else {
                        $upd = $pdo->prepare('UPDATE users SET balance = ROUND(balance + :amt, 4) WHERE id = :uid');
                        $upd->execute([':amt' => $amount, ':uid' => $uid]);
                        $balAfter = round($balBefore + $amount, 4);
                        $signedAmt = $amount;
                        $txType = 'admin_credit';
                    }

                    $pdo->prepare(
                        'INSERT INTO transactions (user_id, type, method, reference_id, amount, balance_before, balance_after, admin_id, description, status)
                         VALUES (:uid, :tp, :m, :ref, :amt, :bb, :ba, :aid, :dsc, :st)'
                    )->execute([
                        ':uid' => $uid, ':tp' => $txType, ':m' => 'Admin Adjustment',
                        ':ref' => $refId, ':amt' => $signedAmt, ':bb' => $balBefore, ':ba' => $balAfter,
                        ':aid' => (int) $adminUser['id'], ':dsc' => $reason, ':st' => 'Completed',
                    ]);
                    $pdo->exec('COMMIT');
                    admin_log_action((int) $adminUser['id'], 'wallet_' . $adjType, 'users', (string) $uid, [
                        'amount' => $amount, 'before' => $balBefore, 'after' => $balAfter, 'reason' => $reason,
                    ]);
                    admin_flash_set('success', "Wallet {$adjType} of \${$amount} applied to {$targetUser['username']} (New balance: \${$balAfter}).");
                }
            }
        } catch (Throwable $e) {
            try { $pdo->exec('ROLLBACK'); } catch (Throwable $_) {}
            admin_flash_set('danger', 'Wallet adjustment failed.');
        }
    }
    header('Location: /admin/transactions/adjustment.php?user_id=' . $uid);
    exit;
}

$usersList = $pdo->query('SELECT id, username, balance FROM users ORDER BY id DESC LIMIT 200')->fetchAll(PDO::FETCH_ASSOC);
$recentAdj = $pdo->query("SELECT t.*, u.username FROM transactions t LEFT JOIN users u ON u.id = t.user_id WHERE t.type IN ('admin_credit','admin_debit') ORDER BY t.id DESC LIMIT 15")->fetchAll(PDO::FETCH_ASSOC);

$adminPageTitle = 'Wallet Adjustments';
$adminBreadcrumb = 'Finance / Wallet Adjustments';
$activeAdminNav = 'adjustment';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-grid-2">
  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title"><i class="fas fa-wallet" style="color:#FFC928;"></i> Manual Ledger Adjustment</h5></div>
    <form method="post" data-confirm="Confirm this atomic wallet adjustment? This action is logged permanently.">
      <?php echo admin_csrf_field(); ?>
      <input type="hidden" name="_adj_nonce" value="<?php echo admin_e($_SESSION['_adj_nonce']); ?>">
      <div style="margin-bottom:12px;">
        <label style="display:block; margin-bottom:4px;">Select User</label>
        <select name="user_id" class="fgh-adm-select" required>
          <option value="">-- Choose User --</option>
          <?php foreach ($usersList as $u): ?>
            <option value="<?php echo (int) $u['id']; ?>" <?php echo $preUserId === (int) $u['id'] ? 'selected' : ''; ?>>
              #<?php echo (int) $u['id']; ?> — <?php echo admin_e($u['username']); ?> ($<?php echo number_format((float) $u['balance'], 4); ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
        <div>
          <label style="display:block; margin-bottom:4px;">Adjustment Type</label>
          <select name="adj_type" class="fgh-adm-select" required>
            <option value="credit">Credit (+ Add Balance)</option>
            <option value="debit">Debit (- Deduct Balance)</option>
          </select>
        </div>
        <div>
          <label style="display:block; margin-bottom:4px;">Amount (USD)</label>
          <input type="number" step="0.0001" min="0.0001" max="100000" name="amount" class="fgh-adm-input" required>
        </div>
      </div>
      <div style="margin-bottom:16px;">
        <label style="display:block; margin-bottom:4px;">Mandatory Reason</label>
        <input type="text" name="reason" class="fgh-adm-input" placeholder="e.g., Manual compensation / correction reference" required>
      </div>
      <button type="submit" class="fgh-adm-btn fgh-adm-btn-gold">Apply Atomic Adjustment</button>
    </form>
  </div>

  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">Recent Manual Adjustments</h5></div>
    <div class="fgh-adm-table-wrap">
      <table class="fgh-adm-table">
        <thead><tr><th>User</th><th>Type</th><th>Amount</th><th>Before &rarr; After</th><th>Reason</th></tr></thead>
        <tbody>
          <?php if (empty($recentAdj)): ?><tr><td colspan="5" style="color:#B9B2CC;">No manual adjustments yet.</td></tr><?php else: foreach ($recentAdj as $a): ?>
            <tr>
              <td><?php echo admin_e($a['username'] ?? 'N/A'); ?></td>
              <td><?php echo admin_e($a['type']); ?></td>
              <td>$<?php echo number_format((float) $a['amount'], 4); ?></td>
              <td>$<?php echo number_format((float) ($a['balance_before'] ?? 0), 2); ?> &rarr; $<?php echo number_format((float) ($a['balance_after'] ?? 0), 2); ?></td>
              <td><?php echo admin_e($a['description']); ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
