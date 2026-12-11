# Changelog — Portfolio Studio v1.1.0

> **Custom Error Pages Suite, Exception Context Logging & OAuth Sign-In**  
> **Release Date:** June 01, 2026 &bull; **Tag:** [`v1.1.0`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.1.0) &bull; **Companion Docs:** [`README_v1.1.0.md`](README_v1.1.0.md)

---

## Release Metadata

| Field | Value |
| :--- | :--- |
| **Version** | `v1.1.0` |
| **Release Name** | Custom Error Pages Suite & Resilience Showcase |
| **Release Date** | June 01, 2026 |
| **Reference Commit** | `#10d47a1` |
| **Status** | Stable Release (Superseded by [`v1.3.0 (LTS)`](CHANGELOG_v1.3.0.md)) |
| **Archives** | [`.zip`](../../public/releases/v1.1.0.zip) &bull; [`.tar.gz`](https://github.com/abdullahalahsan777-hub/Portfolio/archive/refs/tags/v1.1.0.tar.gz) |

---

## Added
- **Full Custom 4xx & 5xx HTTP Error Pages Suite**:
  - Added custom dark-themed error Blade views with vector illustrations and clear diagnostic codes for HTTP `400`, `401`, `403`, `404`, `405`, `408`, `410`, `429`, `500`, `502`, `503`, and `504`.
- **Interactive Error Preview Showcase (`/errors`)**:
  - Added visual showcase gallery allowing administrators to preview and verify every error state directly in browser.
- **Structured Exception Reporting**:
  - Configured exception handling in `bootstrap/app.php` to capture route name, controller action, HTTP method, URL, authenticated user ID, and client IP into structured logs.
- **Developer Helpers (`app/Helpers/Helper.php`) & Socialite OAuth**:
  - Added `currentUser(): ?User` helper across base controller and global helpers.
  - Integrated Google and Facebook OAuth 2.0 sign-in workflows via Laravel Socialite with automatic profile synchronization.

## Changed & Improved
- Unified error page typography, color semantics, and back-to-home / admin navigation actions across all HTTP error statuses.

---

## Upgrade Instructions

```bash
git checkout v1.1.0
composer install
php artisan optimize:clear
```

> Recommended: Upgrade directly to [`v1.3.0 (LTS)`](CHANGELOG_v1.3.0.md) via **Admin -> Version Control (`/admin/versions`)**.
