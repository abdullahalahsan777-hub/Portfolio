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

    $cfg = $preloaderThemes[$themeKey] ?? $preloaderThemes['developer'];
    $brandName = trim(($settings['logo_word_one'] ?? '') . ' ' . ($settings['logo_word_two'] ?? ''));
    if ($brandName === '') {
        $brandName = $settings['site_logo_text'] ?? 'Portfolio Studio';
    }
@endphp

<!-- Theme-Wise Tailwind + D3.js Modern Preloader -->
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

            <!-- Center Theme-Specific Icon Hub -->
            <div class="relative z-10 w-20 h-20 rounded-2xl border backdrop-blur-xl shadow-2xl flex items-center justify-center {{ $cfg['cardBg'] }}"
                style="box-shadow: 0 0 32px var(--theme-primary-glow, rgba(0, 229, 255, 0.25));">
                @switch($themeKey)
                    @case('developer')
                        <!-- Developer Icon: Code Terminal Brackets </> -->
                        <svg class="w-10 h-10 animate-pulse" style="color: var(--theme-primary, {{ $cfg['accent'] }});"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l-4 3 4 3m8-6l4 3-4 3m-5 2l2-10" />
                        </svg>
                    @break

                    @case('uiux_designer')
                        <!-- UI/UX Designer Icon: Stacked Design System Layers -->
                        <svg class="w-10 h-10 animate-pulse" style="color: var(--theme-primary, {{ $cfg['accent'] }});"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 3l9 4.5-9 4.5-9-4.5L12 3zm0 9l9-4.5M12 12l-9-4.5M3 12l9 4.5 9-4.5M3 16.5L12 21l9-4.5" />
                        </svg>
                    @break

                    @case('graphic_designer')
                        <!-- Graphic Designer Icon: Vector Pen Nib & Bezier Point -->
                        <svg class="w-10 h-10 animate-pulse" style="color: var(--theme-primary, {{ $cfg['accent'] }});"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 19l7-7 3 3-7 7-3-3zM18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5zM2 2l7.586 7.586" />
                            <circle cx="11" cy="11" r="1.5" fill="currentColor" />
                        </svg>
                    @break

                    @case('app_developer')
                        <!-- App Developer Icon: Mobile Device & Interactive Signal -->
                        <svg class="w-10 h-10 animate-pulse" style="color: var(--theme-primary, {{ $cfg['accent'] }});"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <rect x="6" y="2.5" width="12" height="19" rx="2.5" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6h4M11 18h2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 11.5l1.8 1.8 3.2-3.6" />
                        </svg>
                    @break

                    @case('app_software_developer')
                        <!-- Software Developer Icon: System CPU / Architecture Core -->
                        <svg class="w-10 h-10 animate-pulse" style="color: var(--theme-primary, {{ $cfg['accent'] }});"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <rect x="6" y="6" width="12" height="12" rx="2" />
                            <rect x="9.5" y="9.5" width="5" height="5" rx="0.75" />
                            <path stroke-linecap="round"
                                d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4" />
                        </svg>
                    @break

                    @case('laravel_developer')
                        <!-- Laravel Developer Icon: Command Terminal & Artisan Cube -->
                        <svg class="w-10 h-10 animate-pulse" style="color: var(--theme-primary, {{ $cfg['accent'] }});"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="4" width="18" height="16" rx="3" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 9.5L10.5 12l-3 2.5M12.5 14.5h4" />
                        </svg>
                    @break

                    @case('digital_designer_illustrator')
                        <!-- Digital Designer & Illustrator Icon: Creative Brush & Canvas -->
                        <svg class="w-10 h-10 animate-pulse" style="color: var(--theme-primary, {{ $cfg['accent'] }});"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42" />
                        </svg>
                    @break

                    @default
                        <svg class="w-10 h-10 animate-pulse" style="color: var(--theme-primary, {{ $cfg['accent'] }});"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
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
            if (orbitTimer) {
                orbitTimer.stop();
                orbitTimer = null;
            }
            updatePercentText(100);
            preloader.classList.add('opacity-0', 'scale-105', 'pointer-events-none');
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
