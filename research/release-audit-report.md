# Final Release Audit Report — Adytasia.net (Local Reconstruction)

## 1. Code, Route & Asset Audit

- **PHP Syntax**: `php -l` passed across all PHP files (`0` errors).
- **Local-Only Routing**: `0` non-canonical `https://adytasia.net` internal links/redirects remain across all PHP files.
- **Public & Authenticated Assets**: All `38` images/icons, `133` font files, `2` CSS bundles, and `5` JS bundles are localized in `assets/` with `0` broken images in Chrome CDP (`local-qa/`).
- **Research & Screenshots Preserved**: All `research/*.md` documents, `11` original CDP screenshots (`research/screenshots/`), and `14` localhost QA screenshots (`research/screenshots/local-qa/`) are preserved.

## 2. Database Cleanup & Persistence Audit (`database/adytasia.sqlite`)

- **Orphaned QA Row Cleanup**: Removed `29` orphaned QA test rows (`5` `affiliate_stats`, `2` `child_panels`, `6` `orders`, `2` `password_resets`, `4` `ticket_messages`, `2` `tickets`, `8` `transactions`) left behind by prior QA cleanup without `PRAGMA foreign_keys = ON`.
- **Preserved State**:
  - `users`: `1` legitimate row (`oyeanmol`) preserved
  - `categories`: `82` rows
  - `services`: `709` rows
  - `service_updates`: `100` rows
  - `PRAGMA foreign_key_check`: `0` violations
- **Docker Restart Persistence**: Executed `docker compose restart`; both `adytasia-nginx-1` and `adytasia-php-1` restarted cleanly, `http://localhost:8080/` returned `HTTP 200`, and SQLite retained `users=1`, `services=709`, `fk=0`.

## 3. Documented Remaining Limitations

1. **`R27` (`/confirm_signup`)**: Status remains `Blocked`. Listed in live `robots.txt` `Disallow: /confirm_signup`, but not triggered during read-only inspection of the live account; no email-confirmation UI/route was fabricated locally.
2. **SMTP / Email Delivery (`resetpassword.php`, `account.php` `/change-email`)**: No external SMTP server is configured in the local Docker stack. Password reset generates a real SHA-256 token with 1-hour expiry in `password_resets` and displays the local reset URL on-screen for local testing.
3. **Payment Gateways & Child Panel Provisioning (`addfunds.php`, `child-panel.php`)**: Live payment gateways (Bharatpe/UPI) and external child-panel provisioning APIs are not connected. Local submissions use explicitly labeled local development simulations with duplicate-UTR prevention and transactional SQLite updates.
4. **Google reCAPTCHA**: Supported server-side via `RECAPTCHA_SITE_KEY` and `RECAPTCHA_SECRET_KEY` environment variables in `config/app.php` (disabled when env vars are unset so localhost works offline).

## 4. Release Backup

- **Archive**: `C:\Downloads\adytasia-release-backup-20261203.zip` (`21,075,844` bytes, `261` files), excluding `.git`, `__pycache__`, `.docker`, `node_modules`, `*.tmp`, and `*.log`.
