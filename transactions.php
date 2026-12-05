<?php
require_once __DIR__ . '/includes/functions.php';

$authUser = require_local_auth();
$pdo = get_db();
$activeCurrency = get_selected_currency();

$stmt = $pdo->prepare('SELECT * FROM transactions WHERE user_id = :uid ORDER BY id DESC LIMIT 100');
$stmt->execute([':uid' => (int) $authUser['id']]);
$transactions = $stmt->fetchAll();

$pageTitle = 'Transaction History - FameGrowHub';
$canonicalUrl = SITE_URL . '/transactions';
$activeNav = 'transactions';

require __DIR__ . '/includes/auth_header.php';
?>
<div class="fgh-panel-card">
  <div class="fgh-section-head">
    <h5><i class="fas fa-exchange-alt" style="color: var(--fgh-gold);"></i> Transaction History</h5>
    <a href="/addfunds" class="fgh-btn-primary"><i class="fas fa-plus mr-1"></i> Add Funds</a>
  </div>
  <div class="table-responsive">
    <table class="fgh-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Date</th>
          <th>Type</th>
          <th>Method</th>
          <th>Reference</th>
          <th>Amount</th>
          <th>Description</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($transactions)): ?>
          <tr><td colspan="8" class="text-center" style="color: var(--fgh-muted);">No transactions recorded yet.</td></tr>
        <?php else: ?>
          <?php foreach ($transactions as $tx): ?>
            <tr>
              <td>#<?php echo (int) $tx['id']; ?></td>
              <td><?php echo e($tx['created_at']); ?></td>
              <td><?php echo e(ucfirst((string) $tx['type'])); ?></td>
              <td><?php echo e($tx['method'] ?: '—'); ?></td>
              <td><?php echo e($tx['reference_id'] ?: '—'); ?></td>
              <td style="color: <?php echo ((float) $tx['amount'] >= 0) ? '#4ADE80' : '#F87171'; ?>; font-weight: 600;">
                <?php echo ((float) $tx['amount'] >= 0 ? '+' : '-') . e(format_currency_amount(abs((float) $tx['amount']), $activeCurrency)); ?>
              </td>
              <td><?php echo e($tx['description']); ?></td>
              <td><span class="fgh-badge fgh-badge-completed"><?php echo e($tx['status']); ?></span></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php
require __DIR__ . '/includes/auth_footer.php';
