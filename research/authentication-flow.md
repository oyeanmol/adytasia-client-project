# Authentication Flow — Adytasia.net

## 1. Observed Public Auth Endpoints

1. **Sign In (`/` — `#block_41`)**
   - Method: `POST /`
   - Fields: `LoginForm[username]` (`text`), `LoginForm[password]` (`password`), `_csrf` (`hidden`)
   - Links: `/resetpassword` (*Forgot password?*), `/signup` (*Sign up*)
2. **Sign Up (`/signup` — `#block_105` + `#block_53`)**
   - Notice banner (`#block_105`): *"🚫Don't use SPACE in user name else you will not be able to SIGNUP"*
   - Method: `POST`
   - Fields: `RegistrationForm[login]` (`text`, required), `RegistrationForm[email]` (`email`, required), `RegistrationForm[whatsapp]` (`text`, optional), `RegistrationForm[password]` (`password`, required), `RegistrationForm[password_again]` (`password`, required), `_csrf` (`hidden`)
   - Captcha config (`window.modules.captcha_config`): `captcha_required: false`, `g-recaptcha` / `altcha` supported by theme JS, `trusted_email_domains` list.
3. **Password Reset (`/resetpassword` — `#block_62`)**
   - Method: `POST`
   - Fields: `ResetPasswordForm[email]` (`email`), `_csrf` (`hidden`)
4. **2FA & Email Confirmation**
   - Routes `/2fa` and `/confirm_signup` appear in `robots.txt` `Disallow` rules; exact UI could not be inspected without an active authenticated/registration flow.

## 2. Local Reconstruction Design

- Local PHP authentication uses a local JSON/SQLite-backed user store in `data/users.json` (gitignored/local dev only) with `password_hash(..., PASSWORD_DEFAULT)` and `password_verify(...)`, PHP `$_SESSION` management, and CSRF verification.
- Never connects to the live production database or stores plaintext passwords.
