# Route Inventory — Adytasia.net

## 1. Public & Authentication Routes (Verified Live)

| Route | Title | Auth Required | Status | Purpose |
|---|---|---|---|---|
| `/` | The only SMM Panel with CALL SUPPORT 24/7... | No | Inspected & Reconstructed | Homepage + Login (`LoginForm`) + 17 content blocks |
| `/signup` | Sign up | No | Inspected & Reconstructed | User registration (`RegistrationForm`) |
| `/resetpassword` | Reset password | No | Inspected & Reconstructed | Password reset (`ResetPasswordForm`) |
| `/services` | Services | No | Inspected | 83-category, 791-service catalogue with search & category filter |
| `/contact-us` | Contact Adytasia | No | Inspected | Support channels (Call/WhatsApp/Email) |
| `/blog` | Blog | No | Inspected | Blog index listing |
| `/blog/blog-world` | Adytasia Blog-World | No | Inspected | Full Hinglish/English SMM guide article |
| `/about-us` | About Us | No | Inspected | Company overview & call-support USP |
| `/terms` | Terms | No | Inspected | Terms and Conditions (Updated 1 April 2025) |
| `/privacy-policy` | Privacy Policy | No | Inspected | India Data Protection Compliance (1 April 2025) |
| `/refund-policy` | Refund Policy | No | Inspected | Refund & Add Funds policy |
| `/api` | API | No | Inspected | API v2 POST/JSON documentation |

## 2. Authenticated / Internal Routes (Inferred from `robots.txt` & `/api`, Not Inspected)

| Route | Source Reference | Status |
|---|---|---|
| `/api/v2` | `/api` documentation | Server-side JSON endpoint (not public HTML) |
| `/2fa` | `robots.txt` | Inaccessible without active Chrome session |
| `/confirm_signup` | `robots.txt` | Inaccessible without active Chrome session |
| `/page?id=*` | `robots.txt` | Inaccessible without active Chrome session |
| Dashboard / Orders / Add Funds / Tickets / Account | Standard panel routes | **Blocked**: Chrome `DevToolsActivePort` unavailable |
