# Skill: Uploaded Theme Engineering, AI Persona Polish & Style Isolation

## Context & Overview
All custom HTML or Blade theme ZIP packages uploaded via **Theme Settings -> Upload Theme** must follow strict architectural separation from the core Portfolio Studio software styles, while leveraging all four project personas (**Lead Full-Stack Architect**, **Modern UI/UX Designer**, **Context Inference Expert**, and **QA & Deploy Engineer**).

---

## 1. Strict Style Isolation (`uploaded_theme_host.css` vs `app.css`)
- **Built-in Themes & Admin Panel**: Load the full software bundle `resources/css/app.css` (`frontend.css`, 7 built-in theme stylesheets, `hero_slider.css`, `scroll_animations.css`, `admin.css`).
- **Uploaded Custom Themes**: Must load `resources/css/uploaded_theme_host.css` cleanly in `resources/views/frontend/layouts/frontend.blade.php` instead of `resources/css/app.css`, preventing core software unlayered typography (`frontend.css`), admin styles, or built-in theme rules from bleeding into uploaded designs.
- **Uploaded Theme Directory Isolation**:
  - Views: `resources/views/frontend/themes/{theme}/`
  - Source CSS/JS: `resources/css/frontend/{theme}/` & `resources/js/frontend/{theme}/`
  - Public Runtime Assets: `public/themes/{theme}/` (`css/`, `js/`, `assets/`, `colors.json`, `ai-persona-review.json`)
  - Bundled Plugins: `public/assets/plugins/{plugin_name}/` (never touching built-in core plugins `anime`, `d3`, `lightbox3`, `nicescroll`).

---

## 2. AI Persona Coordination During Upload & Editing
Every uploaded or edited theme passes through `App\Services\ThemeAiPersonaReviewer` and `App\Services\ThemePackageService`:

1. **Context Inference Expert (`.agents/personas/context-inference-expert.md`)**:
   - Infers folder slug, display title, primary accent, light/dark origin, canvas/surface/text/muted colors, palette swatches, and description directly from uploaded HTML/CSS without requiring manual form fields.
2. **Modern UI/UX Designer (`.agents/personas/modern-ui-ux-designer.md`)**:
   - Converts all legacy icon font placeholders (`fa-*`, `bi-*`, `bx-*`, `ri-*`, Material Icons, Lucide, Feather, Iconify) into inline **React Icons SVG** (`App\Services\ReactIconSvgConverter`).
   - Enforces YIQ / WCAG AAA contrast parity (`#0f172a` vs `#f8fafc`) across inline elements and both **Light Mode** and **Dark Mode**.
   - Binds `:root` theme CSS variables and extracted accent colors to live `--theme-primary` tokens so the 9-color **Material Palette Switcher** restyles buttons, borders, glows, nav links, and hover states seamlessly.
   - Polishes cards, buttons, forms, and navbars with smooth non-jumping micro-interactions and tactile click scaling.
3. **Lead Full-Stack Architect (`.agents/personas/lead-fullstack-architect.md`)**:
   - Strips raw PHP/unsafe Blade tags, isolates third-party plugin scripts cleanly, protects Superadmin-uploaded themes from non-superadmin deletion, and generates/runs theme-scoped database seeders (`database/seeders/*ThemeSeeder.php`).
4. **QA & Deploy Engineer (`.agents/personas/qa-deploy-engineer.md`)**:
   - Verifies all required views (`index`, `about`, `portfolio`, `gallery`, `blog`, `blog-detail`, `faq`, `contact`, `partials/header`, `partials/footer`), clears compiled Blade view caches, validates JS runtime guard (`00_runtime_guard.js`), and ensures deletion cleanly removes all theme folders, plugins, seeders, and DB records in background jobs + CLI worker.
