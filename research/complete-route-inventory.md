# Complete A–Z Route Inventory — Adytasia.net

## Route Discovery Summary

- **Inspection Mode**: Public HTTP crawl + Authenticated Chrome DevTools Protocol (`http://127.0.0.1:9222`, read-only)
- **Public Routes**: 14 discovered & inspected
- **Authenticated Routes**: 18 discovered & inspected (`10` primary views + `6` order status tabs + `4` account POST endpoints + `/logout`)

| Route ID | Original URL | Local URL | Page Name | Route Type | Authentication | Parent Route | Discovery Source | UI Inspection | Backend Inspection | Implementation Status | Testing Status |
|---|---|---|---|---|---|---|---|---|---|---|---|
| R01 | `https://adytasia.net/` | `http://localhost:8080/` | Homepage / Sign In (Public) | Static/Dynamic | Public | — | `sitemap.xml`, Navbar | Complete | Partial | Complete | Not tested |
| R02 | `https://adytasia.net/signup` | `http://localhost:8080/signup` | Sign Up | Dynamic | Public | R01 | `sitemap.xml`, Navbar | Complete | Partial | Complete | Not tested |
| R03 | `https://adytasia.net/login` | `http://localhost:8080/login` | Login (Alias) | Dynamic | Public | R01 | Fallback route | Complete | Partial | Complete | Not tested |
| R04 | `https://adytasia.net/register` | `http://localhost:8080/register` | Register (Alias) | Dynamic | Public | R02 | Fallback route | Complete | Partial | Complete | Not tested |
| R05 | `https://adytasia.net/resetpassword` | `http://localhost:8080/resetpassword` | Reset Password | Dynamic | Public | R01 | `sitemap.xml`, Login form | Complete | Partial | Complete | Not tested |
| R06 | `https://adytasia.net/services` | `http://localhost:8080/services` | Services (Public & Auth) | Static/Dynamic | Public / Auth | R01 | `sitemap.xml`, Sidebar | Complete | Partial | Complete | Not tested |
| R07 | `https://adytasia.net/contact-us` | `http://localhost:8080/contact-us` | Contact Adytasia | Static | Public | R01 | `sitemap.xml`, Navbar | Complete | Unknown | Complete | Not tested |
| R08 | `https://adytasia.net/blog` | `http://localhost:8080/blog` | Blog | Static | Public | R01 | `sitemap.xml`, Navbar | Complete | Unknown | Complete | Not tested |
| R09 | `https://adytasia.net/blog/blog-world` | `http://localhost:8080/blog/blog-world` | Adytasia Blog-World | Static | Public | R08 | `sitemap.xml`, Blog card | Complete | Unknown | Complete | Not tested |
| R10 | `https://adytasia.net/about-us` | `http://localhost:8080/about-us` | About Us | Static | Public | R01 | `sitemap.xml` | Complete | Unknown | Complete | Not tested |
| R11 | `https://adytasia.net/terms` | `http://localhost:8080/terms` | Terms | Static | Public | R01 | `sitemap.xml`, Footer | Complete | Unknown | Complete | Not tested |
| R12 | `https://adytasia.net/privacy-policy` | `http://localhost:8080/privacy-policy` | Privacy Policy | Static | Public | R01 | `sitemap.xml` | Complete | Unknown | Complete | Not tested |
| R13 | `https://adytasia.net/refund-policy` | `http://localhost:8080/refund-policy` | Refund Policy | Static | Public | R01 | `sitemap.xml`, Footer | Complete | Unknown | Complete | Not tested |
| R14 | `https://adytasia.net/api` | `http://localhost:8080/api` | API Docs | Static | Public / Auth | R01 | `robots.txt`, Sidebar | Complete | Partial | Complete | Not tested |
| R15 | `https://adytasia.net/api/v2` | `http://localhost:8080/api/v2` | API v2 Endpoint | API (JSON) | API Key | R14 | `/api` documentation | Complete | Partial | Complete | Not tested |
| R16 | `https://adytasia.net/` (Auth) | `http://localhost:8080/` | New Order (Dashboard) | Dynamic | Authenticated | — | Chrome CDP Session | Complete | Partial | Missing | Not tested |
| R17 | `https://adytasia.net/updates` | — | Services & Updates | Dynamic | Authenticated | R16 | Sidebar (`#block_51`) | Complete | Partial | Missing | Not tested |
| R18 | `https://adytasia.net/orders` (+ `/pending`, `/inprogress`, `/completed`, `/partial`, `/processing`, `/canceled`) | — | Your Orders | Dynamic | Authenticated | R16 | Sidebar (`#block_51`) | Complete | Partial | Missing | Not tested |
| R19 | `https://adytasia.net/addfunds` | — | Add Funds | Dynamic | Authenticated | R16 | Sidebar (`#block_51`) | Complete | Partial | Missing | Not tested |
| R20 | `https://adytasia.net/affiliates` | — | Affiliates (Earn 5% Commission) | Dynamic | Authenticated | R16 | Sidebar (`#block_51`) | Complete | Partial | Missing | Not tested |
| R21 | `https://adytasia.net/child-panel` | — | Child Panel (Create Own Panel) | Dynamic | Authenticated | R16 | Sidebar (`#block_51`) | Complete | Partial | Missing | Not tested |
| R22 | `https://adytasia.net/tickets` | — | Tickets | Dynamic | Authenticated | R16 | Sidebar (`#block_51`) | Complete | Partial | Missing | Not tested |
| R23 | `https://adytasia.net/massorder` | — | Mass Order | Dynamic | Authenticated | R16 | Sidebar (`#block_51`) | Complete | Partial | Missing | Not tested |
| R24 | `https://adytasia.net/account` | — | Account Settings | Dynamic | Authenticated | R16 | Sidebar (`#block_51`) | Complete | Partial | Missing | Not tested |
| R25 | `https://adytasia.net/account/2fa/generate`, `/account/2fa/approve`, `/account/newkey`, `/change-email` | — | Account Security & Key Actions | POST Action | Authenticated | R24 | `/account` forms | Complete | Partial | Missing | Not tested |
| R26 | `https://adytasia.net/logout` | `http://localhost:8080/logout` | Logout | Dynamic | Authenticated | R16 | Sidebar (`#block_51`) | Complete | Partial | Complete | Not tested |
| R27 | `https://adytasia.net/confirm_signup` | — | Confirm Signup | Dynamic | Public/Token | R02 | `robots.txt` | Not inspected | Unknown | Missing | Blocked |
