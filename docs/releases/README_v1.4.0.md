# Portfolio Studio CMS — v1.4.0 (LTS) Release Notes

**Release Date:** 2026-12-30  
**Branch:** `version/v1.4.0`  
**Tag:** `v1.4.0`  
**Type:** Long-Term Support (LTS)

## Summary
Version **1.4.0 (LTS)** delivers the Uploaded Theme Engine (ZIP upload/analyze/seed/download/delete), GitHub OAuth sign-in, user-wise Resume (CV) PDF upload and download, global `Set Your Password` popup modal, role-separated JSON notification read receipts with MAC & timestamp tracking, right-side filter drawers across core admin modules, and the new admin-only **Help Center** menu.

## Key Features
- **Uploaded Theme Engine (ZIP)**: Background queue upload/delete, `uploaded_theme_host.css` stylesheet isolation, React SVG icon conversion, dynamic page routes, and Material Color Swatch integration.
- **GitHub OAuth & Global Set Password Modal**: Added GitHub social sign-in alongside Google/Facebook and a reusable `#setPasswordModal` popup triggered from profile and User Management menus.
- **User-Wise Resume (CV) PDF**: Per-user PDF storage under `public/uploads/resume/user_{id}/` with authenticated per-user downloads on `/download-cv` (Superadmin fallback for guests).
- **JSON Notification Read Receipts**: Replaced `is_read` and `read_at` with a JSON `read` column separated by `superadmin`, `admin`, and `user`, storing `user_id`, `name`, `role`, `read_at`, and best-effort `mac_address`.
- **Notifications UX Overhaul**: Expanded natural human messages, added **Admin Read** and **User Read** summary cards, right-side filter drawer, full-page AJAX filtering, and instant optimistic read/unread background updates.
- **Admin UI Consistency**: Right-side filter drawers on **User Management**, **Send Mail**, and **Client Inquiries**; **Third-Party App** summary card and OAuth badges on User Management; inline **Sort** & **Searchbox** on **Subscribers**; removed DataTables quick-filter searchbox in favor of **Email List** count title.
- **Help Center Module**: Moved **Software Version & GitHub Update Control**, **Application Cache & Speed Management**, and **Jobs Queue & Background Worker Control** out of System Maintenance into `/admin/help-center` (Admin & Superadmin only, placed directly below Notifications).
- **Branch-Connected Version Control**: Every release tag (`v1.0.0` – `v1.4.0`) now has its own `version/vX.Y.Z` branch linked directly from the Software Releases page.
