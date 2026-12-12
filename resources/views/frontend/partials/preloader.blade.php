@php
    $themeKey = $activeTheme ?? 'developer';

    $preloaderThemes = [
        'developer' => [
            'badge' => 'DEVELOPER.SYS',
            'tagline' => 'Compiling Architecture & Modules...',
            'bg' => 'bg-[#070707]',
            'accent' => '#00ff88',
            'cardBg' => 'bg-[#0e0e0e]/90 border-[#00ff88]/30',
            'badgeClass' => 'text-[#00ff88] bg-[#00ff88]/10 border-[#00ff88]/30',
            'brandTextClass' => 'text-white',
            'taglineClass' => 'text-neutral-400',
        ],
        'uiux_designer' => [
            'badge' => 'UI/UX STUDIO',
            'tagline' => 'Calibrating Design Tokens & Grids...',
            'bg' => 'bg-[#080808]',
            'accent' => '#ccff00',
            'cardBg' => 'bg-[#111111]/90 border-[#ccff00]/30',
            'badgeClass' => 'text-[#ccff00] bg-[#ccff00]/10 border-[#ccff00]/30',
            'brandTextClass' => 'text-white',
            'taglineClass' => 'text-neutral-400',
        ],
        'graphic_designer' => [
            'badge' => 'VISUAL STUDIO',
            'tagline' => 'Rendering Vector Art & Colorways...',
            'bg' => 'bg-[#0c0a18]',
            'accent' => '#a855f7',
            'cardBg' => 'bg-[#161129]/90 border-[#a855f7]/35',
            'badgeClass' => 'text-[#c084fc] bg-[#7c3aed]/15 border-[#a855f7]/35',
            'brandTextClass' => 'text-white',
            'taglineClass' => 'text-slate-400',
        ],
        'app_developer' => [
            'badge' => 'MOBILE ENGINE',
            'tagline' => 'Hydrating Cross-Platform Screens...',
            'bg' => 'bg-[#070707]',
            'accent' => '#ff0033',
            'cardBg' => 'bg-[#120b0d]/90 border-[#ff0033]/35',
            'badgeClass' => 'text-[#ff335c] bg-[#ff0033]/15 border-[#ff0033]/35',
            'brandTextClass' => 'text-white',
            'taglineClass' => 'text-neutral-400',
        ],
        'app_software_developer' => [
            'badge' => 'SOFTWARE CORE',
            'tagline' => 'Initializing Distributed Pipelines...',
            'bg' => 'bg-slate-50 dark:bg-[#080808]',
            'accent' => '#ff6b00',
            'cardBg' => 'bg-white/90 dark:bg-[#121826]/90 border-[#ff6b00]/35',
            'badgeClass' => 'text-[#ff6b00] bg-[#ff6b00]/10 border-[#ff6b00]/30',
            'brandTextClass' => 'text-slate-900 dark:text-white',
            'taglineClass' => 'text-slate-600 dark:text-neutral-400',
        ],
        'laravel_developer' => [
            'badge' => 'LARAVEL.DEV',
            'tagline' => 'Booting Artisan Kernel & Routes...',
            'bg' => 'bg-slate-50 dark:bg-[#070b14]',
            'accent' => '#00e5ff',
            'cardBg' => 'bg-white/90 dark:bg-[#0c1424]/90 border-cyan-500/35',
            'badgeClass' => 'text-cyan-600 dark:text-cyan-300 bg-cyan-500/10 border-cyan-500/30',
            'brandTextClass' => 'text-slate-900 dark:text-white',
            'taglineClass' => 'text-slate-600 dark:text-slate-400',
        ],
        'digital_designer_illustrator' => [
            'badge' => 'ATELIER.ART',
            'tagline' => 'Loading Digital Canvas & Brushes...',
            'bg' => 'bg-[#faf8fb] dark:bg-[#0c0d10]',
            'accent' => '#e26d9b',
            'cardBg' => 'bg-white/90 dark:bg-[#15161c]/90 border-[#e26d9b]/35',
            'badgeClass' => 'text-[#e26d9b] bg-[#e26d9b]/10 border-[#e26d9b]/30',
            'brandTextClass' => 'text-[#111215] dark:text-white',
            'taglineClass' => 'text-[#596070] dark:text-[#a0a6b2]',
        ],
    ];

    $customMeta = \App\Models\SiteSetting::getCustomThemes()[$themeKey] ?? null;
    if ($customMeta && ! isset($preloaderThemes[$themeKey])) {
        $customColor = $customMeta['color'] ?? '#38bdf8';
        $cfg = [
            'badge' => strtoupper(str_replace('_', '.', $themeKey)),
            'tagline' => 'Loading Custom Theme & Assets...',
            'bg' => 'bg-slate-50 dark:bg-[#09101d]',
            'accent' => $customColor,
            'cardBg' => 'bg-white/90 dark:bg-[#0f172a]/90 border-white/20',
            'badgeClass' => 'text-sky-600 dark:text-sky-300 bg-sky-500/10 border-sky-500/30',
            'brandTextClass' => 'text-slate-900 dark:text-white',
            'taglineClass' => 'text-slate-600 dark:text-slate-400',
        ];
    } else {
        $cfg = $preloaderThemes[$themeKey] ?? $preloaderThemes['developer'];
    }
    $brandName = trim(($settings['logo_word_one'] ?? '') . ' ' . ($settings['logo_word_two'] ?? ''));
    if ($brandName === '') {
        $brandName = $settings['site_logo_text'] ?? 'Portfolio Studio';
    }
