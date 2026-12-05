# FameGrowHub — Admin Panel & Regression Test Results

## 1. Admin Security & Module Suite (`51 / 51` Passed, `0` Failed)

| Test Case | Expected Outcome | Actual Result |
|---|---|---|
| PHP syntax lint (`68` files) | `0` syntax errors | **PASS** (`0` errors) |
| Initial `admin_users` count | `0` rows (no default credentials) | **PASS** (`0` rows) |
| Direct HTTP to `/admin/includes/*` & `/scripts/*` | `HTTP 404` | **PASS** (`404`) |
| Unauthenticated access to all `12` `/admin/*` routes | `HTTP 302` redirect to `/admin/login.php` | **PASS** (`302` on all 12) |
| Admin login while unprovisioned | Denied (`Invalid username or password`) | **PASS** |
| Customer session accessing `/admin/dashboard.php` | Denied (`HTTP 302`) | **PASS** |
| Admin login invalid CSRF / wrong password | Rejected | **PASS** |
| Valid admin login + cookie isolation | `302`, `FGH_ADMIN_SESSID` (`HttpOnly`, `path=/admin`) | **PASS** |
| Admin session accessing customer `/new-order` | Denied (`HTTP 302`) | **PASS** |
| All `17` admin routes authenticated render | `HTTP 200`, `Cache-Control: no-store`, `0` PHP errors | **PASS** (`17 / 17`) |
| Wallet adjustment missing reason / overdraft / duplicate nonce | Rejected; balance unchanged | **PASS** |
| Wallet atomic credit (`+$25.00`) & debit (`-$5.00`) | Exact balance (`$20.00`), ledger & audit log written | **PASS** |
| User suspension enforcement | Customer session kicked (`302`), API v2 blocked (`403`) | **PASS** |
| Admin logout & disabled admin rejection | Session invalidated (`302`), disabled account rejected | **PASS** |
| Ephemeral test cleanup | `admin_users` restored to `0` rows | **PASS** (`0` rows) |

## 2. Customer Functional & Security Regression

- **Customer Functional QA (`qa.php`)**: `34 / 34` public, asset, auth, and authenticated routes passed (`0` failures).
- **Customer Security QA (`security_qa.php`)**: `43 / 43` security assertions passed (`0` failures).
