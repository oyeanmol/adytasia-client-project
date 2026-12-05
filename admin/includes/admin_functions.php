<?php
/**
 * Shared helper functions for FameGrowHub Admin Panel.
 */

require_once __DIR__ . '/admin_db.php';

function admin_e(?string $val): string
{
    return htmlspecialchars((string) $val, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function admin_client_ip(): string
{
    return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

function admin_log_action(?int $adminId, string $action, string $entityType = '', string $entityId = '', array $meta = []): void
{
    try {
        $pdo = get_admin_db();
        $stmt = $pdo->prepare(
            'INSERT INTO admin_activity_logs (admin_id, action, entity_type, entity_id, metadata_json, ip_address)
             VALUES (:aid, :act, :et, :eid, :meta, :ip)'
        );
        $stmt->execute([
            ':aid' => $adminId,
            ':act' => $action,
            ':et' => $entityType,
            ':eid' => $entityId,
            ':meta' => json_encode($meta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}',
            ':ip' => admin_client_ip(),
        ]);
    } catch (Throwable $e) {
        error_log('admin_log_action error: ' . $e->getMessage());
    }
}

function admin_get_setting(string $key, string $default = ''): string
{
    $pdo = get_admin_db();
    $stmt = $pdo->prepare('SELECT setting_value FROM app_settings WHERE setting_key = :k LIMIT 1');
    $stmt->execute([':k' => $key]);
    $val = $stmt->fetchColumn();
    return $val !== false ? (string) $val : $default;
}

function admin_set_setting(string $key, string $value): void
{
    $pdo = get_admin_db();
    $stmt = $pdo->prepare("INSERT OR REPLACE INTO app_settings (setting_key, setting_value, updated_at) VALUES (:k, :v, datetime('now'))");
    $stmt->execute([':k' => $key, ':v' => $value]);
}

function admin_status_badge(string $status): string
{
    $s = strtolower(trim($status));
    $cls = 'fgh-badge-neutral';
    if (in_array($s, ['active', 'completed', 'resolved', 'answered', 'success'], true)) {
        $cls = 'fgh-badge-success';
    } elseif (in_array($s, ['pending', 'open', 'in progress', 'processing'], true)) {
        $cls = 'fgh-badge-warning';
    } elseif (in_array($s, ['suspended', 'disabled', 'canceled', 'cancelled', 'closed', 'failed', 'error'], true)) {
        $cls = 'fgh-badge-danger';
    } elseif (in_array($s, ['partial', 'archived'], true)) {
        $cls = 'fgh-badge-info';
    }
    return '<span class="fgh-badge ' . $cls . '">' . admin_e($status) . '</span>';
}

function admin_flash_set(string $type, string $message): void
{
    $_SESSION['_admin_flash'] = ['type' => $type, 'message' => $message];
}

function admin_flash_get(): ?array
{
    if (empty($_SESSION['_admin_flash'])) {
        return null;
    }
    $f = $_SESSION['_admin_flash'];
    unset($_SESSION['_admin_flash']);
    return is_array($f) ? $f : null;
}

function admin_date_range_clause(string $range, string $col = 'created_at', ?string $from = null, ?string $to = null): array
{
    $where = '';
    $params = [];
    if ($range === 'today') {
        $where = " AND date($col) = date('now')";
    } elseif ($range === '7d') {
        $where = " AND $col >= datetime('now', '-7 days')";
    } elseif ($range === '30d') {
        $where = " AND $col >= datetime('now', '-30 days')";
    } elseif ($range === '90d') {
        $where = " AND $col >= datetime('now', '-90 days')";
    } elseif ($range === 'custom' && $from && $to && preg_match('/^\d{4}-\d{2}-\d{2}$/', $from) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
        $where = " AND date($col) BETWEEN :d_from AND :d_to";
        $params[':d_from'] = $from;
        $params[':d_to'] = $to;
    }
    return [$where, $params];
}
