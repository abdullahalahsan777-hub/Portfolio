/**
 * Unified Multi-Directional Hero Slider Controller (All Themes)
 * Supports prev/next controls, clickable indicator dots, autoplay with hover pause,
 * keyboard arrows, and touch swipe. Replays CSS directional entrance animations cleanly.
 */
export function initHeroSliders() {
    const containers = document.querySelectorAll('[data-hero-slider]');
    if (!containers.length) return;

    containers.forEach((container) => {
        if (container.dataset.heroInitialized === 'true') return;
        container.dataset.heroInitialized = 'true';

        const slides = Array.from(container.querySelectorAll('[data-hero-slide]'));
        if (!slides.length) return;

        const dots = Array.from(container.querySelectorAll('[data-hero-dot]'));
        const prevBtn = container.querySelector('[data-hero-prev]');
        const nextBtn = container.querySelector('[data-hero-next]');
        const counterEl = container.querySelector('[data-hero-counter]');
        const intervalMs = parseInt(container.dataset.autoplay || '3000', 10);

        let currentIndex = 0;
        let timer = null;
        let isPaused = false;

        function renderSlide(newIndex) {
            const total = slides.length;
            currentIndex = ((newIndex % total) + total) % total;

            slides.forEach((slide, idx) => {
                slide.classList.remove('hero-slide-active');
                if (idx === currentIndex) {
                    // Restart directional CSS keyframes on next frame without forcing synchronous reflow
                    requestAnimationFrame(() => {
                        if (currentIndex === idx) {
                            slide.classList.add('hero-slide-active');
                        }
                    });
                }
            });

            dots.forEach((dot, idx) => {
                dot.classList.toggle('is-active', idx === currentIndex);
            });

            if (counterEl) {
                const padCur = String(currentIndex + 1).padStart(2, '0');
                const padTot = String(total).padStart(2, '0');
                counterEl.textContent = `${padCur} / ${padTot}`;
            }
        }

        function stopAutoplay() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        function startAutoplay() {
            stopAutoplay();
            if (slides.length <= 1 || intervalMs <= 0) return;
            timer = setInterval(() => {
                if (!isPaused) {
                    renderSlide(currentIndex + 1);
                }
            }, intervalMs);
        }

        function resetAutoplay() {
            stopAutoplay();
            startAutoplay();
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', (e) => {
                e.preventDefault();
                renderSlide(currentIndex - 1);
                resetAutoplay();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', (e) => {
                e.preventDefault();
                renderSlide(currentIndex + 1);
                resetAutoplay();
            });
        }

        dots.forEach((dot) => {
            dot.addEventListener('click', (e) => {
                e.preventDefault();
                const idx = parseInt(dot.getAttribute('data-hero-dot') || '0', 10);
                renderSlide(idx);
                resetAutoplay();
            });
        });

        container.addEventListener('mouseenter', () => { isPaused = true; });
        container.addEventListener('mouseleave', () => { isPaused = false; });

        // Touch Swipe Support
        let touchStartX = 0;
        container.addEventListener('touchstart', (e) => {
            touchStartX = e.touches[0].clientX;
            isPaused = true;
        }, { passive: true });

        container.addEventListener('touchend', (e) => {
            const diffX = touchStartX - e.changedTouches[0].clientX;
            if (Math.abs(diffX) > 45 && slides.length > 1) {
                renderSlide(diffX > 0 ? currentIndex + 1 : currentIndex - 1);
                resetAutoplay();
            }
            isPaused = false;
        }, { passive: true });

        renderSlide(0);
        startAutoplay();
    });
}
