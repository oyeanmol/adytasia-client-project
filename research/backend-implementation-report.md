# Backend Implementation Report — Adytasia.net

## 1. Database Architecture (`database/schema.sql` & `database/adytasia.sqlite`)

- **Engine**: SQLite via PHP `PDO` (`includes/db.php`) — natively supported by `php:8.2-fpm-alpine`.
- **Tables Implemented (12 domain tables)**:
  - `users` (auth, balance, API key, language, timezone, 2FA secret/flag)
  - `categories` (**82** seeded from `services.php`)
  - `services` (**709** seeded from `services.php`)
  - `orders`, `refills`, `transactions`, `password_resets`
  - `tickets`, `ticket_messages`
  - `service_updates` (**100** seeded from `/updates`)
  - `child_panels`
  - `affiliate_stats`, `affiliate_payouts`

## 2. Authenticated & Public Workflows Implemented

- **PHASE A**: `includes/auth_header.php` (`#block_51`), `includes/auth_footer.php`, `includes/functions.php` (`require_local_auth`, 5-currency switcher, `get_user_record`).
- **PHASE B–E**: `new_order.php`, `orders.php` (+ 6 status tab rewrites), `addfunds.php` (local deposit simulation + duplicate UTR check), `updates.php`.
- **PHASE F–J**: `affiliates.php`, `child-panel.php` (local simulation), `tickets.php` (create, upload, search, reply), `massorder.php` (multiline parser + transactional charge), `account.php` (all 7 forms + Nginx rewrites).
- **API v2**: `api/v2.php` (`POST http://localhost:8080/api/v2`) supporting all 8 documented actions.
