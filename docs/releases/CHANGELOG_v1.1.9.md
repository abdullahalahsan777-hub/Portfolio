# Changelog — Portfolio Studio v1.1.9

> **Newsletter Subscription Engine & Pro Windowed Pagination**  
> **Release Date:** September 15, 2026 &bull; **Tag:** [`v1.1.9`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.1.9) &bull; **Companion Docs:** [`README_v1.1.9.md`](README_v1.1.9.md)

---

## Release Metadata

| Field | Value |
| :--- | :--- |
| **Version** | `v1.1.9` |
| **Release Name** | Newsletter Subscription Engine & Pro Windowed Pagination |
| **Release Date** | September 15, 2026 |
| **Reference Commit** | `#c92962e` |
| **Status** | Stable Release (Superseded by [`v1.3.0 (LTS)`](CHANGELOG_v1.3.0.md)) |
| **Archives** | [`.zip`](../../public/releases/v1.1.9.zip) &bull; [`.tar.gz`](https://github.com/abdullahalahsan777-hub/Portfolio/archive/refs/tags/v1.1.9.tar.gz) |

---

## Added
- **Newsletter Subscription Subsystem**:
  - Added `subscribers` database migration, `App\Models\Subscriber` model, and public AJAX subscription endpoint (`/newsletter/subscribe`) with email validation and duplicate subscriber prevention.
- **Admin Subscriber Management (`/admin/subscribers`)**:
  - Added full subscriber table with status badges, bulk selection & deletion, one-click email clipboard copy, and quick `mailto:` launch links.
- **Admin Dashboard Newsletter Telemetry Card**:
  - Added real-time audience metrics card displaying active subscribers and subscription growth.
- **Pro Mathematical Windowed Pagination (`admin.components.pagination`)**:
  - Built sliding-window pagination layout (`1 2 3 [4] 5 ... 11`) capped at 7 visible buttons, keeping multi-hundred-page controls compact across mobile and desktop screens.

## Changed & Improved
- **Footer Integration Across Frontend Themes**:
  - Connected frontend theme footer newsletter forms directly to the database-backed `/newsletter/subscribe` AJAX pipeline with instant Toastr confirmation.
- **Scroll-to-Top Auto-Hide Lifecycle**:
  - Added idle timer auto-hide logic to the floating scroll-to-top button across themes so it fades out cleanly when scrolling stops.

## Fixed
- Eliminated horizontal scrollbars on wide pagination strips in Admin datalists and log tables.

---

## Upgrade Instructions

```bash
git checkout v1.1.9
composer install
php artisan migrate --force
php artisan optimize:clear
```

> Recommended: Upgrade directly to [`v1.3.0 (LTS)`](CHANGELOG_v1.3.0.md) via **Admin -> Version Control (`/admin/versions`)**.
