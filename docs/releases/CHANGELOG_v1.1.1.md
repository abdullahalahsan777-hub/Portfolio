# Changelog — Portfolio Studio v1.1.1

> **System Maintenance & Infrastructure Hub**  
> **Release Date:** July 01, 2026 &bull; **Tag:** [`v1.1.1`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.1.1) &bull; **Companion Docs:** [`README_v1.1.1.md`](README_v1.1.1.md)

---

## Release Metadata

| Field | Value |
| :--- | :--- |
| **Version** | `v1.1.1` |
| **Release Name** | System Maintenance & Infrastructure Hub |
| **Release Date** | July 01, 2026 |
| **Reference Commit** | `#cc94965` |
| **Status** | Stable Release (Superseded by [`v1.3.0 (LTS)`](CHANGELOG_v1.3.0.md)) |
| **Archives** | [`.zip`](../../public/releases/v1.1.1.zip) &bull; [`.tar.gz`](https://github.com/abdullahalahsan777-hub/Portfolio/archive/refs/tags/v1.1.1.tar.gz) |

---

## Added
- **System Maintenance Control Hub (`/admin/maintenance`)**:
  - Added GUI maintenance mode toggle putting public frontend traffic into customizable HTTP `503 Service Unavailable` status while allowing authenticated administrators full preview and dashboard access.
  - Added configurable maintenance headline, explanatory status message, and estimated recovery timeframe.
- **Automated Status Broadcast Emails**:
  - Queued automated email notifications to registered users whenever maintenance mode is enabled or restored.
- **Real-Time Database Storage Telemetry**:
  - Added live MySQL `information_schema` and SQLite file footprint reporting inside the Maintenance hub.
- **Cache Purge Utilities**:
  - Added dedicated UI actions for clearing compiled views, route caches, configuration caches, and application caches.

## Changed & Improved
- Integrated `CheckMaintenanceMode` middleware into global `web` middleware stack to preserve admin login & panel availability during maintenance windows.

## Fixed
- Prevented maintenance bypass middleware from locking out `/login` and `/admin/*` management routes.

---

## Upgrade Instructions

```bash
git checkout v1.1.1
composer install
php artisan optimize:clear
```

> Recommended: Upgrade directly to [`v1.3.0 (LTS)`](CHANGELOG_v1.3.0.md) via **Admin -> Version Control (`/admin/versions`)**.
