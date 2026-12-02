# Dashboard Analysis — Adytasia.net (Verified via Chrome CDP)

## 1. Authenticated Layout (`body.body-internal`)

- **Navigation Block (`#block_51`)**: Private sidebar + top utility bar with logo `z861dlyhpj8p4bzp.png` (2400 × 522).
- **Sidebar / Navigation Links**:
  1. `NEW ORDER` (`/`)
  2. `Join WHATSAPP Community` (`https://chat.whatsapp.com/DuI1TiM8VryBQJt3MLA4JB`)
  3. `SERVICES & UPDATES` (`/updates`)
  4. `ALL SERVICES` (`/services`)
  5. `YOUR ORDERS` (`/orders`)
  6. `ADD FUNDS` (`/addfunds`)
  7. `API` (`/api`)
  8. `EARN 5% COMMISSION` (`/affiliates`)
  9. `CREATE OWN PANEL` (`/child-panel`)
  10. `TICKETS` (`/tickets`)
  11. `MASS ORDER` (`/massorder`)
- **Account & Currency Controls**:
  - Currency switcher dropdown: `USD $`, `BDT ৳`, `EUR €`, `INR ₹`, `PKR Rs`
  - `Account` (`/account`)
  - `Logout` (`/logout`)

## 2. Dashboard / New Order (`/` — `dashboard-new-order.png`)

- **Blocks**: `#block_51`, `#block_115`, `#block_284`, `#block_69`
- **Order Form (`POST /`)**:
  - `OrderForm[category]` (`#orderform-category`), `OrderForm[service]` (`#orderform-service`)
  - Dynamic service-type fields: `OrderForm[link]`, `OrderForm[quantity]`, `OrderForm[user_name]`, `OrderForm[keywords]`, `OrderForm[comment]`, `OrderForm[mentionUsernames]`, `OrderForm[usernames]`, `OrderForm[usernames_custom]`, `OrderForm[username]`, `OrderForm[mediaUrl]`, `OrderForm[hashtag]`, `OrderForm[hashtags]`, `OrderForm[check]`, `OrderForm[runs]`, `OrderForm[interval]`, `OrderForm[total_quantity]`, `OrderForm[answer_number]`, `OrderForm[email]`, `OrderForm[groups]`, `OrderForm[country]`, `OrderForm[device]`, `OrderForm[type_of_traffic]`, `OrderForm[google_keyword]`, `OrderForm[referring_url]`
  - Read-only outputs: `#field-orderform-fields-average_time`, `#charge`

## 3. Other Inspected Authenticated Views

- **`/updates` (`#block_45`)**: Search form (`GET /updates?search=`) + 100-row table (`Service`, `Date`, `Update`).
- **`/affiliates` (`#block_156`, `#block_58`, `#block_55`)**: 3 tables (`Referral link` / `Commission rate` / `Minimum payout`; `Visits` / `Registrations` / `Referrals` / `Conversion rate` / `Total earnings` / `Available earnings`; `Payout date` / `Payout amount` / `Payout status`).
- **`/child-panel` (`#block_157`–`#block_160`, `#block_68`)**: \$25/month Child Panel order form (`CreateOrderForm[domain]`, `currency`, `username`, `password`, `password_confirm`, `Price per month`).
- **`/account` (`#block_56`)**: 7 forms — Language (`SettingsFrom[lang]`), Change Password (`current_password`, `password`, `confirm_password`), Two-Factor Auth (`/account/2fa/generate`, `/account/2fa/approve`), Timezone (`SettingsFrom[timezone]`), API Key (`/account/newkey`), Change Email (`/change-email`).
- **Screenshots Saved**: `research/screenshots/dashboard-new-order.png`, `updates.png`, `orders.png`, `addfunds.png`, `affiliates.png`, `child-panel.png`, `tickets.png`, `massorder.png`, `account.png`, `services-auth.png`, `api-auth.png`.
