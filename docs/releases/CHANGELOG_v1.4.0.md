# Changelog — v1.4.0 (LTS)

**Release Date:** 2026-12-30  
**Branch:** [`version/v1.4.0`](https://github.com/abdullahalahsan777-hub/Portfolio/tree/version/v1.4.0)  
**Tag:** [`v1.4.0`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.4.0)

## Added
- **Uploaded Theme Engine (ZIP)**: Upload, analyze, seed, download, and delete custom HTML ZIP themes via background queue jobs with `uploaded_theme_host.css` isolation, React SVG icon conversion, dynamic page routes, and Material Color Swatch integration.
- **GitHub OAuth Authentication**: Added GitHub social sign-in alongside Google and Facebook in `config/services.php` and `AuthController`.
- **Global `Set Your Password` Popup Modal**: Reusable `#setPasswordModal` triggered from the topbar profile menu and User Management actions dropdown.
- **User-Wise Resume (CV) PDF**: Dedicated `resume_pdf_*` columns on `users`, isolated storage under `public/uploads/resume/user_{id}/`, and authenticated per-user downloads on `/download-cv`.
- **Role-Separated JSON Notification Read Receipts**: Replaced `is_read` and `read_at` with JSON `read` tracking grouped by `superadmin`, `admin`, and `user`, storing `user_id`, `name`, `role`, `read_at`, and best-effort `mac_address`.
- **Notifications Summary Cards & Instant UX**: Added **Admin Read** and **User Read** summary cards, right-side filter drawer, full-page AJAX filtering, and instant optimistic read/unread background color transitions.
- **Admin UI Filter Drawers & OAuth Badges**: Added right-side filter drawers to **User Management**, **Send Mail**, and **Client Inquiries**; **Third-Party App** summary card and Google/Facebook/GitHub provider badges in User Management; inline **Sort** & **Searchbox** on **Subscribers**.
- **Help Center Module (`/admin/help-center`)**: New admin-only menu below **Notifications** hosting **Software Version & GitHub Update Control**, **Application Cache & Speed Management**, and **Jobs Queue & Background Worker Control**.
- **Branch-Connected Version Control**: Created `version/v1.0.0` through `version/v1.4.0` branches and linked every release card directly to its GitHub branch.

## Changed
- Expanded notification messages across inquiries, auth, resume, user, and settings events with clear, natural details.
- Removed robotic/AI-style buzzwords and copy across theme review notifications and defaults.
- Removed the DataTables `Quick filter rows...` searchbox on **Send Mail** in favor of an **Email List** title with count badge.
- Moved **Per page** out of the **Client Inquiries** filter drawer to the top-right of the mail list toolbar.
- Updated `APP_VERSION` / `config('app.version')` defaults and fallbacks to `1.4.0`.

## Removed
- Removed legacy temporary feature test files (`SendEmailTest.php`, `ThemeUploadDownloadDeleteTest.php`).
