<?php
/**
 * Local API v2 JSON endpoint matching documented operations in /api.
 */

require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

function api_json($data, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    api_json(['error' => 'Method not allowed. Use POST.'], 405);
}

$input = $_POST;
if (empty($input)) {
    $raw = file_get_contents('php://input');
    $decoded = json_decode((string) $raw, true);
    if (is_array($decoded)) {
        $input = $decoded;
    }
}

$apiKey = trim((string) ($input['key'] ?? ''));
$action = trim((string) ($input['action'] ?? ''));

if ($apiKey === '') {
    api_json(['error' => 'Invalid API key'], 401);
}

$pdo = get_db();
$userStmt = $pdo->prepare('SELECT id, username, balance FROM users WHERE api_key = :k LIMIT 1');
$userStmt->execute([':k' => $apiKey]);
$user = $userStmt->fetch();

if (!$user) {
    api_json(['error' => 'Invalid API key'], 401);
}

$userId = (int) $user['id'];

switch ($action) {
    case 'services':
        $stmt = $pdo->query(
            'SELECT s.id AS service, s.name, s.type, c.name AS category, s.rate, s.min_order AS min, s.max_order AS max, s.refill, s.cancel
             FROM services s
             JOIN categories c ON c.id = s.category_id
             ORDER BY c.sort_order ASC, s.id ASC'
        );
        $list = [];
        foreach ($stmt->fetchAll() as $row) {
            $list[] = [
                'service' => (int) $row['service'],
                'name' => $row['name'],
                'type' => $row['type'],
                'category' => $row['category'],
                'rate' => number_format((float) $row['rate'], 2, '.', ''),
                'min' => (string) $row['min'],
                'max' => (string) $row['max'],
                'refill' => (bool) $row['refill'],
                'cancel' => (bool) $row['cancel'],
            ];
        }
        api_json($list);

    case 'balance':
        api_json([
            'balance' => number_format((float) $user['balance'], 5, '.', ''),
            'currency' => 'USD',
        ]);

    case 'add':
        $serviceId = (int) ($input['service'] ?? 0);
        $link = trim((string) ($input['link'] ?? ''));
        $quantity = isset($input['quantity']) ? (int) $input['quantity'] : 1;
        $runs = isset($input['runs']) ? (int) $input['runs'] : null;
        $interval = isset($input['interval']) ? (int) $input['interval'] : null;
        $comments = isset($input['comments']) ? (string) $input['comments'] : null;
        $usernames = isset($input['usernames']) ? (string) $input['usernames'] : null;
        $answerNumber = isset($input['answer_number']) ? (int) $input['answer_number'] : null;

        if ($serviceId <= 0 || $link === '') {
            api_json(['error' => 'Missing required parameters: service and link'], 400);
        }

        $svcStmt = $pdo->prepare('SELECT * FROM services WHERE id = :id LIMIT 1');
        $svcStmt->execute([':id' => $serviceId]);
        $service = $svcStmt->fetch();
        if (!$service) {
            api_json(['error' => 'Incorrect service ID'], 400);
        }

        if ($comments !== null && $comments !== '') {
            $lines = preg_split('/\r\n|\r|\n/', trim($comments));
            $quantity = max(1, count(array_filter($lines, fn($l) => trim($l) !== '')));
        }

        if ($quantity < (int) $service['min_order'] || $quantity > (int) $service['max_order']) {
            api_json(['error' => 'Quantity out of allowed range (' . $service['min_order'] . ' - ' . $service['max_order'] . ')'], 400);
        }

        $totalRuns = ($runs !== null && $runs > 1) ? $runs : 1;
        $charge = round(((float) $service['rate'] / 1000.0) * $quantity * $totalRuns, 4);

        $pdo->beginTransaction();
        try {
            $balStmt = $pdo->prepare('SELECT balance FROM users WHERE id = :uid LIMIT 1');
            $balStmt->execute([':uid' => $userId]);
            $currentBalance = (float) $balStmt->fetchColumn();

            if ($currentBalance < $charge) {
                $pdo->rollBack();
                api_json(['error' => 'Not enough funds on balance'], 400);
            }

            $updBal = $pdo->prepare('UPDATE users SET balance = ROUND(balance - :c, 4) WHERE id = :uid');
            $updBal->execute([':c' => $charge, ':uid' => $userId]);

            $insOrder = $pdo->prepare(
                'INSERT INTO orders (user_id, service_id, link, quantity, runs, interval_minutes, comments, usernames, answer_number, charge, start_count, remains, status)
                 VALUES (:uid, :sid, :lnk, :qty, :runs, :ivl, :cmt, :usr, :ans, :chg, 0, :rem, :st)'
            );
            $insOrder->execute([
                ':uid' => $userId,
                ':sid' => $serviceId,
                ':lnk' => $link,
                ':qty' => $quantity,
                ':runs' => $runs,
                ':ivl' => $interval,
                ':cmt' => $comments,
                ':usr' => $usernames,
                ':ans' => $answerNumber,
                ':chg' => $charge,
                ':rem' => $quantity,
                ':st' => 'Pending',
            ]);
            $orderId = (int) $pdo->lastInsertId();

            $insTx = $pdo->prepare(
                'INSERT INTO transactions (user_id, type, amount, description, status)
                 VALUES (:uid, :tp, :amt, :dsc, :st)'
            );
            $insTx->execute([
                ':uid' => $userId,
                ':tp' => 'order',
                ':amt' => -$charge,
                ':dsc' => 'Order #' . $orderId,
                ':st' => 'Completed',
            ]);

            $pdo->commit();
            api_json(['order' => $orderId]);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            api_json(['error' => 'Unable to place order'], 500);
        }

    case 'status':
        if (isset($input['orders'])) {
            $ids = array_slice(array_filter(array_map('intval', explode(',', (string) $input['orders']))), 0, 100);
            if (empty($ids)) {
                api_json(['error' => 'Incorrect order IDs'], 400);
            }
            $result = [];
            $stmt = $pdo->prepare('SELECT id, charge, start_count, status, remains FROM orders WHERE id = :oid AND user_id = :uid LIMIT 1');
            foreach ($ids as $oid) {
                $stmt->execute([':oid' => $oid, ':uid' => $userId]);
                $o = $stmt->fetch();
                $result[(string) $oid] = $o ? [
                    'charge' => number_format((float) $o['charge'], 4, '.', ''),
                    'start_count' => (string) $o['start_count'],
                    'status' => $o['status'],
                    'remains' => (string) $o['remains'],
                    'currency' => 'USD',
                ] : ['error' => 'Incorrect order ID'];
            }
            api_json($result);
        }

        $oid = (int) ($input['order'] ?? 0);
        $stmt = $pdo->prepare('SELECT charge, start_count, status, remains FROM orders WHERE id = :oid AND user_id = :uid LIMIT 1');
        $stmt->execute([':oid' => $oid, ':uid' => $userId]);
        $o = $stmt->fetch();
        if (!$o) {
            api_json(['error' => 'Incorrect order ID'], 404);
        }
        api_json([
            'charge' => number_format((float) $o['charge'], 4, '.', ''),
            'start_count' => (string) $o['start_count'],
            'status' => $o['status'],
            'remains' => (string) $o['remains'],
            'currency' => 'USD',
        ]);

    case 'refill':
        if (isset($input['orders'])) {
            $ids = array_slice(array_filter(array_map('intval', explode(',', (string) $input['orders']))), 0, 100);
            $res = [];
            foreach ($ids as $oid) {
                $stmt = $pdo->prepare('SELECT o.id, s.refill FROM orders o JOIN services s ON s.id = o.service_id WHERE o.id = :oid AND o.user_id = :uid LIMIT 1');
                $stmt->execute([':oid' => $oid, ':uid' => $userId]);
                $o = $stmt->fetch();
                if (!$o || !$o['refill']) {
                    $res[] = ['order' => $oid, 'refill' => ['error' => 'Refill is not available for this order']];
                } else {
                    $ins = $pdo->prepare('INSERT INTO refills (order_id, user_id, status) VALUES (:oid, :uid, :st)');
                    $ins->execute([':oid' => $oid, ':uid' => $userId, ':st' => 'Pending']);
                    $res[] = ['order' => $oid, 'refill' => (int) $pdo->lastInsertId()];
                }
            }
            api_json($res);
        }

        $oid = (int) ($input['order'] ?? 0);
        $stmt = $pdo->prepare('SELECT o.id, s.refill FROM orders o JOIN services s ON s.id = o.service_id WHERE o.id = :oid AND o.user_id = :uid LIMIT 1');
        $stmt->execute([':oid' => $oid, ':uid' => $userId]);
        $o = $stmt->fetch();
        if (!$o || !$o['refill']) {
            api_json(['error' => 'Refill is not available for this order'], 400);
        }
        $ins = $pdo->prepare('INSERT INTO refills (order_id, user_id, status) VALUES (:oid, :uid, :st)');
        $ins->execute([':oid' => $oid, ':uid' => $userId, ':st' => 'Pending']);
        api_json(['refill' => (string) $pdo->lastInsertId()]);

    case 'refill_status':
        if (isset($input['refills'])) {
            $ids = array_slice(array_filter(array_map('intval', explode(',', (string) $input['refills']))), 0, 100);
            $res = [];
            $stmt = $pdo->prepare('SELECT status FROM refills WHERE id = :rid AND user_id = :uid LIMIT 1');
            foreach ($ids as $rid) {
                $stmt->execute([':rid' => $rid, ':uid' => $userId]);
                $st = $stmt->fetchColumn();
                $res[] = ['refill' => $rid, 'status' => $st !== false ? $st : ['error' => 'Refill not found']];
            }
            api_json($res);
        }

        $rid = (int) ($input['refill'] ?? 0);
        $stmt = $pdo->prepare('SELECT status FROM refills WHERE id = :rid AND user_id = :uid LIMIT 1');
        $stmt->execute([':rid' => $rid, ':uid' => $userId]);
        $st = $stmt->fetchColumn();
        if ($st === false) {
            api_json(['error' => 'Refill not found'], 404);
        }
        api_json(['status' => $st]);

    case 'cancel':
        $ids = array_slice(array_filter(array_map('intval', explode(',', (string) ($input['orders'] ?? '')))), 0, 100);
        if (empty($ids)) {
            api_json(['error' => 'Incorrect order IDs'], 400);
        }
        $res = [];
        foreach ($ids as $oid) {
            $stmt = $pdo->prepare('SELECT o.id, o.status, s.cancel FROM orders o JOIN services s ON s.id = o.service_id WHERE o.id = :oid AND o.user_id = :uid LIMIT 1');
            $stmt->execute([':oid' => $oid, ':uid' => $userId]);
            $o = $stmt->fetch();
            if (!$o || !$o['cancel']) {
                $res[] = ['order' => $oid, 'cancel' => ['error' => 'Cancel is not available for this order']];
            } else {
                $upd = $pdo->prepare("UPDATE orders SET status = 'Canceled' WHERE id = :oid AND user_id = :uid");
                $upd->execute([':oid' => $oid, ':uid' => $userId]);
                $res[] = ['order' => $oid, 'cancel' => 1];
            }
        }
        api_json($res);

    default:
        api_json(['error' => 'Incorrect request action'], 400);
}
