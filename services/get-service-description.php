<?php
/**
 * Returns complete database-backed service details for /services View modal.
 */

require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

$serviceId = (int) ($_GET['id'] ?? 0);
if ($serviceId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid service ID']);
    exit;
}

$pdo = get_db();
$stmt = $pdo->prepare(
    'SELECT s.*, c.name AS category_name
     FROM services s
     LEFT JOIN categories c ON c.id = s.category_id
     WHERE s.id = :id LIMIT 1'
);
$stmt->execute([':id' => $serviceId]);
$svc = $stmt->fetch();

if (!$svc) {
    http_response_code(404);
    echo json_encode(['error' => 'Service not found']);
    exit;
}

$lines = [];
$lines[] = 'Service ID: ' . (int) $svc['id'];
$lines[] = 'Name: ' . $svc['name'];
$lines[] = 'Category: ' . ($svc['category_name'] ?? 'N/A');
$lines[] = 'Rate per 1000: $' . number_format((float) $svc['rate'], 2);
$lines[] = 'Min: ' . (int) $svc['min_order'] . ' | Max: ' . (int) $svc['max_order'];
$lines[] = 'Refill: ' . (!empty($svc['refill']) ? 'Available' : 'Not available') . ' | Cancel: ' . (!empty($svc['cancel']) ? 'Available' : 'Not available');
if (!empty($svc['average_time']) && trim((string) $svc['average_time']) !== '') {
    $lines[] = 'Average time: ' . trim((string) $svc['average_time']);
}
$lines[] = '------------------------------------------------';
$desc = trim((string) ($svc['description'] ?? ''));
$lines[] = $desc !== '' ? $desc : 'No additional description provided for this service.';

echo json_encode([
    'description' => implode("\n", $lines),
    'create_order' => true,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
