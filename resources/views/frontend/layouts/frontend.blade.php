<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $availableThemesMeta = \App\Models\SiteSetting::getAvailableThemes();
        $defaultTitles = [
            'developer' => 'Alex Rivera — Lead Software Architect',
            'uiux_designer' => 'Roy C. Jones — UI/UX Designer',
            'graphic_designer' => 'Alex Rivera — Graphic Designer & Visual Artist',
            'app_developer' => 'Alex Rivera — Full Stack & App Developer',
            'app_software_developer' => 'Tanu — App & Software Developer',
            'digital_designer_illustrator' => 'Alex Walker — Digital Designer & Illustrator',
            'laravel_developer' => 'Md. Abdullah Al Ahsan — Full-Stack Laravel Architect',
        ];
        foreach ($availableThemesMeta as $tKey => $tMeta) {
            if (! isset($defaultTitles[$tKey]) && ! empty($tMeta['name'])) {
                $defaultTitles[$tKey] = $tMeta['name'] . ' — Portfolio Studio';
            }
        }
        $defaultAccentMap = [];
        foreach ($availableThemesMeta as $tKey => $tMeta) {
            $defaultAccentMap[$tKey] = $tMeta['color'] ?? '#00e5ff';
        }
        $isCustomActiveTheme = ! \App\Models\SiteSetting::isDefaultTheme($activeTheme ?? 'developer');
        $customThemeCssFiles = [];
        $customThemeJsFiles = [];
        $customThemePluginCss = [];
        $customThemePluginJs = [];
        $customThemeExternalCss = [];
        $customThemeExternalJs = [];
        if ($isCustomActiveTheme) {
            $customThemeMeta = \App\Models\SiteSetting::getCustomThemes()[$activeTheme] ?? [];
            $customThemePluginCss = is_array($customThemeMeta['plugin_css_files'] ?? null) ? $customThemeMeta['plugin_css_files'] : [];
            $customThemePluginJs = is_array($customThemeMeta['plugin_js_files'] ?? null) ? $customThemeMeta['plugin_js_files'] : [];
            $pluginsJson = public_path("themes/{$activeTheme}/plugins.json");
            if ((empty($customThemePluginCss) && empty($customThemePluginJs)) && file_exists($pluginsJson)) {
                $pManifest = json_decode((string) file_get_contents($pluginsJson), true) ?: [];
                $customThemePluginCss = is_array($pManifest['plugin_css_files'] ?? null) ? $pManifest['plugin_css_files'] : [];
                $customThemePluginJs = is_array($pManifest['plugin_js_files'] ?? null) ? $pManifest['plugin_js_files'] : [];
            }

            $extJson = public_path("themes/{$activeTheme}/css/external-links.json");
            if (file_exists($extJson)) {
                $customThemeExternalCss = json_decode((string) file_get_contents($extJson), true) ?: [];
            }
            $extJsJson = public_path("themes/{$activeTheme}/js/external-scripts.json");
            if (file_exists($extJsJson)) {
                $customThemeExternalJs = json_decode((string) file_get_contents($extJsJson), true) ?: [];
            }
            $pubCssDir = public_path("themes/{$activeTheme}/css");
            if (is_dir($pubCssDir)) {
                foreach (\Illuminate\Support\Facades\File::allFiles($pubCssDir) as $cFile) {
                    if (strtolower($cFile->getExtension()) === 'css') {
                        $customThemeCssFiles[] = 'themes/' . $activeTheme . '/css/' . str_replace('\\', '/', $cFile->getRelativePathname());
                    }
                }
                usort($customThemeCssFiles, function (string $a, string $b) use ($activeTheme) {
                    $rank = function (string $path) use ($activeTheme): int {
                        $low = strtolower($path);
                        if (str_contains($low, 'bootstrap') || str_contains($low, 'normalize') || str_contains($low, 'reset')) {
                            return 0;
                        }
                        if (str_contains($low, "{$activeTheme}_theme_base.css")) {
                            return 3;
                        }
                        if (str_contains($low, 'style.css')) {
                            return 2;
                        }
                        return 1;
                    };
                    $ra = $rank($a);
                    $rb = $rank($b);
                    return $ra === $rb ? strcmp($a, $b) : ($ra <=> $rb);
                });
            }
            $pubJsDir = public_path("themes/{$activeTheme}/js");
            if (is_dir($pubJsDir)) {
                foreach (\Illuminate\Support\Facades\File::allFiles($pubJsDir) as $jFile) {
                    if (strtolower($jFile->getExtension()) === 'js') {
                        $customThemeJsFiles[] = 'themes/' . $activeTheme . '/js/' . str_replace('\\', '/', $jFile->getRelativePathname());
                    }
                }
                usort($customThemeJsFiles, function (string $a, string $b) use ($activeTheme) {
                    $rank = function (string $path) use ($activeTheme): int {
                        $low = strtolower(basename($path));
                        if ($low === '00_runtime_guard.js') {
                            return 0;
                        }
                        if (in_array($low, ['main.js', 'app.js', 'script.js', "{$activeTheme}.js"], true)) {
                            return 2;
                        }
                        return 1;
                    };
                    $ra = $rank($a);
                    $rb = $rank($b);
                    return $ra === $rb ? strcmp($a, $b) : ($ra <=> $rb);
                });
            }
        }
        $currentThemeTitle = $settings['site_title'] ?? ($defaultTitles[$activeTheme ?? 'developer'] ?? 'Portfolio — Visual & Digital Architect');
    @endphp
    @php
        $siteFaviconUrl = ! empty($settings['site_favicon'])
            ? asset($settings['site_favicon'])
            : asset('images/defaults/favicon.svg');
        $sitePlaceholderUrl = ! empty($settings['site_placeholder'])
            ? asset($settings['site_placeholder'])
            : asset('images/defaults/placeholder.svg');
    @endphp
    <link rel="icon" href="{{ $siteFaviconUrl }}">
    <link rel="apple-touch-icon" href="{{ ! empty($settings['mini_logo']) ? asset($settings['mini_logo']) : $siteFaviconUrl }}">
    <meta name="description" content="{{ $currentThemeTitle }}">

    <title>{{ $currentThemeTitle }}</title>
    <script>
        window.__SITE_PLACEHOLDER__ = @json($sitePlaceholderUrl);
    </script>

    <!-- Google Fonts: Modern Professional Typography Suite -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=IBM+Plex+Mono:wght@400;500;600&family=Inter:wght@300;400;500;600;700&family=Italiana&family=JetBrains+Mono:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&family=Syne:wght@600;700;800&family=Urbanist:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap"
        rel="stylesheet">

    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Theme Mode & Material Palette Color Initialization -->
    <script>
        (function() {
            // 1. Material Palette Custom Accent Initialization (Instant Zero-FOUC)
            try {
                const defaultThemeColors = @json($defaultAccentMap);
                const activeTheme = "{{ $activeTheme }}";
                const themeDefault = defaultThemeColors[activeTheme] || '#00e5ff';
                const lastActiveTheme = localStorage.getItem('portfolio_active_theme');
                const savedAccent = (lastActiveTheme && lastActiveTheme !== activeTheme)
                    ? themeDefault
                    : (localStorage.getItem('portfolio_theme_color') || localStorage.getItem('laravel_theme_color') || themeDefault);
                const root = document.documentElement;
                root.style.setProperty('--theme-primary', savedAccent);
                const hex = savedAccent.replace('#', '');
                const r = parseInt(hex.substr(0, 2), 16) || 0;
                const g = parseInt(hex.substr(2, 2), 16) || 0;
                const b = parseInt(hex.substr(4, 2), 16) || 0;
                root.style.setProperty('--theme-primary-rgb', `${r}, ${g}, ${b}`);
                root.style.setProperty('--theme-primary-glow', `rgba(${r}, ${g}, ${b}, 0.35)`);
                root.style.setProperty('--bs-primary', savedAccent);
                root.style.setProperty('--bs-primary-rgb', `${r}, ${g}, ${b}`);
                root.style.setProperty('--primary', savedAccent);
                root.style.setProperty('--accent', savedAccent);
                root.style.setProperty('--theme-accent', savedAccent);
                const yiq = ((r * 299) + (g * 587) + (b * 114)) / 1000;
                root.style.setProperty('--theme-on-primary', (yiq >= 120) ? '#000000' : '#ffffff');

                const savedCustomRaw = localStorage.getItem('portfolio_custom_swatch') || localStorage.getItem('portfolio_active_swatch');
                if (savedCustomRaw && (!lastActiveTheme || lastActiveTheme === activeTheme)) {
                    const cfg = JSON.parse(savedCustomRaw);
                    if (cfg && cfg.primary) {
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
                    }
                }
            } catch (e) {}

            // 2. Light / Dark / System Mode Initialization
            const mode = "{{ $themeMode ?? 'system' }}";

            function resolveMode(m) {
                if (m === 'system') {
                    return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' :
                        'light';
                }
                return m === 'light' ? 'light' : 'dark';
            }

            function applyThemeMode(m) {
                const resolved = resolveMode(m);
                const root = document.documentElement;
                root.setAttribute('data-theme-mode', m);
                root.setAttribute('color-scheme', resolved);
                if (resolved === 'dark') {
                    root.classList.add('dark');
                    root.classList.remove('light');
                    if (document.body) {
                        document.body.classList.add('dark-mode');
                        document.body.classList.remove('light-mode');
                    }
                } else {
                    root.classList.add('light');
                    root.classList.remove('dark');
                    if (document.body) {
                        document.body.classList.add('light-mode');
                        document.body.classList.remove('dark-mode');
                    }
                }
            }
            applyThemeMode(mode);
            if (mode === 'system' && window.matchMedia) {
                window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function() {
                    applyThemeMode('system');
                });
            }
            document.addEventListener('DOMContentLoaded', function() {
                applyThemeMode(mode);
            });
        })();
    </script>

    <!-- Vite Assets -->
    @if($isCustomActiveTheme)
        @vite(['resources/css/uploaded_theme_host.css', 'resources/js/app.js'])
    @else
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    @if($isCustomActiveTheme)
        @foreach($customThemeExternalCss as $extCssUrl)
            <link rel="stylesheet" href="{{ $extCssUrl }}">
        @endforeach
        @foreach($customThemePluginCss as $relPluginCss)
            <link rel="stylesheet" href="{{ asset($relPluginCss) }}">
        @endforeach
        @foreach($customThemeCssFiles as $relCssPath)
            <link rel="stylesheet" href="{{ asset($relCssPath) }}">
        @endforeach
    @endif

    <!-- Lightbox3 Image Preview Plugin -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/lightbox3/lightbox3.css') }}?v=1.3.0">
