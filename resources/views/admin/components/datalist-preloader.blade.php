<style>
    [data-datalist-preloader] {
        position: relative !important;
    }

    [data-datalist-preloader].datalist-is-loading {
        min-height: 220px;
    }

    .datalist-preloader-overlay {
        position: absolute;
        inset: 0;
        z-index: 30;
        border-radius: inherit;
        background: rgba(7, 13, 24, 0.84);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        opacity: 1;
        transition: opacity 240ms cubic-bezier(0.16, 1, 0.3, 1);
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

    .datalist-d3-orbit-cw {
        transform-origin: center;
        animation: datalist-spin-cw 1.05s linear infinite;
    }

    .datalist-d3-orbit-ccw {
        transform-origin: center;
        animation: datalist-spin-ccw 1.7s linear infinite;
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
            const size = 64;
            const cx = size / 2;
            const cy = size / 2;

            if (typeof window.d3 !== 'undefined') {
                const svg = window.d3.select(svgHost)
                    .append('svg')
                    .attr('width', size)
                    .attr('height', size)
                    .attr('viewBox', `0 0 ${size} ${size}`)
                    .attr('class', 'overflow-visible');

                const uid = Math.random().toString(36).slice(2, 8);
                const defs = svg.append('defs');
                const grad = defs.append('linearGradient')
                    .attr('id', 'datalistPreloaderGrad_' + uid)
                    .attr('x1', '0%').attr('y1', '0%')
                    .attr('x2', '100%').attr('y2', '100%');
                grad.append('stop').attr('offset', '0%').attr('stop-color', '#22d3ee');
                grad.append('stop').attr('offset', '100%').attr('stop-color', '#6366f1');
                const gradUrl = `url(#${grad.attr('id')})`;

                // Subtle dashed outer telemetry track
                svg.append('circle')
                    .attr('cx', cx)
                    .attr('cy', cy)
                    .attr('r', 27)
                    .attr('fill', 'none')
                    .attr('stroke', 'rgba(148, 163, 184, 0.16)')
                    .attr('stroke-width', 1.25)
                    .attr('stroke-dasharray', '2.5 4');

                // Outer rotating dual-arc gradient halo (D3 arc generator)
                const outerArcGen = window.d3.arc()
                    .innerRadius(25.5)
                    .outerRadius(28.5)
                    .cornerRadius(3);

                const outerOrbit = svg.append('g')
                    .attr('transform', `translate(${cx}, ${cy})`)
                    .append('g')
                    .attr('class', 'datalist-d3-orbit-cw');

                outerOrbit.append('path')
                    .attr('d', outerArcGen({ startAngle: 0, endAngle: Math.PI * 0.95 }))
                    .attr('fill', gradUrl);

                outerOrbit.append('path')
                    .attr('d', outerArcGen({ startAngle: Math.PI * 1.15, endAngle: Math.PI * 1.65 }))
                    .attr('fill', '#22d3ee')
                    .attr('opacity', 0.45);

                // Inner counter-rotating kinetic arc + orbital node
                const innerArcGen = window.d3.arc()
                    .innerRadius(18)
                    .outerRadius(20.2)
                    .startAngle(Math.PI * 0.15)
                    .endAngle(Math.PI * 1.2)
                    .cornerRadius(2);

                const innerOrbit = svg.append('g')
                    .attr('transform', `translate(${cx}, ${cy})`)
                    .append('g')
                    .attr('class', 'datalist-d3-orbit-ccw');

                innerOrbit.append('path')
                    .attr('d', innerArcGen())
                    .attr('fill', '#818cf8')
                    .attr('opacity', 0.85);

                innerOrbit.append('circle')
                    .attr('cx', 0)
                    .attr('cy', -19.1)
                    .attr('r', 2)
                    .attr('fill', '#22d3ee');

                // Center modern duotone stacked-data icon
                const centerIcon = svg.append('g')
                    .attr('transform', `translate(${cx - 9}, ${cy - 9})`);

                centerIcon.append('path')
                    .attr('d', 'M9 2.25l7 3.5-7 3.5-7-3.5 7-3.5z')
                    .attr('fill', '#22d3ee')
                    .attr('fill-opacity', 0.25)
                    .attr('stroke', '#22d3ee')
                    .attr('stroke-width', 1.4)
                    .attr('stroke-linejoin', 'round');

                centerIcon.append('path')
                    .attr('d', 'M2 9.25l7 3.5 7-3.5M2 12.75l7 3.5 7-3.5')
                    .attr('fill', 'none')
                    .attr('stroke', '#818cf8')
                    .attr('stroke-width', 1.4)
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
            overlay.className = 'datalist-preloader-overlay rounded-2xl border border-indigo-500/20 shadow-2xl';
            overlay.setAttribute('aria-hidden', 'true');

            overlay.innerHTML = `
                <div class="absolute inset-4 flex flex-col justify-center gap-3 opacity-25 pointer-events-none select-none overflow-hidden">
                    <div class="h-12 rounded-2xl bg-gradient-to-r from-white/10 via-white/5 to-transparent animate-pulse"></div>
                    <div class="h-12 rounded-2xl bg-gradient-to-r from-white/5 via-white/10 to-transparent animate-pulse" style="animation-delay: 120ms;"></div>
                    <div class="h-12 rounded-2xl bg-gradient-to-r from-white/10 via-white/5 to-transparent animate-pulse hidden sm:block" style="animation-delay: 240ms;"></div>
                </div>
                <div class="relative z-10 flex flex-col items-center gap-2.5 px-6 py-4 rounded-2xl bg-[#09101d]/95 border border-white/10 shadow-[0_12px_36px_rgba(0,0,0,0.65)]">
                    <div class="datalist-d3-host flex items-center justify-center"></div>
                    <div class="text-center space-y-0.5">
                        <span class="datalist-preloader-label block text-xs font-bold text-white tracking-wide">${labelText || 'Loading data...'}</span>
                        <span class="block text-[10px] font-mono text-cyan-400/90 uppercase tracking-widest">Synchronizing Records</span>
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

                // Safety auto-hide fail-safe so a datalist container never hangs forever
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
                        }, 250);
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

            pulse(target, customLabel, durationMs = 220) {
                const el = resolveTarget(target);
                if (!el) return;
                this.show(el, customLabel);
                this.hide(el, durationMs);
            },

            swapHtml(target, newHtml, delayMs = 160) {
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
                    this.hide(el, 260);
                });
                this.booted = true;
            }
        };

        // Immediately mount scoped preloaders on datalist sections during render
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
