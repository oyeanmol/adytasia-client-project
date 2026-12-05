<?php
require_once __DIR__ . '/../includes/admin_auth.php';
$adminUser = admin_require_auth();
$pdo = get_admin_db();

$tid = (int) ($_GET['id'] ?? $_POST['ticket_id'] ?? 0);
$stmt = $pdo->prepare('SELECT k.*, u.username, u.email FROM tickets k LEFT JOIN users u ON u.id = k.user_id WHERE k.id = :id LIMIT 1');
$stmt->execute([':id' => $tid]);
$ticket = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$ticket) {
    admin_flash_set('danger', 'Ticket not found.');
    header('Location: /admin/tickets/');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_verify_csrf($_POST['_admin_csrf'] ?? '')) {
        admin_flash_set('danger', 'Invalid security token.');
        header('Location: /admin/tickets/view.php?id=' . $tid);
        exit;
    }
    $act = (string) ($_POST['action'] ?? '');
    if ($act === 'reply') {
        $msg = trim((string) ($_POST['message'] ?? ''));
        if ($msg !== '') {
            $pdo->prepare("INSERT INTO ticket_messages (ticket_id, user_id, sender_role, message) VALUES (:tid, :uid, 'admin', :msg)")
                ->execute([':tid' => $tid, ':uid' => (int) $ticket['user_id'], ':msg' => $msg]);
            $pdo->prepare("UPDATE tickets SET status = 'Answered', updated_at = datetime('now') WHERE id = :tid")->execute([':tid' => $tid]);
            admin_log_action((int) $adminUser['id'], 'ticket_replied', 'tickets', (string) $tid, []);
            admin_flash_set('success', 'Reply sent.');
        }
    } elseif ($act === 'status') {
        $st = (string) ($_POST['status'] ?? '');
        if (in_array($st, ['Open', 'Pending', 'Answered', 'Resolved', 'Closed'], true)) {
            $pdo->prepare("UPDATE tickets SET status = :st, updated_at = datetime('now') WHERE id = :tid")->execute([':st' => $st, ':tid' => $tid]);
            admin_log_action((int) $adminUser['id'], 'ticket_status_changed', 'tickets', (string) $tid, ['status' => $st]);
            admin_flash_set('success', "Ticket status updated to {$st}.");
        }
    } elseif ($act === 'note') {
        $note = trim((string) ($_POST['note'] ?? ''));
        if ($note !== '') {
            $pdo->prepare('INSERT INTO ticket_notes (ticket_id, admin_id, note) VALUES (:tid, :aid, :n)')
                ->execute([':tid' => $tid, ':aid' => (int) $adminUser['id'], ':n' => $note]);
            admin_log_action((int) $adminUser['id'], 'ticket_note_added', 'tickets', (string) $tid, []);
            admin_flash_set('success', 'Internal note saved.');
        }
    }
    header('Location: /admin/tickets/view.php?id=' . $tid);
    exit;
}

$msgs = $pdo->prepare('SELECT * FROM ticket_messages WHERE ticket_id = :tid ORDER BY id ASC');
$msgs->execute([':tid' => $tid]);
$messages = $msgs->fetchAll(PDO::FETCH_ASSOC);

$notes = $pdo->prepare('SELECT n.*, a.username AS admin_name FROM ticket_notes n LEFT JOIN admin_users a ON a.id = n.admin_id WHERE n.ticket_id = :tid ORDER BY n.id DESC');
$notes->execute([':tid' => $tid]);
$ticketNotes = $notes->fetchAll(PDO::FETCH_ASSOC);

$adminPageTitle = 'Ticket #' . $tid;
$adminBreadcrumb = 'Support / Tickets / View';
$activeAdminNav = 'tickets';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="fgh-adm-grid-2">
  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head">
      <h5 class="fgh-adm-card-title">#<?php echo $tid; ?> — <?php echo admin_e($ticket['subject']); ?></h5>
      <?php echo admin_status_badge((string) $ticket['status']); ?>
    </div>
    <p style="font-size:12.5px; color:#B9B2CC;">User: <a href="/admin/users/view.php?id=<?php echo (int) $ticket['user_id']; ?>"><?php echo admin_e($ticket['username'] ?? 'N/A'); ?></a> | Created: <?php echo admin_e($ticket['created_at']); ?></p>
    <div style="margin:14px 0;">
      <?php foreach ($messages as $m): ?>
        <div style="padding:10px 12px; margin-bottom:10px; border-radius:10px; background:<?php echo $m['sender_role'] === 'admin' ? 'rgba(133,0,255,0.16)' : '#17122D'; ?>; border:1px solid rgba(84,32,160,0.4);">
          <div style="font-size:11.5px; color:#FFC928; margin-bottom:4px;"><strong><?php echo strtoupper(admin_e($m['sender_role'])); ?></strong> — <?php echo admin_e($m['created_at']); ?></div>
          <div><?php echo nl2br(admin_e($m['message'])); ?></div>
          <?php if (!empty($m['attachment_path'])): ?>
            <div style="margin-top:6px;"><a href="/<?php echo admin_e(ltrim($m['attachment_path'], '/')); ?>" target="_blank" rel="noopener">Download Attachment</a></div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <form method="post">
      <?php echo admin_csrf_field(); ?>
      <input type="hidden" name="ticket_id" value="<?php echo $tid; ?>">
      <input type="hidden" name="action" value="reply">
      <textarea name="message" rows="3" class="fgh-adm-textarea" placeholder="Write admin reply..." required></textarea>
      <button type="submit" class="fgh-adm-btn fgh-adm-btn-primary" style="margin-top:8px;">Send Reply</button>
    </form>
  </div>

  <div class="fgh-adm-card">
    <div class="fgh-adm-card-head"><h5 class="fgh-adm-card-title">Ticket Status &amp; Internal Notes</h5></div>
    <form method="post" style="margin-bottom:16px;">
      <?php echo admin_csrf_field(); ?>
      <input type="hidden" name="ticket_id" value="<?php echo $tid; ?>">
      <input type="hidden" name="action" value="status">
      <div style="display:flex; gap:10px;">
        <select name="status" class="fgh-adm-select">
          <?php foreach (['Open','Pending','Answered','Resolved','Closed'] as $s): ?>
            <option value="<?php echo $s; ?>" <?php echo $ticket['status'] === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="fgh-adm-btn fgh-adm-btn-outline">Update</button>
      </div>
    </form>
    <form method="post" style="margin-bottom:16px;">
      <?php echo admin_csrf_field(); ?>
      <input type="hidden" name="ticket_id" value="<?php echo $tid; ?>">
      <input type="hidden" name="action" value="note">
      <textarea name="note" rows="2" class="fgh-adm-textarea" placeholder="Internal admin note..." required></textarea>
      <button type="submit" class="fgh-adm-btn fgh-adm-btn-outline fgh-adm-btn-sm" style="margin-top:8px;">Save Note</button>
    </form>
    <?php foreach ($ticketNotes as $n): ?>
      <div style="padding:8px 0; border-bottom:1px solid rgba(84,32,160,0.25);">
        <strong><?php echo admin_e($n['admin_name'] ?? 'Admin'); ?></strong> <span style="font-size:11px; color:#B9B2CC;">(<?php echo admin_e($n['created_at']); ?>)</span>
        <div><?php echo admin_e($n['note']); ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
