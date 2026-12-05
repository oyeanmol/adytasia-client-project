# FameGrowHub — Security Remediation Report

## Files Modified

1. `nginx.conf` & `docker/nginx.render.conf.template`
   - Blocked `/database/`, `/config/`, `/includes/`, `/research/`, `/docker/` and sensitive file extensions (`.sqlite`, `.sql`, `.json`, `.md`, `.env`, `.py`, `.sh`, etc.) with `HTTP 404`.
   - Hardened `/uploads/` against script/HTML/SVG execution (`403`) and forced `Content-Disposition: attachment` + `X-Content-Type-Options: nosniff`.
   - Added `server_tokens off`, `client_max_body_size 5m`, and HTTP security headers (`X-Content-Type-Options`, `X-Frame-Options`, `Content-Security-Policy: frame-ancestors 'self'`, `Referrer-Policy`, `Permissions-Policy`).
2. `includes/functions.php`
   - Configured `session.use_strict_mode = 1`, `HttpOnly`, `SameSite=Lax`, and HTTPS-conditional `Secure` cookie attributes.
   - Added 2-hour idle session timeout and `Cache-Control: no-store, no-cache, must-revalidate, max-age=0` headers in `require_local_auth()`.
   - Implemented SQLite-backed `rate_limits` helpers and login brute-force throttling in `authenticate_local_user()`.
3. `includes/auth_footer.php`
   - Added `pageshow` (`event.persisted`) reload guard to prevent stale BFCache rendering after logout.
4. `new_order.php`, `massorder.php`, `api/v2.php`
   - Switched balance deductions to `BEGIN IMMEDIATE` + atomic conditional `UPDATE users SET balance = ROUND(balance - :c, 4) WHERE id = :uid AND balance >= :c` (`rowCount() === 1`).
   - Added API v2 invalid-key rate limiting (`HTTP 429`), prevented canceling `Completed`/`Canceled` orders, capped mass-order lines at `100`, and removed raw exception message output in `new_order.php`.
5. `tickets.php`
   - Added `finfo_file(FILEINFO_MIME_TYPE)` MIME-to-extension validation on ticket attachments and explicit error feedback on invalid uploads.
6. `addfunds.php`, `account.php`, `resetpassword.php`, `config/app.php`
   - Added finite/range bounds (`$0.01`–`$100,000`) and error-disclosure removal in `addfunds.php`.
   - Enforced 6-digit numeric regex on `2fa_approve` and `session_regenerate_id(true)` on password change in `account.php`.
   - Added rate limiting and localhost-only guard for dev reset links in `resetpassword.php`.
   - Validated `HTTP_HOST` and `X-Forwarded-Proto` in `config/app.php`.
