# Technology Stack — Adytasia.net

## Verified Live Stack

- **Web Server**: `nginx` (observed in HTTP `Server: nginx` header)
- **Backend**: PHP (`PHPSESSID` cookie, Yii2-style `_csrf` & `guest_user_first_visit` cookies)
- **Security Headers**:
  - `X-Frame-Options: sameorigin`
  - `Content-Security-Policy: frame-ancestors 'self'`
  - `Permissions-Policy: camera=(), usb=()`
  - `Strict-Transport-Security: max-age=31536000`
- **Frontend CSS**:
  - `m0naujb08qy393ux.css` (365,844 B) — Bootstrap 4.6.2, Bulma utilities, Font Awesome 5 Pro, Slick styles
  - `niu2apj536dtr3s2.css` (282,431 B) — Theme 22 custom properties, `@font-face` for Poppins & Barlow, responsive rules (`600px`, `768px`, `991px`, `992px`, `1100px`)
- **Frontend JS**:
  - `k7aqgrzyag7hl2h8.js` (347,023 B)
  - `1wch7enqkklzt9md.js` (948,712 B) — Webpack bundle (jQuery 3.7.1, Bootstrap, Slick, core-js, Lodash/Underscore)
  - `yufjhdcmgd0ileln.js` (262,438 B)
  - `scoliasnik6obmj7.js` (0 B)
- **Third-Party Integrations**:
  - Google Analytics (`G-CVCHS7Y6ZL`)
  - Getsitecontrol (`//l.getsitecontrol.com/g4dqn08w.js`)
  - WhatsApp floating widget (`https://api.whatsapp.com/send?phone=918302405949`)
- **Fonts**:
  - Primary: `Poppins, "Poppins Fallback Arial", "Poppins Fallback Roboto", sans-serif`
  - Secondary: `Barlow, "Barlow Fallback Arial", "Barlow Fallback Roboto", sans-serif`
- **Authenticated Dashboard Stack**: Unknown — could not be inspected because Chrome remote debugging (`DevToolsActivePort`) was not active.
