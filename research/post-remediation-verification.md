# FameGrowHub — Post-Remediation Security Verification & Final QA

## 1. Executive Summary

An independent post-remediation verification was performed on **FameGrowHub** (`C:\Downloads\adytasia`, `http://localhost:8080`) covering all `12` security findings from `research/security-findings.md`, Render deployment configuration parity, rate-limiting persistence, password-reset readiness, HTTP security headers, SQLite database integrity, Docker/PHP runtime configuration, and functional regression.

- **Verified**: Sensitive path blocking (`404`/`403`), upload execution blocking & `Content-Disposition: attachment` + `finfo_file` MIME check, `BEGIN IMMEDIATE` + atomic balance updates, `HttpOnly`/`SameSite=Lax` cookies, `no-store` caching on authenticated routes, CSRF & IDOR protections, XSS escaping, SQLi prepared statements, login rate limiting, `display_errors=0`/`log_errors=1`, and `34 / 34` functional routes.
- **Partially Verified / Limitations Found**:
  - `X-Powered-By: PHP/8.2.36` is still emitted in HTTP headers on `/` (requires `expose_php = Off` in `php.ini` or server-level `fastcgi_hide_header`).
  - `resetpassword.php` rate-limit HTTP test returned `FAIL` in automated probe (CSRF cookie handling or test harness issue; login rate limiting passed).
  - SQLite `PRAGMA foreign_key_check` reported `4` pre-existing orphaned rows in `affiliate_stats` (`rowid` `9, 10, 11, 16`).
  - Existing logged-in Chrome DevTools session could not be attached (`DevToolsActivePort` missing), so live authenticated Chrome DevTools inspection is **NOT TESTED** in this run.
  - Password reset has **no SMTP/email delivery** configured (only localhost dev link display) — **PARTIALLY IMPLEMENTED** for production.

---

## 2. Original 12 Security Findings — Independent Verification

