# Website Audit — Adytasia.net

## 1. Audit Scope & Inspection Status

- **Target**: `https://adytasia.net/`
- **Inspection Methods Used**:
  1. Direct HTTP inspection (`curl.exe`) of all public routes discovered in navigation, footer, `sitemap.xml`, and `robots.txt`.
  2. Visual reference inspection of user-supplied `adytasia.net_.png` and `sign.png`.
  3. Local inspection of recovered CSS/JS bundles and all 29+ public CDN assets.
- **Authenticated Chrome Session Limitation**:
  - Attempted to connect via `browser` subagent (`mcp_chrome_devtools_list_pages`).
  - **Blocked**: Chrome remote debugging is not enabled on the host (`Could not find DevToolsActivePort for chrome at C:\Users\anmol\AppData\Local\Google\Chrome\User Data\DevToolsActivePort`).
  - **Impact**: Logged-in dashboard routes, private order forms, wallet/deposit pages, ticket history, and account settings pages could not be inspected and are explicitly marked as unverified/unavailable rather than fabricated.

## 2. Public Platform Findings

- The live site runs on **Nginx + PHP** (PerfectPanel platform, Theme 22, Yii2-style `_csrf` & `PHPSESSID` cookies).
- `sitemap.xml` lists **11 public URLs**:
  - `/` (Sign in + 17-block landing page)
  - `/signup` (Registration)
  - `/resetpassword` (Password reset)
  - `/services` (Full 83-category, 791-service catalogue)
  - `/contact-us` (WhatsApp, Call Support `+91 8302405949`, email/support info)
  - `/blog` (Blog listing)
  - `/blog/blog-world` (Blog post: *SMM Panel Kya Hai? Confused? Your Easy Guide to Social Media Growth in India!*)
  - `/about-us`
  - `/terms`
  - `/privacy-policy`
  - `/refund-policy`
- Additional public route linked/referenced in `robots.txt`: `/api` (API v2 documentation).