@endphp

<!-- Theme-Wise Tailwind + D3.js Modern Preloader -->
<style>
    @keyframes themePreloaderFloat {
        0%, 100% { transform: translateY(0px) scale(1); }
        50% { transform: translateY(-3px) scale(1.03); }
    }
    @keyframes themePreloaderBlink {
        0%, 49%, 100% { opacity: 1; }
        50%, 95% { opacity: 0.25; }
    }
    .theme-preloader-float {
        animation: themePreloaderFloat 2.6s ease-in-out infinite;
    }
    .theme-preloader-blink {
        animation: themePreloaderBlink 1.2s ease-in-out infinite;
    }
    @media (prefers-reduced-motion: reduce) {
        .theme-preloader-float,
        .theme-preloader-blink {
            animation: none !important;
        }
    }
</style>
<div id="themePreloader"
    data-theme="{{ $themeKey }}"
    data-default-accent="{{ $cfg['accent'] }}"
    aria-hidden="true"
    class="fixed inset-0 z-[999999] flex flex-col items-center justify-center {{ $cfg['bg'] }} transition-all duration-500 ease-out select-none">

    <!-- Ambient Radial Glow -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden flex items-center justify-center">
        <div class="w-80 h-80 sm:w-96 sm:h-96 rounded-full blur-[120px] opacity-25 transition-colors duration-300"
            style="background: radial-gradient(circle, var(--theme-primary, {{ $cfg['accent'] }}) 0%, transparent 70%);">
        </div>
    </div>

    <!-- Center D3 Visualization + Theme-Wise Icon Stage -->
    <div class="relative flex flex-col items-center justify-center gap-6 px-6">
        <div class="relative w-52 h-52 sm:w-56 sm:h-56 flex items-center justify-center">
            <!-- D3.js Driven SVG Orbital Gauge -->
            <svg id="preloaderD3Canvas" viewBox="0 0 220 220" class="w-full h-full overflow-visible" aria-hidden="true"></svg>

            <!-- Center Theme-Specific Duotone Icon Hub -->
            <div class="relative z-10 w-[78px] h-[78px] rounded-[20px] border backdrop-blur-2xl shadow-2xl flex items-center justify-center overflow-hidden {{ $cfg['cardBg'] }}"
                style="box-shadow: 0 0 38px var(--theme-primary-glow, rgba(0, 229, 255, 0.28)), inset 0 1px 0 rgba(255,255,255,0.16);">
                <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/30 to-transparent"></div>
                <div class="pointer-events-none absolute inset-0 opacity-20"
                    style="background: radial-gradient(circle at 30% 25%, var(--theme-primary, {{ $cfg['accent'] }}) 0%, transparent 72%);"></div>
                @switch($themeKey)
                    @case('developer')
                        <!-- Developer Icon: Duotone Terminal Window & Glowing Code Brackets + Blinking Cursor -->
                        <svg class="relative z-10 w-11 h-11 theme-preloader-float" style="color: var(--theme-primary, {{ $cfg['accent'] }});"
                            fill="none" viewBox="0 0 32 32">
                            <rect x="3.5" y="5.5" width="25" height="21" rx="4" fill="currentColor" fill-opacity="0.12" stroke="currentColor" stroke-width="1.75" />
                            <path d="M3.5 11.5h25" stroke="currentColor" stroke-opacity="0.45" stroke-width="1.4" />
                            <circle cx="7.5" cy="8.5" r="1" fill="currentColor" />
                            <circle cx="10.8" cy="8.5" r="1" fill="currentColor" fill-opacity="0.65" />
                            <path stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"
                                d="M10.5 16l-3 3 3 3M17.5 16l3 3-3 3M14.8 15.2l-1.6 7.6" />
                            <rect x="21.5" y="20.5" width="4" height="2" rx="1" fill="currentColor" class="theme-preloader-blink" />
                        </svg>
                    @break

                    @case('uiux_designer')
                        <!-- UI/UX Designer Icon: Vector Artboard Frame with Anchor Handles & Duotone Layers -->
                        <svg class="relative z-10 w-11 h-11 theme-preloader-float" style="color: var(--theme-primary, {{ $cfg['accent'] }});"
                            fill="none" viewBox="0 0 32 32">
                            <rect x="6" y="6" width="20" height="20" rx="2.5" stroke="currentColor" stroke-opacity="0.45" stroke-width="1.4" stroke-dasharray="2.5 2.5" />
                            <rect x="4.5" y="4.5" width="3.2" height="3.2" rx="0.8" fill="currentColor" />
                            <rect x="24.3" y="4.5" width="3.2" height="3.2" rx="0.8" fill="currentColor" />
                            <rect x="4.5" y="24.3" width="3.2" height="3.2" rx="0.8" fill="currentColor" />
                            <rect x="24.3" y="24.3" width="3.2" height="3.2" rx="0.8" fill="currentColor" />
                            <path d="M16 9.5l7.5 4.2L16 17.9l-7.5-4.2L16 9.5z" fill="currentColor" fill-opacity="0.22" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round" />
                            <path d="M8.5 17.8L16 22l7.5-4.2" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    @break

                    @case('graphic_designer')
                        <!-- Graphic Designer Icon: Precision Bezier Curves & Duotone Fountain Nib -->
                        <svg class="relative z-10 w-11 h-11 theme-preloader-float" style="color: var(--theme-primary, {{ $cfg['accent'] }});"
                            fill="none" viewBox="0 0 32 32">
                            <path d="M5 24c4-9 18-9 22 0" stroke="currentColor" stroke-opacity="0.45" stroke-width="1.4" stroke-dasharray="2 2" />
                            <circle cx="5" cy="24" r="1.8" fill="currentColor" fill-opacity="0.7" />
                            <circle cx="27" cy="24" r="1.8" fill="currentColor" fill-opacity="0.7" />
                            <path d="M16 4.5l6.5 10.5-3.3 7.5h-6.4L9.5 15 16 4.5z" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round" />
                            <path d="M16 4.5v8.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            <circle cx="16" cy="14.5" r="1.8" fill="currentColor" />
                            <rect x="11.5" y="22.5" width="9" height="3.5" rx="1.2" fill="currentColor" fill-opacity="0.3" stroke="currentColor" stroke-width="1.5" />
                        </svg>
                    @break

                    @case('app_developer')
                        <!-- App Developer Icon: Sleek Device Frame with Dynamic Pill & Active Kinetic Waves -->
                        <svg class="relative z-10 w-11 h-11 theme-preloader-float" style="color: var(--theme-primary, {{ $cfg['accent'] }});"
                            fill="none" viewBox="0 0 32 32">
                            <rect x="8.5" y="3.5" width="15" height="25" rx="3.5" fill="currentColor" fill-opacity="0.12" stroke="currentColor" stroke-width="1.8" />
                            <rect x="13.2" y="6" width="5.6" height="1.6" rx="0.8" fill="currentColor" fill-opacity="0.8" />
                            <rect x="11.2" y="10.2" width="9.6" height="6.2" rx="1.4" fill="currentColor" fill-opacity="0.24" stroke="currentColor" stroke-width="1.3" />
                            <path d="M12.2 20.5h7.6M13.8 24.5h4.4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
                            <path d="M4.5 11.5a5 5 0 000 9M27.5 11.5a5 5 0 010 9" stroke="currentColor" stroke-opacity="0.55" stroke-width="1.6" stroke-linecap="round" class="theme-preloader-blink" />
                        </svg>
                    @break

                    @case('app_software_developer')
                        <!-- Software Developer Icon: High-Density Quantum Core CPU & Symmetric Pins -->
                        <svg class="relative z-10 w-11 h-11 theme-preloader-float" style="color: var(--theme-primary, {{ $cfg['accent'] }});"
                            fill="none" viewBox="0 0 32 32">
                            <rect x="8" y="8" width="16" height="16" rx="3" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8" />
                            <path d="M16 11.2l4.8 4.8-4.8 4.8-4.8-4.8 4.8-4.8z" fill="currentColor" fill-opacity="0.32" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                            <circle cx="16" cy="16" r="1.5" fill="currentColor" class="theme-preloader-blink" />
                            <path stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                d="M12 4v4M16 3v5M20 4v4M12 24v4M16 24v5M20 24v4M4 12h4M3 16h5M4 20h4M24 12h4M24 16h5M24 20h4" />
                        </svg>
                    @break

                    @case('laravel_developer')
                        <!-- Laravel Developer Icon: Duotone Isometric Artisan Prism & Command Chevron -->
                        <svg class="relative z-10 w-11 h-11 theme-preloader-float" style="color: var(--theme-primary, {{ $cfg['accent'] }});"
                            fill="none" viewBox="0 0 32 32">
                            <path d="M16 4l10.5 5.8v12.4L16 28 5.5 22.2V9.8L16 4z" fill="currentColor" fill-opacity="0.12" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round" />
                            <path d="M5.5 9.8L16 15.6l10.5-5.8M16 15.6V28" stroke="currentColor" stroke-opacity="0.5" stroke-width="1.4" stroke-linejoin="round" />
                            <path d="M11.5 17.5l2.8 2.2-2.8 2.2M15.8 21.9h3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    @break

                    @case('digital_designer_illustrator')
                        <!-- Digital Designer & Illustrator Icon: Creative Brush Stylus & Guiding Sparkle -->
                        <svg class="relative z-10 w-11 h-11 theme-preloader-float" style="color: var(--theme-primary, {{ $cfg['accent'] }});"
                            fill="none" viewBox="0 0 32 32">
                            <path d="M23.5 5.5l3 3-11.2 11.2-3.5.5.5-3.5L23.5 5.5z" fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round" />
                            <path d="M19.8 9.2l3 3" stroke="currentColor" stroke-width="1.5" />
                            <path d="M11.8 20.2a3.8 3.8 0 00-5 2.4c-.3 1-1.3 2-2.3 2.4a4.8 4.8 0 007.9-1.5 3.4 3.4 0 00-.6-3.3z" fill="currentColor" fill-opacity="0.35" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                            <path d="M9.5 6.5l.8 2 2 .8-2 .8-.8 2-.8-2-2-.8 2-.8.8-2z" fill="currentColor" class="theme-preloader-blink" />
                        </svg>
                    @break

                    @default
                        <!-- Default Modern Faceted Hexagon Spark -->
                        <svg class="relative z-10 w-11 h-11 theme-preloader-float" style="color: var(--theme-primary, {{ $cfg['accent'] }});"
                            fill="none" viewBox="0 0 32 32">
                            <path d="M16 4l10 5.8v12.4L16 28 6 22.2V9.8L16 4z" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                            <path d="M17.2 10.5L12 17h4.2l-1.4 4.5 5.2-6.5h-4.2l1.4-4.5z" fill="currentColor" />
                        </svg>
                @endswitch
            </div>
        </div>

        <!-- Theme Identity Pill, Brand Name & Live D3 Progress Telemetry -->
        <div class="flex flex-col items-center text-center gap-2">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full border text-[10px] font-mono font-bold uppercase tracking-widest {{ $cfg['badgeClass'] }}">
                <span class="w-1.5 h-1.5 rounded-full animate-ping"
                    style="background-color: var(--theme-primary, {{ $cfg['accent'] }});"></span>
                <span>{{ $cfg['badge'] }}</span>
            </span>

            <p class="text-sm sm:text-base font-extrabold tracking-wide font-['Outfit'] {{ $cfg['brandTextClass'] }} uppercase">
                {{ $brandName }}
            </p>

            <div class="flex items-center gap-2.5 text-[11px] font-mono {{ $cfg['taglineClass'] }}">
                <span>{{ $cfg['tagline'] }}</span>
                <span id="preloaderPercent" class="font-bold tabular-nums"
                    style="color: var(--theme-primary, {{ $cfg['accent'] }});">0%</span>
            </div>
        </div>
    </div>