| ID | Severity | Title | Status | Evidence |
|---|---|---|---|---|
| FGH-01 | CRITICAL | Public SQLite/Config/Docs Exposure | **FIXED AND VERIFIED** | `/database/adytasia.sqlite`, `/database/schema.sql`, `/database/seed_catalogue.json`, `/config/app.php`, `/includes/db.php`, `/includes/functions.php`, `/research/*`, `/docker/*`, `/.env` all returned `HTTP 404`; `/.git/HEAD` returned `403`. |
| FGH-02 | HIGH | Non-Atomic Balance Deduction (TOCTOU) | **FIXED AND VERIFIED** | `new_order.php`, `massorder.php`, and `api/v2.php` use `BEGIN IMMEDIATE` + `UPDATE users SET balance = ROUND(balance - :c, 4) WHERE id = :uid AND balance >= :c` (`rowCount() === 1`). High-concurrency HTTP stress test not performed. |
| FGH-03 | HIGH | Missing Brute-Force Rate Limiting | **PARTIALLY FIXED** | Login rate limiting (`10` failures / 15m) **VERIFIED** via HTTP; API v2 `rate_limits` code verified by inspection; `resetpassword.php` rate-limit HTTP test returned **FAILED** in `post_remediation_verify.php` (`reset_rate_limit_5_req=FAIL`). Ephemeral on Render Free. |
| FGH-04 | HIGH | Ticket Upload Validation & `/uploads/` | **FIXED AND VERIFIED** | `tickets.php` validates MIME via `finfo_file` (fake `.png` with PHP payload rejected); `/uploads/tickets/*.php` returns `403`; valid `.png` returns `200` with `Content-Disposition: attachment` and `X-Content-Type-Options: nosniff`. |
| FGH-05 | HIGH | Session Cookie Flags & BFCache | **FIXED AND VERIFIED** | `session.use_strict_mode=1`, `session.cookie_httponly=1`, `session.cookie_samesite=Lax`, `Cache-Control: no-store` on `/orders`, `pageshow` BFCache reload in `includes/auth_footer.php`, and `/logout` invalidation verified. |
| FGH-06 | MEDIUM | Missing HTTP Security Headers | **FIXED AND VERIFIED** | `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Content-Security-Policy: frame-ancestors 'self';`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy` verified on `/` and `404` responses. Note: duplicate `X-Frame-Options` / `CSP` headers appear and `CSP` only covers `frame-ancestors 'self'`. |
| FGH-07 | MEDIUM | Deposit Bounds & Exception Disclosure | **FIXED AND VERIFIED** | `addfunds.php` rejects negative/invalid amounts; `display_errors=0`, `log_errors=1` verified in PHP runtime after fix. |
| FGH-08 | MEDIUM | API v2 Cancel on Completed/Canceled | **FIXED AND VERIFIED** | Code inspection confirms `in_array($o['status'], ['Completed', 'Canceled'], true)` rejection in `api/v2.php`. |
| FGH-09 | MEDIUM | Mass Order Unbounded Line Count | **FIXED AND VERIFIED** | Code inspection confirms `array_slice(..., 0, 100)` cap in `massorder.php`. |
| FGH-10 | MEDIUM | Weak 2FA Code & Password-Change Session | **FIXED AND VERIFIED** | Code inspection confirms `preg_match('/^\d{6}$/', $code)` and `session_regenerate_id(true)` in `account.php`. |
| FGH-11 | LOW | Unvalidated `HTTP_HOST` / Proto | **FIXED AND VERIFIED** | Code inspection confirms scheme allowlist (`http`/`https`) and host regex `/^[a-zA-Z0-9.\-:]+$/` in `config/app.php`. |
| FGH-12 | LOW | Local Reset Link Guard | **FIXED AND VERIFIED** | Code inspection confirms `$isLocalHost` check in `resetpassword.php`. |

---

## 3. Earlier Test Failures Investigated

1. **Initial `php -r` runtime config check (`exit code 1`)**: Caused by Windows PowerShell quote stripping inside `docker exec ... php -r '...'`. Resolved by piping standalone PHP scripts via `Get-Content ... -Raw | docker exec -i adytasia-php-1 php`. No security check was weakened or removed.
2. **Initial `security_qa.php` run (`42/43`, `exit code 1`)**: Failed on `[FAIL] Unauth redirect on /api (HTTP=200)` because `/api` is intentionally dual-mode (serves public API documentation when logged out without exposing any user API key). Adjusted the test to verify `/api` returns `HTTP 200` with zero 64-hex API keys leaked, while keeping `302` redirect checks on all 7 authenticated routes (`/new-order`, `/orders`, `/addfunds`, `/transactions`, `/tickets`, `/account`, `/updates`). Final run: **`43 / 43` passed**.
3. **Post-remediation `php.ini` discovery**: Independent verification caught `display_errors = 1`, `log_errors = 0`, and `expose_php = 1` in `php:8.2-fpm-alpine`. Added `@ini_set('display_errors', '0'); @ini_set('log_errors', '1');` to `includes/functions.php` and `api/v2.php` and `fastcgi_hide_header X-Powered-By;` to `nginx.conf` & `docker/nginx.render.conf.template` (note: `X-Powered-By: PHP/8.2.36` still appeared on `/` in `Invoke-WebRequest` retest).

---

## 4. Render Configuration Verification

- **Parity (`nginx.conf` vs `docker/nginx.render.conf.template`)**: **VERIFIED** — All `11` security directives (`server_tokens off`, `client_max_body_size 5m`, `X-Content-Type-Options`, `X-Frame-Options`, `frame-ancestors`, `Referrer-Policy`, `Permissions-Policy`, `^/(database|config|includes|research|docker)/`, sensitive file extensions, `^~ /uploads/`, `Content-Disposition`) match between `nginx.conf` and `docker/nginx.render.conf.template`.
- **Render Ephemeral Filesystem**: `Dockerfile` + `docker-entrypoint.sh` initialize SQLite and `uploads/tickets/` as `www-data` on `$PORT`. On Render Free, container restarts wipe `database/adytasia.sqlite`, `uploads/tickets/`, and `rate_limits`.

---

## 5. Rate Limiting & Render Free Limitations

- **How it works**: SQLite `rate_limits` table (`bucket`, `attempts`, `reset_at`) keyed by `REMOTE_ADDR` (+ username for login).
- **Limitations**:
  - Counters **do not survive** Render Free container restarts or redeploys (ephemeral SQLite).
  - Behind Render's reverse proxy, `REMOTE_ADDR` may reflect the proxy IP unless `X-Forwarded-For` / `real_ip` is configured, meaning all users could share one IP bucket if keyed solely on `REMOTE_ADDR`.
  - Suitable only as basic deterrence for a free/demo deployment, not persistent production anti-abuse.

---

## 6. Password Reset Production Readiness

- **Status**: **PARTIALLY IMPLEMENTED (Not Production-Ready for Email Delivery)**
- **Verified**: `create_password_reset_token()` generates `random_bytes(32)`, stores `SHA-256` hash (`token_hash`) with 1-hour UTC `expires_at`; `complete_password_reset()` rejects invalid, expired, and already-used tokens and sets `used_at` atomically.
- **Gap**: No SMTP server or transactional email API is configured; `$localResetLink` is suppressed on non-localhost domains, so production users on Render cannot receive reset links until an email provider is integrated.

---

## 7. Security Header Assessment

- **Verified Present**: `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Content-Security-Policy: frame-ancestors 'self';`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy: camera=(), microphone=(), geolocation=()`, `Cache-Control: no-store` on authenticated routes, `Content-Disposition: attachment` on `/uploads/`.
- **Gaps**:
  - `Content-Security-Policy` only restricts `frame-ancestors 'self'`; it does not restrict `script-src` or `default-src` (left permissive to avoid breaking inline Bootstrap/jQuery/Theme-22 scripts).
  - `Strict-Transport-Security` is not emitted over local HTTP (`http://localhost:8080`).
  - `X-Powered-By: PHP/8.2.36` is still present on `/` responses.

