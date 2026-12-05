# FameGrowHub — Security Findings Register

## CRITICAL

### FGH-01: Public HTTP Exposure of SQLite Database, Schema, Config & Internal Files
- **Severity**: CRITICAL
- **Affected Files**: `nginx.conf`, `docker/nginx.render.conf.template`
- **Root Cause**: No `location` block restricted access to `/database/`, `/config/`, `/includes/`, `/research/`, `/docker/`, or `.sqlite`/`.sql`/`.json`/`.md` extensions.
- **Realistic Impact**: Unauthenticated download of `database/adytasia.sqlite` (`667,648` bytes) exposing user emails, password hashes, API keys, 2FA secrets, orders, transactions, and tickets.
- **Reproduction & Evidence**: Pre-fix `HEAD http://localhost:8080/database/adytasia.sqlite` returned `HTTP 200` (`Content-Length: 667648`); `/database/schema.sql` returned `HTTP 200`; `/research/famegrowhub-redesign-report.md` returned `HTTP 200`.
- **Remediation & Status**: **FIXED** — Added `return 404;` blocks for `^/(database|config|includes|research|docker)/` and `\.(sqlite|sqlite3|db|sql|json|md|log|py|sh|yml|yaml|bak|swp|env|ini)$`. Retest returned `HTTP 404` for all probed paths.

---

## HIGH

### FGH-02: Non-Atomic Balance Deduction Race Condition (TOCTOU)
- **Severity**: HIGH
- **Affected Files**: `new_order.php` (`L52-L62`), `massorder.php` (`L51-L61`), `api/v2.php` (`case 'add'`)
- **Root Cause**: Transactions used SQLite `DEFERRED` mode (`$pdo->beginTransaction()`) with separate `SELECT balance` followed by unconditional `UPDATE users SET balance = ROUND(balance - :c, 4) WHERE id = :uid`.
- **Realistic Impact**: Concurrent order submissions could race past the balance check and drive wallet balance negative.
- **Remediation & Status**: **FIXED** — Replaced with `$pdo->exec('BEGIN IMMEDIATE')` and atomic conditional `UPDATE users SET balance = ROUND(balance - :c, 4) WHERE id = :uid AND balance >= :c` checking `rowCount() === 1`.

### FGH-03: Missing Brute-Force Rate Limiting on Login, Password Reset & API v2
- **Severity**: HIGH
- **Affected Files**: `includes/functions.php` (`authenticate_local_user`), `resetpassword.php`, `api/v2.php`
- **Root Cause**: Unlimited authentication, password-reset, and invalid API-key attempts were permitted without throttling.
- **Remediation & Status**: **FIXED** — Added SQLite-backed `rate_limits` throttling (10 failed logins / 15 min per IP+username, 5 reset requests / 15 min per IP, 20 invalid API key attempts / 5 min per IP returning `HTTP 429`).

### FGH-04: Extension-Only Ticket Attachment Upload Validation & Unhardened `/uploads/`
- **Severity**: HIGH
- **Affected Files**: `tickets.php` (`L35-L49`), `nginx.conf`, `docker/nginx.render.conf.template`
- **Root Cause**: `tickets.php` checked only filename extension without verifying MIME/magic bytes (`finfo_file`), and Nginx had no execution/inline-render restrictions on `/uploads/`.
- **Remediation & Status**: **FIXED** — Added `finfo_file(FILEINFO_MIME_TYPE)` allowlist validation in `tickets.php` and added Nginx rules on `/uploads/` blocking `.php/.phtml/.phar/.svg/.html` (`403`) and forcing `X-Content-Type-Options: nosniff` + `Content-Disposition: attachment`.

### FGH-05: Missing `HttpOnly`, `SameSite`, and `Secure` Session Cookie Attributes + BFCache Exposure
- **Severity**: HIGH (Session/Auth)
- **Affected Files**: `includes/functions.php` (`L9-L11`, `require_local_auth`, `current_local_user`), `includes/auth_footer.php`
- **Root Cause**: `session_start()` used default cookie flags without `httponly`, `samesite=Lax`, `secure` (under HTTPS), `use_strict_mode=1`, idle timeout, or `Cache-Control: no-store` on authenticated pages.
- **Remediation & Status**: **FIXED** — Enforced `session_set_cookie_params`, `use_strict_mode`, 2-hour idle timeout, `no-store` headers in `require_local_auth()`, and `pageshow` (`event.persisted`) reload in `includes/auth_footer.php`.

---

## MEDIUM

### FGH-06: Missing HTTP Security Headers (`X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`)
- **Affected Files**: `nginx.conf`, `docker/nginx.render.conf.template`
- **Status**: **FIXED** — Added `server_tokens off`, `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Content-Security-Policy: frame-ancestors 'self';`, `Referrer-Policy: strict-origin-when-cross-origin`, and `Permissions-Policy`.

### FGH-07: Deposit Amount Bounds & Database Exception Disclosure
- **Affected Files**: `addfunds.php` (`L17`, `L51`), `new_order.php` (`L102`)
- **Status**: **FIXED** — Enforced `is_finite($amount) && $amount > 0 && $amount <= 100000` in `addfunds.php`, logged exceptions via `error_log()`, and returned generic user-safe error messages.

### FGH-08: API v2 `cancel` Allowed Re-Canceling Completed/Canceled Orders
- **Affected Files**: `api/v2.php` (`case 'cancel'`)
- **Status**: **FIXED** — Rejected cancel when `in_array($o['status'], ['Completed', 'Canceled'], true)`.

### FGH-09: Mass Order Unbounded Line Count
- **Affected Files**: `massorder.php` (`L18`)
- **Status**: **FIXED** — Capped mass-order batches to 100 lines per request.

### FGH-10: Weak 2FA Code Validation & Missing Session Regeneration on Password Change
- **Affected Files**: `account.php` (`2fa_approve`, password change)
- **Status**: **FIXED** — Enforced `preg_match('/^\d{6}$/', $code)` and called `session_regenerate_id(true)` after password change.

---

## LOW

### FGH-11: Unvalidated `HTTP_HOST` & `X-Forwarded-Proto` in `SITE_URL`
- **Affected Files**: `config/app.php` (`L6-L14`)
- **Status**: **FIXED** — Validated scheme against `['http', 'https']` and host against `/^[a-zA-Z0-9.\-:]+$/`.

### FGH-12: Local Reset Link Guarded to Localhost Only
- **Affected Files**: `resetpassword.php` (`L36-L39`)
- **Status**: **FIXED** — Restricted on-screen `$localResetLink` output to `localhost` / `127.0.0.1` hosts only.

---

## False Positives / Verified Secure Controls
- **SQL Injection in Search/Filters**: All search queries (`services.php`, `orders.php`, `updates.php`, `tickets.php`, `services/get-service-description.php`) use PDO prepared statements or `(int)` casts.
- **Stored XSS in Orders & Tickets**: `e()` (`htmlspecialchars(..., ENT_QUOTES | ENT_HTML5, 'UTF-8')`) is consistently applied on user-supplied order links, ticket subjects, and ticket messages.
- **IDOR in Orders & Tickets**: `orders.php`, `tickets.php`, and `api/v2.php` consistently filter by `user_id = :uid`.
