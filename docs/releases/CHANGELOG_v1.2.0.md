# Changelog — Portfolio Studio v1.2.0

> **Enterprise Security Hardening & Full Responsive Overhaul**  
> **Release Date:** October 02, 2026 &bull; **Tag:** [`v1.2.0`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.2.0) &bull; **Companion Docs:** [`README_v1.2.0.md`](README_v1.2.0.md)

---

## Release Metadata

| Field | Value |
| :--- | :--- |
| **Version** | `v1.2.0` |
| **Release Name** | Enterprise Security Hardening & Full Responsive Overhaul |
| **Release Date** | October 02, 2026 |
| **Reference Commit** | `#3a1d133` |
| **Status** | Stable Release (Superseded by [`v1.3.0 (LTS)`](CHANGELOG_v1.3.0.md)) |
| **Archives** | [`.zip`](../../public/releases/v1.2.0.zip) &bull; [`.tar.gz`](https://github.com/abdullahalahsan777-hub/Portfolio/archive/refs/tags/v1.2.0.tar.gz) |

---

## Added
- **Root Gateway `.htaccess` Security Policy**:
  - Blocked unauthorized direct HTTP requests targeting `.env`, `.git`, `composer.json`, `composer.lock`, and internal application directories (`app`, `bootstrap`, `config`, `database`, `resources`, `routes`, `storage`, `tests`).
- **Upload Execution Prohibition & Extension Blacklist**:
  - Added hardened `.htaccess` policies in `public/uploads/` and `storage/app/public/` disabling PHP engine execution (`php_flag engine off`) and denying `.php`, `.phtml`, `.phar`, `.sh`, and `.exe` uploads.
  - Added second-layer extension blacklist guard in `uploadFile()` inside `app/Helpers/Helper.php`.
- **`SecurityHeadersMiddleware`**:
  - Applied `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `X-XSS-Protection`, `Referrer-Policy: strict-origin-when-cross-origin`, and `Permissions-Policy` on web responses.
- **Public Route Rate-Limiting Throttles**:
  - Enforced per-minute throttling across public contact inquiries (`15/min`), newsletter subscriptions (`15/min`), login (`10/min`), registration (`10/min`), and password resets (`5/min`).
- **Software Version Control Center (`/admin/versions`)**:
  - Launched Admin Version Control & Releases hub (`VersionController`) enabling changelog auditing and direct `.zip`/`.tar.gz` release archive access.

## Changed & Improved
- **Pinned `100vh` Admin Sidebar**:
  - Fixed desktop admin sidebar positioning with custom thin scrollbars to eliminate vertical scroll lockouts and page overflow.
- **Universal Device Responsiveness**:
  - Refined responsive breakpoints across large monitors, laptops, tablets, and mobile phones for Admin notifications, users tables, subscribers, and log datalists.
- **SQL Injection Audit**:
  - Verified parameterized Eloquent/query builder bindings across controllers and search endpoints.

## Fixed
- **Client Browser Diagnostic Noise Suppression**:
  - Bounded frontend browser log beacon payload sizes and filtered third-party extension/ad-blocker console noise from polluting `browser.log`.

---

## Upgrade Instructions

```bash
git checkout v1.2.0
composer install
npm install && npm run build
php artisan migrate --force
php artisan optimize:clear
```

> Recommended: Upgrade directly to [`v1.3.0 (LTS)`](CHANGELOG_v1.3.0.md) via **Admin -> Version Control (`/admin/versions`)**.
