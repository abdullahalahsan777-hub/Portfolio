/**
 * Graphic Designer Theme JavaScript
 * Handles portfolio filtering, animated counters, and interactive UI micro-animations.
 */

export function initGraphicDesignerTheme() {
    // 1. Portfolio Filter Tabs
    const filterButtons = document.querySelectorAll('[data-gd-filter]');
    const projectCards = document.querySelectorAll('[data-gd-category]');

    if (filterButtons.length > 0 && projectCards.length > 0) {
        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                const targetFilter = button.getAttribute('data-gd-filter');

                // Update active tab styles
                filterButtons.forEach(btn => {
                    btn.classList.remove('bg-[#7c3aed]', 'text-white', 'shadow-lg');
                    btn.classList.add('text-slate-400', 'hover:text-white', 'hover:bg-white/5');
                });

                button.classList.add('bg-[#7c3aed]', 'text-white', 'shadow-lg');
                button.classList.remove('text-slate-400', 'hover:text-white', 'hover:bg-white/5');

                // Filter Cards with smooth opacity
                projectCards.forEach(card => {
                    const cardCategory = card.getAttribute('data-gd-category');
                    if (targetFilter === 'all' || cardCategory === targetFilter || cardCategory.includes(targetFilter)) {
                        card.style.display = 'block';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'scale(1)';
                        }, 20);
                    } else {
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.95)';
                        setTimeout(() => {
                            card.style.display = 'none';
                        }, 250);
                    }
                });
            });
        });
    }

    // 2. Animated Stats Counters are handled globally by stats_counter.js
}
