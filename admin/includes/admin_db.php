<?php
/**
 * Admin database connection and idempotent schema migrations.
 * Preserves all existing tables and customer data.
 */

require_once __DIR__ . '/../../includes/db.php';

function admin_column_exists(PDO $pdo, string $table, string $column): bool
{
    $stmt = $pdo->query('PRAGMA table_info(' . $table . ')');
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $col) {
        if (($col['name'] ?? '') === $column) {
            return true;
        }
    }
    return false;
}

function get_admin_db(): PDO
{
    static $migrated = false;
    $pdo = get_db();

    if ($migrated) {
        return $pdo;
    }

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admin_users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL UNIQUE COLLATE NOCASE,
            email TEXT NOT NULL UNIQUE COLLATE NOCASE,
            password_hash TEXT NOT NULL,
            role TEXT NOT NULL DEFAULT 'super_admin',
            status TEXT NOT NULL DEFAULT 'active',
            failed_attempts INTEGER NOT NULL DEFAULT 0,
            locked_until TEXT DEFAULT NULL,
            last_login_at TEXT DEFAULT NULL,
            last_login_ip TEXT NOT NULL DEFAULT '',
            created_at TEXT NOT NULL DEFAULT (datetime('now')),
            updated_at TEXT NOT NULL DEFAULT (datetime('now'))
        );

        CREATE TABLE IF NOT EXISTS admin_activity_logs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            admin_id INTEGER DEFAULT NULL,
            action TEXT NOT NULL,
            entity_type TEXT NOT NULL DEFAULT '',
            entity_id TEXT NOT NULL DEFAULT '',
            metadata_json TEXT NOT NULL DEFAULT '{}',
            ip_address TEXT NOT NULL DEFAULT '',
            created_at TEXT NOT NULL DEFAULT (datetime('now'))
        );

        CREATE TABLE IF NOT EXISTS app_settings (
            setting_key TEXT PRIMARY KEY,
            setting_value TEXT NOT NULL DEFAULT '',
            updated_at TEXT NOT NULL DEFAULT (datetime('now'))
        );

        CREATE TABLE IF NOT EXISTS order_notes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            order_id INTEGER NOT NULL,
            admin_id INTEGER NOT NULL,
            note TEXT NOT NULL,
            created_at TEXT NOT NULL DEFAULT (datetime('now')),
            FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
        );

        CREATE TABLE IF NOT EXISTS ticket_notes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            ticket_id INTEGER NOT NULL,
            admin_id INTEGER NOT NULL,
            note TEXT NOT NULL,
            created_at TEXT NOT NULL DEFAULT (datetime('now')),
            FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE
        );

        CREATE TABLE IF NOT EXISTS rate_limits (
            bucket TEXT PRIMARY KEY,
            attempts INTEGER NOT NULL DEFAULT 0,
            reset_at INTEGER NOT NULL
        );

        CREATE INDEX IF NOT EXISTS idx_admin_logs_admin ON admin_activity_logs(admin_id);
        CREATE INDEX IF NOT EXISTS idx_admin_logs_action ON admin_activity_logs(action);
        CREATE INDEX IF NOT EXISTS idx_admin_logs_created ON admin_activity_logs(created_at);
        CREATE INDEX IF NOT EXISTS idx_order_notes_order ON order_notes(order_id);
        CREATE INDEX IF NOT EXISTS idx_ticket_notes_ticket ON ticket_notes(ticket_id);
    ");

    // Additive non-destructive columns on existing tables
    $addCols = [
        ['users', 'status', "TEXT NOT NULL DEFAULT 'active'"],
        ['users', 'api_enabled', 'INTEGER NOT NULL DEFAULT 1'],
        ['users', 'affiliate_enabled', 'INTEGER NOT NULL DEFAULT 1'],
        ['users', 'last_activity_at', 'TEXT DEFAULT NULL'],
        ['categories', 'status', "TEXT NOT NULL DEFAULT 'active'"],
        ['services', 'status', "TEXT NOT NULL DEFAULT 'active'"],
        ['orders', 'updated_at', 'TEXT DEFAULT NULL'],
        ['transactions', 'balance_before', 'REAL DEFAULT NULL'],
        ['transactions', 'balance_after', 'REAL DEFAULT NULL'],
        ['transactions', 'admin_id', 'INTEGER DEFAULT NULL'],
        ['tickets', 'category', "TEXT NOT NULL DEFAULT 'General'"],
        ['tickets', 'priority', "TEXT NOT NULL DEFAULT 'Normal'"],
    ];

    foreach ($addCols as [$tbl, $col, $def]) {
        if (!admin_column_exists($pdo, $tbl, $col)) {
            $pdo->exec("ALTER TABLE {$tbl} ADD COLUMN {$col} {$def}");
        }
    }

    // Seed default platform settings if missing (no secrets)
    $defaults = [
        'platform_name' => 'FameGrowHub',
        'site_title' => 'FameGrowHub — Premium SMM Panel | Fast & Reliable Services',
        'support_email' => 'support@famegrowhub.com',
        'default_currency' => 'USD',
        'maintenance_mode' => '0',
        'registration_enabled' => '1',
    ];
    $insSet = $pdo->prepare('INSERT OR IGNORE INTO app_settings (setting_key, setting_value) VALUES (:k, :v)');
    foreach ($defaults as $k => $v) {
        $insSet->execute([':k' => $k, ':v' => $v]);
    }

    $migrated = true;
    return $pdo;
}
