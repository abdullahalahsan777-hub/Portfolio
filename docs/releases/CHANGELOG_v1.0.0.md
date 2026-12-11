# Changelog — Portfolio Studio v1.0.0

> **Foundational Multi-Theme Portfolio Studio Release**  
> **Release Date:** May 01, 2026 &bull; **Tag:** [`v1.0.0`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.0.0) &bull; **Companion Docs:** [`README_v1.0.0.md`](README_v1.0.0.md)

---

## Release Metadata

| Field | Value |
| :--- | :--- |
| **Version** | `v1.0.0` |
| **Release Name** | Foundational Multi-Theme Portfolio Studio Release |
| **Release Date** | May 01, 2026 |
| **Reference Commit** | `#0c1fbb1` |
| **Status** | Stable Foundation Release (Superseded by [`v1.3.0 (LTS)`](CHANGELOG_v1.3.0.md)) |
| **Archives** | [`.zip`](../../public/releases/v1.0.0.zip) &bull; [`.tar.gz`](https://github.com/abdullahalahsan777-hub/Portfolio/archive/refs/tags/v1.0.0.tar.gz) |

---

## Added
- **Multi-Theme Frontend Architecture**:
  - Launched initial portfolio persona themes (`developer`, `digital_designer_illustrator`, `graphic_designer`, `uiux_designer`, `app_developer`, `app_software_developer`) with switchable active theme support and URL preview overrides (`?theme=...`).
- **Admin Control Panel & Real-Time Metrics**:
  - Built dark-obsidian administrative interface displaying project, service, blog, message, and user statistics.
- **Website Group CMS (`/admin/pages` & Website CRUD Modules)**:
  - Implemented content management across **Home**, **About**, **Services**, **Projects**, **Galleries**, **Skills**, **Resume**, **Pricing**, **Testimonials**, **Blog**, **FAQ**, and **Contact**.
- **Brand & Image Studio (`/admin/settings/images`)**:
  - Added uploads for Software Logo, Favicon, Mini Logo, and Default Avatar, plus live Two-Word Brand Logo previewing and WebP image optimization.
- **Authentication, User Role Controls & Notifications**:
  - Implemented login, registration, password reset, Admin/User role assignment, AJAX contact lead capture, and 6-level Toastr notifications (`Success`, `Warning`, `Danger`, `Error`, `Info`, `Important`).

## Database & Initial Seeding
- Delivered schema migrations and seeders provisioning the default Administrator account (`admin@portfolio.local`) and starter portfolio records.

---

## Upgrade Instructions

```bash
git checkout v1.0.0
composer install
npm install && npm run build
php artisan migrate --seed
```

> Recommended: Upgrade directly to [`v1.3.0 (LTS)`](CHANGELOG_v1.3.0.md) via **Admin -> Version Control (`/admin/versions`)**.
