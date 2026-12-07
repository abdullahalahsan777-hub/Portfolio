/**
 * UI/UX Designer Theme JavaScript
 * Handles interactive counters, tool hover states, and smooth UI/UX micro-interactions.
 */

export function initUiUxDesignerTheme() {
    // 1. Animated Stats Counters are handled globally by stats_counter.js

    // 2. Interactive Service Card Focus
    const serviceCards = document.querySelectorAll('.uiux-service-card');
    serviceCards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            serviceCards.forEach(c => {
                if (c !== card) c.style.opacity = '0.6';
            });
        });
        card.addEventListener('mouseleave', () => {
            serviceCards.forEach(c => c.style.opacity = '1');
        });
    });
}
