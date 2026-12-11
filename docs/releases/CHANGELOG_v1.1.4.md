# Changelog — Portfolio Studio v1.1.4

> **Client Inquiries & Communications Hub**  
> **Release Date:** August 02, 2026 &bull; **Tag:** [`v1.1.4`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.1.4) &bull; **Companion Docs:** [`README_v1.1.4.md`](README_v1.1.4.md)

---

## Release Metadata

| Field | Value |
| :--- | :--- |
| **Version** | `v1.1.4` |
| **Release Name** | Client Inquiries & Communications Hub |
| **Release Date** | August 02, 2026 |
| **Reference Commit** | `#5327b8d` |
| **Status** | Stable Release (Superseded by [`v1.3.0 (LTS)`](CHANGELOG_v1.3.0.md)) |
| **Archives** | [`.zip`](../../public/releases/v1.1.4.zip) &bull; [`.tar.gz`](https://github.com/abdullahalahsan777-hub/Portfolio/archive/refs/tags/v1.1.4.tar.gz) |

---

## Added
- **Gmail-Inspired Dark Mailbox (`/admin/messages`)**:
  - Built unified communications hub featuring two-line message previews, hover action buttons, batch selection checkboxes, and read/unread indicators.
- **Folder Navigation & Organization**:
  - Implemented `Inbox`, `Sent`, `Drafts`, `Important`, and `Trash` folder views with live unread counters.
- **Real-Time Background Draft Autosave**:
  - Added debounced autosaving composer backed by temporary UUID `temp_id` identifiers so reply progress persists safely without manual saves.
- **VIP Client Importance Inheritance**:
  - Automatically flagged new inquiries from repeat or priority clients with inherited VIP importance badges.
- **Asynchronous Attachments & Queued HTML Replies**:
  - Supported background file attachment uploads with removable dark-mode file chips and asynchronous queue delivery supporting CC, BCC, and responsive HTML email templates.

## Changed & Improved
- **Mobile-Responsive Email Templates**:
  - Updated transactional inquiry notifications and client reply Blade mail templates for clean rendering across mobile, tablet, and desktop mail clients.
- **Dashboard Inquiry Telemetry**:
  - Scoped Admin Dashboard recent inquiries widget strictly to active inbox items.

## Fixed
- Resolved duplicate draft creation during rapid typing in the reply composer by keying autosaves on `temp_id`.

---

## Upgrade Instructions

```bash
git checkout v1.1.4
composer install
php artisan migrate --force
php artisan optimize:clear
```

> Recommended: Upgrade directly to [`v1.3.0 (LTS)`](CHANGELOG_v1.3.0.md) via **Admin -> Version Control (`/admin/versions`)**.
