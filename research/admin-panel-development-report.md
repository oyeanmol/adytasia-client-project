# FameGrowHub — Admin Panel Development Report

## 1. Architecture Overview

The **FameGrowHub Admin Panel** (`/admin/`) is built natively inside the existing PHP 8.2, Nginx, PHP-FPM, SQLite, and FameGrowHub design system stack without introducing a second backend, database server, or external framework. It operates as an isolated administrative boundary with its own authentication, session cookie, CSRF tokens, CSS/JS assets, and immutable audit logging.

## 2. Files Created

- **Core & Auth**: `admin/index.php`, `admin/login.php`, `admin/logout.php`, `admin/dashboard.php`
- **Includes (blocked over HTTP)**: `admin/includes/admin_db.php`, `admin/includes/admin_auth.php`, `admin/includes/admin_csrf.php`, `admin/includes/admin_functions.php`, `admin/includes/admin_permissions.php`, `admin/includes/admin_header.php`, `admin/includes/admin_sidebar.php`, `admin/includes/admin_footer.php`
- **Modules**:
  - `admin/users/index.php`, `admin/users/view.php`, `admin/users/edit.php`
  - `admin/orders/index.php`, `admin/orders/view.php`
  - `admin/services/index.php`, `admin/services/create.php`, `admin/services/edit.php`, `admin/services/categories.php`
  - `admin/transactions/index.php`, `admin/transactions/adjustment.php`
  - `admin/tickets/index.php`, `admin/tickets/view.php`
  - `admin/affiliates/index.php`
  - `admin/child-panels/index.php`
  - `admin/api/index.php`
  - `admin/analytics/index.php`
  - `admin/activity-logs/index.php`
  - `admin/settings/index.php`
- **Assets**: `admin/assets/css/admin.css`, `admin/assets/js/admin.js`
- **Provisioning CLI**: `scripts/create_super_admin.php`

## 3. Files Modified

- `nginx.conf` & `docker/nginx.render.conf.template`: Added `/admin/includes/` and `/scripts/` to the `404` block.
- `includes/functions.php`: Enforced `users.status === 'suspended'` rejection on customer login/auth and stripped `password_hash`/`twofa_secret` in `get_user_record()`.
- `api/v2.php`: Enforced `users.status === 'suspended'` and `users.api_enabled === 0` (`HTTP 403`).

## 4. Database Migrations (`admin/includes/admin_db.php`)

Idempotent `CREATE TABLE IF NOT EXISTS` and `PRAGMA table_info` additive column checks (preserving all existing records):
- New tables: `admin_users`, `admin_activity_logs`, `app_settings`, `order_notes`, `ticket_notes`, `rate_limits`.
- Additive columns: `users.{status, api_enabled, affiliate_enabled, last_activity_at}`, `categories.status`, `services.status`, `orders.updated_at`, `transactions.{balance_before, balance_after, admin_id}`, `tickets.{category, priority}`.

## 5. Admin Authentication & Session Isolation

- **Zero Default Credentials**: No Super Admin account is seeded or hardcoded; `admin_users` has `0` rows until provisioned via CLI.
- **Session Isolation**: Admin uses `session_name('FGH_ADMIN_SESSID')` with `path=/admin`, `httponly=true`, `samesite=Lax`, `secure` under HTTPS, `session.use_strict_mode=1`, `session_regenerate_id(true)` on login, 1-hour idle timeout, and `Cache-Control: no-store` on all protected pages. Customer `PHPSESSID` (`path=/`) and admin `FGH_ADMIN_SESSID` (`path=/admin`) do not interfere.

## 6. Implemented Modules & Security Controls

- **Dashboard**: 12 live SQLite KPI cards, date range filters (`today`, `7d`, `30d`, `90d`, `all`, `custom`), Chart.js order/revenue & status distribution charts, and 5 recent activity/entity tables.
- **Users, Orders, Services, Categories**: Full search/filtering/pagination, user suspension/reactivation/profile editing/password-reset initiation, valid order status transitions + atomic Cancel & Refund (`BEGIN IMMEDIATE`), and non-destructive service/category enable/disable/archive/restore.
- **Finance, Support, Growth, Platform**: Immutable `transactions` ledger, atomic manual credit/debit adjustments with mandatory reason and single-use nonce, ticket replies/status/notes, affiliate & child panel management, masked API key management, real-data analytics, immutable `admin_activity_logs`, and `app_settings`.

## 7. Known Limitations

- `app_settings` (`maintenance_mode`, `registration_enabled`, `platform_name`) are stored in SQLite; wiring `maintenance_mode` / `registration_enabled` into public customer templates can be enabled in a follow-up if desired.
- On Render Free ephemeral storage, SQLite data (including `admin_users` and `admin_activity_logs`) resets on container rebuild/restart unless backed by a persistent database.

## 8. Future Super Admin Provisioning Instructions

Run interactively inside the server/container shell (CLI only):
```sh
php scripts/create_super_admin.php
```
Enter the desired Super Admin username, email, and password (minimum 12 characters, hidden input).
