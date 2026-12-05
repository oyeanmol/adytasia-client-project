<?php
require_once __DIR__ . '/includes/functions.php';

$authUser = require_local_auth();
$pdo = get_db();
$ticketNotice = '';
$ticketNoticeType = 'danger';
$search = trim((string) ($_GET['search'] ?? ''));
$viewId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['_csrf'] ?? '';
    if (!verify_csrf_token($csrf)) {
        $ticketNotice = 'Invalid security token. Please refresh and try again.';
    } elseif (isset($_POST['reply_ticket_id'])) {
        $tid = (int) $_POST['reply_ticket_id'];
        $replyMsg = trim((string) ($_POST['reply_message'] ?? ''));
        $chk = $pdo->prepare('SELECT id FROM tickets WHERE id = :id AND user_id = :uid LIMIT 1');
        $chk->execute([':id' => $tid, ':uid' => (int) $authUser['id']]);
        if ($chk->fetch() && $replyMsg !== '') {
            $pdo->prepare("INSERT INTO ticket_messages (ticket_id, user_id, sender_role, message) VALUES (:tid, :uid, 'user', :msg)")
                ->execute([':tid' => $tid, ':uid' => (int) $authUser['id'], ':msg' => $replyMsg]);
            $pdo->prepare("UPDATE tickets SET updated_at = datetime('now'), status = 'Pending' WHERE id = :tid")
                ->execute([':tid' => $tid]);
            $ticketNoticeType = 'success';
            $ticketNotice = 'Reply added to ticket #' . $tid . '.';
            $viewId = $tid;
        }
    } else {
        $subject = trim((string) ($_POST['TicketForm']['subject'] ?? ''));
        $message = trim((string) ($_POST['TicketForm']['message'] ?? ''));
        if ($subject === '' || $message === '') {
            $ticketNotice = 'Please enter both subject and message.';
        } else {
            $attachmentPath = '';
            $uploadInvalid = false;
            if (!empty($_FILES['attachment']['name'])) {
                if ((int) $_FILES['attachment']['error'] !== UPLOAD_ERR_OK) {
                    $uploadInvalid = true;
                    $ticketNotice = 'File upload failed. Please try again.';
                } else {
                    $ext = strtolower(pathinfo((string) $_FILES['attachment']['name'], PATHINFO_EXTENSION));
                    $mimeMap = [
                        'png' => ['image/png'],
                        'jpg' => ['image/jpeg'],
                        'jpeg' => ['image/jpeg'],
                        'gif' => ['image/gif'],
                        'pdf' => ['application/pdf'],
                        'txt' => ['text/plain'],
                    ];
                    $finfo = function_exists('finfo_open') ? finfo_open(FILEINFO_MIME_TYPE) : false;
                    $detectedMime = $finfo ? (string) finfo_file($finfo, $_FILES['attachment']['tmp_name']) : '';
                    if ($finfo) {
                        finfo_close($finfo);
                    }
                    if (!isset($mimeMap[$ext]) || (int) $_FILES['attachment']['size'] > 2 * 1024 * 1024 || ($detectedMime !== '' && !in_array($detectedMime, $mimeMap[$ext], true))) {
                        $uploadInvalid = true;
                        $ticketNotice = 'Invalid attachment. Allowed types: PNG, JPG, GIF, PDF, TXT (max 2MB).';
                    } else {
                        $upDir = __DIR__ . '/uploads/tickets';
                        if (!is_dir($upDir)) {
                            mkdir($upDir, 0755, true);
                        }
                        $fname = 'tk_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                        if (move_uploaded_file($_FILES['attachment']['tmp_name'], $upDir . '/' . $fname)) {
                            $attachmentPath = 'uploads/tickets/' . $fname;
                        }
                    }
                }
            }
            if (!$uploadInvalid) {
            $pdo->beginTransaction();
            try {
                $pdo->prepare("INSERT INTO tickets (user_id, subject, status) VALUES (:uid, :sub, 'Pending')")
                    ->execute([':uid' => (int) $authUser['id'], ':sub' => $subject]);
                $tid = (int) $pdo->lastInsertId();
                $pdo->prepare("INSERT INTO ticket_messages (ticket_id, user_id, sender_role, message, attachment_path) VALUES (:tid, :uid, 'user', :msg, :att)")
                    ->execute([':tid' => $tid, ':uid' => (int) $authUser['id'], ':msg' => $message, ':att' => $attachmentPath]);
                $pdo->commit();
                $ticketNoticeType = 'success';
                $ticketNotice = 'Ticket #' . $tid . ' created successfully.';
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $ticketNotice = 'Unable to create ticket.';
            }
            }
        }
    }
}

