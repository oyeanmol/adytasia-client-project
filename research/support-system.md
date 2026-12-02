# Support System — Adytasia.net (Verified via Chrome CDP)

## 1. Authenticated Tickets (`/tickets` — `#block_118`, `#block_40`, `#block_66`)

- **Create Ticket Form (`POST`)**:
  - `TicketForm[subject]` (`#subject`, text)
  - `TicketForm[message]` (textarea)
  - File attachment input (`#files-input` + `#uploader-button`)
  - Submit button
- **Search & Ticket History**:
  - Search form: `GET /tickets?search=`
  - Table Columns: `ID`, `Subject`, `Status`, `Last update`

## 2. Public Support Channels

- Floating WhatsApp button (`https://api.whatsapp.com/send?phone=918302405949`) on all public & authenticated pages.
- `/contact-us` (`tel:+918302405949`, `mailto:adytasia@gmail.com`).
