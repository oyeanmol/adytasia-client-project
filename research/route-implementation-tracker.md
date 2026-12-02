# Route Implementation Tracker — Adytasia.net

Allowed statuses: `Implemented`, `Runtime Tested`, `Functionally Tested`, `Visually Verified`, `Failed`, `Blocked`, `Not Tested`.

| Route ID | Route | HTTP Status | Browser Rendering | Authentication | Functional Test | DB Persistence | Visual Comparison | Final Status |
|---|---|---|---|---|---|---|---|---|
| R01 | `/` (Public) | `200` | `PASS` (0 broken imgs, 117 fonts) | Public | `PASS` (Signin + CSRF) | `PASS` (`users`) | `PASS` (`local-qa/public-home.png`) | `Visually Verified` |
| R02 | `/signup` | `200` | `PASS` (0 broken imgs) | Public | `PASS` (CSRF + validation + create) | `PASS` (`users`) | `PASS` (`local-qa/public-signup.png`) | `Visually Verified` |
| R03 | `/login` | `200` | `PASS` | Public | `PASS` | `PASS` | — | `Runtime Tested` |
| R04 | `/register` | `200` | `PASS` | Public | `PASS` | `PASS` | — | `Runtime Tested` |
| R05 | `/resetpassword` | `200` | `PASS` | Public | `PASS` (token + update) | `PASS` (`password_resets`) | — | `Functionally Tested` |
| R06 | `/services` | `200` | `PASS` (0 broken imgs) | Public / Auth | `PASS` (82 cats / 709 svcs) | `PASS` (`services`) | `PASS` (`local-qa/public-services.png`, `services-auth.png`) | `Visually Verified` |
| R07 | `/contact-us` | `200` | `PASS` | Public | `PASS` (static) | N/A | — | `Runtime Tested` |
| R08 | `/blog` | `200` | `PASS` | Public | `PASS` (static) | N/A | — | `Runtime Tested` |
| R09 | `/blog/blog-world` | `200` | `PASS` | Public | `PASS` (static) | N/A | — | `Runtime Tested` |
| R10 | `/about-us` | `200` | `PASS` | Public | `PASS` (static) | N/A | — | `Runtime Tested` |
| R11 | `/terms` | `200` | `PASS` | Public | `PASS` (static) | N/A | — | `Runtime Tested` |
| R12 | `/privacy-policy` | `200` | `PASS` | Public | `PASS` (static) | N/A | — | `Runtime Tested` |
| R13 | `/refund-policy` | `200` | `PASS` | Public | `PASS` (static) | N/A | — | `Runtime Tested` |
| R14 | `/api` | `200` | `PASS` | Public / Auth | `PASS` | N/A | `PASS` (`local-qa/api-auth.png`) | `Visually Verified` |
| R15 | `/api/v2` | `200` (POST) | N/A (JSON) | API Key | `PASS` (`balance`, `services`, `add`, `status`) | `PASS` (`orders`, `transactions`) | N/A | `Functionally Tested` |
| R16 | `/` (Auth `New order`) | `200` | `PASS` (0 broken imgs) | `302 -> /` when logged out | `PASS` (order creation + charge) | `PASS` (`orders`, `users`) | `PASS` (`local-qa/dashboard-new-order.png`) | `Visually Verified` |
| R17 | `/updates` | `200` | `PASS` | `302 -> /` when logged out | `PASS` (search) | `PASS` (`service_updates`) | `PASS` (`local-qa/updates.png`) | `Visually Verified` |
| R18 | `/orders` (+ 6 status tabs) | `200` | `PASS` | `302 -> /` when logged out | `PASS` (history + `Pending` filter) | `PASS` (`orders`) | `PASS` (`local-qa/orders.png`) | `Visually Verified` |
| R19 | `/addfunds` | `200` | `PASS` (0 broken imgs) | `302 -> /` when logged out | `PASS` (deposit + dup-UTR guard) | `PASS` (`transactions`, `users`) | `PASS` (`local-qa/addfunds.png`) | `Visually Verified` |
| R20 | `/affiliates` | `200` | `PASS` | `302 -> /` when logged out | `PASS` | `PASS` (`affiliate_stats`) | `PASS` (`local-qa/affiliates.png`) | `Visually Verified` |
| R21 | `/child-panel` | `200` | `PASS` | `302 -> /` when logged out | `PASS` (`$25/mo` simulation) | `PASS` (`child_panels`) | `PASS` (`local-qa/child-panel.png`) | `Visually Verified` |
| R22 | `/tickets` | `200` | `PASS` | `302 -> /` when logged out | `PASS` (create + reply) | `PASS` (`tickets`, `ticket_messages`) | `PASS` (`local-qa/tickets.png`) | `Visually Verified` |
| R23 | `/massorder` | `200` | `PASS` | `302 -> /` when logged out | `PASS` (batch order) | `PASS` (`orders`, `transactions`) | `PASS` (`local-qa/massorder.png`) | `Visually Verified` |
| R24 | `/account` | `200` | `PASS` | `302 -> /` when logged out | `PASS` (API key + password) | `PASS` (`users`) | `PASS` (`local-qa/account.png`) | `Visually Verified` |
| R25 | `/account/2fa/*`, `/account/newkey`, `/change-email` | `200` | `PASS` | `302 -> /` when logged out | `PASS` (`newkey` tested) | `PASS` (`users`) | — | `Functionally Tested` |
| R26 | `/logout` | `302` | N/A | Redirects to `/` | `PASS` (destroys session) | N/A | N/A | `Functionally Tested` |
| R27 | `/confirm_signup` | — | — | — | — | — | — | `Blocked` |
