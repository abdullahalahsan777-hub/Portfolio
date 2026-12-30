<!-- =========================================================================
     MATERIAL COLOR SWATCH SWITCHER (Global Floating Widget + Custom Modal)
     - Dynamic swatches for ALL default themes & uploaded custom themes
     - Auto-adds and auto-activates newly uploaded theme's color swatch
     - Modern curated color swatches grid
     - Custom Color Swatch popup modal (colors, opacity, density, blur, transition, fade, glow)
     - Zero-FOUC localStorage persistence + WCAG contrast calculation
     ========================================================================= -->
@php
    $allInstalledThemes = \App\Models\SiteSetting::getAvailableThemes();
    $currentActiveKey = $activeTheme ?? \App\Models\SiteSetting::getActiveTheme();

    $defaultThemeSwatchPalettes = [
        'developer' => ['#070707', '#00ff88', '#ffffff'],
        'graphic_designer' => ['#0c0a18', '#7c3aed', '#ec4899'],
        'uiux_designer' => ['#080808', '#ccff00', '#ffffff'],
        'app_developer' => ['#070707', '#ff0033', '#ffffff'],
        'app_software_developer' => ['#080808', '#ff6b00', '#ffffff'],
        'laravel_developer' => ['#080c14', '#00e5ff', '#3d5afe'],
        'digital_designer_illustrator' => ['#cfd3d8', '#e26d9b', '#1f2127'],
    ];

    $themeSwatchesList = [];
    foreach ($allInstalledThemes as $tKey => $tMeta) {
        $tAccent = (string) ($tMeta['color'] ?? ($tMeta['accent'] ?? '#00e5ff'));
        $tSwatches = is_array($tMeta['swatches'] ?? null) && ! empty($tMeta['swatches'])
            ? array_values(array_slice(array_filter($tMeta['swatches']), 0, 3))
            : ($defaultThemeSwatchPalettes[$tKey] ?? ['#09101d', $tAccent, '#f8fafc']);

        if (count($tSwatches) === 1) {
            $tSwatches[] = $tAccent;
            $tSwatches[] = '#f8fafc';
        } elseif (count($tSwatches) === 2) {
            $tSwatches[] = $tAccent;
        }

        $themeSwatchesList[] = [
            'key' => $tKey,
            'name' => (string) ($tMeta['short'] ?? ($tMeta['name'] ?? $tKey)),
            'full_name' => (string) ($tMeta['name'] ?? $tKey),
            'accent' => $tAccent,
            'bg' => (string) ($tMeta['color_config']['bg_color'] ?? $tSwatches[0]),
            'surface' => (string) ($tMeta['color_config']['surface_color'] ?? $tSwatches[0]),
            'text' => (string) ($tMeta['color_config']['text_color'] ?? ($tSwatches[2] ?? '#f8fafc')),
            'swatches' => $tSwatches,
            'is_custom' => ! empty($tMeta['is_custom']),
            'is_active' => $tKey === $currentActiveKey,
        ];
    }

    // Place the currently active theme swatch first so newly uploaded themes immediately appear active at the top
    usort($themeSwatchesList, function (array $a, array $b): int {
        if ($a['is_active'] !== $b['is_active']) {
            return $a['is_active'] ? -1 : 1;
        }
        if ($a['is_custom'] !== $b['is_custom']) {
            return $a['is_custom'] ? -1 : 1;
        }
        return 0;
    });

    $modernSwatchesList = [
        ['key' => 'cyber_cyan', 'name' => 'Cyber Cyan', 'primary' => '#00e5ff', 'bg' => '#050b14', 'surface' => '#0c192c', 'text' => '#ecfeff', 'muted' => '#7dd3fc', 'hover' => '#22d3ee', 'active' => '#00e5ff', 'border' => '#164e63'],
        ['key' => 'sunset_orange', 'name' => 'Sunset', 'primary' => '#ff6b00', 'bg' => '#120905', 'surface' => '#211109', 'text' => '#fff7ed', 'muted' => '#fdba74', 'hover' => '#fb923c', 'active' => '#ff6b00', 'border' => '#7c2d12'],
        ['key' => 'emerald_noir', 'name' => 'Emerald', 'primary' => '#10b981', 'bg' => '#04120d', 'surface' => '#09241a', 'text' => '#ecfdf5', 'muted' => '#6ee7b7', 'hover' => '#34d399', 'active' => '#10b981', 'border' => '#065f46'],
        ['key' => 'ocean_teal', 'name' => 'Ocean Teal', 'primary' => '#00bfa5', 'bg' => '#041212', 'surface' => '#0a2424', 'text' => '#f0fdfa', 'muted' => '#5eead4', 'hover' => '#2dd4bf', 'active' => '#00bfa5', 'border' => '#115e59'],
        ['key' => 'royal_indigo', 'name' => 'Indigo', 'primary' => '#6366f1', 'bg' => '#080a1a', 'surface' => '#111533', 'text' => '#eef2ff', 'muted' => '#a5b4fc', 'hover' => '#818cf8', 'active' => '#6366f1', 'border' => '#3730a3'],
        ['key' => 'cosmic_violet', 'name' => 'Violet', 'primary' => '#8b5cf6', 'bg' => '#0d0718', 'surface' => '#1a0f30', 'text' => '#f5f3ff', 'muted' => '#c4b5fd', 'hover' => '#a78bfa', 'active' => '#8b5cf6', 'border' => '#5b21b6'],
        ['key' => 'neon_pink', 'name' => 'Neon Pink', 'primary' => '#ff4081', 'bg' => '#16060d', 'surface' => '#2a0d19', 'text' => '#fdf2f8', 'muted' => '#f9a8d4', 'hover' => '#f472b6', 'active' => '#ff4081', 'border' => '#9d174d'],
        ['key' => 'velvet_rose', 'name' => 'Velvet Rose', 'primary' => '#f43f5e', 'bg' => '#14060a', 'surface' => '#260d14', 'text' => '#fff1f2', 'muted' => '#fda4af', 'hover' => '#fb7185', 'active' => '#f43f5e', 'border' => '#9f1239'],
        ['key' => 'solar_amber', 'name' => 'Solar Amber', 'primary' => '#f59e0b', 'bg' => '#140e04', 'surface' => '#261a08', 'text' => '#fffbeb', 'muted' => '#fcd34d', 'hover' => '#fbbf24', 'active' => '#f59e0b', 'border' => '#92400e'],
        ['key' => 'acid_lime', 'name' => 'Acid Lime', 'primary' => '#aeea00', 'bg' => '#0a1004', 'surface' => '#152009', 'text' => '#f7fee7', 'muted' => '#bef264', 'hover' => '#a3e635', 'active' => '#aeea00', 'border' => '#3f6212'],
        ['key' => 'electric_blue', 'name' => 'Cobalt', 'primary' => '#2979ff', 'bg' => '#050c1a', 'surface' => '#0c1a36', 'text' => '#eff6ff', 'muted' => '#93c5fd', 'hover' => '#60a5fa', 'active' => '#2979ff', 'border' => '#1e40af'],
        ['key' => 'arctic_sky', 'name' => 'Arctic Sky', 'primary' => '#0ea5e9', 'bg' => '#f0f9ff', 'surface' => '#ffffff', 'text' => '#0c4a6e', 'muted' => '#475569', 'hover' => '#0284c7', 'active' => '#0ea5e9', 'border' => '#bae6fd'],
        ['key' => 'ivory_coral', 'name' => 'Ivory Coral', 'primary' => '#fb7185', 'bg' => '#fff8f6', 'surface' => '#ffffff', 'text' => '#1f2937', 'muted' => '#64748b', 'hover' => '#f43f5e', 'active' => '#fb7185', 'border' => '#fecdd3'],
        ['key' => 'obsidian_gold', 'name' => 'Lux Gold', 'primary' => '#eab308', 'bg' => '#0b0a07', 'surface' => '#17140d', 'text' => '#fefce8', 'muted' => '#d6d3d1', 'hover' => '#facc15', 'active' => '#eab308', 'border' => '#713f12'],
        ['key' => 'nord_slate', 'name' => 'Nord Slate', 'primary' => '#38bdf8', 'bg' => '#f8fafc', 'surface' => '#ffffff', 'text' => '#0f172a', 'muted' => '#475569', 'hover' => '#0284c7', 'active' => '#38bdf8', 'border' => '#cbd5e1'],
    ];

    $activeThemeMeta = collect($themeSwatchesList)->firstWhere('is_active', true) ?? ($themeSwatchesList[0] ?? null);
@endphp

