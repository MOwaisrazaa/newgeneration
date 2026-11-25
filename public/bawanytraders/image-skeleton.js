/**
 * Bawany Traders - Image Skeleton Loading Engine
 * Lightweight, high-performance vanilla JS image loading coordinator.
 * Handles instant cached image reveal, smooth fade-in, and error fallback.
 */
(function (window, document) {
    'use strict';

    const SKELETON_SELECTOR = [
        '[data-image-skeleton]',
        '.product-img-wrapper',
        '.product-image-container',
        '.main-image-container',
        '.thumb-item:not(.video-thumb-item)',
        '.hero-slider .slide',
        '.bawany-banner',
        '.category-img-wrapper',
        '.wishlist-card-img'
    ].join(', ');

    function markLoaded(container, img) {
        if (!container) return;
        container.classList.remove('skeleton-active');
        container.classList.add('is-loaded');
        if (img) {
            img.classList.add('is-loaded');
        }
    }

    function markError(container, img) {
        if (!container) return;
        container.classList.remove('skeleton-active');
        container.classList.add('is-error');
        if (img) {
            img.classList.remove('is-loaded');
            img.style.display = 'none';
        }

        // If no fallback element exists inside, inject a graceful placeholder
        if (!container.querySelector('.skeleton-fallback')) {
            const fallback = document.createElement('div');
            fallback.className = 'skeleton-fallback';
            fallback.innerHTML = `
                <svg class="skeleton-fallback-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                    <polyline points="21 15 16 10 5 21"></polyline>
                </svg>
                <span class="skeleton-fallback-text">Image unavailable</span>
            `;
            container.appendChild(fallback);
        }
    }

    function setupSkeleton(container, img) {
        if (!container) return;
        if (container.dataset.skeletonBound === 'true') {
            // Already bound, but check if image completed in the meantime
            if (img && img.complete && img.naturalWidth > 0) {
                markLoaded(container, img);
            }
            return;
        }

        container.dataset.skeletonBound = 'true';

        // Find primary image if not provided
        if (!img) {
            img = container.querySelector('img.skeleton-img') ||
                  container.querySelector('img.product-img-main') ||
                  container.querySelector('img.slide-img') ||
                  container.querySelector('img.bawany-banner__img') ||
                  container.querySelector('img');
        }

        if (!img) {
            // No image found inside, cancel skeleton immediately to avoid stuck shimmer
            container.classList.remove('skeleton-active');
            container.classList.add('is-loaded');
            return;
        }

        // Fast path: if the image is already complete and valid (e.g. from browser cache)
        if (img.complete) {
            if (img.naturalWidth > 0) {
                markLoaded(container, img);
                return;
            } else {
                markError(container, img);
                return;
            }
        }

        // Otherwise ensure skeleton active class is present
        container.classList.add('skeleton-active');
        img.classList.add('skeleton-img');

        // Attach listeners with { once: true } to clean up automatically
        const onLoad = function () {
            if (img.naturalWidth > 0) {
                markLoaded(container, img);
            } else {
                markError(container, img);
            }
        };

        const onError = function () {
            markError(container, img);
        };

        img.addEventListener('load', onLoad, { once: true });
        img.addEventListener('error', onError, { once: true });
    }

    function scanContainers(root) {
        const context = root || document;
        const containers = context.querySelectorAll(SKELETON_SELECTOR);
        for (let i = 0; i < containers.length; i++) {
            setupSkeleton(containers[i]);
        }
    }

    // Public API
    window.BawanySkeleton = {
        scan: scanContainers,
        setup: setupSkeleton,
        markLoaded: markLoaded,
        markError: markError
    };

    // Initialize immediately if DOM is ready, or on DOMContentLoaded
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            scanContainers();
        });
    } else {
        scanContainers();
    }

    // Handle full page load (handles any edge-case late decodes)
    window.addEventListener('load', function () {
        scanContainers();
    });

    // Observe dynamic DOM insertions (AJAX filters, infinite scrolls, pagination)
    if (typeof MutationObserver !== 'undefined' && document.body) {
        const observer = new MutationObserver(function (mutations) {
            let shouldScan = false;
            for (let i = 0; i < mutations.length; i++) {
                if (mutations[i].addedNodes && mutations[i].addedNodes.length > 0) {
                    shouldScan = true;
                    break;
                }
            }
            if (shouldScan) {
                scanContainers();
            }
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }

    // Livewire integration if available
    document.addEventListener('livewire:load', function () {
        scanContainers();
        if (window.Livewire && window.Livewire.hook) {
            window.Livewire.hook('message.processed', function () {
                scanContainers();
            });
        }
    });

})(window, document);
