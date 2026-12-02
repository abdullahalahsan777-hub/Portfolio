<style>
    [data-datalist-preloader] {
        position: relative !important;
    }

    [data-datalist-preloader].datalist-is-loading {
        min-height: 240px;
    }

    .datalist-preloader-overlay {
        position: absolute;
        inset: 0;
        z-index: 30;
        border-radius: inherit;
        background: radial-gradient(circle at center, rgba(11, 19, 36, 0.72) 0%, rgba(6, 11, 21, 0.88) 100%);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        opacity: 1;
        transition: opacity 260ms cubic-bezier(0.16, 1, 0.3, 1);
        pointer-events: auto;
        overflow: hidden;
    }

    .datalist-preloader-overlay.datalist-overlay-hidden {
        opacity: 0;
        pointer-events: none;
    }

    @keyframes datalist-spin-cw {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes datalist-spin-ccw {
        from { transform: rotate(360deg); }
        to { transform: rotate(0deg); }
    }

    @keyframes datalist-bar-slide {
        0% { transform: translateX(-110%); }
        100% { transform: translateX(260%); }
    }

    @keyframes datalist-icon-breathe {
        0%, 100% { transform: scale(1); opacity: 0.95; }
        50% { transform: scale(1.06); opacity: 1; }
    }

    /* Pivot directly on the SVG viewBox center (50% 50% = 38px 38px) on un-translated <g> wrappers */
    .datalist-d3-orbit-cw {
        transform-box: view-box;
        transform-origin: 50% 50%;
        animation: datalist-spin-cw 1.25s linear infinite;
    }

    .datalist-d3-orbit-ccw {
        transform-box: view-box;
        transform-origin: 50% 50%;
        animation: datalist-spin-ccw 1.85s linear infinite;
    }

    .datalist-d3-orbit-slow {
        transform-box: view-box;
        transform-origin: 50% 50%;
        animation: datalist-spin-cw 9s linear infinite;
    }

    .datalist-icon-breathe {
        transform-box: fill-box;
        transform-origin: center;
        animation: datalist-icon-breathe 2.2s ease-in-out infinite;
    }

    .datalist-progress-shimmer {
        animation: datalist-bar-slide 1.35s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }

    @media (prefers-reduced-motion: reduce) {
        .datalist-d3-orbit-cw,
        .datalist-d3-orbit-ccw,
        .datalist-d3-orbit-slow,
        .datalist-icon-breathe,
        .datalist-progress-shimmer {
            animation: none !important;
        }
    }
</style>

<script src="{{ asset('assets/plugins/d3/d3.min.js') }}?v=1.3.0"></script>

<script>
    (function() {
        const ACTIVE_TIMERS = new WeakMap();
        const FAILSAFE_TIMERS = new WeakMap();

        function resolveTarget(target) {
            if (!target) return null;
            if (typeof target === 'string') return document.querySelector(target);
            return target instanceof Element ? target : null;
        }

        function buildD3OrbitalSpinner(svgHost) {
            if (!svgHost) return;
            const size = 76;
            const cx = size / 2;
            const cy = size / 2;

            if (typeof window.d3 !== 'undefined') {
                const svg = window.d3.select(svgHost)
                    .append('svg')
                    .attr('width', size)
                    .attr('height', size)
                    .attr('viewBox', `0 0 ${size} ${size}`)
                    .attr('class', 'overflow-visible block mx-auto');

                const uid = Math.random().toString(36).slice(2, 8);
                const defs = svg.append('defs');

                const outerGrad = defs.append('linearGradient')
                    .attr('id', 'dlOuterGrad_' + uid)
                    .attr('x1', '0%').attr('y1', '0%')
                    .attr('x2', '100%').attr('y2', '100%');
                outerGrad.append('stop').attr('offset', '0%').attr('stop-color', '#22d3ee');
                outerGrad.append('stop').attr('offset', '55%').attr('stop-color', '#38bdf8');
                outerGrad.append('stop').attr('offset', '100%').attr('stop-color', '#818cf8');

                const innerGrad = defs.append('linearGradient')
                    .attr('id', 'dlInnerGrad_' + uid)
                    .attr('x1', '0%').attr('y1', '100%')
                    .attr('x2', '100%').attr('y2', '0%');
                innerGrad.append('stop').attr('offset', '0%').attr('stop-color', '#6366f1');
                innerGrad.append('stop').attr('offset', '100%').attr('stop-color', '#22d3ee');

                const glow = defs.append('filter')
                    .attr('id', 'dlGlow_' + uid)
                    .attr('x', '-35%').attr('y', '-35%')
                    .attr('width', '170%').attr('height', '170%');
                glow.append('feGaussianBlur').attr('stdDeviation', '2.2').attr('result', 'blur');
                const merge = glow.append('feMerge');
                merge.append('feMergeNode').attr('in', 'blur');
                merge.append('feMergeNode').attr('in', 'SourceGraphic');

                // Subtle static base ring
                svg.append('circle')
                    .attr('cx', cx).attr('cy', cy).attr('r', 33)
                    .attr('fill', 'none')
                    .attr('stroke', 'rgba(255, 255, 255, 0.06)')
                    .attr('stroke-width', 1.5);

                // Outer dashed telemetry ticks (rotating around SVG viewBox center 50% 50%)
                svg.append('g')
                    .attr('class', 'datalist-d3-orbit-slow')
                    .append('g')
                    .attr('transform', `translate(${cx}, ${cy})`)
                    .append('circle')
                    .attr('cx', 0).attr('cy', 0).attr('r', 30)
                    .attr('fill', 'none')
                    .attr('stroke', 'rgba(148, 163, 184, 0.22)')
                    .attr('stroke-width', 1.2)
                    .attr('stroke-dasharray', '2 5');

                // Outer kinetic arc halo (un-translated rotating wrapper -> translated geometry inside)
                const outerArcGen = window.d3.arc()
                    .innerRadius(31.5)
                    .outerRadius(34.5)
                    .cornerRadius(3);

                const outerOrbit = svg.append('g')
                    .attr('class', 'datalist-d3-orbit-cw')
                    .attr('filter', `url(#dlGlow_${uid})`)
                    .append('g')
                    .attr('transform', `translate(${cx}, ${cy})`);

                outerOrbit.append('path')
                    .attr('d', outerArcGen({ startAngle: 0, endAngle: Math.PI * 0.92 }))
                    .attr('fill', `url(#dlOuterGrad_${uid})`);

                outerOrbit.append('path')
                    .attr('d', outerArcGen({ startAngle: Math.PI * 1.15, endAngle: Math.PI * 1.58 }))
                    .attr('fill', '#22d3ee')
                    .attr('opacity', 0.38);

                // Inner counter-rotating arc + orbital beacon dot
                const innerArcGen = window.d3.arc()
                    .innerRadius(22.5)
                    .outerRadius(24.7)
                    .startAngle(Math.PI * 0.15)
                    .endAngle(Math.PI * 1.15)
                    .cornerRadius(2.5);

                const innerOrbit = svg.append('g')
                    .attr('class', 'datalist-d3-orbit-ccw')
                    .append('g')
                    .attr('transform', `translate(${cx}, ${cy})`);

                innerOrbit.append('path')
                    .attr('d', innerArcGen())
                    .attr('fill', `url(#dlInnerGrad_${uid})`)
                    .attr('opacity', 0.9);

                // Beacon dot placed directly along the arc's top tip (radius 23.6)
                innerOrbit.append('circle')
                    .attr('cx', Math.sin(Math.PI * 0.15) * 23.6)
                    .attr('cy', -Math.cos(Math.PI * 0.15) * 23.6)
                    .attr('r', 2.2)
                    .attr('fill', '#67e8f9');

                const stage = svg.append('g')
                    .attr('transform', `translate(${cx}, ${cy})`);

                // Center circular glass hub
                stage.append('circle')
                    .attr('cx', 0).attr('cy', 0).attr('r', 16.5)
                    .attr('fill', 'rgba(34, 211, 238, 0.07)')
                    .attr('stroke', 'rgba(99, 102, 241, 0.28)')
                    .attr('stroke-width', 1);

                // Center modern duotone stacked-data icon centered precisely at (0,0)
                const centerIcon = stage.append('g')
                    .attr('class', 'datalist-icon-breathe')
                    .attr('transform', 'translate(-9.5, -9.5)');

                centerIcon.append('path')
                    .attr('d', 'M9.5 2.5L17 6.25L9.5 10L2 6.25L9.5 2.5Z')
                    .attr('fill', '#22d3ee')
                    .attr('fill-opacity', 0.28)
                    .attr('stroke', '#22d3ee')
                    .attr('stroke-width', 1.45)
                    .attr('stroke-linejoin', 'round');

                centerIcon.append('path')
                    .attr('d', 'M2.25 9.75L9.5 13.4L16.75 9.75')
                    .attr('fill', 'none')
                    .attr('stroke', '#38bdf8')
                    .attr('stroke-width', 1.45)
                    .attr('stroke-linecap', 'round')
                    .attr('stroke-linejoin', 'round');

                centerIcon.append('path')
                    .attr('d', 'M2.25 13.25L9.5 16.9L16.75 13.25')
                    .attr('fill', 'none')
                    .attr('stroke', '#818cf8')
                    .attr('stroke-width', 1.45)
                    .attr('stroke-linecap', 'round')
                    .attr('stroke-linejoin', 'round');
            } else {
                svgHost.innerHTML =
                    `<svg class="w-12 h-12 animate-spin text-cyan-400" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-20" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2.5"></circle>
                        <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                    </svg>`;
            }
        }

        function createOverlay(labelText) {
            const overlay = document.createElement('div');
            overlay.className = 'datalist-preloader-overlay rounded-2xl border border-white/10';
            overlay.setAttribute('aria-hidden', 'true');

            overlay.innerHTML = `
                <div class="absolute inset-4 flex flex-col justify-center gap-3 opacity-20 pointer-events-none select-none overflow-hidden">
                    <div class="h-14 rounded-2xl bg-gradient-to-r from-white/10 via-white/5 to-transparent animate-pulse"></div>
                    <div class="h-14 rounded-2xl bg-gradient-to-r from-white/5 via-white/10 to-transparent animate-pulse" style="animation-delay: 140ms;"></div>
                    <div class="h-14 rounded-2xl bg-gradient-to-r from-white/10 via-white/5 to-transparent animate-pulse hidden sm:block" style="animation-delay: 280ms;"></div>
                </div>
                <div class="relative z-10 min-w-[235px] max-w-[310px] flex flex-col items-center gap-3.5 px-7 py-5 rounded-3xl bg-[#0a1222]/95 border border-white/12 ring-1 ring-cyan-400/15 shadow-[0_20px_50px_rgba(0,0,0,0.75)] overflow-hidden">
                    <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-cyan-400/50 to-transparent"></div>
                    <div class="datalist-d3-host flex items-center justify-center w-[76px] h-[76px]"></div>
                    <div class="text-center space-y-1 w-full">
                        <span class="datalist-preloader-label block text-[13px] font-semibold text-slate-100 tracking-tight leading-snug">${labelText || 'Loading data...'}</span>
                        <span class="block text-[10px] font-mono text-cyan-400/80 uppercase tracking-[0.2em]">Synchronizing</span>
                    </div>
                    <div class="w-28 h-[2px] rounded-full bg-white/10 overflow-hidden">
                        <div class="w-12 h-full rounded-full bg-gradient-to-r from-cyan-400 via-sky-400 to-indigo-400 datalist-progress-shimmer"></div>
                    </div>
                </div>
            `;

            buildD3OrbitalSpinner(overlay.querySelector('.datalist-d3-host'));
            return overlay;
        }

        function clearTimers(el) {
            const hideTimer = ACTIVE_TIMERS.get(el);
            if (hideTimer) {
                clearTimeout(hideTimer);
                ACTIVE_TIMERS.delete(el);
            }
            const failTimer = FAILSAFE_TIMERS.get(el);
            if (failTimer) {
                clearTimeout(failTimer);
                FAILSAFE_TIMERS.delete(el);
            }
        }

        window.AdminDatalistPreloader = {
            booted: false,

            show(target, customLabel) {
                const el = resolveTarget(target);
                if (!el) return;

                clearTimers(el);
                if (!el.hasAttribute('data-datalist-preloader')) {
                    el.setAttribute('data-datalist-preloader', customLabel || 'Loading data...');
                }
                el.classList.add('datalist-is-loading');

                const label = customLabel || el.getAttribute('data-datalist-preloader') || 'Loading data...';
                let overlay = el.querySelector(':scope > .datalist-preloader-overlay');
                if (!overlay) {
                    overlay = createOverlay(label);
                    el.appendChild(overlay);
                } else {
                    const labelEl = overlay.querySelector('.datalist-preloader-label');
                    if (labelEl) labelEl.textContent = label;
                    overlay.classList.remove('datalist-overlay-hidden');
                }

                const failSafe = setTimeout(() => {
                    this.hide(el, 0);
                }, 8000);
                FAILSAFE_TIMERS.set(el, failSafe);
                return overlay;
            },

            hide(target, delayMs = 200) {
                const el = resolveTarget(target);
                if (!el) return;

                clearTimers(el);
                const runHide = () => {
                    const overlay = el.querySelector(':scope > .datalist-preloader-overlay');
                    if (overlay) {
                        overlay.classList.add('datalist-overlay-hidden');
                        setTimeout(() => {
                            if (overlay.classList.contains('datalist-overlay-hidden')) {
                                overlay.remove();
                                el.classList.remove('datalist-is-loading');
                            }
                        }, 260);
                    } else {
                        el.classList.remove('datalist-is-loading');
                    }
                };

                if (delayMs > 0) {
                    ACTIVE_TIMERS.set(el, setTimeout(runHide, delayMs));
                } else {
                    runHide();
                }
            },

            pulse(target, customLabel, durationMs = 260) {
                const el = resolveTarget(target);
                if (!el) return;
                this.show(el, customLabel);
                this.hide(el, durationMs);
            },

            swapHtml(target, newHtml, delayMs = 180) {
                const el = resolveTarget(target);
                if (!el) return;
                const overlay = el.querySelector(':scope > .datalist-preloader-overlay');
                el.innerHTML = newHtml;
                if (overlay) {
                    el.appendChild(overlay);
                }
                this.hide(el, delayMs);
            },

            initAll() {
                document.querySelectorAll('[data-datalist-preloader]').forEach(el => {
                    if (el.classList.contains('hidden') || el.style.display === 'none') return;
                    this.show(el, el.getAttribute('data-datalist-preloader'));
                });
            },

            finishInitialLoad() {
                document.querySelectorAll('[data-datalist-preloader]').forEach(el => {
                    this.hide(el, 280);
                });
                this.booted = true;
            }
        };

        window.AdminDatalistPreloader.initAll();

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                requestAnimationFrame(() => window.AdminDatalistPreloader.finishInitialLoad());
            });
        } else {
            requestAnimationFrame(() => window.AdminDatalistPreloader.finishInitialLoad());
        }
    })();
</script>