</head>

<body
    class="theme-{{ $activeTheme }} antialiased selection:bg-[var(--theme-primary,#00e5ff)] selection:text-[var(--theme-on-primary,#000000)] min-h-screen relative overflow-x-clip">

    <!-- Theme-Wise Tailwind & D3.js Preloader -->
    @include('frontend.partials.preloader')

    <!-- Frontend Content (Theme is selected solely in the Admin Panel) -->
    <div id="mainContent">
        @yield('content')
    </div>

    <!-- Global Material Palette Switcher for All Themes -->
    @include('frontend.partials.palette-switcher')

    <!-- jQuery & Toastr Handler Component -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <!-- Global Butter-Smooth Scrolling Engine & Anime.js -->
    @include('partials.smooth-scroll')
    @include('partials.toastr')
    @include('partials.browser-logger')
    <!-- Lightbox3 Image Preview Plugin -->
    @include('partials.lightbox3')

    @if($isCustomActiveTheme)
        @foreach($customThemeExternalJs as $extJsUrl)
            <script src="{{ $extJsUrl }}" defer></script>
        @endforeach
        @foreach($customThemePluginJs as $relPluginJs)
            <script src="{{ asset($relPluginJs) }}" defer></script>
        @endforeach
        @foreach($customThemeJsFiles as $relJsPath)
            <script src="{{ asset($relJsPath) }}" defer></script>
        @endforeach
    @endif
</body>

</html>
