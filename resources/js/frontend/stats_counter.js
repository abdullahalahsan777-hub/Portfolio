/**
 * Global Animated Statistics Counter Engine (All 7 Frontend Themes)
 *
 * Ensures every [data-counter-target] metric initializes cleanly, waits for any
 * active preloader overlay to start dismissing so first-fold stats are actually
 * seen counting up, and triggers reliably the first time a section enters the viewport.
 */

function parseStatSpec(el) {
    const rawAttr = (el.getAttribute('data-counter-target') ?? el.textContent ?? '').trim();
    const explicitSuffix = el.getAttribute('data-counter-suffix') ?? '';
    const explicitPrefix = el.getAttribute('data-counter-prefix') ?? '';

    const normalized = rawAttr.replace(/,/g, '');
    const match = normalized.match(/^([^\d\-]*)(-?\d+(?:\.\d+)?)(.*)$/);
    if (!match) {
        return null;
    }

    const leading = explicitPrefix || (match[1] || '').trim();
    const numStr = match[2];
    const trailing = (match[3] || '').trim();

    const target = parseFloat(numStr);
    if (!Number.isFinite(target)) {
        return null;
    }

    const dotIndex = numStr.indexOf('.');
    const decimals = dotIndex >= 0 ? (numStr.length - dotIndex - 1) : 0;
    const intPart = dotIndex >= 0 ? numStr.slice(0, dotIndex) : numStr;
    const padLength = intPart.length > 1 && intPart.startsWith('0') ? intPart.length : 0;

    // Avoid duplicate suffixes like "12++" when DB setting already contains '+'
    const suffix = trailing !== '' ? trailing : explicitSuffix;

    return {
        target,
        decimals,
        padLength,
        prefix: leading,
        suffix,
    };
}

function formatStatValue(value, spec) {
    const clamped = Math.min(value, spec.target);
    let formatted;

    if (spec.decimals > 0) {
        formatted = clamped.toFixed(spec.decimals);
    } else {
        const rounded = Math.round(clamped);
        formatted = spec.padLength > 0
            ? String(rounded).padStart(spec.padLength, '0')
            : String(rounded);
    }

    return `${spec.prefix}${formatted}${spec.suffix}`;
}

function animateCounter(el, spec) {
    if (el.dataset.counterAnimated === 'true') {
        return;
    }
    el.dataset.counterAnimated = 'true';

    const duration = Math.max(900, Math.min(1800, Number(el.getAttribute('data-counter-duration')) || 1450));
    const startTime = performance.now();

    function step(now) {
        const elapsed = now - startTime;
        const progress = Math.min(elapsed / duration, 1);
        // Smooth cubic ease-out
        const eased = 1 - Math.pow(1 - progress, 3);
        const currentValue = spec.target * eased;

        el.textContent = formatStatValue(currentValue, spec);

        if (progress < 1) {
            requestAnimationFrame(step);
        } else {
            el.textContent = formatStatValue(spec.target, spec);
        }
    }

    requestAnimationFrame(step);
}

function isInViewport(el) {
    const rect = el.getBoundingClientRect();
    if (rect.width === 0 && rect.height === 0) {
        return false;
    }
    const vh = window.innerHeight || document.documentElement.clientHeight;
    const vw = window.innerWidth || document.documentElement.clientWidth;
    // Slight tolerance covers scroll-reveal translateY offsets
    return rect.top <= vh + 24 && rect.bottom >= -24 && rect.right >= 0 && rect.left <= vw;
}

export function initStatsCounters() {
    const nodes = Array.from(document.querySelectorAll('[data-counter-target]'));
    if (nodes.length === 0) {
        return;
    }

    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const pending = [];

    nodes.forEach((el) => {
        if (el.dataset.counterInitialized === 'true') {
            return;
        }
        el.dataset.counterInitialized = 'true';

        const spec = parseStatSpec(el);
        if (!spec) {
            return;
        }

        el.style.fontVariantNumeric = 'tabular-nums';

        if (reducedMotion || spec.target === 0) {
            el.textContent = formatStatValue(spec.target, spec);
            el.dataset.counterAnimated = 'true';
            return;
        }

        // Start from 0 so the first-time entrance visibly counts up to target
        el.textContent = formatStatValue(0, spec);
        pending.push({ el, spec });
    });

    if (pending.length === 0) {
        return;
    }

    let started = false;
    let observer = null;
    let rafPending = false;

    const cleanupIfDone = () => {
        if (pending.every((item) => item.el.dataset.counterAnimated === 'true')) {
            if (observer) {
                observer.disconnect();
                observer = null;
            }
            window.removeEventListener('scroll', onViewportChange);
            window.removeEventListener('resize', onViewportChange);
            window.removeEventListener('hashchange', onViewportChange);
        }
    };

    const triggerVisible = () => {
        if (!started) {
            return;
        }
        pending.forEach((item) => {
            if (item.el.dataset.counterAnimated !== 'true' && isInViewport(item.el)) {
                if (observer) {
                    observer.unobserve(item.el);
                }
                animateCounter(item.el, item.spec);
            }
        });
        cleanupIfDone();
    };

    function onViewportChange() {
        if (rafPending) {
            return;
        }
        rafPending = true;
        requestAnimationFrame(() => {
            rafPending = false;
            triggerVisible();
        });
    }

    const activateEngine = () => {
        if (started) {
            return;
        }
        started = true;

        if ('IntersectionObserver' in window) {
            observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) {
                            return;
                        }
                        const match = pending.find((item) => item.el === entry.target);
                        if (match && match.el.dataset.counterAnimated !== 'true') {
                            observer.unobserve(match.el);
                            animateCounter(match.el, match.spec);
                        }
                    });
                    cleanupIfDone();
                },
                {
                    threshold: 0.05,
                    rootMargin: '0px 0px -15px 0px',
                }
            );

            pending.forEach((item) => observer.observe(item.el));
        }

        window.addEventListener('scroll', onViewportChange, { passive: true });
        window.addEventListener('resize', onViewportChange, { passive: true });
        window.addEventListener('hashchange', onViewportChange, { passive: true });

        // Immediately animate counters already inside the initial viewport
        requestAnimationFrame(() => triggerVisible());
    };

    // Wait until theme preloader starts dismissing so hero stats don't finish behind it
    const preloader = document.getElementById('themePreloader');
    if (!preloader || window.__preloaderDismissed || preloader.classList.contains('opacity-0')) {
        activateEngine();
    } else {
        window.addEventListener('preloader:dismissed', () => activateEngine(), { once: true });
        // Fallback guard if preloader finishes externally
        setTimeout(() => activateEngine(), 3200);
    }
}