$sql = 'SELECT * FROM tickets WHERE user_id = :uid';
$params = [':uid' => (int) $authUser['id']];
if ($search !== '') {
    $sql .= ' AND (subject LIKE :q OR CAST(id AS TEXT) LIKE :q)';
    $params[':q'] = '%' . $search . '%';
}
$sql .= ' ORDER BY id DESC LIMIT 50';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tickets = $stmt->fetchAll();

$activeTicket = null;
$ticketMessages = [];
if ($viewId > 0) {
    $tStmt = $pdo->prepare('SELECT * FROM tickets WHERE id = :id AND user_id = :uid LIMIT 1');
    $tStmt->execute([':id' => $viewId, ':uid' => (int) $authUser['id']]);
    $activeTicket = $tStmt->fetch();
    if ($activeTicket) {
        $mStmt = $pdo->prepare('SELECT * FROM ticket_messages WHERE ticket_id = :tid ORDER BY id ASC');
        $mStmt->execute([':tid' => $viewId]);
        $ticketMessages = $mStmt->fetchAll();
    }
}

$pageTitle = 'Tickets';
$canonicalUrl = SITE_URL . '/tickets';
$activeNav = 'tickets';

require __DIR__ . '/includes/auth_header.php';
?>

      <!-- Main variables *content* -->
      <div id="block_118"><div class="block-bg"></div><div class="container"><div class="text-block-with-card ">
    <div class="row">
        <div class="col-12">
            <div class="component_card_1">
                <div class="card">
                    <div class="text-block__description">
                                                    <ul>
  <li><span style="color: var(--color-id-195)"><strong style="font-weight: bold">For Problem with Orders, use subject Order</strong></span></li>
  <li><span style="color: var(--color-id-195)"><strong style="font-weight: bold">For Problem with Payments, use subject Payment</strong></span></li>
  <li><span style="color: var(--color-id-195)"><strong style="font-weight: bold">If you need any Payment method/Service/Feature, Use subject Request</strong></span></li>
  <li><span style="color: var(--color-id-195)"><strong style="font-weight: bold">If Any Bug in the website, Use the subject Bug Report</strong></span></li>
  <li><span style="color: var(--color-id-195)"><strong style="font-weight: bold">For anything else, use subject Other</strong></span></li>
</ul>
<p><span style="color: var(--color-id-195)"><strong style="font-weight: bold">Your order is Partial? If status Partial it means system cannot give more &nbsp;member/likes/followers/views to current page and money automatically refunded for remains likes/followers/views. It can happen due to server problem or if your total order is more then servers total capacity . Please order in different server in that case or you can try placing it again 12-24 hours later.</strong></span></p>
<p><span style="color: var(--color-id-195)"><strong style="font-weight: bold">Note :</strong></span></p>
<p><span style="color: var(--color-id-195)"><strong style="font-weight: bold">Please send your message in English or Hindi</strong></span></p>
<p><span style="color: var(--color-id-195)"><strong style="font-weight: bold">We will respond within 5 Minutes To 6 hours, depending on the tickets overload.</strong></span></p>
<p><span style="color: var(--color-id-195)"><strong style="font-weight: bold">If the ticket is solved, please use another ticket</strong></span></p>
<p><span style="color: var(--color-id-195)"><strong style="font-weight: bold">Please do not create multiple tickets for the same order Id!</strong></span></p>
<p class="text-center"><span style="font-size: 20px"><span style="text-transform: uppercase"><span style="text-align: CENTER"><span style="color: var(--color-id-217)"><u style="text-decoration: underline"><strong style="font-weight: bold">Notice to all users!</strong></u></span></span></span></span><span style="font-size: 20px"><span style="text-transform: uppercase"><span style="text-align: CENTER"><span style="color: var(--color-id-217)"><strong style="font-weight: bold">&nbsp;</strong></span></span></span></span></p>
<p class="text-center"><span style="text-align: CENTER"><span style="color: var(--color-id-195)"><strong style="font-weight: bold">Any misbehavior with our customer support will cause your account to be limited and/or potentially suspended.</strong></span></span></p>
                                            </div>
                </div>
            </div>
        </div>
    </div>
