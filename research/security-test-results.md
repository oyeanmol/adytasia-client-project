# FameGrowHub — Security & Regression Test Results

## 1. Automated Security Verification (`43 / 43` Passed, `0` Failed)

Executed inside `adytasia-php-1` against live `http://nginx/` after restarting `adytasia-nginx-1`:

- **PHP Syntax Lint**: `36` PHP files checked, `0` errors.
- **Sensitive Path Exposure (`HTTP 404`)**: `/database/adytasia.sqlite`, `/database/schema.sql`, `/database/seed_catalogue.json`, `/config/app.php`, `/includes/db.php`, `/research/famegrowhub-redesign-report.md`, `/docker/nginx.render.conf.template` all returned `404`.
- **HTTP Security Headers & Session Cookies**: Verified `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Content-Security-Policy: frame-ancestors 'self';`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, `Set-Cookie` (`HttpOnly`, `SameSite=Lax`), and `Cache-Control: no-store` on authenticated `/orders`.
- **Authentication, CSRF & Rate Limiting**: Unauthenticated `/new-order`, `/orders`, `/addfunds`, `/transactions`, `/tickets`, `/account`, `/updates` returned `302`; `/api` leaked no API keys; invalid CSRF rejected on login; 10 failed logins triggered rate-limit block; `/logout` invalidated session.
- **IDOR & API v2**: Cross-user order `status` (`404`), cross-user order `cancel`, cross-user ticket view (`/tickets?id=...`), and oversized balance order (`400`) were all blocked.
- **XSS, SQLi & Upload Security**: `<script>alert(1)</script>` escaped in `/orders` and `/tickets`; SQLi probes on `/services/get-service-description/...` (`404`) and `/orders?search=...` produced no SQL errors; fake `.png` containing `<?php echo "pwn"; ?>` was rejected by `tickets.php` MIME validation.
- **Financial Integrity**: Negative deposit rejected; `$10.00` simulated deposit credited; duplicate UTR rejected.

## 2. Functional Regression (`34 / 34` Passed, `0` Failed)

- `19 / 19` public routes and FameGrowHub CSS/image/SVG assets returned `HTTP 200` with `0` PHP warnings/errors.
- `POST /signup` (`200`), `POST /` login (`302`), and `14 / 14` authenticated routes (`/`, `/new-order`, `/services`, `/services/get-service-description/3893`, `/orders`, `/addfunds`, `/transactions`, `/tickets`, `/affiliates`, `/child-panel`, `/massorder`, `/account`, `/api`, `/updates`) returned `HTTP 200` with `0` failures.

## 3. Tests Not Performed

- Live OWASP ZAP active scan, multi-process concurrent HTTP stress test, and Firefox/Safari browser execution were not run in this environment.
- All temporary test records created during verification were cleaned up, preserving existing database records (`oyeanmol`, `82` categories, `709` services, `100` updates).
