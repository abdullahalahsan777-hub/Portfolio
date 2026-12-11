# Changelog — Portfolio Studio v1.1.8

> **Unified System & Browser Diagnostics Center**  
> **Release Date:** September 01, 2026 &bull; **Tag:** [`v1.1.8`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.1.8) &bull; **Companion Docs:** [`README_v1.1.8.md`](README_v1.1.8.md)

---

## Release Metadata

| Field | Value |
| :--- | :--- |
| **Version** | `v1.1.8` |
| **Release Name** | Unified System & Browser Diagnostics Center |
| **Release Date** | September 01, 2026 |
| **Reference Commit** | `#be01293` |
| **Status** | Stable Release (Superseded by [`v1.3.0 (LTS)`](CHANGELOG_v1.3.0.md)) |
| **Archives** | [`.zip`](../../public/releases/v1.1.8.zip) &bull; [`.tar.gz`](https://github.com/abdullahalahsan777-hub/Portfolio/archive/refs/tags/v1.1.8.tar.gz) |

---

## Added
- **Unified System & Browser Diagnostics Hub (`/admin/logs`)**:
  - Combined backend `storage/logs/laravel.log` and frontend `storage/logs/browser.log` parsing into a single unified diagnostics view.
- **Automated Frontend JS Error Beacon**:
  - Added global `window.onerror` and `unhandledrejection` reporting beacon posting client JavaScript errors and stack traces to `/log/browser-error`.
- **Two-Row Diagnostic Telemetry Cards**:
  - Row 1: Severity totals across Total Captured, Exceptions/Errors, Warnings, Browser Errors, and Info/Notices.
  - Row 2: Runtime stack metrics (`PHP 8.2+`, `Laravel 12`), Today's Activity, Backend count, Environment/Debug status, and storage footprint in MB.
- **Unified Log Export & Dual Purge Actions**:
  - One-click datetime-descending combined download (`System & Browser Diagnostics.log`) and simultaneous clear for both `browser.log` and `laravel.log`.

## Changed & Improved
- **Streamlined Three-Column Filter Card**:
  - Added live filtering by `SEARCHBOX`, `SOURCES` (*All*, *Laravel Backend*, *Browser Console*), and `STATUS` (*Today's Activity*, *Error/Critical*, *Warning*, *Browser*, *Backend*, *Info*, *Debug*).
  - Removed manual test-error trigger buttons for clean production ergonomics.
- **Interactive Stack Trace & JSON Inspector**:
  - Added expandable stack traces with one-click clipboard copy and formatted JSON context inspection.

## Fixed
- Resolved stale view state during `?source=all` refreshes in the Diagnostics toolbar.

---

## Upgrade Instructions

```bash
git checkout v1.1.8
composer install
php artisan optimize:clear
```

> Recommended: Upgrade directly to [`v1.3.0 (LTS)`](CHANGELOG_v1.3.0.md) via **Admin -> Version Control (`/admin/versions`)**.
