# Functional Testing Report — Adytasia.net (Live Docker + Chrome CDP QA)

## 1. Docker & Runtime Infrastructure

- **Docker Engine**: `29.10.1` (Docker Desktop `4.101.0`)
- **`docker compose config`**: Passed (exit code `0`)
- **`docker compose up --build -d`**: Passed (`adytasia-nginx-1` on `0.0.0.0:8080->80/tcp`, `adytasia-php-1` on `9000/tcp`)
- **PHP-FPM**: `php:8.2-fpm-alpine` running (`fpm is running, pid 1`), `php -l` passed with `0` syntax errors across all `30` linted PHP files.
- **Nginx**: `nginx:1.31.10` running, zero error logs.

## 2. Chrome CDP & Visual QA (`http://127.0.0.1:9222`)

- Connected to existing Chrome CDP instance; preserved the authenticated original `https://adytasia.net/` tab untouched and ran localhost QA in a separate `1280x800` tab.
- Captured `14` localhost screenshots in `research/screenshots/local-qa/` (`public-home.png`, `public-signup.png`, `public-services.png`, `dashboard-new-order.png`, `orders.png`, `addfunds.png`, `updates.png`, `affiliates.png`, `child-panel.png`, `tickets.png`, `massorder.png`, `account.png`, `services-auth.png`, `api-auth.png`).
- **Asset & Font Verification**: `0` broken images (`naturalWidth === 0`) and `117` loaded font faces across all 14 views.

## 3. Defects Found & Fixed During Live QA (Phase 8)

1. **`/blog` & `/api` 301 Redirects Dropping `:8080`**: Fixed in `nginx.conf` by adding `absolute_redirect off;` and explicit `location = /blog` / `location = /api` rewrites.
2. **`/logout` Fatal Error**: Fixed wrong relative path in `logout.php` (`/../includes/functions.php` -> `/includes/functions.php`).
3. **`includes/auth_header.php` Parse Error**: Fixed escaped `\'` quotes inside `auth_nav_active(...)`.
4. **Missing Alert Banners on `new_order.php`, `addfunds.php`, `child-panel.php`, `tickets.php`**: Injected `.alert` feedback banners before their POST forms.
5. **Hardcoded Username/Email in `account.php`**: Replaced template username/email values with dynamic `<?php echo e($authUser['username']); ?>` and `<?php echo e($authUser['email']); ?>`.

## 4. End-to-End Functional & Security Results (`33/33 Passed`)

- **HTTP Route Checks**: All `14` public routes returned `200`; all `15` protected/logout routes returned `302 Location=/` when unauthenticated.
- **Workflows Tested & Verified in SQLite**: CSRF rejection, Signup, Signin, Add Funds (`$50` + duplicate UTR guard), New Order creation, Orders history & `Pending` filter, Updates search, Child Panel `$25/mo` simulation, Tickets create + reply, Mass Order, Account API key rotation + password change, API v2 (`balance`, `services` 709 rows, `add`, `status`), Logout, Password Reset token + update.
- **Cleanup**: All temporary QA test users/tabs were cleaned up after testing.