<style id="customSwatchGlobalStyles">
    :root {
        --swatch-transition: 250ms;
        --swatch-fade: 350ms;
        --swatch-opacity: 1;
        --swatch-blur: 14px;
        --swatch-density: 1;
        --swatch-glow-intensity: 0.35;
    }

    html.has-custom-swatch body {
        background-color: var(--swatch-bg, var(--uploaded-bg, inherit)) !important;
        color: var(--swatch-text, var(--uploaded-text, inherit)) !important;
        transition: background-color var(--swatch-transition) ease, color var(--swatch-transition) ease !important;
    }

    html.has-custom-swatch .custom-uploaded-theme,
    html.has-custom-swatch .custom-theme-fallback-page {
        background-color: var(--swatch-bg, var(--uploaded-bg)) !important;
        color: var(--swatch-text, var(--uploaded-text)) !important;
        transition: background-color var(--swatch-transition) ease, color var(--swatch-transition) ease, opacity var(--swatch-fade) ease !important;
    }

    html.has-custom-swatch .card,
    html.has-custom-swatch .custom-theme-surface,
    html.has-custom-swatch .accordion-item,
    html.has-custom-swatch .faq-item,
    html.has-custom-swatch footer,
    html.has-custom-swatch .footer {
        background-color: color-mix(in srgb, var(--swatch-surface, var(--uploaded-surface, #0f172a)) calc(var(--swatch-opacity, 1) * 100%), transparent) !important;
        backdrop-filter: blur(var(--swatch-blur, 14px)) !important;
        border-color: var(--swatch-border, var(--uploaded-border, rgba(255, 255, 255, 0.14))) !important;
        color: var(--swatch-text, var(--uploaded-text, #f8fafc)) !important;
        transition: background-color var(--swatch-transition) ease, border-color var(--swatch-transition) ease, color var(--swatch-transition) ease, box-shadow var(--swatch-fade) ease, opacity var(--swatch-fade) ease !important;
    }

    html.has-custom-swatch p,
    html.has-custom-swatch .text-muted,
    html.has-custom-swatch .custom-theme-muted {
        color: var(--swatch-muted, var(--uploaded-muted, #94a3b8)) !important;
        transition: color var(--swatch-transition) ease !important;
    }

    html.has-custom-swatch a:hover,
    html.has-custom-swatch .nav-link:hover,
    html.has-custom-swatch button:hover {
        transition: color var(--swatch-transition) ease, background-color var(--swatch-transition) ease, border-color var(--swatch-transition) ease, box-shadow var(--swatch-fade) ease !important;
    }

    html.has-custom-swatch a:not(.btn):not(.btn-primary):not(.custom-theme-btn):hover,
    html.has-custom-swatch .nav-link:hover {
        color: var(--swatch-hover, var(--theme-primary)) !important;
    }

    html.has-custom-swatch .nav-link.active,
    html.has-custom-swatch .active > .nav-link,
    html.has-custom-swatch .btn-primary,
    html.has-custom-swatch .custom-theme-btn {
        background-color: var(--swatch-active, var(--theme-primary)) !important;
        border-color: var(--swatch-active, var(--theme-primary)) !important;
        box-shadow: 0 10px 28px -8px rgba(var(--theme-primary-rgb), var(--swatch-glow-intensity, 0.35)) !important;
        transition: all var(--swatch-transition) ease !important;
    }

    html.has-custom-swatch .custom-uploaded-theme section,
    html.has-custom-swatch main section {
        padding-block: calc(3.5rem * var(--swatch-density, 1));
        transition: padding var(--swatch-transition) ease, opacity var(--swatch-fade) ease !important;
    }

    #paletteMenu .palette-scroll::-webkit-scrollbar,
    #customSwatchModal .swatch-modal-scroll::-webkit-scrollbar {
        width: 4px;
    }
    #paletteMenu .palette-scroll::-webkit-scrollbar-thumb,
    #customSwatchModal .swatch-modal-scroll::-webkit-scrollbar-thumb {
        background: rgba(148, 163, 184, 0.35);
        border-radius: 9999px;
    }
</style>

<div id="fixedPaletteWidget" class="fixed right-3 bottom-20 sm:bottom-auto sm:top-1/2 sm:-translate-y-1/2 sm:right-5 z-[9999] flex items-end sm:items-center select-none font-['Plus_Jakarta_Sans'] pointer-events-auto">
    <!-- Palette Popout Menu (opens to the left of the button) -->
    <div id="paletteMenu"
        class="hidden mr-2.5 sm:mr-3.5 w-[min(19.5rem,calc(100vw-4.75rem))] sm:w-[21rem] rounded-3xl bg-[#0a0f1d]/95 backdrop-blur-2xl border border-white/15 shadow-2xl shadow-black/90 p-3.5 sm:p-4 space-y-3 transition-all duration-300">
        <!-- Header -->
        <div class="flex items-center justify-between pb-2.5 border-b border-white/10 text-[11px] font-mono uppercase tracking-widest">
            <span class="inline-flex items-center gap-2 text-neutral-200 font-semibold">
                <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 143 141" fill="currentColor"
                    style="color: var(--theme-primary);">
                    <path fill-rule="evenodd"
                        d="M 40.2 17.2 L 39.3 17.3 L 38.3 17.7 L 37.1 18.2 L 35.8 19.0 L 34.3 20.0 L 32.8 21.1 L 31.5 22.3 L 30.3 23.6 L 29.2 24.9 L 28.2 26.3 L 27.4 27.6 L 26.8 28.9 L 26.3 30.1 L 25.9 36.4 L 25.6 47.6 L 25.5 63.9 L 25.5 85.1 L 25.7 101.4 L 26.1 112.8 L 26.6 119.3 L 27.4 120.8 L 28.3 122.3 L 29.5 123.8 L 30.9 125.4 L 32.6 127.1 L 34.0 128.4 L 35.3 129.5 L 36.5 130.3 L 37.5 130.8 L 38.4 131.1 L 39.3 131.4 L 40.1 131.5 L 40.9 131.5 L 41.5 131.6 L 42.0 131.7 L 42.4 131.9 L 42.6 132.1 L 43.9 132.3 L 46.1 132.4 L 49.4 132.5 L 53.6 132.5 L 56.9 132.4 L 59.1 132.3 L 60.4 132.1 L 60.6 131.9 L 61.0 131.7 L 61.5 131.6 L 62.1 131.5 L 62.9 131.5 L 63.8 131.3 L 64.8 130.9 L 65.9 130.4 L 67.1 129.6 L 68.4 128.6 L 69.8 127.4 L 71.3 125.9 L 72.8 124.1 L 76.8 121.2 L 83.3 117.1 L 92.3 111.8 L 103.8 105.3 L 112.8 100.0 L 119.3 95.9 L 123.4 93.1 L 125.1 91.4 L 126.4 90.0 L 127.5 88.7 L 128.3 87.5 L 128.8 86.5 L 129.2 85.2 L 129.6 83.6 L 129.9 81.6 L 130.1 79.4 L 130.3 77.6 L 130.3 76.4 L 130.1 75.6 L 129.9 75.4 L 129.7 75.0 L 129.6 74.5 L 129.5 73.9 L 129.5 73.1 L 129.0 71.7 L 128.0 69.6 L 126.5 66.8 L 124.5 63.3 L 122.6 60.3 L 120.9 57.9 L 119.3 56.1 L 117.8 54.9 L 116.6 53.8 L 115.9 52.9 L 115.5 52.3 L 115.5 51.8 L 115.4 51.2 L 115.1 50.6 L 114.8 49.9 L 114.3 49.1 L 113.2 48.0 L 111.5 46.4 L 109.2 44.4 L 106.3 42.1 L 104.0 40.2 L 102.2 38.7 L 100.9 37.8 L 100.1 37.3 L 99.4 36.9 L 98.6 36.6 L 97.9 36.5 L 97.1 36.5 L 96.1 36.1 L 94.9 35.4 L 93.4 34.3 L 91.6 32.8 L 89.6 31.4 L 87.4 30.1 L 84.9 29.0 L 82.1 28.0 L 79.9 27.3 L 78.1 26.8 L 76.9 26.5 L 76.1 26.5 L 75.2 26.1 L 74.1 25.4 L 72.8 24.3 L 71.3 22.8 L 69.8 21.4 L 68.4 20.3 L 67.1 19.4 L 65.9 18.6 L 64.8 18.1 L 63.8 17.7 L 62.9 17.5 L 62.1 17.5 L 61.5 17.4 L 61.0 17.3 L 60.6 17.1 L 60.4 16.9 L 59.1 16.7 L 56.7 16.6 L 53.3 16.5 L 48.8 16.5 L 45.3 16.5 L 43.0 16.6 L 41.8 16.7 L 41.7 16.8 L 41.4 16.9 L 40.9 17.1 Z M 39.4 22.9 L 38.1 23.6 L 36.9 24.2 L 35.9 24.8 L 35.1 25.4 L 34.4 26.1 L 33.7 27.0 L 32.9 28.3 L 32.0 30.0 L 31.0 32.0 L 30.3 38.4 L 29.8 49.1 L 29.5 64.3 L 29.5 83.8 L 29.6 98.8 L 29.9 109.3 L 30.3 115.3 L 30.8 116.8 L 31.5 118.3 L 32.6 119.8 L 33.9 121.4 L 35.6 123.1 L 37.0 124.4 L 38.3 125.5 L 39.5 126.3 L 40.5 126.8 L 42.4 127.1 L 45.1 127.4 L 48.8 127.5 L 53.3 127.5 L 57.0 127.3 L 60.0 126.9 L 62.3 126.4 L 63.8 125.6 L 65.2 124.8 L 66.5 123.8 L 67.7 122.8 L 68.8 121.7 L 69.8 120.5 L 70.6 119.3 L 71.3 118.1 L 71.8 116.9 L 72.1 110.9 L 72.4 100.3 L 72.5 85.0 L 72.5 65.0 L 72.3 49.6 L 71.9 38.7 L 71.4 32.4 L 70.6 30.6 L 69.7 29.0 L 68.5 27.4 L 67.1 25.9 L 65.4 24.6 L 64.0 23.5 L 62.8 22.7 L 61.9 22.1 L 61.1 21.9 L 59.4 21.7 L 56.8 21.6 L 53.3 21.5 L 48.8 21.5 L 45.3 21.5 L 43.0 21.6 L 41.8 21.7 L 41.7 21.8 L 41.3 22.1 L 40.5 22.4 Z M 76.5 31.1 L 76.5 31.9 L 76.6 32.5 L 76.7 33.0 L 76.9 33.4 L 77.1 33.6 L 77.3 38.1 L 77.5 46.8 L 77.7 59.7 L 77.8 76.8 L 78.4 88.1 L 79.6 93.4 L 81.2 92.9 L 83.3 86.6 L 85.0 81.6 L 86.3 78.0 L 87.3 75.9 L 87.8 75.1 L 88.3 73.9 L 88.9 72.1 L 89.6 69.9 L 90.4 67.1 L 91.2 64.5 L 92.1 62.0 L 93.0 59.6 L 94.0 57.4 L 94.8 55.2 L 95.4 53.1 L 95.9 51.0 L 96.1 49.0 L 96.1 47.1 L 95.9 45.2 L 95.4 43.4 L 94.6 41.6 L 93.8 40.0 L 92.8 38.6 L 91.8 37.3 L 90.7 36.2 L 89.1 35.0 L 87.0 33.8 L 84.5 32.6 L 81.5 31.4 L 79.2 30.5 L 77.7 29.9 L 76.8 29.7 L 76.7 29.8 L 76.6 30.1 L 76.5 30.5 Z M 98.9 45.1 L 99.1 47.9 L 99.0 50.9 L 98.5 54.1 L 97.6 57.6 L 96.4 61.4 L 95.3 64.4 L 94.4 66.6 L 93.8 68.1 L 93.3 68.9 L 92.9 69.6 L 92.6 70.4 L 92.5 71.1 L 92.5 71.9 L 92.3 72.9 L 91.8 74.3 L 91.0 76.0 L 90.0 78.0 L 89.1 80.2 L 88.2 82.6 L 87.4 85.1 L 86.6 87.9 L 85.9 90.1 L 85.3 91.9 L 84.8 93.1 L 84.3 93.9 L 83.9 94.6 L 83.6 95.4 L 83.5 96.1 L 83.5 96.9 L 83.3 97.9 L 82.8 99.3 L 82.0 101.0 L 81.0 103.0 L 80.3 104.6 L 79.8 105.8 L 79.7 106.6 L 79.8 106.9 L 81.9 104.8 L 86.1 100.2 L 92.2 93.1 L 100.3 83.4 L 106.5 75.8 L 110.8 70.3 L 113.3 66.8 L 113.8 65.3 L 114.1 63.8 L 114.4 62.4 L 114.5 61.1 L 114.5 59.9 L 114.3 58.5 L 113.9 57.0 L 113.4 55.4 L 112.6 53.6 L 111.3 51.7 L 109.3 49.5 L 106.8 47.1 L 103.7 44.4 L 101.3 42.5 L 99.7 41.3 L 98.8 40.7 L 98.7 40.8 L 98.7 41.6 L 98.7 43.0 Z M 117.5 61.5 L 117.5 62.5 L 117.3 63.8 L 116.9 65.3 L 116.4 67.0 L 115.6 69.0 L 112.9 73.0 L 108.3 79.0 L 101.8 87.0 L 93.3 97.0 L 86.8 104.7 L 82.3 110.2 L 79.9 113.3 L 79.6 114.2 L 81.9 113.3 L 87.0 110.8 L 94.8 106.5 L 105.3 100.5 L 113.4 95.7 L 119.2 92.0 L 122.7 89.4 L 123.8 88.1 L 124.7 86.8 L 125.4 85.8 L 125.9 84.9 L 126.1 84.1 L 126.3 82.9 L 126.4 81.3 L 126.5 79.3 L 126.5 76.8 L 126.0 74.0 L 124.9 71.1 L 123.3 67.9 L 121.2 64.6 L 119.6 62.1 L 118.4 60.4 L 117.8 59.7 L 117.7 59.8 L 117.6 60.2 L 117.5 60.7 Z M 44.1 86.9 L 42.4 87.6 L 40.9 88.3 L 39.6 89.2 L 38.3 90.2 L 37.2 91.3 L 36.2 92.5 L 35.2 93.8 L 34.4 95.3 L 33.6 96.8 L 33.1 98.6 L 32.7 100.7 L 32.5 103.1 L 32.5 105.9 L 32.8 108.4 L 33.3 110.6 L 34.0 112.6 L 35.0 114.4 L 36.1 116.0 L 37.3 117.4 L 38.6 118.7 L 39.9 119.8 L 41.3 120.8 L 42.8 121.6 L 44.3 122.3 L 45.8 122.8 L 47.5 123.1 L 49.5 123.2 L 51.8 123.1 L 54.3 122.9 L 56.4 122.6 L 58.1 122.2 L 59.5 121.8 L 60.5 121.3 L 61.5 120.6 L 62.6 119.8 L 63.7 118.8 L 64.8 117.7 L 65.8 116.5 L 66.8 115.3 L 67.6 114.1 L 68.4 112.9 L 68.9 111.7 L 69.3 110.6 L 69.5 109.5 L 69.5 108.5 L 69.6 107.7 L 69.7 107.1 L 69.9 106.6 L 70.1 106.4 L 70.3 105.7 L 70.3 104.6 L 70.1 103.0 L 69.9 101.0 L 69.6 99.3 L 69.2 97.8 L 68.8 96.5 L 68.3 95.5 L 67.5 94.3 L 66.4 93.0 L 65.1 91.6 L 63.4 89.9 L 61.9 88.6 L 60.5 87.5 L 59.1 86.8 L 57.9 86.3 L 56.4 85.9 L 54.6 85.6 L 52.6 85.5 L 50.4 85.5 L 48.7 85.5 L 47.5 85.6 L 46.8 85.7 L 46.7 85.8 L 46.2 86.1 L 45.3 86.4 Z M 48.8 90.2 L 47.7 90.3 L 46.4 90.8 L 45.1 91.5 L 43.6 92.6 L 41.9 93.9 L 40.6 95.2 L 39.5 96.4 L 38.8 97.5 L 38.3 98.5 L 37.9 99.8 L 37.6 101.4 L 37.5 103.4 L 37.5 105.6 L 37.9 107.8 L 38.7 109.8 L 39.9 111.8 L 41.6 113.7 L 43.0 115.2 L 44.3 116.4 L 45.5 117.3 L 46.5 117.8 L 47.7 118.1 L 49.1 118.4 L 50.6 118.5 L 52.4 118.5 L 53.9 118.4 L 55.3 118.1 L 56.5 117.8 L 57.5 117.3 L 58.5 116.6 L 59.6 115.8 L 60.7 114.8 L 61.8 113.7 L 62.8 112.5 L 63.6 111.3 L 64.3 110.1 L 64.8 108.9 L 65.1 107.6 L 65.4 106.2 L 65.5 104.8 L 65.5 103.3 L 65.2 101.7 L 64.7 100.0 L 63.8 98.2 L 62.7 96.3 L 61.5 94.7 L 60.3 93.4 L 59.1 92.4 L 57.9 91.6 L 56.6 91.0 L 55.4 90.5 L 54.1 90.1 L 52.9 89.9 L 51.9 89.7 L 51.2 89.7 L 50.8 89.7 L 50.7 89.8 L 50.3 89.9 L 49.7 90.1 Z" />
                </svg>
                <span>MATERIAL COLOR SWATCH</span>
            </span>
            <span class="font-bold tracking-wider max-w-[6.75rem] truncate text-right" id="activeColorLabel" style="color: var(--theme-primary, #00e5ff);">SWATCH</span>
        </div>

        <div class="palette-scroll max-h-[21rem] overflow-y-auto pr-1 space-y-3.5">
            <!-- Section 1: Installed Theme Color Swatches (Default + Uploaded Themes) -->
            <div class="space-y-2">
                <div class="flex items-center justify-between text-[10px] font-mono uppercase tracking-widest text-neutral-400">
                    <span>Theme Swatches</span>
                    <span class="text-[9px] text-neutral-500">{{ count($themeSwatchesList) }} themes</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    @foreach ($themeSwatchesList as $tSwatch)
                        @php
                            $c0 = $tSwatch['swatches'][0] ?? '#09101d';
                            $c1 = $tSwatch['swatches'][1] ?? $tSwatch['accent'];
                            $c2 = $tSwatch['swatches'][2] ?? '#f8fafc';
                            $conicBg = "conic-gradient({$c1} 0deg 180deg, {$c0} 180deg 270deg, {$c2} 270deg 360deg)";
                        @endphp
                        <button type="button"
                            onclick="applyFullSwatch({{ json_encode([
                                'key' => $tSwatch['key'],
                                'name' => $tSwatch['name'],
                                'primary' => $tSwatch['accent'],
                                'bg' => $tSwatch['bg'],
                                'surface' => $tSwatch['surface'],
                                'text' => $tSwatch['text'],
                                'muted' => '#94a3b8',
                                'hover' => $tSwatch['accent'],
                                'active' => $tSwatch['accent'],
                                'border' => 'rgba(255, 255, 255, 0.14)',
                                'isTheme' => true,
                            ]) }})"
                            data-color="{{ strtolower($tSwatch['accent']) }}"
                            data-theme-swatch="{{ $tSwatch['key'] }}"
                            class="palette-color-btn flex flex-col items-center gap-1 p-1.5 rounded-2xl hover:bg-white/[0.06] transition-all cursor-pointer group"
                            title="{{ $tSwatch['full_name'] }} ({{ $tSwatch['accent'] }} / {{ $tSwatch['bg'] }} / {{ $tSwatch['text'] }})">
                            <span class="w-8 h-8 rounded-full border border-white/25 transition-all duration-300 group-hover:scale-110 flex items-center justify-center relative"
                                style="background: {{ $conicBg }};">
                                @if ($tSwatch['is_custom'])
                                    <span class="w-2 h-2 rounded-full bg-white shadow" title="Uploaded Theme"></span>
                                @endif
                            </span>
                            <span class="text-[10px] font-mono text-neutral-300 group-hover:text-white transition-colors truncate w-full text-center">
                                {{ $tSwatch['name'] }}
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Saved Custom Swatch Slot (shown when saved) -->
            <div id="savedCustomSwatchSlot" class="hidden space-y-1.5 pt-2 border-t border-white/10">
                <div class="text-[10px] font-mono uppercase tracking-widest text-neutral-400">Saved Custom</div>
                <button type="button" id="savedCustomSwatchBtn" onclick="reapplySavedCustomSwatch()"
                    class="w-full flex items-center gap-2.5 p-2 rounded-2xl bg-white/[0.04] hover:bg-white/[0.08] border border-white/10 transition-all cursor-pointer">
                    <span id="savedCustomSwatchPreview" class="w-7 h-7 rounded-full border border-white/25 shrink-0"></span>
                    <span class="text-left min-w-0">
                        <span class="block text-[11px] font-bold text-white truncate">My Custom Swatch</span>
                        <span id="savedCustomSwatchHex" class="block text-[9px] font-mono text-neutral-400 truncate">#00e5ff</span>
                    </span>
                </button>
            </div>

            <!-- Section 2: Modern Running Color Swatches -->
            <div class="space-y-2 pt-2 border-t border-white/10">
                <div class="flex items-center justify-between text-[10px] font-mono uppercase tracking-widest text-neutral-400">
                    <span>Modern Swatches</span>
                    <span class="text-[9px] text-neutral-500">{{ count($modernSwatchesList) }} colors</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    @foreach ($modernSwatchesList as $mSwatch)
                        @php
                            $mConicBg = "conic-gradient({$mSwatch['primary']} 0deg 165deg, {$mSwatch['bg']} 165deg 275deg, {$mSwatch['text']} 275deg 360deg)";
                        @endphp
                        <button type="button"
                            onclick="applyFullSwatch({{ json_encode($mSwatch) }})"
                            data-color="{{ strtolower($mSwatch['primary']) }}"
                            data-modern-swatch="{{ $mSwatch['key'] }}"
                            class="palette-color-btn flex flex-col items-center gap-1 p-1.5 rounded-2xl hover:bg-white/[0.06] transition-all cursor-pointer group"
                            title="{{ $mSwatch['name'] }} ({{ $mSwatch['primary'] }} / {{ $mSwatch['bg'] }} / {{ $mSwatch['text'] }})">
                            <span class="w-8 h-8 rounded-full border border-white/25 transition-all duration-300 group-hover:scale-110 flex items-center justify-center"
                                style="background: {{ $mConicBg }};"></span>
                            <span class="text-[10px] font-mono text-neutral-300 group-hover:text-white transition-colors truncate w-full text-center">{{ $mSwatch['name'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Bottom Action Button: Custom Color Swatch -->
        <div class="pt-2.5 border-t border-white/10">
            <button type="button" id="openCustomSwatchBtn" onclick="openCustomSwatchModal(event)"
                class="w-full py-2.5 px-3 rounded-2xl text-[11px] font-mono font-bold uppercase tracking-wider flex items-center justify-center gap-2 transition-all cursor-pointer active:scale-95"
                style="background-color: var(--theme-primary, #00e5ff); color: var(--theme-on-primary, #000000); box-shadow: 0 8px 20px -8px var(--theme-primary-glow, rgba(0,229,255,0.45));">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Custom Color Swatch</span>
            </button>
        </div>
    </div>

    <!-- Right Fixed Floating Trigger Button: Clean round button with ONLY the swatch fan SVG -->
    <button type="button" onclick="togglePaletteMenu(event)" title="Material Color Swatch"
        aria-label="Material Color Swatch"
        id="paletteTriggerBtn"
        class="w-11 h-11 sm:w-14 sm:h-14 rounded-full bg-[#0a0f1d]/95 border-2 border-[var(--theme-primary,#00e5ff)]/60 hover:border-[var(--theme-primary,#00e5ff)] flex items-center justify-center shadow-2xl shadow-black/90 hover:scale-110 active:scale-95 transition-all cursor-pointer backdrop-blur-2xl group flex-shrink-0">
        <svg class="w-5 h-5 sm:w-6 sm:h-6 transition-transform duration-300 ease-out group-hover:scale-110 pointer-events-none drop-shadow-sm flex-shrink-0"
            viewBox="0 0 143 141" fill="currentColor" style="color: var(--theme-primary);">
            <path fill-rule="evenodd"
                d="M 40.2 17.2 L 39.3 17.3 L 38.3 17.7 L 37.1 18.2 L 35.8 19.0 L 34.3 20.0 L 32.8 21.1 L 31.5 22.3 L 30.3 23.6 L 29.2 24.9 L 28.2 26.3 L 27.4 27.6 L 26.8 28.9 L 26.3 30.1 L 25.9 36.4 L 25.6 47.6 L 25.5 63.9 L 25.5 85.1 L 25.7 101.4 L 26.1 112.8 L 26.6 119.3 L 27.4 120.8 L 28.3 122.3 L 29.5 123.8 L 30.9 125.4 L 32.6 127.1 L 34.0 128.4 L 35.3 129.5 L 36.5 130.3 L 37.5 130.8 L 38.4 131.1 L 39.3 131.4 L 40.1 131.5 L 40.9 131.5 L 41.5 131.6 L 42.0 131.7 L 42.4 131.9 L 42.6 132.1 L 43.9 132.3 L 46.1 132.4 L 49.4 132.5 L 53.6 132.5 L 56.9 132.4 L 59.1 132.3 L 60.4 132.1 L 60.6 131.9 L 61.0 131.7 L 61.5 131.6 L 62.1 131.5 L 62.9 131.5 L 63.8 131.3 L 64.8 130.9 L 65.9 130.4 L 67.1 129.6 L 68.4 128.6 L 69.8 127.4 L 71.3 125.9 L 72.8 124.1 L 76.8 121.2 L 83.3 117.1 L 92.3 111.8 L 103.8 105.3 L 112.8 100.0 L 119.3 95.9 L 123.4 93.1 L 125.1 91.4 L 126.4 90.0 L 127.5 88.7 L 128.3 87.5 L 128.8 86.5 L 129.2 85.2 L 129.6 83.6 L 129.9 81.6 L 130.1 79.4 L 130.3 77.6 L 130.3 76.4 L 130.1 75.6 L 129.9 75.4 L 129.7 75.0 L 129.6 74.5 L 129.5 73.9 L 129.5 73.1 L 129.0 71.7 L 128.0 69.6 L 126.5 66.8 L 124.5 63.3 L 122.6 60.3 L 120.9 57.9 L 119.3 56.1 L 117.8 54.9 L 116.6 53.8 L 115.9 52.9 L 115.5 52.3 L 115.5 51.8 L 115.4 51.2 L 115.1 50.6 L 114.8 49.9 L 114.3 49.1 L 113.2 48.0 L 111.5 46.4 L 109.2 44.4 L 106.3 42.1 L 104.0 40.2 L 102.2 38.7 L 100.9 37.8 L 100.1 37.3 L 99.4 36.9 L 98.6 36.6 L 97.9 36.5 L 97.1 36.5 L 96.1 36.1 L 94.9 35.4 L 93.4 34.3 L 91.6 32.8 L 89.6 31.4 L 87.4 30.1 L 84.9 29.0 L 82.1 28.0 L 79.9 27.3 L 78.1 26.8 L 76.9 26.5 L 76.1 26.5 L 75.2 26.1 L 74.1 25.4 L 72.8 24.3 L 71.3 22.8 L 69.8 21.4 L 68.4 20.3 L 67.1 19.4 L 65.9 18.6 L 64.8 18.1 L 63.8 17.7 L 62.9 17.5 L 62.1 17.5 L 61.5 17.4 L 61.0 17.3 L 60.6 17.1 L 60.4 16.9 L 59.1 16.7 L 56.7 16.6 L 53.3 16.5 L 48.8 16.5 L 45.3 16.5 L 43.0 16.6 L 41.8 16.7 L 41.7 16.8 L 41.4 16.9 L 40.9 17.1 Z M 39.4 22.9 L 38.1 23.6 L 36.9 24.2 L 35.9 24.8 L 35.1 25.4 L 34.4 26.1 L 33.7 27.0 L 32.9 28.3 L 32.0 30.0 L 31.0 32.0 L 30.3 38.4 L 29.8 49.1 L 29.5 64.3 L 29.5 83.8 L 29.6 98.8 L 29.9 109.3 L 30.3 115.3 L 30.8 116.8 L 31.5 118.3 L 32.6 119.8 L 33.9 121.4 L 35.6 123.1 L 37.0 124.4 L 38.3 125.5 L 39.5 126.3 L 40.5 126.8 L 42.4 127.1 L 45.1 127.4 L 48.8 127.5 L 53.3 127.5 L 57.0 127.3 L 60.0 126.9 L 62.3 126.4 L 63.8 125.6 L 65.2 124.8 L 66.5 123.8 L 67.7 122.8 L 68.8 121.7 L 69.8 120.5 L 70.6 119.3 L 71.3 118.1 L 71.8 116.9 L 72.1 110.9 L 72.4 100.3 L 72.5 85.0 L 72.5 65.0 L 72.3 49.6 L 71.9 38.7 L 71.4 32.4 L 70.6 30.6 L 69.7 29.0 L 68.5 27.4 L 67.1 25.9 L 65.4 24.6 L 64.0 23.5 L 62.8 22.7 L 61.9 22.1 L 61.1 21.9 L 59.4 21.7 L 56.8 21.6 L 53.3 21.5 L 48.8 21.5 L 45.3 21.5 L 43.0 21.6 L 41.8 21.7 L 41.7 21.8 L 41.3 22.1 L 40.5 22.4 Z M 76.5 31.1 L 76.5 31.9 L 76.6 32.5 L 76.7 33.0 L 76.9 33.4 L 77.1 33.6 L 77.3 38.1 L 77.5 46.8 L 77.7 59.7 L 77.8 76.8 L 78.4 88.1 L 79.6 93.4 L 81.2 92.9 L 83.3 86.6 L 85.0 81.6 L 86.3 78.0 L 87.3 75.9 L 87.8 75.1 L 88.3 73.9 L 88.9 72.1 L 89.6 69.9 L 90.4 67.1 L 91.2 64.5 L 92.1 62.0 L 93.0 59.6 L 94.0 57.4 L 94.8 55.2 L 95.4 53.1 L 95.9 51.0 L 96.1 49.0 L 96.1 47.1 L 95.9 45.2 L 95.4 43.4 L 94.6 41.6 L 93.8 40.0 L 92.8 38.6 L 91.8 37.3 L 90.7 36.2 L 89.1 35.0 L 87.0 33.8 L 84.5 32.6 L 81.5 31.4 L 79.2 30.5 L 77.7 29.9 L 76.8 29.7 L 76.7 29.8 L 76.6 30.1 L 76.5 30.5 Z M 98.9 45.1 L 99.1 47.9 L 99.0 50.9 L 98.5 54.1 L 97.6 57.6 L 96.4 61.4 L 95.3 64.4 L 94.4 66.6 L 93.8 68.1 L 93.3 68.9 L 92.9 69.6 L 92.6 70.4 L 92.5 71.1 L 92.5 71.9 L 92.3 72.9 L 91.8 74.3 L 91.0 76.0 L 90.0 78.0 L 89.1 80.2 L 88.2 82.6 L 87.4 85.1 L 86.6 87.9 L 85.9 90.1 L 85.3 91.9 L 84.8 93.1 L 84.3 93.9 L 83.9 94.6 L 83.6 95.4 L 83.5 96.1 L 83.5 96.9 L 83.3 97.9 L 82.8 99.3 L 82.0 101.0 L 81.0 103.0 L 80.3 104.6 L 79.8 105.8 L 79.7 106.6 L 79.8 106.9 L 81.9 104.8 L 86.1 100.2 L 92.2 93.1 L 100.3 83.4 L 106.5 75.8 L 110.8 70.3 L 113.3 66.8 L 113.8 65.3 L 114.1 63.8 L 114.4 62.4 L 114.5 61.1 L 114.5 59.9 L 114.3 58.5 L 113.9 57.0 L 113.4 55.4 L 112.6 53.6 L 111.3 51.7 L 109.3 49.5 L 106.8 47.1 L 103.7 44.4 L 101.3 42.5 L 99.7 41.3 L 98.8 40.7 L 98.7 40.8 L 98.7 41.6 L 98.7 43.0 Z M 117.5 61.5 L 117.5 62.5 L 117.3 63.8 L 116.9 65.3 L 116.4 67.0 L 115.6 69.0 L 112.9 73.0 L 108.3 79.0 L 101.8 87.0 L 93.3 97.0 L 86.8 104.7 L 82.3 110.2 L 79.9 113.3 L 79.6 114.2 L 81.9 113.3 L 87.0 110.8 L 94.8 106.5 L 105.3 100.5 L 113.4 95.7 L 119.2 92.0 L 122.7 89.4 L 123.8 88.1 L 124.7 86.8 L 125.4 85.8 L 125.9 84.9 L 126.1 84.1 L 126.3 82.9 L 126.4 81.3 L 126.5 79.3 L 126.5 76.8 L 126.0 74.0 L 124.9 71.1 L 123.3 67.9 L 121.2 64.6 L 119.6 62.1 L 118.4 60.4 L 117.8 59.7 L 117.7 59.8 L 117.6 60.2 L 117.5 60.7 Z M 44.1 86.9 L 42.4 87.6 L 40.9 88.3 L 39.6 89.2 L 38.3 90.2 L 37.2 91.3 L 36.2 92.5 L 35.2 93.8 L 34.4 95.3 L 33.6 96.8 L 33.1 98.6 L 32.7 100.7 L 32.5 103.1 L 32.5 105.9 L 32.8 108.4 L 33.3 110.6 L 34.0 112.6 L 35.0 114.4 L 36.1 116.0 L 37.3 117.4 L 38.6 118.7 L 39.9 119.8 L 41.3 120.8 L 42.8 121.6 L 44.3 122.3 L 45.8 122.8 L 47.5 123.1 L 49.5 123.2 L 51.8 123.1 L 54.3 122.9 L 56.4 122.6 L 58.1 122.2 L 59.5 121.8 L 60.5 121.3 L 61.5 120.6 L 62.6 119.8 L 63.7 118.8 L 64.8 117.7 L 65.8 116.5 L 66.8 115.3 L 67.6 114.1 L 68.4 112.9 L 68.9 111.7 L 69.3 110.6 L 69.5 109.5 L 69.5 108.5 L 69.6 107.7 L 69.7 107.1 L 69.9 106.6 L 70.1 106.4 L 70.3 105.7 L 70.3 104.6 L 70.1 103.0 L 69.9 101.0 L 69.6 99.3 L 69.2 97.8 L 68.8 96.5 L 68.3 95.5 L 67.5 94.3 L 66.4 93.0 L 65.1 91.6 L 63.4 89.9 L 61.9 88.6 L 60.5 87.5 L 59.1 86.8 L 57.9 86.3 L 56.4 85.9 L 54.6 85.6 L 52.6 85.5 L 50.4 85.5 L 48.7 85.5 L 47.5 85.6 L 46.8 85.7 L 46.7 85.8 L 46.2 86.1 L 45.3 86.4 Z M 48.8 90.2 L 47.7 90.3 L 46.4 90.8 L 45.1 91.5 L 43.6 92.6 L 41.9 93.9 L 40.6 95.2 L 39.5 96.4 L 38.8 97.5 L 38.3 98.5 L 37.9 99.8 L 37.6 101.4 L 37.5 103.4 L 37.5 105.6 L 37.9 107.8 L 38.7 109.8 L 39.9 111.8 L 41.6 113.7 L 43.0 115.2 L 44.3 116.4 L 45.5 117.3 L 46.5 117.8 L 47.7 118.1 L 49.1 118.4 L 50.6 118.5 L 52.4 118.5 L 53.9 118.4 L 55.3 118.1 L 56.5 117.8 L 57.5 117.3 L 58.5 116.6 L 59.6 115.8 L 60.7 114.8 L 61.8 113.7 L 62.8 112.5 L 63.6 111.3 L 64.3 110.1 L 64.8 108.9 L 65.1 107.6 L 65.4 106.2 L 65.5 104.8 L 65.5 103.3 L 65.2 101.7 L 64.7 100.0 L 63.8 98.2 L 62.7 96.3 L 61.5 94.7 L 60.3 93.4 L 59.1 92.4 L 57.9 91.6 L 56.6 91.0 L 55.4 90.5 L 54.1 90.1 L 52.9 89.9 L 51.9 89.7 L 51.2 89.7 L 50.8 89.7 L 50.7 89.8 L 50.3 89.9 L 49.7 90.1 Z" />
        </svg>
    </button>
</div>

<!-- CUSTOM COLOR SWATCH POPUP MODAL -->
<div id="customSwatchModal" class="hidden fixed inset-0 z-[10050] flex items-center justify-center p-4 bg-black/75 backdrop-blur-md font-['Plus_Jakarta_Sans']">
    <div id="customSwatchModalCard"
        class="w-full max-w-2xl rounded-3xl bg-[#0a0f1d] border border-white/15 shadow-2xl overflow-hidden text-white">
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span id="modalLiveSwatchPreview" class="w-9 h-9 rounded-2xl border border-white/20 shrink-0 shadow-lg"
                    style="background: var(--theme-primary, #00e5ff);"></span>
                <div>
                    <span class="text-[10px] font-mono uppercase tracking-widest text-neutral-400">Live Theme Studio</span>
                    <h3 class="text-base sm:text-lg font-extrabold text-white leading-tight">Custom Color Swatch</h3>
                </div>
            </div>
            <button type="button" onclick="closeCustomSwatchModal()" aria-label="Close Custom Color Swatch Modal"
                class="w-9 h-9 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-neutral-300 hover:text-white flex items-center justify-center cursor-pointer transition-colors">
                &times;
            </button>
        </div>

        <!-- Modal Body -->
        <div class="swatch-modal-scroll p-6 space-y-6 max-h-[70vh] overflow-y-auto">
            <!-- Live Color Pickers -->
            <div class="space-y-3">
                <div class="text-[11px] font-mono uppercase tracking-widest text-neutral-400">Colors (Primary, Background, Text, Hover &amp; Active)</div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <label class="p-2.5 rounded-2xl bg-white/[0.04] border border-white/10 flex flex-col gap-1.5 cursor-pointer">
                        <span class="text-[10px] font-mono text-neutral-300">Primary / Accent</span>
                        <div class="flex items-center gap-2">
                            <input type="color" id="csPrimary" value="#00e5ff" oninput="previewCustomSwatch()" class="w-8 h-7 rounded cursor-pointer bg-transparent border-0 p-0">
                            <span id="csPrimaryVal" class="text-[10px] font-mono text-neutral-400">#00e5ff</span>
                        </div>
                    </label>
                    <label class="p-2.5 rounded-2xl bg-white/[0.04] border border-white/10 flex flex-col gap-1.5 cursor-pointer">
                        <span class="text-[10px] font-mono text-neutral-300">Background</span>
                        <div class="flex items-center gap-2">
                            <input type="color" id="csBg" value="#080c14" oninput="previewCustomSwatch()" class="w-8 h-7 rounded cursor-pointer bg-transparent border-0 p-0">
                            <span id="csBgVal" class="text-[10px] font-mono text-neutral-400">#080c14</span>
                        </div>
                    </label>
                    <label class="p-2.5 rounded-2xl bg-white/[0.04] border border-white/10 flex flex-col gap-1.5 cursor-pointer">
                        <span class="text-[10px] font-mono text-neutral-300">Surface / Card</span>
                        <div class="flex items-center gap-2">
                            <input type="color" id="csSurface" value="#0f172a" oninput="previewCustomSwatch()" class="w-8 h-7 rounded cursor-pointer bg-transparent border-0 p-0">
                            <span id="csSurfaceVal" class="text-[10px] font-mono text-neutral-400">#0f172a</span>
                        </div>
                    </label>
                    <label class="p-2.5 rounded-2xl bg-white/[0.04] border border-white/10 flex flex-col gap-1.5 cursor-pointer">
                        <span class="text-[10px] font-mono text-neutral-300">Text Color</span>
                        <div class="flex items-center gap-2">
                            <input type="color" id="csText" value="#f8fafc" oninput="previewCustomSwatch()" class="w-8 h-7 rounded cursor-pointer bg-transparent border-0 p-0">
                            <span id="csTextVal" class="text-[10px] font-mono text-neutral-400">#f8fafc</span>
                        </div>
                    </label>
                    <label class="p-2.5 rounded-2xl bg-white/[0.04] border border-white/10 flex flex-col gap-1.5 cursor-pointer">
                        <span class="text-[10px] font-mono text-neutral-300">Muted Text</span>
                        <div class="flex items-center gap-2">
                            <input type="color" id="csMuted" value="#94a3b8" oninput="previewCustomSwatch()" class="w-8 h-7 rounded cursor-pointer bg-transparent border-0 p-0">
                            <span id="csMutedVal" class="text-[10px] font-mono text-neutral-400">#94a3b8</span>
                        </div>
                    </label>
                    <label class="p-2.5 rounded-2xl bg-white/[0.04] border border-white/10 flex flex-col gap-1.5 cursor-pointer">
                        <span class="text-[10px] font-mono text-neutral-300">Hover Color</span>
                        <div class="flex items-center gap-2">
                            <input type="color" id="csHover" value="#38bdf8" oninput="previewCustomSwatch()" class="w-8 h-7 rounded cursor-pointer bg-transparent border-0 p-0">
                            <span id="csHoverVal" class="text-[10px] font-mono text-neutral-400">#38bdf8</span>
                        </div>
                    </label>
                    <label class="p-2.5 rounded-2xl bg-white/[0.04] border border-white/10 flex flex-col gap-1.5 cursor-pointer">
                        <span class="text-[10px] font-mono text-neutral-300">Active Color</span>
                        <div class="flex items-center gap-2">
                            <input type="color" id="csActive" value="#00e5ff" oninput="previewCustomSwatch()" class="w-8 h-7 rounded cursor-pointer bg-transparent border-0 p-0">
                            <span id="csActiveVal" class="text-[10px] font-mono text-neutral-400">#00e5ff</span>
                        </div>
                    </label>
                    <label class="p-2.5 rounded-2xl bg-white/[0.04] border border-white/10 flex flex-col gap-1.5 cursor-pointer">
                        <span class="text-[10px] font-mono text-neutral-300">Border Color</span>
                        <div class="flex items-center gap-2">
                            <input type="color" id="csBorder" value="#334155" oninput="previewCustomSwatch()" class="w-8 h-7 rounded cursor-pointer bg-transparent border-0 p-0">
                            <span id="csBorderVal" class="text-[10px] font-mono text-neutral-400">#334155</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Scalable Effects & Motion Sliders -->
            <div class="space-y-3 pt-4 border-t border-white/10">
                <div class="text-[11px] font-mono uppercase tracking-widest text-neutral-400">Opacity, Density, Blur, Transition, Fade &amp; Glow</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="space-y-1.5 block">
                        <div class="flex justify-between text-[11px] font-mono">
                            <span class="text-neutral-300">Surface Opacity</span>
                            <span id="csOpacityVal" class="text-neutral-400">0.95</span>
                        </div>
                        <input type="range" id="csOpacity" min="0.30" max="1.00" step="0.05" value="0.95" oninput="previewCustomSwatch()" class="w-full accent-sky-400">
                    </label>
                    <label class="space-y-1.5 block">
                        <div class="flex justify-between text-[11px] font-mono">
                            <span class="text-neutral-300">Glass Blur</span>
                            <span id="csBlurVal" class="text-neutral-400">14px</span>
                        </div>
                        <input type="range" id="csBlur" min="0" max="32" step="2" value="14" oninput="previewCustomSwatch()" class="w-full accent-sky-400">
                    </label>
                    <label class="space-y-1.5 block">
                        <div class="flex justify-between text-[11px] font-mono">
                            <span class="text-neutral-300">Section Density</span>
                            <span id="csDensityVal" class="text-neutral-400">1.00x</span>
                        </div>
                        <input type="range" id="csDensity" min="0.70" max="1.30" step="0.05" value="1.00" oninput="previewCustomSwatch()" class="w-full accent-sky-400">
                    </label>
                    <label class="space-y-1.5 block">
                        <div class="flex justify-between text-[11px] font-mono">
                            <span class="text-neutral-300">Transition Speed</span>
                            <span id="csTransitionVal" class="text-neutral-400">250ms</span>
                        </div>
                        <input type="range" id="csTransition" min="0" max="800" step="50" value="250" oninput="previewCustomSwatch()" class="w-full accent-sky-400">
                    </label>
                    <label class="space-y-1.5 block">
                        <div class="flex justify-between text-[11px] font-mono">
                            <span class="text-neutral-300">Fade In / Out</span>
                            <span id="csFadeVal" class="text-neutral-400">350ms</span>
                        </div>
                        <input type="range" id="csFade" min="100" max="1200" step="50" value="350" oninput="previewCustomSwatch()" class="w-full accent-sky-400">
                    </label>
                    <label class="space-y-1.5 block">
                        <div class="flex justify-between text-[11px] font-mono">
                            <span class="text-neutral-300">Glow Intensity</span>
                            <span id="csGlowVal" class="text-neutral-400">0.35</span>
                        </div>
                        <input type="range" id="csGlow" min="0.00" max="1.00" step="0.05" value="0.35" oninput="previewCustomSwatch()" class="w-full accent-sky-400">
                    </label>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-6 py-4 border-t border-white/10 flex flex-wrap items-center justify-between gap-3 bg-black/30">
            <button type="button" onclick="resetCustomSwatch()"
                class="px-4 py-2 rounded-xl text-xs font-mono font-semibold text-neutral-300 hover:text-white bg-white/5 hover:bg-white/10 border border-white/10 cursor-pointer transition-colors">
                Reset Default
            </button>
            <div class="flex items-center gap-2.5">
                <button type="button" onclick="closeCustomSwatchModal()"
                    class="px-4 py-2 rounded-xl text-xs font-mono text-neutral-400 hover:text-white cursor-pointer">
                    Cancel
                </button>
                <button type="button" onclick="saveCustomSwatch()"
                    class="px-5 py-2 rounded-xl text-xs font-mono font-bold uppercase tracking-wider cursor-pointer active:scale-95 transition-all"
                    style="background-color: var(--theme-primary, #00e5ff); color: var(--theme-on-primary, #000000);">
                    Apply &amp; Save Swatch
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const THEME_SWATCH_DEFAULTS = @json($themeSwatchesList);
    const ACTIVE_THEME_KEY = "{{ $currentActiveKey }}";

    function togglePaletteMenu(e) {
        if (e) e.stopPropagation();
        const menu = document.getElementById('paletteMenu');
        if (menu) {
            menu.classList.toggle('hidden');
        }
    }

    function updateThemeContrast(hex) {
        if (!hex) return;
        const clean = hex.replace('#', '');
        const r = parseInt(clean.substr(0, 2), 16) || 0;
        const g = parseInt(clean.substr(2, 2), 16) || 0;
        const b = parseInt(clean.substr(4, 2), 16) || 0;
        const yiq = ((r * 299) + (g * 587) + (b * 114)) / 1000;
        const onPrimary = (yiq >= 120) ? '#000000' : '#ffffff';
        const root = document.documentElement;
        root.style.setProperty('--theme-primary', `#${clean}`);
        root.style.setProperty('--theme-on-primary', onPrimary);
        root.style.setProperty('--theme-primary-rgb', `${r}, ${g}, ${b}`);
        root.style.setProperty('--theme-primary-glow', `rgba(${r}, ${g}, ${b}, var(--swatch-glow-intensity, 0.35))`);
        root.style.setProperty('--bs-primary', `#${clean}`);
        root.style.setProperty('--bs-primary-rgb', `${r}, ${g}, ${b}`);
        root.style.setProperty('--primary', `#${clean}`);
        root.style.setProperty('--accent', `#${clean}`);
        root.style.setProperty('--theme-accent', `#${clean}`);

        const label = document.getElementById('activeColorLabel');
        if (label) {
            label.style.color = `#${clean}`;
        }
        const triggerBtn = document.getElementById('paletteTriggerBtn');
        if (triggerBtn) {
            const isLight = root.classList.contains('light') || root.getAttribute('color-scheme') === 'light';
            triggerBtn.style.borderColor = `#${clean}`;
            triggerBtn.style.boxShadow = isLight
                ? `0 0 18px rgba(${r}, ${g}, ${b}, 0.25), 0 8px 24px rgba(15, 23, 42, 0.14)`
                : `0 0 20px rgba(${r}, ${g}, ${b}, 0.35), 0 10px 30px rgba(0, 0, 0, 0.8)`;
        }
    }

    function markActiveColorSwatch(hex, themeKey = null, modernKey = null) {
        if (!hex) return;
        const normalized = hex.toLowerCase();
        const isLight = document.documentElement.classList.contains('light') || document.documentElement.getAttribute('color-scheme') === 'light';
        const ringBg = isLight ? '#ffffff' : '#0a0f1d';
        document.querySelectorAll('.palette-color-btn').forEach(btn => {
            const btnColor = (btn.getAttribute('data-color') || '').toLowerCase();
            const btnTheme = btn.getAttribute('data-theme-swatch');
            const btnModern = btn.getAttribute('data-modern-swatch');
            let isMatch = false;
            if (modernKey) {
                isMatch = btnModern === modernKey;
            } else if (themeKey) {
                isMatch = btnTheme === themeKey;
            } else {
                isMatch = btnColor === normalized;
            }
            const swatch = btn.querySelector('span:first-child');
            const textLabel = btn.querySelector('span:last-child');
            if (swatch) {
                if (isMatch) {
                    swatch.style.boxShadow = `0 0 0 3px ${ringBg}, 0 0 0 5px ${hex}, 0 0 16px ${hex}80`;
                    swatch.style.transform = 'scale(1.08)';
                    if (textLabel) {
                        textLabel.classList.remove('text-neutral-400', 'text-neutral-300');
                        textLabel.classList.add('font-bold');
                        textLabel.style.color = hex;
                    }
                } else {
                    swatch.style.boxShadow = 'none';
                    swatch.style.transform = 'scale(1)';
                    if (textLabel) {
                        textLabel.classList.remove('text-white', 'font-bold');
                        textLabel.classList.add('text-neutral-300');
                        textLabel.style.color = '';
                    }
                }
            }
        });
    }

    function applyFullSwatch(swatch) {
        if (!swatch || !swatch.primary) return;
        const isTheme = Boolean(swatch.isTheme);
        if (isTheme) {
            document.documentElement.classList.remove('has-custom-swatch');
            ['--swatch-bg', '--swatch-surface', '--swatch-text', '--swatch-muted', '--swatch-hover', '--swatch-active', '--swatch-border'].forEach(v => {
                document.documentElement.style.removeProperty(v);
            });
            localStorage.removeItem('portfolio_active_swatch');
        } else {
            applyCustomSwatchVars({
                primary: swatch.primary,
                bg: swatch.bg,
                surface: swatch.surface,
                text: swatch.text,
                muted: swatch.muted || '#94a3b8',
                hover: swatch.hover || swatch.primary,
                active: swatch.active || swatch.primary,
                border: swatch.border || 'rgba(255, 255, 255, 0.14)',
                opacity: swatch.opacity ?? 0.96,
                blur: swatch.blur ?? 14,
                density: swatch.density ?? 1.0,
                transition: swatch.transition ?? 250,
                fade: swatch.fade ?? 350,
                glow: swatch.glow ?? 0.35,
            });
            localStorage.setItem('portfolio_active_swatch', JSON.stringify(swatch));
        }

        updateThemeContrast(swatch.primary);
        markActiveColorSwatch(swatch.primary, isTheme ? swatch.key : null, !isTheme ? swatch.key : null);
        const label = document.getElementById('activeColorLabel');
        if (label && swatch.name) {
            label.textContent = swatch.name.toUpperCase();
        }
        localStorage.setItem('portfolio_theme_color', swatch.primary);
        localStorage.setItem('laravel_theme_color', swatch.primary);
        localStorage.setItem('portfolio_active_theme', ACTIVE_THEME_KEY);
        localStorage.removeItem('portfolio_custom_swatch');

        window.dispatchEvent(new CustomEvent('theme-color-changed', {
            detail: { color: swatch.primary, name: swatch.name, swatch: swatch }
        }));

        if (typeof toastr !== 'undefined') {
            toastr.info(`Applied ${swatch.name} color swatch!`);
        }
    }

    function applyMaterialColor(hex, name, themeKey = null) {
        applyFullSwatch({
            key: themeKey || name.toLowerCase(),
            name: name,
            primary: hex,
            isTheme: Boolean(themeKey),
        });
    }

    function readCustomSwatchInputs() {
        return {
            primary: document.getElementById('csPrimary').value,
            bg: document.getElementById('csBg').value,
            surface: document.getElementById('csSurface').value,
            text: document.getElementById('csText').value,
            muted: document.getElementById('csMuted').value,
            hover: document.getElementById('csHover').value,
            active: document.getElementById('csActive').value,
            border: document.getElementById('csBorder').value,
            opacity: parseFloat(document.getElementById('csOpacity').value),
            blur: parseInt(document.getElementById('csBlur').value, 10),
            density: parseFloat(document.getElementById('csDensity').value),
            transition: parseInt(document.getElementById('csTransition').value, 10),
            fade: parseInt(document.getElementById('csFade').value, 10),
            glow: parseFloat(document.getElementById('csGlow').value),
        };
    }

    function applyCustomSwatchVars(cfg) {
        if (!cfg) return;
        const root = document.documentElement;
        root.classList.add('has-custom-swatch');
        root.style.setProperty('--swatch-bg', cfg.bg);
        root.style.setProperty('--swatch-surface', cfg.surface);
        root.style.setProperty('--swatch-text', cfg.text);
        root.style.setProperty('--swatch-muted', cfg.muted);
        root.style.setProperty('--swatch-hover', cfg.hover);
        root.style.setProperty('--swatch-active', cfg.active);
        root.style.setProperty('--swatch-border', cfg.border);
        root.style.setProperty('--swatch-opacity', String(cfg.opacity ?? 1));
        root.style.setProperty('--swatch-blur', `${cfg.blur ?? 14}px`);
        root.style.setProperty('--swatch-density', String(cfg.density ?? 1));
        root.style.setProperty('--swatch-transition', `${cfg.transition ?? 250}ms`);
        root.style.setProperty('--swatch-fade', `${cfg.fade ?? 350}ms`);
        root.style.setProperty('--swatch-glow-intensity', String(cfg.glow ?? 0.35));
        updateThemeContrast(cfg.primary);
    }

    function populateCustomSwatchModal(cfg) {
        const setVal = (id, val, labelId, suffix = '') => {
            const el = document.getElementById(id);
            if (el) el.value = val;
            const lbl = document.getElementById(labelId);
            if (lbl) lbl.textContent = `${val}${suffix}`;
        };
        setVal('csPrimary', cfg.primary, 'csPrimaryVal');
        setVal('csBg', cfg.bg, 'csBgVal');
        setVal('csSurface', cfg.surface, 'csSurfaceVal');
        setVal('csText', cfg.text, 'csTextVal');
        setVal('csMuted', cfg.muted, 'csMutedVal');
        setVal('csHover', cfg.hover, 'csHoverVal');
        setVal('csActive', cfg.active, 'csActiveVal');
        setVal('csBorder', cfg.border, 'csBorderVal');
        setVal('csOpacity', Number(cfg.opacity).toFixed(2), 'csOpacityVal');
        setVal('csBlur', cfg.blur, 'csBlurVal', 'px');
        setVal('csDensity', Number(cfg.density).toFixed(2), 'csDensityVal', 'x');
        setVal('csTransition', cfg.transition, 'csTransitionVal', 'ms');
        setVal('csFade', cfg.fade, 'csFadeVal', 'ms');
        setVal('csGlow', Number(cfg.glow).toFixed(2), 'csGlowVal');
        const preview = document.getElementById('modalLiveSwatchPreview');
        if (preview) {
            preview.style.background = `conic-gradient(${cfg.primary} 0deg 180deg, ${cfg.bg} 180deg 270deg, ${cfg.text} 270deg 360deg)`;
        }
    }

    function getDefaultSwatchConfig() {
        const activeTheme = THEME_SWATCH_DEFAULTS.find(t => t.key === ACTIVE_THEME_KEY) || THEME_SWATCH_DEFAULTS[0];
        const isLight = document.documentElement.classList.contains('light') || document.documentElement.getAttribute('color-scheme') === 'light';
        const accent = (activeTheme && activeTheme.accent) || '#00e5ff';
        return {
            primary: accent,
            bg: isLight ? '#f8fafc' : ((activeTheme && activeTheme.bg && activeTheme.bg.startsWith('#')) ? activeTheme.bg : '#080c14'),
            surface: isLight ? '#ffffff' : ((activeTheme && activeTheme.surface && activeTheme.surface.startsWith('#')) ? activeTheme.surface : '#0f172a'),
            text: isLight ? '#0f172a' : '#f8fafc',
            muted: isLight ? '#475569' : '#94a3b8',
            hover: accent,
            active: accent,
            border: isLight ? '#cbd5e1' : '#334155',
            opacity: 0.95,
            blur: 14,
            density: 1.00,
            transition: 250,
            fade: 350,
            glow: 0.35,
        };
    }

    function previewCustomSwatch() {
        const cfg = readCustomSwatchInputs();
        populateCustomSwatchModal(cfg);
        applyCustomSwatchVars(cfg);
    }

    function openCustomSwatchModal(e) {
        if (e) e.stopPropagation();
        const modal = document.getElementById('customSwatchModal');
        const menu = document.getElementById('paletteMenu');
        if (menu) menu.classList.add('hidden');
        if (!modal) return;
        let saved = null;
        try {
            saved = JSON.parse(localStorage.getItem('portfolio_custom_swatch') || 'null');
        } catch (err) {}
        populateCustomSwatchModal(saved || getDefaultSwatchConfig());
        modal.classList.remove('hidden');
    }

    function closeCustomSwatchModal() {
        const modal = document.getElementById('customSwatchModal');
        if (modal) modal.classList.add('hidden');
    }

    function syncSavedCustomSwatchCard(cfg) {
        const slot = document.getElementById('savedCustomSwatchSlot');
        const preview = document.getElementById('savedCustomSwatchPreview');
        const hexLabel = document.getElementById('savedCustomSwatchHex');
        if (!slot || !preview || !hexLabel) return;
        if (!cfg) {
            slot.classList.add('hidden');
            return;
        }
        slot.classList.remove('hidden');
        preview.style.background = `conic-gradient(${cfg.primary} 0deg 180deg, ${cfg.bg} 180deg 270deg, ${cfg.text} 270deg 360deg)`;
        hexLabel.textContent = `${cfg.primary} • opacity ${Number(cfg.opacity).toFixed(2)}`;
    }

    function saveCustomSwatch() {
        const cfg = readCustomSwatchInputs();
        localStorage.setItem('portfolio_custom_swatch', JSON.stringify(cfg));
        localStorage.setItem('portfolio_theme_color', cfg.primary);
        localStorage.setItem('laravel_theme_color', cfg.primary);
        localStorage.setItem('portfolio_active_theme', ACTIVE_THEME_KEY);
        applyCustomSwatchVars(cfg);
        syncSavedCustomSwatchCard(cfg);
        const label = document.getElementById('activeColorLabel');
        if (label) label.textContent = 'CUSTOM';
        closeCustomSwatchModal();
        if (typeof toastr !== 'undefined') {
            toastr.success('Custom Color Swatch saved & applied!');
        }
    }

    function reapplySavedCustomSwatch() {
        try {
            const saved = JSON.parse(localStorage.getItem('portfolio_custom_swatch') || 'null');
            if (saved) {
                applyCustomSwatchVars(saved);
                const label = document.getElementById('activeColorLabel');
                if (label) label.textContent = 'CUSTOM';
            }
        } catch (err) {}
    }

    function resetCustomSwatch() {
        localStorage.removeItem('portfolio_custom_swatch');
        localStorage.removeItem('portfolio_active_swatch');
        document.documentElement.classList.remove('has-custom-swatch');
        ['--swatch-bg', '--swatch-surface', '--swatch-text', '--swatch-muted', '--swatch-hover', '--swatch-active', '--swatch-border', '--swatch-opacity', '--swatch-blur', '--swatch-density', '--swatch-transition', '--swatch-fade', '--swatch-glow-intensity'].forEach(v => {
            document.documentElement.style.removeProperty(v);
        });
        syncSavedCustomSwatchCard(null);
        const activeTheme = THEME_SWATCH_DEFAULTS.find(t => t.key === ACTIVE_THEME_KEY) || THEME_SWATCH_DEFAULTS[0];
        const fallbackHex = (activeTheme && activeTheme.accent) || '#00e5ff';
        const fallbackName = (activeTheme && activeTheme.name) || 'Swatch';
        applyMaterialColor(fallbackHex, fallbackName, ACTIVE_THEME_KEY);
        populateCustomSwatchModal(getDefaultSwatchConfig());
    }

    document.addEventListener('DOMContentLoaded', () => {
        const activeThemeObj = THEME_SWATCH_DEFAULTS.find(t => t.key === ACTIVE_THEME_KEY) || THEME_SWATCH_DEFAULTS[0];
        const themeDefault = (activeThemeObj && activeThemeObj.accent) || '#00e5ff';
        const lastActiveTheme = localStorage.getItem('portfolio_active_theme');

        // When a new theme is activated/uploaded, automatically activate that theme's own color swatch
        if (lastActiveTheme && lastActiveTheme !== ACTIVE_THEME_KEY) {
            localStorage.setItem('portfolio_active_theme', ACTIVE_THEME_KEY);
            localStorage.setItem('portfolio_theme_color', themeDefault);
            localStorage.setItem('laravel_theme_color', themeDefault);
            localStorage.removeItem('portfolio_custom_swatch');
            localStorage.removeItem('portfolio_active_swatch');
        } else if (!lastActiveTheme) {
            localStorage.setItem('portfolio_active_theme', ACTIVE_THEME_KEY);
        }

        let savedCustom = null;
        let savedActiveSwatch = null;
        try {
            savedCustom = JSON.parse(localStorage.getItem('portfolio_custom_swatch') || 'null');
            savedActiveSwatch = JSON.parse(localStorage.getItem('portfolio_active_swatch') || 'null');
        } catch (err) {}

        syncSavedCustomSwatchCard(savedCustom);
        if (savedCustom) {
            applyCustomSwatchVars(savedCustom);
            const label = document.getElementById('activeColorLabel');
            if (label) label.textContent = 'CUSTOM';
        } else if (savedActiveSwatch && savedActiveSwatch.primary) {
            applyCustomSwatchVars(savedActiveSwatch);
            markActiveColorSwatch(savedActiveSwatch.primary, null, savedActiveSwatch.key);
            const label = document.getElementById('activeColorLabel');
            if (label && savedActiveSwatch.name) label.textContent = savedActiveSwatch.name.toUpperCase();
        } else {
            const savedColor = localStorage.getItem('portfolio_theme_color') || localStorage.getItem('laravel_theme_color') || themeDefault;
            updateThemeContrast(savedColor);
            const matchThemeKey = savedColor.toLowerCase() === themeDefault.toLowerCase() ? ACTIVE_THEME_KEY : null;
            markActiveColorSwatch(savedColor, matchThemeKey);
            const label = document.getElementById('activeColorLabel');
            if (label && activeThemeObj && matchThemeKey) {
                label.textContent = activeThemeObj.name.toUpperCase();
            }
        }

        document.addEventListener('click', (e) => {
            const widget = document.getElementById('fixedPaletteWidget');
            const menu = document.getElementById('paletteMenu');
            if (widget && menu && !widget.contains(e.target)) {
                menu.classList.add('hidden');
            }
            const modal = document.getElementById('customSwatchModal');
            if (modal && !modal.classList.contains('hidden') && e.target === modal) {
                closeCustomSwatchModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeCustomSwatchModal();
            }
        });
    });
</script>
