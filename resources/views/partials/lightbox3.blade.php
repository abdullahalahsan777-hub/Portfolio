<!-- Lightbox3 Global Initialization & Theme Integration -->
<style>
    [data-lightbox] {
        cursor: zoom-in;
    }

    .lightbox3-overlay {
        z-index: 9999999 !important;
    }
</style>

<script src="{{ asset('assets/plugins/lightbox3/lightbox3.min.js') }}?v=1.3.0"></script>
<script>
    (function() {
        'use strict';

        function initLightbox3() {
            if (window.Lightbox3 && window.Lightbox3.Lightbox) {
                window.Lightbox3.Lightbox.init({
                    selector: '[data-lightbox]',
                    padding: 36,
                    loop: true,
                    upscale: false,
                });
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initLightbox3);
        } else {
            initLightbox3();
        }
    })();
</script>
