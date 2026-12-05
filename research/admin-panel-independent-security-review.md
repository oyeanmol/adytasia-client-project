# FameGrowHub — Independent Admin Panel Security Review

## 1. Provisioning Readiness Decision

**Status: APPROVED FOR SUPER ADMIN PROVISIONING (with 2 Low-Severity Hardening Recommendations)**

No **Critical**, **High**, or **Medium** vulnerabilities were found in the Admin Panel (`admin/` + `scripts/create_super_admin.php`). Session isolation (`FGH_ADMIN_SESSID` scoped to `/admin`), server-side authorization (`admin_require_auth()` on `20/20` protected pages), CSRF protection (`admin_verify_csrf()` on `14/14` POST handlers), atomic financial transactions (`BEGIN IMMEDIATE`), audit log immutability, and CLI-only Super Admin provisioning are properly implemented. `admin_users` remains at `0` rows.

---

## 2. Findings by Severity

### LOW

#### ADM-01: GET-Based Admin Logout Vulnerable to Logout CSRF
- **Affected Files**: `admin/logout.php` (`L1-L6`), `admin/includes/admin_header.php` (`L35-L37`)
- **Evidence**: `admin/logout.php` destroys `FGH_ADMIN_SESSID` on any `GET` request without verifying a CSRF token; `admin_header.php` links to `/admin/logout.php` via `<a href>`.
- **Exploitability**: Low. An attacker could force an authenticated admin to log out by embedding `<img src="https://<host>/admin/logout.php">` on an external page. Cannot steal data or escalate privileges.
- **Recommended Remediation**: Convert the logout link in `admin_header.php` to a `POST` form with `admin_csrf_field()` and enforce `$_SERVER['REQUEST_METHOD'] === 'POST'` + `admin_verify_csrf()` in `admin/logout.php`.

#### ADM-02: Per-Username-Only Rate Limiting on Admin Login
- **Affected File**: `admin/includes/admin_auth.php` (`L73`)
- **Evidence**: `$bucket = 'admin_login:' . $ip . ':' . strtolower($username);` throttles after `8` failed attempts per IP+username pair, but does not enforce a global per-IP cap across different guessed usernames.
- **Exploitability**: Low (especially since only a single `super_admin` exists, and on Render Free `REMOTE_ADDR` may reflect the reverse proxy).
- **Recommended Remediation**: Add a secondary per-IP bucket (`admin_login_ip:<ip>`, e.g., `20` attempts / 15 min).

### INFORMATIONAL

#### ADM-03: `$usrSeries` Queried on Dashboard Without Dedicated Chart Canvas
- **Affected File**: `admin/dashboard.php` (`L30-L32`, `L111`)
- **Evidence**: `$usrSeries` is queried and checked in `empty($statusDist) && empty($usrSeries)`, while the Chart.js script renders `chartOrdersRev` (`$ordSeries`) and `chartStatusDist` (`$statusDist`). User registration trends are rendered in `admin/analytics/index.php`.

#### ADM-04: `app_settings` Flags Not Yet Enforced in Public Customer Templates
- **Affected File**: `admin/settings/index.php`
- **Evidence**: `maintenance_mode` and `registration_enabled` persist cleanly in `app_settings`, but customer `index.php` and `signup.php` do not yet read those flags.

---

## 3. Verification Summary Across Review Areas

1. **Authentication & Session Isolation**: **VERIFIED**
   - `admin_auth.php` (`L20-L30`) configures `session_name('FGH_ADMIN_SESSID')`, `path=/admin`, `httponly=true`, `samesite=Lax`, `secure=$isHttps`, `session.use_strict_mode=1`, `session_regenerate_id(true)` (`L106`), and 1-hour idle timeout (`L125`).
   - Verified via HTTP that customer `PHPSESSID` cannot access `/admin/dashboard.php` (`302`), and `FGH_ADMIN_SESSID` cannot access customer `/new-order` (`302`).
2. **Authorization & Direct URL Access**: **VERIFIED**
   - Automated scan of all `23` files under `admin/` confirmed `20/20` protected pages call `admin_require_auth()` and `14/14` POST handlers call `admin_verify_csrf()`.
   - `/admin/includes/*` and `/scripts/create_super_admin.php` return `HTTP 404` over Nginx.
3. **Financial Integrity**: **VERIFIED**
   - `admin/orders/view.php` (`L41-L82`) and `admin/transactions/adjustment.php` (`L32-L81`) use `$pdo->exec('BEGIN IMMEDIATE')`, conditional `UPDATE ... WHERE balance >= :amt`, duplicate-reference / single-use nonce checks, mandatory reason validation, rollback on failure, and `admin_activity_logs` recording.
   - Added and passed `7 / 7` tests in `admin_sec_extra.php`: `Completed` order cancel/refund rejected, `Pending` order cancel & `$3.25` atomic refund succeeded, duplicate refund rejected, invalid order ID handled safely (`302`).
4. **Provisioning Script (`scripts/create_super_admin.php`)**: **VERIFIED**
   - Enforces `PHP_SAPI === 'cli'` (`L7-L10`), checks `admin_users` count === 0 (`L34-L38`), prompts password silently (`stty -echo` verified present at `/bin/stty` in Docker; `Read-Host -AsSecureString` on Windows), uses `password_hash(..., PASSWORD_DEFAULT)` (`L66`), contains zero default credentials, and was not executed.
5. **Database & Audit Logs**: **VERIFIED**
   - Zero `UPDATE` or `DELETE` statements on `admin_activity_logs` across all `23` admin PHP files.
6. **Dashboard & Business Logic**: **VERIFIED**
   - All `12` KPI queries in `admin/dashboard.php` use actual SQLite counts/sums; Revenue explicitly excludes `Canceled`/`Cancelled` orders and is separate from `Total Wallet Balance`.
7. **Existing 51 QA Tests & New Tests**:
   - Original `51 / 51` Admin QA tests exercised real HTTP endpoints inside Docker with ephemeral test accounts (no mocks) and cleaned up all test rows, leaving `admin_users = 0`.
   - Supplemented with `7 / 7` additional endpoint security tests (`admin_sec_extra.php`) covering order cancellation/refunds, duplicate refunds, and invalid order IDs.

---

## 4. Test Coverage Gaps

- **Unauthenticated Chrome UI Inspection**: **NOT TESTED** — Existing Chrome session remote debugging (`DevToolsActivePort`) was unavailable; per instructions, no new Chrome profile was launched.
- **Authenticated Admin Browser UI**: **NOT TESTED** in Chrome because no Super Admin account has been provisioned yet.
- **Concurrent Multi-Process HTTP Stress Test**: Not executed against `adjustment.php` or `orders/view.php` (atomic `BEGIN IMMEDIATE` verified by code inspection and sequential HTTP tests).
