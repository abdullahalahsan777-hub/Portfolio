/**
 * Unified Testimonials Carousel Slider
 * Shows 2 items in one row on desktop (1 on mobile), slides 1 item every 3 seconds (3000ms).
 * Supports loop, prev/next arrows, dot indicators, hover pause, and touch swiping.
 */
export function initTestimonialsSlider() {
    const sliders = document.querySelectorAll('.testimonials-slider-container');
    if (!sliders.length) return;

    sliders.forEach(container => {
        // Prevent duplicate initializations
        if (container.dataset.sliderInitialized === 'true') return;
        container.dataset.sliderInitialized = 'true';

        const track = container.querySelector('.testimonials-slider-track');
        if (!track) return;

        const slides = Array.from(track.querySelectorAll('.testimonials-slide'));
        if (slides.length <= 1) return;

        const prevBtn = container.querySelector('.testimonials-prev-btn');
        const nextBtn = container.querySelector('.testimonials-next-btn');
        const dotsContainer = container.querySelector('.testimonials-dots');
        const autoPlayInterval = parseInt(container.dataset.autoplay || '3000', 10);

        let currentIndex = 0;
        let timer = null;
        let isTransitioning = false;

        function getVisibleCount() {
            // Detect CSS slide width dynamically when rendered, falling back to 768px breakpoint
            const trackWidth = track.getBoundingClientRect().width;
            const slideWidth = slides[0] ? slides[0].getBoundingClientRect().width : 0;
            if (trackWidth > 0 && slideWidth > 0) {
                const ratio = Math.round(trackWidth / slideWidth);
                if (ratio >= 1 && ratio <= 4) return ratio;
            }
            return window.innerWidth >= 768 ? 2 : 1;
        }

        function getMaxIndex() {
            const visible = getVisibleCount();
            return Math.max(0, slides.length - visible);
        }

        function updateDots() {
            if (!dotsContainer) return;
            const maxIdx = getMaxIndex();
            dotsContainer.innerHTML = '';

            // Only show dots if there's more than 1 step
            if (maxIdx <= 0) return;

            for (let i = 0; i <= maxIdx; i++) {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.setAttribute('aria-label', `Go to slide ${i + 1}`);
                dot.className = `h-2.5 rounded-full transition-all duration-300 cursor-pointer ${
                    i === currentIndex ? 'w-7 opacity-100' : 'w-2.5 opacity-35 hover:opacity-70'
                }`;
                dot.style.backgroundColor = 'var(--theme-primary, currentColor)';
                dot.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    goToSlide(i);
                    resetAutoPlay();
                });
                dotsContainer.appendChild(dot);
            }
        }

        function updatePosition(smooth = true) {
            const visible = getVisibleCount();
            const maxIdx = getMaxIndex();
            
            if (currentIndex > maxIdx) {
                currentIndex = 0;
            } else if (currentIndex < 0) {
                currentIndex = maxIdx;
            }

            const stepPercent = 100 / visible;
            const offset = currentIndex * stepPercent;

            if (smooth) {
                track.style.transition = 'transform 0.6s cubic-bezier(0.25, 1, 0.5, 1)';
            } else {
                track.style.transition = 'none';
            }
            track.style.transform = `translateX(-${offset}%)`;

            // Update dots active class
            if (dotsContainer) {
                const dots = dotsContainer.querySelectorAll('button');
                dots.forEach((dot, idx) => {
                    if (idx === currentIndex) {
                        dot.className = 'w-7 h-2.5 rounded-full transition-all duration-300 cursor-pointer opacity-100';
                    } else {
                        dot.className = 'w-2.5 h-2.5 rounded-full transition-all duration-300 cursor-pointer opacity-35 hover:opacity-70';
                    }
                    dot.style.backgroundColor = 'var(--theme-primary, currentColor)';
                });
            }
        }

        function goToSlide(index, smooth = true) {
            currentIndex = index;
            updatePosition(smooth);
        }

        function nextSlide() {
            const maxIdx = getMaxIndex();
            if (maxIdx <= 0) return;
            if (currentIndex >= maxIdx) {
                currentIndex = 0;
            } else {
                currentIndex += 1; // Slide forward by 1 item
            }
            updatePosition(true);
        }

        function prevSlide() {
            const maxIdx = getMaxIndex();
            if (maxIdx <= 0) return;
            if (currentIndex <= 0) {
                currentIndex = maxIdx;
            } else {
                currentIndex -= 1; // Slide back by 1 item
            }
            updatePosition(true);
        }

        function startAutoPlay() {
            stopAutoPlay();
            if (getMaxIndex() > 0 && autoPlayInterval > 0) {
                timer = setInterval(() => {
                    nextSlide();
                }, autoPlayInterval);
            }
        }

        function stopAutoPlay() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        function resetAutoPlay() {
            stopAutoPlay();
            startAutoPlay();
        }

        // Button Listeners
        if (prevBtn) {
            prevBtn.addEventListener('click', (e) => {
                e.preventDefault();
                prevSlide();
                resetAutoPlay();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', (e) => {
                e.preventDefault();
                nextSlide();
                resetAutoPlay();
            });
        }

        // Pause on Hover
        container.addEventListener('mouseenter', stopAutoPlay);
        container.addEventListener('mouseleave', startAutoPlay);

        // Drag-to-Slide Engine (Mouse & Touch for all themes)
        const dragSurface = track.parentElement || container;
        let isDragging = false;
        let startX = 0;
        let currentX = 0;
        let hasMoved = false;

        dragSurface.style.cursor = 'grab';
        dragSurface.style.userSelect = 'none';
        dragSurface.classList.add('select-none');

        // Prevent native HTML5 image drag
        dragSurface.addEventListener('dragstart', (e) => e.preventDefault());

        function getBaseOffsetPercent() {
            const visible = getVisibleCount();
            const stepPercent = 100 / visible;
            return -(currentIndex * stepPercent);
        }

        // Mouse Down (Drag Start - ignore buttons/links inside controls)
        dragSurface.addEventListener('mousedown', (e) => {
            if (e.button !== 0) return;
            if (e.target.closest('button, a, input, textarea, select')) return;
            isDragging = true;
            hasMoved = false;
            startX = e.clientX;
            currentX = e.clientX;
            dragSurface.style.cursor = 'grabbing';
            stopAutoPlay();
        });

        // Window Mouse Move (Smooth Interactive Tracking)
        window.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            currentX = e.clientX;
            const diffX = currentX - startX;
            if (Math.abs(diffX) > 6) {
                hasMoved = true;
            }
            const basePercent = getBaseOffsetPercent();
            track.style.transition = 'none';
            track.style.transform = `translate3d(calc(${basePercent}% + ${diffX}px), 0, 0)`;
        });

        function endDrag() {
            if (!isDragging) return;
            isDragging = false;
            dragSurface.style.cursor = 'grab';
            const diffX = startX - currentX;

            if (hasMoved && Math.abs(diffX) > 40) {
                if (diffX > 0) {
                    nextSlide();
                } else {
                    prevSlide();
                }
            } else {
                updatePosition(true);
            }
            startAutoPlay();
        }

        window.addEventListener('mouseup', endDrag);

        // Touch Listeners for Mobile Swiping
        dragSurface.addEventListener('touchstart', (e) => {
            if (e.target.closest('button, a, input, textarea, select')) return;
            isDragging = true;
            hasMoved = false;
            startX = e.touches[0].clientX;
            currentX = e.touches[0].clientX;
            stopAutoPlay();
        }, { passive: true });

        dragSurface.addEventListener('touchmove', (e) => {
            if (!isDragging) return;
            currentX = e.touches[0].clientX;
            const diffX = currentX - startX;
            if (Math.abs(diffX) > 6) {
                hasMoved = true;
            }
            const basePercent = getBaseOffsetPercent();
            track.style.transition = 'none';
            track.style.transform = `translate3d(calc(${basePercent}% + ${diffX}px), 0, 0)`;
        }, { passive: true });

        dragSurface.addEventListener('touchend', endDrag, { passive: true });

        // Prevent click if drag movement occurred
        dragSurface.addEventListener('click', (e) => {
            if (hasMoved) {
                e.preventDefault();
                e.stopPropagation();
                hasMoved = false;
            }
        }, true);

        // Window resize listener
        window.addEventListener('resize', () => {
            updateDots();
            updatePosition(false);
        });

        // Initialize state
        updateDots();
        updatePosition(false);
        startAutoPlay();
    });
}
