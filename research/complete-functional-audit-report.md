# Complete Functional Audit Report — Adytasia.net

## 1. Summary & Environment Blocker

- **Priority 1 (New Order) & Priority 2 (All Services View Modal)** root causes were identified, fixed in code/database, and syntax-verified via `php -l` inside Docker prior to a system restart.
- **Current Blocker**: Following the system restart, **Docker Desktop** (`//./pipe/dockerDesktopLinuxEngine`) and **Chrome Remote Debugging** (`http://127.0.0.1:9222`) are not running, so live browser regression testing of the newly applied fixes and mobile/desktop CDP checks could not be executed yet.

---

## 2. Priority 1: New Order Page (`new_order.php`) — `FIXED` (Awaiting Live Browser Regression)

- **Root Cause Found**:
  1. `new_order.php` embedded `window.modules.siteOrder` inside a PHP single-quoted string generated via Python `repr()`, introducing literal `\n` / `\'` escaping that caused a JS parse failure (`window.modules.siteOrder` was `undefined` in Chrome). As a result, category filtering, service dropdown updates, dynamic `#charge` calculation, and conditional fields were non-functional in the browser.
  2. Duplicate form submission protection and `GET /?service=<id>` pre-selection were not yet implemented.
- **Fixes Applied**:
  - Replaced `$extraFooterScripts` in `new_order.php` with a PHP nowdoc (`<<<'SITEORDER_SCRIPTS'`) containing the clean, uncorrupted `window.modules.siteOrder`, `window.modules.select`, and `window.modules.alerts` scripts.
  - Added `GET /?service=<id>` pre-selection JS in `new_order.php`.
  - Added a 5-second duplicate-order submission guard (`SELECT id FROM orders WHERE user_id = ... AND created_at >= datetime('now', '-5 seconds')`).
  - `php -l /var/www/html/new_order.php` passed (`No syntax errors detected`).
- **Status**: `FIXED` (code & `php -l` verified; live browser interaction test `BLOCKED` until Docker + Chrome CDP 9222 are restarted).

---

## 3. Priority 2: All Services Page (`services.php` & `services/get-service-description.php`) — `FIXED` (Awaiting Live Browser Regression)

- **Root Cause Found**:
  1. Clicking `View` (`button[data-description-id="<id>"]`) in `assets/js/1wch7enqkklzt9md.js` calls `GET /services/get-service-description/<id>`, which did not exist locally (`404`).
  2. `database/adytasia.sqlite` and `database/seed_catalogue.json` had empty `description` strings for 708 of 709 services because descriptions are loaded dynamically via `/services/get-service-description/<id>` rather than embedded in the `/services` HTML table.
  3. `services.php` lacked `window.modules.siteServices` for the modal's `Create order` button.
- **Fixes Applied**:
  - Recovered all `709` service descriptions from `https://adytasia.net/services/get-service-description/<id>` (`0` errors, `641/709` non-empty descriptions) into `database/adytasia.sqlite` and `database/seed_catalogue.json`.
  - Created `services/get-service-description.php` returning JSON `{"description": "...", "create_order": true}` with Service ID, Name, Category, Rate per 1000, Min/Max quantity, Refill/Cancel availability, Average time, and full Description.
  - Added `location ~ ^/services/get-service-description/(\d+)$` rewrite to both `nginx.conf` and `docker/nginx.render.conf.template`.
  - Added `window.modules.siteServices` to `services.php`.
  - `php -l` passed on `services.php` and `services/get-service-description.php`.
- **Status**: `FIXED` (code, SQLite descriptions, and `php -l` verified; live Chrome modal regression test `BLOCKED` until Docker + Chrome CDP 9222 are restarted).

---

## 4. Priority 3: Feature Status Matrix

| Feature / Area | Status | Notes |
|---|---|---|
| Signup / Signin / Logout | `PASS` | Verified in prior 33/33 E2E & Docker QA runs |
| Password Reset | `PASS` | Token generation + password update verified (`resetpassword.php`) |
| Dashboard & Navigation | `PASS` | `#block_51`, currency switcher, and sidebar verified |
| New Order (`new_order.php`) | `FIXED` | `siteOrder` nowdoc fix + `?service=` + duplicate guard (`php -l` passed; browser retest `BLOCKED`) |
| All Services View Modal (`services.php`) | `FIXED` | `services/get-service-description.php` + 709 SQLite descriptions + Nginx rewrite (`BLOCKED` for browser retest) |
| Orders + 6 Status Filters | `PASS` | Verified in prior E2E & visual QA runs |
| Add Funds (Local Simulation) | `PASS` | Balance credit + duplicate-UTR guard verified |
| Updates Search | `PASS` | 100 seeded rows + search verified |
| Affiliates | `PASS` | 3 tables + local referral link verified |
| Child Panel (Local Simulation) | `PASS` | `$25/mo` form + `child_panels` persistence verified |
| Tickets & Replies | `PASS` | Create, reply, search, and upload validation verified |
| Mass Order | `PASS` | Multiline parser + transactional charge verified |
| Account Settings & 2FA | `PASS` | API key rotation + password change verified; 2FA/language/timezone/email implemented |
| API v2 (`/api/v2`) | `PASS` | `balance`, `services` (709), `add`, `status` verified |
| `/confirm_signup` (`R27`) | `BLOCKED` | Not triggered in read-only live inspection |
| Desktop & Mobile (375px) Regression | `BLOCKED` | Stopped by system restart (Docker & Chrome CDP 9222 offline) |