</div></div></div><div id="block_40"><div class="block-bg"></div><div class="container"><div class="ticket-form">
    <div class="row ticket-form__alignment">
        <div class="col-lg-12">
            <div class="component_card">
                <div class="card">
                    <?php if (!empty($ticketNotice)): ?><div class="alert alert-<?php echo e($ticketNoticeType); ?> mb-3" role="alert"><?php echo e($ticketNotice); ?></div><?php endif; ?>
<form class="component_form_group" method="post" action="" id="ticketsend" enctype="multipart/form-data">
                        <div class="">
                            <div class="alert alert-dismissible alert-danger ticket-danger" style="display: none">
                                <button type="button" class="close">×</button>
                                <div></div>
                            </div>
                        </div>
                        <div class="">
                                                            <div class="form-group">
                                    <label for="subject" class="control-label">Subject</label>
                                    <input type="text" class="form-control" id="subject" name="TicketForm[subject]">
                                </div>
                                                        <div class="form-group">
                                <label>Message</label>
                                <textarea class="form-control" rows="7" name="TicketForm[message]"></textarea>
                            </div>
                            <div class="form-group">
                                <div class="tickets-uploader" data-rtl="false" data-lang-button-attach="Attach files" data-lang-file-format-incorrect="Invalid file format" data-lang-file-size-incorrect="File is too large (limit 5 MB)"><input type="file" id="files-input" multiple="" accept="image/jpg,image/jpeg,image/png,image/gif,text/plain,text/csv,application/pdf" style="display: none;"><div class="files-wrapper"><button type="button" id="uploader-button" style="background: none;display: flex;align-items: center;align-self: flex-start;padding: 0;border: none;">
                        <a href="#" onclick="event.preventDefault()" class="paperclip" style="display: flex;align-items: center;justify-content: center;">
                            <svg width="24px" height="24px" fill="currentColor" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <title>paperclip</title>
                                <g id="paperclip" stroke="none" stroke-width="1" fill-rule="evenodd">
                                    <path d="M15.4604059,6.38639442 C14.683645,5.60296995 13.4230004,5.60296995 12.6462396,6.38639442 L6.78869877,12.2941855 C5.44846797,13.6459138 5.44846797,15.8356494 6.78869877,17.1873777 C8.12892957,18.539106 10.3000398,18.539106 11.6402706,17.1873777 L16.4791086,12.3070285 C16.8261043,11.9570561 17.3927577,11.9570561 17.7397533,12.3070285 C18.0867489,12.657001 18.0867489,13.2285155 17.7397533,13.5784879 L12.9009152,18.4588371 C10.8635097,20.513721 7.56545961,20.513721 5.52805412,18.4588371 C3.49064863,16.4039532 3.49064863,13.07761 5.52805412,11.0227261 L11.3855949,5.11493503 C12.8595304,3.62835499 15.247115,3.62835499 16.7210505,5.11493503 C18.1949861,6.60151508 18.1949861,9.0095821 16.7210505,10.4961621 L11.1181854,16.1470928 C10.2077199,17.065369 8.73060088,17.065369 7.8201353,16.1470928 C6.90966972,15.2288165 6.90966972,13.7390257 7.8201353,12.8207495 L12.4042977,8.19726082 C12.7512933,7.84728842 13.3179467,7.84728842 13.6649423,8.19726082 C14.0119379,8.54723323 14.0119379,9.11874781 13.6649423,9.46872021 L9.08077994,14.0922089 C8.86748906,14.3073296 8.86748906,14.6605127 9.08077994,14.8756334 C9.29407083,15.090754 9.6442499,15.090754 9.85754079,14.8756334 L15.4604059,9.22470275 C16.2371667,8.44127828 16.2371667,7.16981889 15.4604059,6.38639442 Z" id="Path" fill-rule="nonzero"></path>
                                </g>
                            </svg>
                        </a>
                        <span style="margin: 0px 8px" class="files-label">Attach files</span>
                    </button></div></div>
                            </div>
                            <input type="hidden" name="_csrf" value="<?php echo e(get_csrf_token()); ?>">
                        </div>
                        <div class="component_button_submit">
                            <div class="">
                                <button class="btn btn-block btn-big-primary" type="submit">
                                    Submit ticket
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div></div></div><div id="block_66"><div class="block-bg"></div><div class="container"><div class="tickets-list">
    <div class="row tickets-list__alignment">
        <div class="col-lg-12">
            <div class="orders-history__margin-table">
                <div class="table-bg component_table ">
                    <div class="table-wr ">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>
                                    <div class="orders-history__margin-search tickets-list__header-search">
                                        <div class="component_form_group component_button_search">
                                            <div class="">
                                                <form action="/tickets" method="get" id="history-search">
                                                    <div class="input-group">
                                                        <input type="text" name="search" value="<?php echo e($search); ?>" class="form-control" value="" placeholder="Search">
                                                        <div class="input-group-append component_button_search">
                                                            <button class="btn btn-big-secondary" type="submit">
                                                                <span class="fas fa-search"></span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                            </tr>
                            </thead>
                        </table>
                        <div class="table-responsive table-responsive__search ">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                    <th class="nowrap">Last update</th>
                                </tr>
                                </thead>
                                <tbody>