</div>

<!-- D3.js Core Engine (Local Self-Hosted) -->
<script src="{{ asset('assets/plugins/d3/d3.min.js') }}?v=1.3.0"></script>
<script>
    (function() {
        'use strict';

        const preloader = document.getElementById('themePreloader');
        const svgEl = document.getElementById('preloaderD3Canvas');
        const percentEl = document.getElementById('preloaderPercent');
        if (!preloader) return;

        const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const computedAccent = getComputedStyle(document.documentElement).getPropertyValue('--theme-primary').trim()
            || preloader.getAttribute('data-default-accent')
            || '#00e5ff';

        let progress = 15;
        let targetProgress = 65;
        let isDismissed = false;
        let orbitTimer = null;
        const startedAt = performance.now();

        function updatePercentText(val) {
            if (percentEl) {
                percentEl.textContent = Math.round(val) + '%';
            }
        }

        function dismissPreloader() {
            if (isDismissed) return;
            isDismissed = true;
            window.__preloaderDismissed = true;
            if (orbitTimer) {
                orbitTimer.stop();
                orbitTimer = null;
            }
            updatePercentText(100);
            preloader.classList.add('opacity-0', 'scale-105', 'pointer-events-none');
            window.dispatchEvent(new CustomEvent('preloader:dismissed'));
            setTimeout(function() {
                if (preloader && preloader.parentNode) {
                    preloader.remove();
                }
            }, reducedMotion ? 80 : 520);
        }

        // Build D3.js Radial Gauge, Orbital Particles, & Kinetic Arcs
        if (typeof d3 !== 'undefined' && svgEl) {
            const size = 220;
            const center = size / 2;
            const svg = d3.select(svgEl);

            // Neon glow filter
            const defs = svg.append('defs');
            const filter = defs.append('filter')
                .attr('id', 'preloaderD3Glow')
                .attr('x', '-40%')
                .attr('y', '-40%')
                .attr('width', '180%')
                .attr('height', '180%');
            filter.append('feGaussianBlur')
                .attr('stdDeviation', '3.5')
                .attr('result', 'coloredBlur');
            const merge = filter.append('feMerge');
            merge.append('feMergeNode').attr('in', 'coloredBlur');
            merge.append('feMergeNode').attr('in', 'SourceGraphic');

            const stage = svg.append('g')
                .attr('transform', `translate(${center}, ${center})`);

            // 1. Subtle radial telemetry ticks (24 ticks around outer ring)
            const tickAngles = d3.range(0, 24).map(i => (i / 24) * 2 * Math.PI);
            stage.selectAll('line.telemetry-tick')
                .data(tickAngles)
                .enter()
                .append('line')
                .attr('class', 'telemetry-tick')
                .attr('x1', d => Math.cos(d) * 90)
                .attr('y1', d => Math.sin(d) * 90)
                .attr('x2', d => Math.cos(d) * (d % (Math.PI / 2) < 0.01 ? 99 : 94))
                .attr('y2', d => Math.sin(d) * (d % (Math.PI / 2) < 0.01 ? 99 : 94))
                .attr('stroke', computedAccent)
                .attr('stroke-width', 1.4)
                .attr('stroke-linecap', 'round')
                .attr('opacity', 0.28);

            // 2. Track circle
            stage.append('circle')
                .attr('r', 78)
                .attr('fill', 'none')
                .attr('stroke', computedAccent)
                .attr('stroke-width', 2)
                .attr('opacity', 0.14);

            // 3. Rotating outer kinetic D3 arcs
            const arcGroup = stage.append('g');
            const kineticArcGen = d3.arc()
                .innerRadius(83)
                .outerRadius(85.5)
                .cornerRadius(4);

            const arcSegments = [
                { startAngle: 0, endAngle: Math.PI * 0.45, opacity: 0.75 },
                { startAngle: Math.PI, endAngle: Math.PI * 1.45, opacity: 0.45 },
            ];

            arcGroup.selectAll('path.kinetic-arc')
                .data(arcSegments)
                .enter()
                .append('path')
                .attr('class', 'kinetic-arc')
                .attr('d', kineticArcGen)
                .attr('fill', computedAccent)
                .attr('opacity', d => d.opacity);

            // 4. Live Progress Arc (D3 interpolated)
            const progressArcGen = d3.arc()
                .innerRadius(75.5)
                .outerRadius(80)
                .startAngle(0)
                .cornerRadius(6);

            const progressPath = stage.append('path')
                .attr('fill', computedAccent)
                .attr('filter', 'url(#preloaderD3Glow)')
                .attr('d', progressArcGen({ endAngle: (progress / 100) * 2 * Math.PI }));

            // 5. D3 Orbital Particles
            const particlesData = [
                { radius: 66, speed: 0.0028, offset: 0, size: 3.2, opacity: 0.9 },
                { radius: 66, speed: 0.0028, offset: Math.PI, size: 2.4, opacity: 0.65 },
                { radius: 98, speed: -0.0018, offset: Math.PI / 2, size: 2.8, opacity: 0.8 },
            ];

            const particles = stage.selectAll('circle.d3-orb')
                .data(particlesData)
                .enter()
                .append('circle')
                .attr('class', 'd3-orb')
                .attr('r', d => d.size)
                .attr('fill', computedAccent)
                .attr('filter', 'url(#preloaderD3Glow)')
                .attr('opacity', d => d.opacity);

            // Drive continuous animation & progress interpolation via d3.timer
            orbitTimer = d3.timer(function(elapsed) {
                if (!reducedMotion) {
                    arcGroup.attr('transform', `rotate(${(elapsed * 0.09) % 360})`);
                    particles
                        .attr('cx', d => Math.cos(elapsed * d.speed + d.offset) * d.radius)
                        .attr('cy', d => Math.sin(elapsed * d.speed + d.offset) * d.radius)
                        .attr('r', d => d.size + Math.sin(elapsed * 0.006 + d.offset) * 0.6);
                }

                // Smoothly ease visual progress toward targetProgress
                if (progress < targetProgress) {
                    progress += Math.max(0.8, (targetProgress - progress) * 0.14);
                    if (progress > targetProgress) progress = targetProgress;
                    progressPath.attr('d', progressArcGen({ endAngle: (progress / 100) * 2 * Math.PI }));
                    updatePercentText(progress);
                }
            });
        } else {
            updatePercentText(50);
        }

        document.addEventListener('DOMContentLoaded', function() {
            targetProgress = Math.max(targetProgress, 86);
        });

        function finishLoad() {
            targetProgress = 100;
            const elapsed = performance.now() - startedAt;
            const minVisibleMs = reducedMotion ? 0 : 420;
            const waitMs = Math.max(120, minVisibleMs - elapsed);
            setTimeout(dismissPreloader, waitMs);
        }

        if (document.readyState === 'complete') {
            finishLoad();
        } else {
            window.addEventListener('load', finishLoad, { once: true });
            // Safety fallback so slow third-party resources never trap visitors
            setTimeout(finishLoad, 2600);
        }
    })();
</script>