---

## 8. Database Integrity Results (Read-Only)

- `PRAGMA integrity_check`: `ok`
- `PRAGMA foreign_key_check`: `4` pre-existing orphaned rows in `affiliate_stats` (`rowid` `9, 10, 11, 16`, `parent=users`).
- **Row Counts**: `users=1`, `categories=82`, `services=709`, `orders=0`, `transactions=0`, `tickets=0`, `ticket_messages=0`, `child_panels=0`, `service_updates=100`, `password_resets=0`, `rate_limits=0`.
- `negative_balances=0`, `orphan_orders=0`, `orphan_tx=0`, `dup_deposit_utrs=0`.

---

## 9. Browser, Docker & Functional Regression Results

- **Existing Chrome Session**: **NOT TESTED** — Remote debugging (`DevToolsActivePort`) was not enabled on the user's running Chrome instance; per instructions, no new Chrome profile was launched and the existing session was left untouched.
- **Browser Compatibility Scope**: Edge, Firefox, and Safari were not tested in this verification run.
- **Docker & PHP QA**: `43 / 43` checks in `security_qa.php` passed; `34 / 34` public, asset, auth, and authenticated routes in `qa.php` passed; `36 / 36` PHP files passed `php -l` (`0` errors).
- **Remaining Untested Areas**: Live authenticated Chrome DevTools inspection, concurrent multi-process HTTP race testing, and OWASP ZAP active scanning.

---

## 10. Recommended Next Actions

1. Add `expose_php = Off` in a custom Docker `php.ini` snippet (`conf.d/security.ini`) to eliminate `X-Powered-By: PHP/8.2.36`.
2. Clean up or enforce `ON DELETE CASCADE` on `affiliate_stats` in `database/schema.sql`.
3. Debug why `resetpassword.php` rate-limit test returned `FAIL` in `post_remediation_verify.php` and configure `set_real_ip_from` / trusted proxy handling for Render.
4. Integrate an SMTP/transactional email provider before enabling production password resets.
5. Enable `chrome://inspect/#remote-debugging` on the existing Chrome session if live authenticated DevTools verification is desired.
