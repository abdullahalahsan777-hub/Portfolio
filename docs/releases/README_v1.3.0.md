# Portfolio Studio — Version v1.3.0 (LTS)

> **Final Long-Term Support (LTS) Production Release**  
> 7 Dual-Mode Portfolio Themes, Dynamic Hero Sliders Engine, Material Palette 3 Reactivity, Stationary Perimeter Border-Slide Hover System, Theme-Scoped Sort Ordering Engine, Flowbite Dark UI Suite, Global Summernote & Campaign Fixes, and 100% Database-Driven Content.

[![Version](https://img.shields.io/badge/Version-v1.3.0_LTS-00e5ff?style=flat-square&logo=git&logoColor=black)](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.3.0)
[![Status](https://img.shields.io/badge/Status-LTS_Final-emerald?style=flat-square)](https://github.com/abdullahalahsan777-hub/Portfolio)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white)](https://php.net)
[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)

---

## Release Overview

| Attribute | Specification |
| :--- | :--- |
| **Version Tag** | `v1.3.0 (LTS)` |
| **Release Name** | Dual-Mode Studio, Dynamic Hero Sliders, Material Palette Engine & Full LTS Release |
| **Release Date** | December 11, 2026 |
| **Commit Target** | Official Release Tag `v1.3.0` & HEAD |
| **Software Status** | **Current Active Version — Long-Term Support (LTS)** |
| **Automatic Update Support** | **Built-in Self-Healing GitHub Synchronization Engine** |

---

## What's New in Version v1.3.0 (LTS)

### 1. Seven Dual-Mode Portfolio Themes & Material Palette 3 Engine
- Full **Light Mode & Dark Mode** contrast parity across all **7 themes** (`developer`, `uiux_designer`, `graphic_designer`, `app_developer`, `app_software_developer`, `digital_designer_illustrator`, and `laravel_developer`).
- Interactive **Material Palette Switcher** supporting 9 vibrant presets with automatic YIQ foreground contrast polarity, accessible deepened accent text in Light Mode, and zero-FOUC head initialization.
- Full mobile-first responsive polish across all 7 headers, slide/dropdown drawers with integrated CTA & CV actions, bounded portrait backdrops & split circles, docked bottom-right mobile palette switcher, and zero horizontal overflow across `.prose` articles and footers.
- Unified stationary **conic-gradient perimeter border-slide** & soft elevation hover effects across cards and panels (eliminating vertical card jumping), paired with theme-matched header/drawer menu hover indicators and accessible Light Mode button hover inversions.

### 2. Dynamic Hero Sliders Engine & 3-Second Slider Autoplay
- Database-backed `sliders` table and full `Admin -> Website -> Sliders` CRUD controller with theme isolation and drag-and-drop ordering.
- All 7 themes feature multi-directional entrance animations (`hero-anim-left`, `hero-anim-right`, `hero-anim-zoom`, `hero-anim-pop`) and synchronized `3000ms` slider autoplay across both Hero and Testimonials sliders.

### 3. Global Summernote Color Palette Fix & Email Campaign Composer UX
- Viewport-clamped global Summernote text/background color dropdown popovers (`admin.css` + script positioning) eliminating off-screen clipping in Edit Home, Blog, Services, Projects, and Email Campaigns.
- Streamlined `Compose Campaign Email` toolbar layout (Search, Audience Group, Check All, Uncheck All in one aligned row), footer counters (`Showing X recipient(s)` and `X Recipient(s) Selected`), and clean 5-row scrollable recipient container.

### 4. Theme-Scoped Sort Order Sequencing & SortableJS Reordering
- Independent `1..N` sort order sequencing across all 9 Website modules (**Services**, **Projects**, **Galleries**, **Skills**, **Resume Items**, **Pricing**, **Testimonials**, **Blog**, **FAQs**).
- Prevents cross-theme ordering collisions so reordering in one theme does not alter the sequencing in another theme.

### 2. AutoSortOrderById Trait
- Model creation automatically assigns the next sequential integer order based on `theme` (and `type` for resume items).
- Removed redundant manual order number input fields from all Create and Edit forms across the admin panel.

### 3. SortableJS Drag-and-Drop Reordering
- Interactive drag handles with real-time UI badge updates (`#1`, `#2`, `#3`, ...).
- Asynchronous AJAX reorder transactions saving changes instantly to the database without page reload.

### 4. Flowbite Dark UI Suite & Native Datepicker
- Integrated Flowbite Tailwind dark components.
- Auto-hiding datepicker with standard ISO `YYYY-MM-DD` formatting and custom SVG calendar trigger icons.

### 6. Zero Static Data Enforcement (100% Database-Driven LTS Guarantee)
- 100% elimination of hardcoded dummy testimonial, project, service, process-step, and experience/education fallback arrays across all 7 themes' home and inner pages.
- All portfolio items, sliders, blogs, skills, timelines, and profile details are dynamically queried and served directly from MySQL.

### 6. Automated GitHub Sync & Self-Healing Update System
- Live GitHub remote synchronization comparing local HEAD against `origin/main`.
- Interactive **"What's New in this Update"** popup modal with commit history and release highlights.
- Conflict-free Git merge (`-X theirs`) prioritizing official remote updates without lockouts.
- Automatic database migrations execution (`php artisan migrate --force`).
- Deep cache purge and optimization (`optimize:clear`, `view:clear`, `cache:clear`).

### 7. Universal AI Multi-Agent & Skills Intelligence System
- **Supported AI Coding Agents**: Native, interoperable configuration files for all major AI coding platforms:
  - **Gemini / Antigravity**: [`GEMINI.md`](../../GEMINI.md) and [`.gemini/config.json`](../../.gemini/config.json)
  - **Claude Code**: [`CLAUDE.md`](../../CLAUDE.md) and [`.claude/settings.json`](../../.claude/settings.json)
  - **Cursor**: [`.cursorrules`](../../.cursorrules) and [`.cursor/rules/*.mdc`](../../.cursor/rules/)
  - **Windsurf / Windframe**: [`.windsurfrules`](../../.windsurfrules) and [`.windsurf/rules/project-rules.md`](../../.windsurf/rules/project-rules.md)
  - **ChatGPT / GitHub Copilot**: [`.github/copilot-instructions.md`](../../.github/copilot-instructions.md) and [`chatgpt-instructions.md`](../../chatgpt-instructions.md)
  - **Devin**: [`devin.json`](../../devin.json) and [`.devin/instructions.md`](../../.devin/instructions.md)
  - **Goose / Codex**: [`.goosehints`](../../.goosehints) and [`.codex/instructions.md`](../../.codex/instructions.md)
- **10 Core Engineering Skills** ([`.agents/skills/`](../../.agents/skills/)):
  1. `laravel-php8.md`: Laravel 11/12+ & PHP 8.3+ architecture, `AutoSortOrderById`, FormRequests.
  2. `tailwind-flowbite.md`: Tailwind CSS v4 `@import "tailwindcss";`, Flowbite dark mode, ISO `YYYY-MM-DD` datepicker.
  3. `material-ui-ux.md`: Material 3 dynamic palette (9 accents), YIQ contrast formula, zero-FOUC head execution.
  4. `alpinejs-reactive.md`: Alpine.js micro-interactions, modal management, transition lifecycle.
  5. `jquery-datatables-sortable.md`: SortableJS drag-and-drop table reordering, jQuery DataTables, Toastr notifications.
  6. `nodejs-vite-pipeline.md`: Node.js & Vite 7 build pipeline, `@tailwindcss/vite`, bundle optimization.
  7. `angularjs-slider.md`: AngularJS dynamic hero slider bridge and framework coexistence.
  8. `react-phosphor-icons.md`: Phosphor icons and inline SVG vector assets.
  9. `conversation-inquiry.md`: Gmail-style mailbox, client inquiry engine, draft autosaving with UUID `temp_id`.
  10. `post-deploy-verification.md`: Automated test suites and release verification checklist.
- **4 Architectural Personas** ([`.agents/personas/`](../../.agents/personas/)):
  - `lead-fullstack-architect.md`: Architecture integrity, zero hardcoded data, security-by-design.
  - `modern-ui-ux-designer.md`: Awwwards-caliber aesthetics, dark luxury, micro-glows, glassmorphism.
  - `qa-deploy-engineer.md`: 100% green tests, asset manifest verification, self-healing updates.
  - `context-inference-expert.md`: Deep repository pattern reconstruction, single source of truth, anti-regression guards.
- **Unified Machine-Readable Registry**: [`.agents/agents-manifest.json`](../../.agents/agents-manifest.json).

---

## Server Port Configuration

The server port is configured **exclusively via `SERVER_PORT` in your `.env` file**:

```env
SERVER_PORT=8044
APP_URL=http://127.0.0.1:8044
```

Whenever `SERVER_PORT` is changed in `.env`, the entire application automatically adopts that port across:
- `php artisan serve` (auto-defaults to `SERVER_PORT` from `.env`)
- `dev.sh` / `dev.bat` launcher scripts
- OAuth redirect callbacks (Google & Facebook)
- Admin layout telemetry and Live Site navigation

---

## Launch the Application

```bash
# Option 1: Using automated dev script
./dev.sh         # Linux / macOS / Git Bash
dev.bat          # Windows Command Prompt / PowerShell

# Option 2: Using Composer
composer run dev

# Option 3: Direct Artisan serve
php artisan serve
```

---

## Keeping Software Updated

To update this software at any time:
1. Navigate to **Admin Dashboard**, **System Maintenance**, or **Version Control** (`/admin/versions`).
2. Click **Update Software Now** / **Check GitHub**.
3. Inspect the **"What's New in this Update"** popup modal.
4. Click **Confirm & Update Now** to automatically merge the latest GitHub release.

