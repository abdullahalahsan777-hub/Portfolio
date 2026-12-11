# Changelog — Portfolio Studio v1.3.0 (LTS)

> **Final Long-Term Support (LTS) Release**  
> **Release Date:** December 11, 2026 &bull; **Tag:** [`v1.3.0`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.3.0) &bull; **Companion Docs:** [`README_v1.3.0.md`](README_v1.3.0.md)

---

## Release Metadata

| Field | Value |
| :--- | :--- |
| **Version** | `v1.3.0 (LTS)` |
| **Release Name** | Dual-Mode Studio, Dynamic Hero Sliders & Material Palette Engine (v1.3.0 LTS) |
| **Release Date** | December 11, 2026 |
| **Status** | Current Active Version — Long-Term Support (LTS) Final |
| **Framework Compatibility** | Laravel `12.x` / PHP `8.2+` / Tailwind CSS `v4` / Vite `7.x` |
| **Archives** | [`.zip`](../../public/releases/v1.3.0.zip) &bull; [`.tar.gz`](https://github.com/abdullahalahsan777-hub/Portfolio/archive/refs/tags/v1.3.0.tar.gz) |

---

## Added
- **7 Dual-Mode Frontend Themes (`Light` & `Dark` + System Auto-Detection)**:
  - Complete dual-mode styling, typography, contrast polarity, and component layouts across `developer`, `uiux_designer`, `graphic_designer`, `app_developer`, `app_software_developer`, `digital_designer_illustrator`, and `laravel_developer`.
- **Dynamic Hero Sliders Module (`Admin -> Website -> Sliders`)**:
  - Dedicated `sliders` database table migration, `App\Models\Slider` Eloquent model (`AutoSortOrderById`), `Admin\SliderController`, and database seeding across all 7 themes.
  - Multi-directional hero slider animations (`hero-anim-left`, `hero-anim-right`, `hero-anim-zoom`, `hero-anim-pop`) paired with unified `3000ms` (3-second) slider autoplay on both Hero and Testimonials sliders.
- **Material Palette 3 Dynamic Color Engine**:
  - Interactive 9-color Material Palette Switcher on frontend themes with `--theme-primary`, `--theme-primary-glow`, and automatic YIQ foreground polarity (`--theme-on-primary`), initialized without FOUC in `<head>`.
- **Theme-Scoped `AutoSortOrderById` & SortableJS Reordering**:
  - Independent `1..N` sequential sort ordering scoped per `theme` (and compound `type` + `theme` on `resume_items`) across all Website group models (`sliders`, `services`, `projects`, `galleries`, `skills`, `resume_items`, `pricing_plans`, `testimonials`, `blog_posts`, `faqs`).
  - Interactive SortableJS drag-and-drop table persistence via `/admin/reorder`.
- **Universal AI Multi-Agent Intelligence System**:
  - Standardized engineering configs across Gemini/Antigravity (`GEMINI.md`, `.gemini/`), Claude Code (`CLAUDE.md`, `.claude/`), Cursor (`.cursorrules`, `.cursor/rules/`), Windsurf (`.windsurfrules`, `.windsurf/`), ChatGPT/GitHub Copilot (`.github/copilot-instructions.md`, `chatgpt-instructions.md`), Devin (`devin.json`, `.devin/`), and Goose/Codex (`.goosehints`, `.codex/`).
  - Canonical `.agents/` core with `agents-manifest.json`, 10 modular skills in `.agents/skills/`, and 4 architectural personas in `.agents/personas/`.

## Changed & Improved
- **Stationary Perimeter Border-Slide Hover System**:
  - Removed vertical card-lift (`translateY`) jumping animations across cards, project tiles, service rows, and blog items; replaced with stationary conic-gradient perimeter border slides and soft theme-tinted elevation shadows.
- **Light Mode Contrast & Accessible Hover Redesign**:
  - Enhanced Light Mode readability and hover feedback across cards, banners, copy buttons, navbars, footers, filter pills (`.theme-filter-btn` / `.is-active`), and `button`/CTA pairs (`theme-action-btn`, `theme-outline-btn`, `gd-btn-*`, `dev-btn-*`, `uiux-btn-*`).
  - Added `Active` badge sorting priority in **Theme & Visual Appearance** so the active theme displays first.
- **Mobile-First Responsive Navigation & Layout Polish**:
  - Standardized mobile navigation headers and dropdown/slide drawers across all 7 themes with single-line Contact CTA + Download CV action strips (`.mobile-menu-actions`), theme-tinted bottom `Admin Panel` action bar (`.mobile-menu-admin`), non-overflowing truncated wordmarks, and single-bind `dataset.bound` toggles.
  - Bounded hero portrait backdrops, `.uiux-split-circle`, 3-column UI/UX KPI layouts, docked bottom-right mobile palette switcher, wrapped footer emails, and scrollable `.prose` media/code tables.
- **Email Campaign Composer & Admin UI**:
  - Organized `Compose Campaign Email` filter bar (`Search`, `Audience Group`, `Check All`, `Uncheck All`) into a single responsive row with live footer counts (`Showing X recipient(s)` and `X Recipient(s) Selected`) inside a scrollable 5-row container.
  - Flowbite Dark UI components with ISO `YYYY-MM-DD` autohiding datepicker.
- **100% Database-Driven Frontend (`Zero Static Data`)**:
  - Audited all 76 frontend Blade views across all 7 themes and removed remaining hardcoded dummy testimonials, project lists, service arrays, process steps, and resume timelines in favor of database queries.

## Fixed
- **Global Summernote Color Dropdown Clipping**: Clamped Summernote text/background color dropdown popovers within viewport/editor bounds globally (including Home, Blog, Services, Projects, and Email Campaigns).
- **Mobile Double-Toggle Menu Bug**: Removed duplicate click listeners in `resources/js/frontend/frontend.js` that collided with per-theme inline drawer scripts, and prevented unlayered CTA button classes from overriding Tailwind `.hidden` on mobile headers.
- **Tailwind v4 Gradient Filter Pills**: Removed Tailwind v3 gradient position tokens inside `--tw-gradient-from`/`--tw-gradient-to` in `material_palette_accents.css` that turned active filter pills white-on-white in Light Mode, and unified filter buttons via `.theme-filter-btn.is-active`.
- **Statistic Counters Initialization**: Fixed intersection/viewport trigger reliability so hero & counter stats animate cleanly on first entry across themes.
- **Exclusive `SERVER_PORT` Port Binding**: Aligned `serverPort()` and `ServeCommand` static fallbacks (`8044`) with `.env` / `config/app.php` `SERVER_PORT` configuration.

## Core Subsystem Compatibility (Retained Across Versions)
- **Website Group Studio CMS**, **Authentication & Socialite OAuth**, **Profile & Account Management**, **General & Brand Settings**, **WebP Image & Media Engine**, **Self-Healing GitHub Updater**, and **Diagnostics/Maintenance Hubs**.

---

## Upgrade Instructions

```bash
git fetch origin main --tags
git checkout v1.3.0
composer install --no-dev --optimize-autoloader
npm install && npm run build
php artisan migrate --force
php artisan optimize:clear
```

Or click **Update Software Now** inside `/admin/versions` for automated self-healing synchronization.