<?php if (empty($tickets)): ?>
  <tr><td colspan="4" class="text-center">No tickets found.</td></tr>
<?php else: ?>
  <?php foreach ($tickets as $t): ?>
    <tr>
      <td data-label="ID"><?php echo (int) $t['id']; ?></td>
      <td data-label="Subject"><a href="/tickets?id=<?php echo (int) $t['id']; ?>"><?php echo e($t['subject']); ?></a></td>
      <td data-label="Status"><?php echo e($t['status']); ?></td>
      <td data-label="Last update"><?php echo e($t['updated_at']); ?></td>
    </tr>
  <?php endforeach; ?>
<?php endif; ?>
</tbody></table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <nav class="component_pagination">
                        <div class="">
                                                    </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div></div></div>
    
<?php if ($activeTicket): ?>
<div class="container-fluid mt-3">
  <div class="card p-3">
    <h5>Ticket #<?php echo (int) $activeTicket['id']; ?>: <?php echo e($activeTicket['subject']); ?> (<?php echo e($activeTicket['status']); ?>)</h5>
    <div class="mb-3">
      <?php foreach ($ticketMessages as $m): ?>
        <div class="p-2 mb-2 border rounded">
          <strong><?php echo e($m['sender_role']); ?></strong> <small class="text-muted"><?php echo e($m['created_at']); ?></small>
          <div><?php echo nl2br(e($m['message'])); ?></div>
        </div>
      <?php endforeach; ?>
    </div>
    <form method="post" action="/tickets?id=<?php echo (int) $activeTicket['id']; ?>">
      <input type="hidden" name="_csrf" value="<?php echo e(get_csrf_token()); ?>">
      <input type="hidden" name="reply_ticket_id" value="<?php echo (int) $activeTicket['id']; ?>">
      <div class="form-group">
        <label>Reply</label>
        <textarea class="form-control" name="reply_message" rows="3" required></textarea>
      </div>
      <button type="submit" class="btn btn-big-primary mt-2">Send Reply</button>
    </form>
  </div>
</div>
<?php endif; ?>
<?php
require __DIR__ . '/includes/auth_footer.php';
