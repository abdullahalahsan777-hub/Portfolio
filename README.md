# Portfolio — Multi-Theme Developer & Designer CMS

> Complete multi-theme portfolio with admin panel to maintain everything.

[![Current Version](https://img.shields.io/badge/Version-v1.4.0_LTS-0090e7?style=flat-square&logo=git&logoColor=white)](https://github.com/abdullahalahsan777-hub/Portfolio/tree/version/v1.4.0)
[![Release Status](https://img.shields.io/badge/Release-LTS_Final-emerald?style=flat-square)](https://github.com/abdullahalahsan777-hub/Portfolio/releases)
[![Laravel 12](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS v4](https://img.shields.io/badge/Tailwind_CSS-v4.0-38B2AC?style=flat-square&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Vite](https://img.shields.io/badge/Vite-7.x-646CFF?style=flat-square&logo=vite&logoColor=white)](https://vitejs.dev)
[![MySQL](https://img.shields.io/badge/MySQL-8.0%2B-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://mysql.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-emerald.svg?style=flat-square)](LICENSE)

---

## Table of Contents

- [Version & Release Information](#version--release-information)
- [Software Version Control & Releases Matrix (v1.0.0 – v1.4.0)](#software-version-control--releases-matrix-v100--v140)
- [Automated GitHub Synchronization & Self-Healing Updates](#automated-github-synchronization--self-healing-updates)
- [Exclusive SERVER_PORT Authority](#exclusive-server_port-authority)
- [About The Software](#about-the-software)
- [Themes](#themes)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Requirements](#requirements)
- [Installation](#installation)
- [Default Credentials](#default-credentials)
- [Maintenance & Operations](#maintenance--operations)
  - [1. Switching Themes](#1-switching-themes)
  - [2. System Maintenance Mode](#2-system-maintenance-mode)
  - [3. Brand & Image Management](#3-brand--image-management)
  - [4. Two-Word Logo Configuration](#4-two-word-logo-configuration)
  - [5. Page Elements Management](#5-page-elements-management)
  - [6. Message & Inquiry Center](#6-message--inquiry-center)
  - [7. System & Browser Diagnostics Hub](#7-system--browser-diagnostics-hub)
  - [8. Social Authentication (Google, Facebook & GitHub)](#8-social-authentication-google-facebook--github)
  - [9. Performance & Cache Optimization](#9-performance--cache-optimization)
  - [10. Queue & Background Processing](#10-queue--background-processing)
  - [11. Help Center, Uploaded Themes, User Resume PDF & JSON Read Receipts](#11-help-center-uploaded-themes-user-resume-pdf--json-read-receipts)
- [AI Agents & Universal Developer Intelligence System](#ai-agents--universal-developer-intelligence-system)
  - [Supported AI Coding Agents](#supported-ai-coding-agents)
  - [AI Engineering Skills Suite](#ai-engineering-skills-suite)
  - [Architectural Personas](#architectural-personas)
  - [Cross-Agent Interoperability Architecture](#cross-agent-interoperability-architecture)
- [Directory Structure](#directory-structure)
- [Security Best Practices](#security-best-practices)
- [Changelog](#changelog)
- [Troubleshooting](#troubleshooting)
- [License](#license)

---

## Version & Release Information

| Metric | Details |
| :--- | :--- |
| **Current Stable Version** | **`v1.4.0 (LTS)`** |
| **Release Date** | December 30, 2026 |
| **Git Tag / Branch** | [`v1.4.0`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.4.0) &bull; [`version/v1.4.0`](https://github.com/abdullahalahsan777-hub/Portfolio/tree/version/v1.4.0) |
| **Release Status** | **Long-Term Support (LTS) — Production-Ready Final** |
| **Laravel Compatibility** | Laravel `12.x` / PHP `8.2+` |
| **Default Branch** | [`main`](https://github.com/abdullahalahsan777-hub/Portfolio/tree/main) |
| **Version Releases Center** | [`/admin/versions`](/admin/versions) |

---

## Software Version Control & Releases Matrix (v1.0.0 – v1.4.0)

All releases from **v1.0.0** to **v1.4.0** are stable versions tracked by Git tags and dedicated `version/vX.Y.Z` branches on GitHub.

### Unified Foundational Architecture (Retained in ALL Versions)
Across all versions, the foundational modules remain identical, unified, and fully operational:
1. **`Website` Group Module**: Website Studio Editor, Dynamic Sections & all Page Elements (Home, About, Contact, Services, Projects, Skills, Resume, Blog, FAQs, Pricing, Testimonials).
2. **Authentication Subsystem**: Secure session login, registration, password recovery, and role-based access.
3. **Account & Profile Management**: Admin user profile, avatar upload, and password update.
4. **General & Brand Settings**: Global title, copyright, social coordinates, and brand logos.
5. **Image & Media Engine**: Logo, favicon, dark mode wordmark, WebP image pipeline.
6. **Theme Engine Core**: Multi-theme presentation supporting **7 Dual-Mode Personas** (`developer`, `uiux_designer`, `graphic_designer`, `app_developer`, `app_software_developer`, `digital_designer_illustrator`, `laravel_developer`) with Material Palette 3 reactivity and dynamic DB-driven Hero Sliders.

---

### Version-by-Version Releases, Documentation & Downloads

| Version | Status | Release Date | Release Focus | Docs & Downloads |
| :--- | :---: | :---: | :--- | :---: |
| **[`v1.4.0 (LTS)`](#v140-lts--uploaded-theme-engine-json-read-receipts-help-center--oauth-suite-december-30-2026)** | **Current LTS** | Dec 30, 2026 | Uploaded Theme Engine (ZIP), GitHub OAuth, User-Wise Resume PDF, JSON Notification Read Receipts & Help Center | [`Docs`](docs/releases/README_v1.4.0.md) &bull; [`Changelog`](docs/releases/CHANGELOG_v1.4.0.md) &bull; [`Branch`](https://github.com/abdullahalahsan777-hub/Portfolio/tree/version/v1.4.0) &bull; [`Tag`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.4.0) |
| **[`v1.3.0 (LTS)`](#v130-lts--final-long-term-support-lts-release-december-11-2026)** | Stable LTS | Dec 11, 2026 | Dual-Mode 7-Theme Studio, Dynamic Hero Sliders, Material Palette & 100% DB Purity | [`Docs`](docs/releases/README_v1.3.0.md) &bull; [`Changelog`](docs/releases/CHANGELOG_v1.3.0.md) &bull; [`Branch`](https://github.com/abdullahalahsan777-hub/Portfolio/tree/version/v1.3.0) &bull; [`.zip`](public/releases/v1.3.0.zip) &bull; [`.tar.gz`](https://github.com/abdullahalahsan777-hub/Portfolio/archive/refs/tags/v1.3.0.tar.gz) &bull; [`Tag`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.3.0) |
| **[`v1.2.0`](#v120--stable-release-october-2-2026)** | Stable | Oct 02, 2026 | Enterprise Security Hardening, Version Releases Center & Responsive UI | [`Docs`](docs/releases/README_v1.2.0.md) &bull; [`Changelog`](docs/releases/CHANGELOG_v1.2.0.md) &bull; [`.zip`](public/releases/v1.2.0.zip) &bull; [`.tar.gz`](https://github.com/abdullahalahsan777-hub/Portfolio/archive/refs/tags/v1.2.0.tar.gz) &bull; [`Tag`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.2.0) |
| **[`v1.1.9`](#v119--stable-release-september-15-2026)** | Stable | Sep 15, 2026 | Newsletter Subscription Engine, Windowed Pagination & Scroll Auto-Hide | [`Docs`](docs/releases/README_v1.1.9.md) &bull; [`Changelog`](docs/releases/CHANGELOG_v1.1.9.md) &bull; [`.zip`](public/releases/v1.1.9.zip) &bull; [`.tar.gz`](https://github.com/abdullahalahsan777-hub/Portfolio/archive/refs/tags/v1.1.9.tar.gz) &bull; [`Tag`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.1.9) |
| **[`v1.1.8`](#v118--stable-release-september-1-2026)** | Stable | Sep 01, 2026 | Unified Backend & Browser Diagnostics Hub with Combined Log Export | [`Docs`](docs/releases/README_v1.1.8.md) &bull; [`Changelog`](docs/releases/CHANGELOG_v1.1.8.md) &bull; [`.zip`](public/releases/v1.1.8.zip) &bull; [`.tar.gz`](https://github.com/abdullahalahsan777-hub/Portfolio/archive/refs/tags/v1.1.8.tar.gz) &bull; [`Tag`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.1.8) |
| **[`v1.1.4`](#v114--stable-release-august-2-2026)** | Stable | Aug 02, 2026 | Gmail-Style Dark Mailbox, Draft Autosave & Queued Email Replies | [`Docs`](docs/releases/README_v1.1.4.md) &bull; [`Changelog`](docs/releases/CHANGELOG_v1.1.4.md) &bull; [`.zip`](public/releases/v1.1.4.zip) &bull; [`.tar.gz`](https://github.com/abdullahalahsan777-hub/Portfolio/archive/refs/tags/v1.1.4.tar.gz) &bull; [`Tag`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.1.4) |
| **[`v1.1.1`](#v111--stable-release-july-1-2026)** | Stable | Jul 01, 2026 | System Maintenance Mode Toggle, Broadcast Alerts & DB Size Telemetry | [`Docs`](docs/releases/README_v1.1.1.md) &bull; [`Changelog`](docs/releases/CHANGELOG_v1.1.1.md) &bull; [`.zip`](public/releases/v1.1.1.zip) &bull; [`.tar.gz`](https://github.com/abdullahalahsan777-hub/Portfolio/archive/refs/tags/v1.1.1.tar.gz) &bull; [`Tag`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.1.1) |
| **[`v1.1.0`](#v110--feature-release-june-1-2026)** | Stable | Jun 01, 2026 | Branded HTTP Error Pages Suite, Exception Context Logs & OAuth Sign-In | [`Docs`](docs/releases/README_v1.1.0.md) &bull; [`Changelog`](docs/releases/CHANGELOG_v1.1.0.md) &bull; [`.zip`](public/releases/v1.1.0.zip) &bull; [`.tar.gz`](https://github.com/abdullahalahsan777-hub/Portfolio/archive/refs/tags/v1.1.0.tar.gz) &bull; [`Tag`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.1.0) |
| **[`v1.0.0`](#v100--official-public-release-may-1-2026)** | Foundation | May 01, 2026 | Multi-Theme Portfolio Foundation, Website Group CMS & Brand Settings | [`Docs`](docs/releases/README_v1.0.0.md) &bull; [`Changelog`](docs/releases/CHANGELOG_v1.0.0.md) &bull; [`.zip`](public/releases/v1.0.0.zip) &bull; [`.tar.gz`](https://github.com/abdullahalahsan777-hub/Portfolio/archive/refs/tags/v1.0.0.tar.gz) &bull; [`Tag`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.0.0) |

> Click any version badge above to jump to its breakdown in the [Changelog](#changelog), open [`CHANGELOG.md`](CHANGELOG.md) for the full release ledger, or open `Changelog` / `Docs` for standalone per-version documentation.

---

## Automated GitHub Synchronization & Self-Healing Updates

The software is engineered with a **zero-downtime, conflict-free self-healing updater** integrated into the Admin Control Panel:

1. **Live Remote Tag & Push Detection**:
   The system queries `origin/main` commits and tags via Git protocol directly (bypassing GitHub REST API unauthenticated rate limits). Whenever any new push occurs on GitHub or a new version is tagged, an **Update Available** alert pulses in:
   - **Admin Dashboard** header & telemetry strip
   - **System Maintenance Hub** (`/admin/maintenance`)
   - **Version Control & Software Releases Center** (`/admin/versions`)
2. **Interactive Changelog Preview**:
   Clicking **Update Software Now** opens an animated modal previewing all incoming commits, author attributions, commit hashes, and feature highlights before updating.
3. **Automated Self-Healing Pipeline**:
   When triggered, the backend execution service (`App\Services\SystemUpdateService`):
   - Stashes uncommitted local modifications safely (`git stash push`).
   - Fetches upstream commits (`git fetch origin main`).
   - Resolves merge discrepancies automatically with `--no-edit` strategies (`git merge -X ours` or rebase fallback).
   - Pops stashed user edits cleanly back onto working tree.
   - Executes database schema migrations (`php artisan migrate --force`).
   - Purges stale view templates, route bindings, and application caches (`optimize:clear`).
   - Dispatches in-app notifications to admin users documenting the successful update.
4. **Universal Update from Any Version**:
   Whether a deployment is running `v1.0.0`, `v1.1.0`, `v1.2.0`, or `v1.3.0`, clicking **Update to v1.4.0** on any version card immediately synchronizes the installation to the latest stable code.

---

## Exclusive SERVER_PORT Authority

The server port is governed strictly by the `SERVER_PORT` setting in your `.env` file without static options or hardcoded fallbacks:

```env
SERVER_PORT=8044
APP_URL=http://127.0.0.1:8044
```

- **`php artisan serve` Command**: Overridden by `App\Console\Commands\ServeCommand` to automatically read `env('SERVER_PORT')`, binding to your configured port with zero command-line flags needed.
- **Windows Launcher (`dev.bat`)**: Automatically parses `SERVER_PORT` from `.env` and passes it to artisan serve, Vite, and queue worker.
- **Linux / macOS Launcher (`dev.sh`)**: Dynamically evaluates `SERVER_PORT` from `.env`.
- **Application URL Binding**: `App\Providers\AppServiceProvider` dynamically pins `URL::forceRootUrl()` to the active `SERVER_PORT`, ensuring email reset links, OAuth redirects, and internal assets resolve accurately.

---

## About The Software

**Portfolio Studio** is a self-hosted personal portfolio and content management system designed for software developers, digital designers, illustrators, and creators.

The platform provides **7 switchable frontend themes** combined with an **integrated Admin Control Panel**. Content elements — including headlines, counter metrics, portfolio projects, blog posts, brand logos, wordmarks, FAQ items, customer inquiries, and real-time runtime diagnostics — are manageable directly from the web interface without touching code.

---

## Themes

The application includes 7 themes with dedicated navigation structures, typography pairings, color systems, and interactive widgets:

| Theme Identifier | Target Audience | Visual Style | Accent Color |
| :--- | :--- | :--- | :--- |
| `developer` | Software Engineers & Backend Developers | Minimalist Dark, Code Aesthetic | `#00ff88` (Neon Emerald) |
| `digital_designer_illustrator` | Illustrators & 3D Artists | Editorial Layout, Serif Typography | `#e26d9b` (Rose Champagne) |
| `graphic_designer` | Brand & Graphic Designers | Dual-Tier Navigation, Gallery Grid | `#a855f7` (Electric Violet) |
| `uiux_designer` | UI/UX & Product Designers | High-Contrast Wireframe, Asymmetric Layout | `#ccff00` (Cyber Lime) |
| `app_developer` | Mobile App Developers | High-Contrast Dark, Tech Stack Chips | `#ff0033` (Crimson Red) |
| `app_software_developer` | Enterprise & SaaS Engineers | Modern Dark Tech, Metrics Display | `#ff6b00` (Amber Orange) |
| `laravel_developer` | Full-Stack Laravel Developers & Architects | Dynamic Angular Hero Slider, Obsidian Dark | `#ff2d20` (Laravel Crimson) |

---

## Features

### 1. Theme Engine
- Switch between 7 themes via the Admin Panel or URL parameter (`?theme=developer`).
- Supports **Dark Mode**, **Light Mode**, and **System Preference Auto-Detection**.
- Persistent user theme preferences saved in session and database.

### 2. Admin Control Panel
- Clean dark obsidian interface (`#09101d`) with responsive sidebar navigation.
- Real-time stat counters: inquiries, projects, articles, users, server status, and runtime diagnostics.
- Quick navigation shortcuts with keyboard-friendly workflows.

### 3. System & Browser Diagnostics Hub (`/admin/logs`)
- **Dual-Engine Log Capture**: Tracks backend runtime controller exceptions (`laravel.log`) and client-side browser JavaScript console errors (`browser.log`) via an automated frontend beacon.
- **Two-Row Diagnostic Metric Cards**:
  - **Row 1 (Severity & Volumes)**: Total Captured, Exceptions / Errors, Warnings, Browser Errors, Info & Notices.
  - **Row 2 (Runtime & Health)**: Today's Activity, Laravel Backend logs, Runtime Stack (`PHP 8.2 • Laravel v12`), Environment & Debug Mode status, Storage Footprint (`MB`).
- **Interactive Three-Column Filter Card**:
  - `SEARCHBOX`: Full-text keyword search across messages, stack traces, and JSON context.
  - `SOURCES`: Filter by *All Sources*, *Laravel Backend*, *Browser Console*, or individual log files.
  - `STATUS`: Instant severity filter by *All Status*, *Today's Activity*, *Error / Critical*, *Warning*, *Browser*, *Backend*, *Info*, or *Debug*.
- **Obsidian Pro Pagination**: First, Prev, page number pills with glowing active indicator, Next, Last, and custom per-page selector (`10`, `20`, `50`, `100`).
- **Unified Descending Export**: Single-click download of all combined log entries sorted descending by date/time into `System & Browser Diagnostics.log`.
- **Dual-File Purge**: Single-click clear emptying both `browser.log` and `laravel.log` simultaneously.
- **Diagnostics Tools**: Expandable stack traces with one-click "Copy Trace" clipboard button and formatted JSON context inspector.

### 4. Brand Assets & Logo Configuration
- **Software Logo**: Upload vector SVG or high-resolution PNG for desktop branding.
- **Browser Favicon**: Upload `.ico` or `.svg` browser tab icons.
- **Mini Logo**: Compact monogram icon for mobile headers and collapsed states.
- **Default Avatar**: Upload default profile placeholder photos.
- **Two-Word Logo**: Configure primary and accent wordmarks (e.g., `Abdullah` + `Ahsan.`) with real-time live preview and initials monogram generation.

### 5. Page Elements CMS (`/admin/pages`)
Edit both static subviews and dynamic database-driven sections across all 8 main pages:
- **Home**: Hero, About, Counter Stats, Services, Projects, Resume, Skills, Pricing, Blog, FAQ, Testimonials, Footer.
- **About**: Narrative Bio, Philosophy, Metric Cards, Milestone Highlights.
- **Services**: Offerings, Deliverables, Feature Matrix, Call-to-Action.
- **Portfolio / Projects**: Filterable Category Tags, Showcase Cards, Client & Live URL links.
- **Resume**: Downloadable PDF CV manager, Skills Radar, Career & Education Timelines.
- **Blog**: Article publisher with Summernote dark WYSIWYG editor, categories, cover photos, and tags.
- **FAQ**: Accordion Q&A items with category filters.
- **Contact**: Interactive contact cards (Email, WhatsApp, Phone, Location) and AJAX lead capture form.

### 6. Communications & Mailbox Suite (`/admin/messages`)
- **Gmail-Inspired Inbox Layout**: Clean dark mode design with two-line subject and message preview, hover action buttons, and unread badges.
- **Attachment Storage & Display**: Background folder upload with chip badges for PDF, PNG, JPG, and documents.
- **Sequential Queue Email Reply**: Reply with CC, BCC, and file attachments dispatched via background queue.
- **Mobile-Responsive Email Templates**: All transactional and reply email templates optimized for desktop, tablet, and mobile mail clients.

### 7. Toastr Notification System
- 6 notification statuses: `Success`, `Warning`, `Danger`, `Error`, `Info`, `Important`.
- Custom SVG icons, dark theme styling, animated countdown bars, and automatic duplicate prevention.

### 8. System Maintenance Mode
- Instant GUI toggle to place public frontend into maintenance while preserving admin access.
- Customizable downtime headline, explanatory narrative, and estimated restoration duration.

### 9. Social Authentication (OAuth 2.0)
- Single-click social login via **Google**, **Facebook**, and **GitHub** OAuth using Laravel Socialite.
- Automatic account provisioning and profile photo synchronization.

---

## Tech Stack

- **Backend Framework**: [Laravel 12.x](https://laravel.com)
- **Programming Language**: PHP 8.2 or 8.3
- **Database Engine**: MySQL 8.0+ / MariaDB 10.4+
- **Frontend Layer**: Blade Template Engine + Tailwind CSS 3.4
- **Asset Bundler**: Vite 6.x
- **Rich Text Editor**: Summernote Lite
- **Form UI Enhancement**: Select2
- **Icons**: Phosphor Icons & Custom SVG Iconography
- **Notifications**: Toastr 2.x
- **Social Login**: Laravel Socialite

---

## Requirements

Ensure your server or local environment meets the following specifications:

- **PHP Version**: `>= 8.2.0`
- **PHP Extensions**: `BCMath`, `Ctype`, `cURL`, `DOM`, `Fileinfo`, `JSON`, `Mbstring`, `OpenSSL`, `PCRE`, `PDO`, `PDO_MySQL`, `Tokenizer`, `XML`
- **Database**: MySQL 5.7+ / MySQL 8.0+ / MariaDB 10.4+
- **Package Managers**:
  - [Composer](https://getcomposer.org/) `>= 2.2.0`
  - [Node.js](https://nodejs.org/) `>= 18.0.0` & `npm` `>= 9.0.0`
- **Local Server**: Apache (XAMPP / WampServer / Laragon) or Nginx

---

## Installation

Follow these instructions to get a local instance running:

### Step 1: Clone the Repository

```bash
git clone https://github.com/abdullahalahsan777-hub/Portfolio.git
cd Portfolio
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Install Frontend Dependencies & Compile Assets

```bash
npm install
npm run build
```

> **Development Mode:** For live hot-reloading during template development, run `npm run dev`.

### Step 4: Configure Environment Settings

Copy the example environment configuration:

```bash
cp .env.example .env
```

Generate the application encryption key:

```bash
php artisan key:generate
```

Open `.env` in your text editor and set your local database credentials:

```env
APP_NAME="Portfolio Studio"
APP_VERSION=1.4.0
APP_ENV=local
APP_DEBUG=true
SERVER_PORT=8044
APP_URL=http://127.0.0.1:8044

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portfolio
DB_USERNAME=root
DB_PASSWORD=
```

### Step 5: Run Database Migrations & Seed Default Content

Ensure your MySQL server is running, create the `portfolio` database if it doesn't already exist, and execute:

```bash
php artisan migrate --seed
```

This creates all database tables and seeds:
- The default **Administrator** user account.
- Demo portfolio content (projects, skills, services, FAQs, testimonials, pricing plans, and articles).
- Initial site settings across all 7 themes.

### Step 6: Create Storage Symlink

Expose uploaded images, media assets, and PDF resumes to the public web:

```bash
php artisan storage:link
```

### Step 7: Launch the Application

**On Windows:**
```cmd
dev.bat
```

**On Linux / macOS / Git Bash:**
```bash
./dev.sh
```

**Or natively using artisan:**
```bash
php artisan serve
```
*(Artisan automatically reads `SERVER_PORT` directly from your `.env` without any extra flags)*
```

> **Note**: `dev.sh` automatically launches the complete development environment, running the Laravel HTTP application server, background email queue listener, and Vite frontend asset bundler concurrently.

Visit the application in your browser (using your configured `SERVER_PORT` in `.env`, default `8044`):
- **Public Portfolio**: [http://127.0.0.1:8044](http://127.0.0.1:8044)
- **Admin Control Panel**: [http://127.0.0.1:8044/login](http://127.0.0.1:8044/login)

> **Port Configuration**: The server port is controlled exclusively by `SERVER_PORT` in your `.env` file. Changing `SERVER_PORT` in `.env` immediately updates `php artisan serve`, `dev.sh`, OAuth callback URLs, and the admin panel link badge without requiring any code modifications.

---

## Default Credentials

Upon running `php artisan db:seed`, the system creates the default administrator:

| Parameter | Default Value | Notes |
| :--- | :--- | :--- |
| **Login URL** | `/login` or `/admin` | Redirects to Admin Dashboard upon login |
| **Email Address** | `admin@portfolio.local` | Can be updated in Admin > Profile Settings |
| **Password** | `admin123` | Please change this upon first login |
| **Access Role** | `admin` | Full system privileges |

---

## Maintenance & Operations

### 1. Switching Themes

Change the active theme anytime without editing code:
1. Log in to the Admin Control Panel.
2. Navigate to **System Settings > Theme Settings** (`/admin/settings/theme`).
3. Select any of the 7 themes (`developer`, `digital_designer_illustrator`, `graphic_designer`, `uiux_designer`, `app_developer`, `app_software_developer`, `laravel_developer`).
4. Select your preferred color mode: **Dark**, **Light**, or **System**.
5. Click **Apply Theme Changes**.

Via Command Line:
```bash
php artisan tinker --execute="App\Models\SiteSetting::set('active_theme', 'digital_designer_illustrator', 'theme');"
```

---

### 2. System Maintenance Mode

Put the frontend into maintenance mode during upgrades while keeping the admin dashboard accessible:

- **Via Admin GUI**:
  1. Navigate to **Maintenance Mode** (`/admin/maintenance`).
  2. Toggle **Maintenance Status** to `Enabled`.
  3. Enter custom **Headline**, **Maintenance Narrative**, and **Estimated Duration**.
  4. Click **Save Maintenance Settings**.
- **Via Artisan CLI**:
  ```bash
  # Enable Maintenance
  php artisan down --secret="portfolio-admin-bypass"
  
  # Disable Maintenance
  php artisan up
  ```

---

### 3. Brand & Image Management

Manage brand assets under **System Settings > Image Upload** (`/admin/settings/images`):

1. **Software Logo**: Used in large branding locations and document headers.
2. **Favicon**: Displayed in browser tabs and mobile bookmark cards.
3. **Mini Logo**: Square monogram icon for compact headers.
4. **Placeholder Avatar**: Default profile photo placeholder.
5. Click **Upload** on any card to choose a new file, and click **SAVE IMAGES**.

---

### 4. Two-Word Logo Configuration

Configure a two-word logo with distinct primary and accent colors:

1. Go to **System Settings > Image Upload** (`/admin/settings/images`).
2. Locate the **Two-Word Logo** card.
3. Enter your **Word 1 (Primary)** and **Word 2 (Accent)**.
4. Watch the preview canvas update in real time.
5. Click **SAVE IMAGES** to persist changes across all theme navigation headers.

---

### 5. Page Elements Management

Control content blocks across all 8 core website pages under **Page Elements** (`/admin/pages`):

- **Home Elements** (`/admin/pages/home`): Edit Hero headline, dynamic counter stats, services overview, pricing tiers, skills matrix, testimonials, and FAQs.
- **About Elements** (`/admin/pages/about`): Edit personal narrative bio, core philosophy, and executive metric cards.
- **Service Elements** (`/admin/pages/service`): Configure service offerings, deliverables, and CTA banners.
- **Portfolio Elements** (`/admin/pages/project`): Manage project showcase items, client metadata, GitHub links, and live URLs.
- **Resume Elements** (`/admin/pages/resume`): Upload new PDF CV documents, configure skill levels, and update career timelines.
- **Blog Elements** (`/admin/pages/blog`): Publish articles with markdown/rich text, cover images, and category tags.

---

### 6. Message & Inquiry Center

Access inquiries submitted via frontend contact forms under **Messages** (`/admin/messages`):
- View sender's Name, Email, Phone, Subject, and Full Message.
- Gmail-inspired two-line preview with attachment chips.
- Direct reply with CC, BCC, and document attachments dispatched to background queue.
- Toastr notifications on successful queued dispatch.

---

### 7. System & Browser Diagnostics Hub

Monitor runtime errors and frontend console events under **System Logs** (`/admin/logs`):
- **Live Monitoring**: Real-time view of backend controller exceptions and client browser console errors.
- **Two-Row Diagnostic Cards**: Monitor counts across all severity levels, 24-hour activity, runtime stack, environment, and disk footprint.
- **One-Click Download**: Export all logs combined in datetime-descending order as `System & Browser Diagnostics.log`.
- **One-Click Clear**: Empty both `browser.log` and `laravel.log` simultaneously.
- **Instant Refresh**: Reload both log files fresh (`?source=all`).

---

### 8. Social Authentication (Google, Facebook & GitHub)

Configure OAuth credentials in `.env` to enable single-click social login:

```env
# Google OAuth
GOOGLE_CLIENT_ID="your-google-client-id"
GOOGLE_CLIENT_SECRET="your-google-client-secret"
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"

# Facebook OAuth
FACEBOOK_CLIENT_ID="your-facebook-app-id"
FACEBOOK_CLIENT_SECRET="your-facebook-app-secret"
FACEBOOK_REDIRECT_URI="${APP_URL}/auth/facebook/callback"

# GitHub OAuth
GITHUB_CLIENT_ID="your-github-client-id"
GITHUB_CLIENT_SECRET="your-github-client-secret"
GITHUB_REDIRECT_URI="${APP_URL}/auth/github/callback"
```

1. **Google Console**: Obtain credentials from [Google Cloud Console > Credentials](https://console.cloud.google.com/apis/credentials).
2. **Facebook Developers**: Create an app and obtain credentials from [Meta for Developers](https://developers.facebook.com/apps/).
3. **GitHub OAuth Apps**: Create an OAuth App in [GitHub Developer Settings](https://github.com/settings/developers) with the callback URL above.

Users signing in via OAuth without a local password automatically see a **Set Your Password** button in the profile dropdown (and Admins/Superadmins see it in **User Management**), opening the reusable `#setPasswordModal` popup to add email-and-password sign-in anytime.

---

### 9. Performance & Cache Optimization

When deploying updates or modifying configuration, execute these standard cache commands:

```bash
# Clear application caches
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

# Re-cache for production performance
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize
php artisan optimize
```

---

### 10. Queue & Background Processing

For asynchronous email dispatch and background tasks:

```bash
php artisan queue:work --tries=3 --timeout=90
```

---

### 11. Help Center, Uploaded Themes, User Resume PDF & JSON Read Receipts

- **Help Center (`/admin/help-center`)**: Admin & Superadmin menu directly below **Notifications** hosting **Software Version & GitHub Update Control**, **Application Cache & Speed Management**, and **Jobs Queue & Background Worker Control**.
- **Uploaded Theme Engine (ZIP)**: Upload custom HTML theme ZIP archives from **Theme Settings**; background jobs extract, convert icons to inline SVG, isolate styles (`uploaded_theme_host.css`), generate a database seeder, register dynamic routes, and support download/delete.
- **User-Wise Resume (CV) PDF**: Each user uploads and manages their own PDF under `public/uploads/resume/user_{id}/`; `/download-cv` serves the logged-in user's own resume (falling back to the Superadmin/site PDF for guests).
- **JSON Notification Read Receipts**: Notifications store independent read entries in a JSON `read` column separated by `superadmin`, `admin`, and `user` (`user_id`, `name`, `role`, `read_at`, and best-effort `mac_address`), with **Admin Read** / **User Read** summary cards, right-side filter drawers, full-page AJAX filtering, and instant read/unread color updates.
- **Consistent Admin Filter Drawers**: Right-side slide-over filter drawers across **Notifications**, **User Management** (with Third-Party App summary card & OAuth badges), **Send Mail** (with **Email List** count title), and **Client Inquiries** (with toolbar **Per page** capsule), plus inline **Sort** & **Searchbox** on **Subscribers**.

---

### 12. Uploaded Theme Engine (ZIP) with AI Agent & Persona Review

Administrators and Superadmins can upload any standalone HTML theme `.zip` from **System Settings > Theme Settings** (`/admin/settings/theme`). Provide only the **Theme Name** and **ZIP file** — Portfolio Studio analyzes, converts, seeds, reviews, isolates, and activates the theme automatically in the background via the Laravel Jobs Queue (`ProcessUploadedThemeJob` + detached CLI worker):

1. **Archive Extraction & Structure Analysis (Step 1/7)**: Extracts the uploaded ZIP, locates HTML pages (`Home`, `About`, `Blog`, `Blog Detail`, `Contact`, `FAQ`, `Gallery`, `Portfolio`, plus extra pages), detects stylesheets, scripts, plugins, images, and the theme's native color palette / default light or dark mode.
2. **Scaffolding Views, Assets & Plugins (Step 2/7)**: Creates `resources/views/frontend/themes/{theme_key}/` for Blade templates, copies CSS/JS to `resources/css/frontend/` and `resources/js/frontend/`, places required vendor libraries in `public/assets/plugins/{plugin}/`, strips promotional/previous-owner branding, and registers missing named public routes.
3. **Inline SVG Icon Conversion & Dynamic Settings Binding (Step 3/7)**: Converts icon font references (`<i>` classes) into clean inline React-style SVGs via `ReactIconSvgConverter`, wires logos/favicons/placeholders from Site Settings, connects Social Media links, keeps navbar backgrounds full-width with dropdown submenu contrast fixes, and formats footer phone/email with `nowrap`.
4. **Content Extraction & Database Seeding (Step 4/7)**: Parses extracted page content, generates a reusable database seeder file under `database/seeders/`, and runs it to populate database records with zero static frontend data.
5. **4-Persona AI Agent Design & Code Review (Step 5/7)**: Runs `ThemeAiPersonaReviewer` using the project's canonical `.agents/personas/` (**Lead Full-Stack Architect**, **Modern UI/UX Designer**, **QA & Deploy Engineer**, and **Context Inference Expert**) together with `uploaded_theme_host.css` stylesheet isolation so the uploaded theme keeps its original layout while staying completely separated from the CMS admin styling. Verifies light/dark contrast parity, FAQ/accordion visibility, Material Color Swatch binding, and writes `public/themes/{theme_key}/ai-persona-review.json`.
6. **Theme Registration, Color Swatch & Activation (Step 6/7)**: Registers the theme's extracted multi-color swatch inside the frontend **Material Color Swatch** drawer, auto-selects the theme's detected light/dark mode, and marks the newly uploaded theme as **Active**.
7. **Cleanup, Notifications, Download & Safe Delete (Step 7/7)**: Deletes the temporary upload ZIP, dispatches stage-by-stage notifications independently to every Admin and Superadmin, and supports one-click **Download (.zip)** for any theme (default or uploaded). Only uploaded themes can be deleted (`ProcessDeleteThemeJob` removes views, CSS/JS, plugins, and generated assets); themes uploaded by a **Superadmin** can only be deleted by a **Superadmin**.

---

## AI Agents & Universal Developer Intelligence System

Portfolio Studio CMS incorporates a cross-agent **Developer Intelligence System** engineered to provide continuous, high-fidelity context, architectural rules, and tech stack guidelines across all major AI coding agents.

### Supported AI Coding Agents

Every supported agent operates from a unified configuration root linked to our canonical skills engine in `.agents/`:

| AI Platform | Root Config | Directory Rules | Execution Target & Role |
| :--- | :--- | :--- | :--- |
| **Gemini / Antigravity** | [`GEMINI.md`](GEMINI.md) | [`.gemini/config.json`](.gemini/config.json) | Deep reasoning, full-stack architectural synthesis, shell automation |
| **Claude Code** | [`CLAUDE.md`](CLAUDE.md) | [`.claude/settings.json`](.claude/settings.json) | CLI autonomous coding, refactoring, context-aware command execution |
| **Cursor** | [`.cursorrules`](.cursorrules) | [`.cursor/rules/*.mdc`](.cursor/rules/) | Inline completions, Composer multi-file agentic edits, MDC rules |
| **Windsurf / Windframe** | [`.windsurfrules`](.windsurfrules) | [`.windsurf/rules/project-rules.md`](.windsurf/rules/project-rules.md) | Cascade flow, reactive debugging, multi-file code generation |
| **ChatGPT / Copilot** | [`.github/copilot-instructions.md`](.github/copilot-instructions.md) | [`chatgpt-instructions.md`](chatgpt-instructions.md) | Codebase navigation, test synthesis, explanation, PR review |
| **Devin** | [`devin.json`](devin.json) | [`.devin/instructions.md`](.devin/instructions.md) | End-to-end autonomous ticket execution, PR verification |
| **Goose / Codex** | [`.goosehints`](.goosehints) | [`.codex/instructions.md`](.codex/instructions.md) | Terminal tool calling, command automation, agentic scripting |

---

### AI Engineering Skills Suite

The canonical skills repository is located at [`.agents/skills/`](.agents/skills/) and indexed via [`.agents/agents-manifest.json`](.agents/agents-manifest.json):

1. **`laravel-php8.md`**: Laravel 11/12+ & PHP 8.3+ architectural patterns, strict typing, `AutoSortOrderById` trait, and FormRequest validation.
2. **`tailwind-flowbite.md`**: Modern Tailwind CSS v4 pipeline (`@import "tailwindcss";`), Flowbite dark mode, and ISO `YYYY-MM-DD` datepicker standardization.
3. **`material-ui-ux.md`**: Material 3 dynamic 9-accent palette, CSS variables (`--theme-primary`, `--theme-primary-glow`, `--theme-on-primary`), and YIQ contrast calculations.
4. **`alpinejs-reactive.md`**: Declarative UI micro-interactions, modal management, transition lifecycles, and zero-FOUC state initialization.
5. **`jquery-datatables-sortable.md`**: SortableJS drag-and-drop table sequencing, jQuery DataTables, and real-time Toastr alert feedback.
6. **`nodejs-vite-pipeline.md`**: Vite 7 build optimization, `@tailwindcss/vite` integration, and manifest verification.
7. **`angularjs-slider.md`**: Dynamic hero slider bridge (`laravel_developer` theme) ensuring conflict-free coexistence with modern toolchains.
8. **`react-phosphor-icons.md`**: Modern icon system supporting Phosphor web font classes and responsive SVG vectors.
9. **`conversation-inquiry.md`**: Client communications hub, Gmail-style dark mode mailbox, and background draft autosave using UUID `temp_id`.
10. **`post-deploy-verification.md`**: Automated test runner (`php artisan test`), view cache purge, and release verification checklist.

---

### Architectural Personas

Specialized prompt personas in [`.agents/personas/`](.agents/personas/) guide AI agents during complex engineering and design tasks:

- **Lead Full-Stack Architect** ([`lead-fullstack-architect.md`](.agents/personas/lead-fullstack-architect.md)): Protects system architecture, enforces zero hardcoded static data, and hardens security.
- **Modern UI/UX Designer** ([`modern-ui-ux-designer.md`](.agents/personas/modern-ui-ux-designer.md)): Drives Awwwards-level aesthetics, dark luxury minimalism, micro-glows, and fluid typography.
- **QA & Deploy Engineer** ([`qa-deploy-engineer.md`](.agents/personas/qa-deploy-engineer.md)): Enforces 100% green test passes, validates Vite asset manifests, and maintains the self-healing GitHub updater.
- **Context Inference Expert** ([`context-inference-expert.md`](.agents/personas/context-inference-expert.md)): Infers implicit patterns from commit history and codebase conventions to prevent regressions.

---

### Cross-Agent Interoperability Architecture

```mermaid
flowchart TD
    subgraph Agents["Supported AI Coding Agents"]
        G["Gemini / Antigravity"]
        C["Claude Code"]
        CR["Cursor"]
        W["Windsurf / Windframe"]
        CG["ChatGPT / Copilot"]
        D["Devin"]
        CO["Goose / Codex"]
    end

    subgraph Core["Canonical Intelligence Engine (.agents/)"]
        M["agents-manifest.json"]
        S["10 Modular Skills"]
        P["4 Architectural Personas"]
    end

    subgraph App["Portfolio Studio Application Stack"]
        L["Laravel 12.x / PHP 8.3+"]
        T["Tailwind v4 + Flowbite"]
        V["Vite 7 Pipeline"]
        DB[("MySQL / SQLite")]
    end

    Agents --> M
    M --> S
    M --> P
    S --> App
    P --> App
```

---

## Directory Structure

```plaintext
portfolio/
├── .agents/                    # Universal AI Multi-Agent Skills & Personas Core
│   ├── agents-manifest.json    # Machine-readable AI Agent & Skill Registry
│   ├── README.md               # Master AI Multi-Agent Architectural Guide
│   ├── personas/               # 4 Strategic Engineering & Design Personas
│   └── skills/                 # 10 Technology & Subsystem Skills Rulebooks
├── .claude/                    # Claude Code CLI settings
├── .codex/                     # Codex Agent execution instructions
├── .cursor/rules/              # Cursor IDE .mdc Rulebooks
├── .devin/                     # Devin Autonomous Agent Runbook
├── .gemini/                    # Gemini & Antigravity configuration
├── .github/                    # GitHub Copilot workspace instructions
├── .windsurf/rules/            # Windsurf Cascade Project Rules
├── CLAUDE.md                   # Claude Code Developer Directives
├── GEMINI.md                   # Gemini / Antigravity Guide
├── .cursorrules                # Cursor IDE Global Directives
├── .windsurfrules              # Windsurf Global Directives
├── chatgpt-instructions.md     # ChatGPT Project Instructions
├── devin.json                  # Devin AI Configuration
├── .goosehints                 # Goose CLI Agent Hints
├── app/
│   ├── Helpers/
│   │   └── Helper.php          # Global Application Helper Utilities (currentUser, flash, etc.)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin Suite (Pages, Settings, Logs, Blog, Messages, etc.)
│   │   │   ├── Auth/           # Authentication Controllers (Login, Socialite, Password Reset)
│   │   │   └── Frontend/       # Multi-Theme Frontend Routing & Inquiries
│   │   └── Middleware/         # Admin Authentication, Maintenance & Guard Syncing
│   ├── Mail/                   # Mailable Classes (InquiryReplyMail, etc.)
│   ├── Models/                 # Eloquent Models (Project, Service, Blog, SiteSetting, etc.)
│   └── Notifications/          # Email & Database Notifications
├── config/                     # Framework & App Configurations (Cache, Logging, Auth, etc.)
├── database/
│   ├── migrations/             # Database Schema Migrations
│   └── seeders/                # Demo Content & Admin Seeders
├── public/
│   ├── images/defaults/        # Default Logos, Favicons, and Placeholders
│   ├── uploads/                # User Uploaded Media (Projects, Avatars, Attachments)
│   └── build/                  # Compiled Production Vite Assets
├── resources/
│   ├── css/                    # Tailwind CSS Architecture
│   ├── js/                     # Application Scripts & Tooling
│   └── views/
│       ├── admin/
│       │   ├── components/     # Reusable UI (Pro Pagination, etc.)
│       │   ├── logs/           # Unified System & Browser Diagnostics Interface
│       │   ├── messages/       # Inquiries & Mailbox Center
│       │   └── pages/          # 8-Page CMS Elements
│       ├── auth/               # Login, Socialite & Password Recovery Views
│       ├── emails/             # Mobile-Responsive HTML Email Templates
│       ├── frontend/
│       │   └── themes/         # 6 Switchable Theme Layouts & Partials
│       └── partials/           # Browser Error Beacon, Toastr & Global Partials
├── routes/
│   ├── web.php                 # Public Frontend, Socialite & Protected Admin Routes
│   └── console.php             # Custom Artisan Maintenance Commands
├── storage/
│   └── logs/                   # Unified Logs (laravel.log, browser.log)
├── .env.example                # Documented Environment Variable Blueprint
├── composer.json               # PHP Dependencies
├── dev.sh                      # Development Server Launcher (Server, Queue & Vite)
├── package.json                # Frontend Dependencies & Vite Scripts
├── tailwind.config.js          # Tailwind Color System & Font Extensions
└── vite.config.js              # Vite Compilation Pipeline
```

---

## Security Best Practices

1. **Environment Protection**: Never commit your `.env` file to version control. Keep `.env` in `.gitignore`.
2. **App Debug Mode**: In production environments, always set `APP_DEBUG=false` in `.env`.
3. **Admin Password**: Immediately update the default password (`admin123`) after installation via **Admin > Profile Settings**.
4. **File Permissions**:
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```
5. **Secure Cookies & HTTPS**: When deploying to production with SSL, set `SESSION_SECURE_COOKIE=true` in `.env`.

---

## Changelog

> Full master ledger: [`CHANGELOG.md`](CHANGELOG.md) &bull; Dedicated version changelogs: [`docs/releases/CHANGELOG_v*.md`](docs/releases/)

### [`v1.4.0 (LTS)`](https://github.com/abdullahalahsan777-hub/Portfolio/tree/version/v1.4.0) — *Uploaded Theme Engine, JSON Read Receipts, Help Center & OAuth Suite* (December 30, 2026) — [`Full Changelog`](docs/releases/CHANGELOG_v1.4.0.md)

- **Uploaded Theme Engine (ZIP)**: Background queue upload/delete, `uploaded_theme_host.css` style isolation, React SVG icon conversion, dynamic page routes, auto-detected light/dark defaults, and Material Color Swatch integration.
- **GitHub OAuth & Global `Set Your Password` Modal**: Added GitHub social sign-in alongside Google/Facebook and a reusable `#setPasswordModal` popup in profile and User Management menus.
- **User-Wise Resume (CV) PDF**: Isolated per-user Resume PDF storage (`public/uploads/resume/user_{id}/`) with authenticated downloads on `/download-cv`.
- **JSON Notification Read Receipts**: Replaced `is_read` and `read_at` with role-separated JSON tracking (`superadmin`, `admin`, `user`) storing `user_id`, `name`, `role`, `read_at`, and best-effort `mac_address`, plus **Admin Read** / **User Read** summary cards, detailed natural messages, right-side filter drawer, full-page AJAX filtering, and instant optimistic read/unread background updates.
- **Admin UI Consistency & Help Center**: Right-side filter drawers on **User Management**, **Send Mail**, and **Client Inquiries**; **Third-Party App** summary card & OAuth badges; inline **Sort** & **Searchbox** on **Subscribers**; and new admin-only **Help Center** menu (`/admin/help-center`) below **Notifications** hosting GitHub Updates, Cache Management, and Jobs Queue controls.
- **Branch-Connected Version Control**: Created `version/v1.0.0` – `version/v1.4.0` branches and linked every release card directly to its GitHub branch.

### [`v1.3.0 (LTS)`](https://github.com/abdullahalahsan777-hub/Portfolio/tree/version/v1.3.0) — *Final Long-Term Support (LTS) Release* (December 11, 2026) — [`Full Changelog`](docs/releases/CHANGELOG_v1.3.0.md)

- **Mobile-First Responsive Polish Across All 7 Themes**:
  - Unified mobile navigation headers and interactive drawers with quick Contact CTA and CV download actions, non-overflowing truncated wordmarks, and viewport-scrollable mobile menus.
  - Responsive hero slider portraits, decorative backdrops, scaled typography, `.uiux-split-circle` / flower backdrop bounds, 3-column mobile KPI layout in UI/UX Designer, bottom-right docked mobile Palette Switcher, and horizontal-overflow protection across footers and `.prose` articles.
- **7 Dual-Mode Portfolio Themes & Material Palette Engine**:
  - Full Light & Dark mode contrast parity across `developer`, `uiux_designer`, `graphic_designer`, `app_developer`, `app_software_developer`, `digital_designer_illustrator`, and `laravel_developer`.
  - 9-preset Material Palette 3 switcher with automatic YIQ foreground polarity, Light Mode theme-tinted surfaces, crisp accessible ink mixing, and redesigned Light Mode hover inversions.
  - Replaced legacy upward card lift with stationary conic-gradient perimeter border-slide & soft shadow hover transitions across all sections and nested pages, plus theme-matched desktop & mobile navigation hovers.
- **Dynamic Hero Sliders Module (`Admin -> Website -> Sliders`)**:
  - Added database `sliders` table, `Slider` model, `Admin\SliderController`, and seeded 21 slides across all 7 themes.
  - Multi-directional hero entrance animations and synchronized `3000ms` (3-second) autoplay across Hero and Testimonials sliders.
- **Admin Composer & Global Summernote Fixes**:
  - Fixed global Summernote text/background color dropdown clipping and out-of-container overflow across Edit Home and admin rich-text modules.
  - Streamlined `Compose Campaign Email` toolbar (`Search`, `Audience Group`, `Check All`, `Uncheck All` in a single row), 5-row scrollable recipient container, and live selection counter (`Showing X recipient(s)` / `X Recipient(s) Selected`).
- **Theme-Scoped Sort Ordering Engine**:
  - Applied independent `1..N` sequential sort order scoping to all Website group modules (`sliders`, `services`, `projects`, `galleries`, `skills`, `resume_items`, `pricing_plans`, `testimonials`, `blog_posts`, `faqs`), eliminating cross-theme collisions.
  - Compound ordering separation for `resume_items` scoped by both `type` (`education`, `experience`) and `theme`.
  - Implemented `AutoSortOrderById` Eloquent model trait and modular SortableJS drag-and-drop persistence via `ReorderController` (`/admin/reorder`).
- **Flowbite Dark UI & Datepicker Modernization**:
  - Integrated Tailwind CSS v4 + Vite 7 build pipeline and Flowbite dark UI components with ISO `yyyy-mm-dd` autohiding datepicker.
- **Zero Static Data & Database Hardening (100% DB Purity)**:
  - Audited all 76 frontend views and eliminated all remaining hardcoded dummy testimonial, project, service, process-step, and profile/timeline arrays in favor of 100% dynamic MySQL database queries.

### [`v1.2.0`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.2.0) — *Stable Release* (October 2, 2026) — [`Full Changelog`](docs/releases/CHANGELOG_v1.2.0.md)

- **Enterprise Security Hardening**:
  - Added root gateway `.htaccess` policy blocking direct HTTP access to `.env`, `composer.json`, `.git`, and core Laravel folders.
  - Hardened `public/uploads/.htaccess` and `storage/app/public/.htaccess` disabling PHP engine (`php_flag engine off`) and denying script execution.
  - Implemented core `uploadFile()` extension blacklist prohibiting `.php`, `.phtml`, `.phar`, `.sh`, `.exe`, `.bat`, etc.
  - Registered `SecurityHeadersMiddleware` injecting `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `X-XSS-Protection`, `Referrer-Policy`, and `Permissions-Policy`.
  - Added anti-brute-force `throttle` rate limiting across contact form (15/min), newsletter (15/min), and authentication routes (10/min).
  - Bounded client diagnostic log payload sizes and filtered third-party ad-blocker extension noise from `browser.log`.
- **Software Version Control Center**:
  - Implemented `/admin/versions` hub allowing administrators to audit, compare, and directly download every version archive (.zip and .tar.gz).
- **Responsive Layout Polish**:
  - Pinned 100vh admin sidebar with custom slim scrollbar.
  - Fixed mobile and desktop layout collisions on notifications, users, subscribers, and logs datalists.

### [`v1.1.9`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.1.9) — *Stable Release* (September 15, 2026) — [`Full Changelog`](docs/releases/CHANGELOG_v1.1.9.md)

- **Newsletter Subscription Subsystem**:
  - Implemented public subscription endpoint (`/newsletter/subscribe`) with duplicate check and validation.
  - Built Admin Subscriber Management module (`/admin/subscribers`) with bulk deletion, quick copy email, and direct mailto actions.
  - Added real-time Newsletter audience health and growth metrics card on Admin Dashboard.
- **Pro Mathematical Windowed Pagination**:
  - Completely refactored `admin.components.pagination` with dynamic sliding windowing (1 2 3 [4] 5 ... 11), capping buttons to 7 items and eliminating scrollbars.
- **Scroll-to-Top Interaction**:
  - Added automatic timer to hide the back-to-top button when scrolling stops across all themes.

### [`v1.1.8`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.1.8) — *Stable Release* (September 1, 2026) — [`Full Changelog`](docs/releases/CHANGELOG_v1.1.8.md)

- **Diagnostics UI Refinement**:
  - Reorganized diagnostic metrics into **two dedicated rows of 5 cards** covering log severity distributions and runtime health (`PHP 8.2 • Laravel v12.0`, Environment/Debug status, storage footprint).
  - Streamlined toolbar: Removed manual test error buttons to maintain a clean production view.
  - Added one-click **Download** combining both Browser and Laravel log data sorted descending by datetime as `System & Browser Diagnostics.log`.
  - Added dual-file **Clear** emptying both `browser.log` and `laravel.log` simultaneously.
  - Enhanced **Refresh** button to reload and fetch all live log data across both engines.
  - Added `today` and `backend` status filter options.

### [`v1.1.4`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.1.4) — *Stable Release* (August 2, 2026) — [`Full Changelog`](docs/releases/CHANGELOG_v1.1.4.md)

- **Mailbox & Inquiry Overhaul**:
  - Redesigned Inquiries Index with Gmail-style dark mode, two-line preview, and hover action triggers.
  - Implemented real-time autosave drafts using UUID `temp_id` tokens.
  - Added VIP importance badge inheritance based on client sender history.
  - Supported asynchronous attachment upload for documents and images with chip badges.
  - Sequential background queue email reply dispatch with Toastr integration.
  - Filtered dashboard inquiries stream specifically for inbox inquiries.
- **Mobile-Responsive Email Templates**:
  - Overhauled all notification and reply email templates for seamless responsiveness across mobile, tablet, and desktop clients.

### [`v1.1.1`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.1.1) — *Stable Release* (July 1, 2026) — [`Full Changelog`](docs/releases/CHANGELOG_v1.1.1.md)

- **System Maintenance & Infrastructure Hub**:
  - Instant GUI toggle to take frontend offline with customized HTTP 503 downtime message and duration banner.
  - Automated broadcast notification emails to all registered users upon maintenance mode toggling.
  - Real-time database storage telemetry (MySQL `information_schema` and SQLite calculation).
  - Integrated controls to purge compiled views, route caches, and application configurations.

### [`v1.1.0`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.1.0) — *Feature Release* (June 1, 2026) — [`Full Changelog`](docs/releases/CHANGELOG_v1.1.0.md)

- **Custom Error Pages Suite**:
  - Implemented comprehensive branded error pages for 400, 401, 403, 404, 405, 408, 410, 429, 500, 502, 503, and 504.
  - Created interactive error preview showcase hub (`/errors`).
  - Added structured exception reporting capturing route, action, method, URL, user identity, and IP address.
- **Developer Experience & Helper Utilities**:
  - Added `currentUser(): ?User` helper in base `Controller` and `app/Helpers/Helper.php`.
- **Socialite Authentication**:
  - Integrated Google and Facebook OAuth sign-in workflows with automatic user provisioning.

### [`v1.0.0`](https://github.com/abdullahalahsan777-hub/Portfolio/releases/tag/v1.0.0) — *Official Public Release* (May 1, 2026) — [`Full Changelog`](docs/releases/CHANGELOG_v1.0.0.md)

- **Multi-Theme Engine**: 6 distinct frontend portfolio personas (`developer`, `digital_designer_illustrator`, `graphic_designer`, `uiux_designer`, `app_developer`, `app_software_developer`).
- **Admin Control Panel**: Dark control center with real-time statistics and responsive sidebar navigation.
- **Brand & Logo Studio**:
  - Vector Software Logo & Mini Monogram uploads.
  - Browser Favicon (`.ico`/`.svg`) and Avatar Placeholders.
  - Two-Word Logo: Dynamic primary and accent wordmarks with real-time browser preview, monogram initials generator, and optional graphic upload.
- **Page Elements CMS**: In-browser editor for static subviews and database-driven dynamic section cards across all 8 pages.
- **Toastr Notification System**: 6 distinct status levels (`Success`, `Warning`, `Danger`, `Error`, `Info`, `Important`) with custom SVG icons.
- **Inquiries & Message Hub**: AJAX contact form lead capture with unread status tracking and direct email reply integration.

## Troubleshooting

#### Q: Uploaded images or resumes return 404 Not Found.
**A:** Run `php artisan storage:link` to create the symbolic link between `storage/app/public` and `public/storage`. Also verify folder permissions on `public/uploads`.

#### Q: Styles or JavaScript updates do not reflect in the browser.
**A:** Run `npm run build` to recompile assets with Vite, followed by `php artisan view:clear`.

#### Q: Database connection error (`Access denied for user 'root'`).
**A:** Check `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` and verify your MySQL service is running in XAMPP or your hosting control panel.

---

## License

This software is open-source software licensed under the [MIT License](LICENSE).
