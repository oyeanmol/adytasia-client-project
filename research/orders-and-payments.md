# Orders and Payments — Adytasia.net (Verified via Chrome CDP)

## 1. Orders (`/orders` — `#block_44`)

- **Status Tabs**: `All` (`/orders`), `Pending` (`/orders/pending`), `In progress` (`/orders/inprogress`), `Completed` (`/orders/completed`), `Partial` (`/orders/partial`), `Processing` (`/orders/processing`), `Canceled` (`/orders/canceled`).
- **Search**: `GET /orders?search=`.
- **Table Columns**: `ID`, `Date`, `Link`, `Charge`, `Start count`, `Quantity`, `Service`, `Status`, `Remains`.

## 2. Mass Order (`/massorder` — `#block_49`)

- **Form**: `POST /massorder` with `MassOrderForm[orders]` (`#links`, label: *"One order per line in format"*).

## 3. Add Funds / Wallet (`/addfunds` — `#block_121`, `#block_50`, `#block_125`, `#block_328`, `#block_46`)

- **Promotional Notice**: *"YOU CAN GET 10% FLAT BONUS ON 25k+ INR through MANUAL PAYMENTS"* (with WhatsApp manual payment instructions & `m77i77ow8ubhdf9u.png`).
- **Deposit Form (`POST`)**:
  - `AddFoundsForm[type]` (`#method` — Method)
  - `AddFoundsForm[fields][transaction_id]` (`#field-transaction_id` — UTR ID)
  - `AddFoundsForm[amount]` (`#amount` — Amount)
- **Payment History Table**: `ID`, `Date`, `Method`, `Amount`, action column.

## 4. API v2 (`/api` & `/api/v2`)

- **Endpoint**: `POST /api/v2` (JSON) — `services`, `add`, `status`, `refill`, `refill_status`, `cancel`, `balance`.
