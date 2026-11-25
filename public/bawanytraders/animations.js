/* ==========================================================================
   Bawany Traders Official - High-End Storefront Motion & Animation System
   ========================================================================== */

(function () {
    'use strict';

    const isTouchOrMobile = () => {
        return window.innerWidth <= 768 || !window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    };

    const isReducedMotion = () => {
        return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    };

    // ----------------------------------------------------------------------
    // 1. Real Scroll Progress Indicator Engine
    // ----------------------------------------------------------------------
    function initScrollProgress() {
        let progressBar = document.getElementById('gt-scroll-progress-bar');
        if (!progressBar) {
            progressBar = document.createElement('div');
            progressBar.id = 'gt-scroll-progress-bar';
            progressBar.className = 'gt-scroll-progress-bar';
            document.body.appendChild(progressBar);
        }

        function updateProgress() {
            const scrollTop = window.scrollY || document.documentElement.scrollTop;
            const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const progress = scrollHeight > 0 ? (scrollTop / scrollHeight) * 100 : 0;
            progressBar.style.width = `${Math.min(100, Math.max(0, progress))}%`;
        }

        window.addEventListener('scroll', updateProgress, { passive: true });
        updateProgress();
    }

    // ----------------------------------------------------------------------
    // 2. Global Page Entrance & Smooth Page Transition
    // ----------------------------------------------------------------------
    function initPageEntrance() {
        const mainContent = document.getElementById('main-content');
        if (mainContent) {
            mainContent.classList.add('page-entrance-ready');
            requestAnimationFrame(() => {
                mainContent.classList.add('page-entrance-active');
            });
        }

        // Intercept internal storefront link clicks for seamless exit transition
        document.addEventListener('click', (e) => {
            const link = e.target.closest('a[href]');
            if (!link) return;

            const href = link.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('tel:') || href.startsWith('mailto:') || link.getAttribute('target') === '_blank') {
                return;
            }

            // Internal same-origin check
            const targetUrl = new URL(href, window.location.origin);
            if (targetUrl.origin !== window.location.origin) return;

            // Allow normal modifier clicks (Cmd/Ctrl click)
            if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

            e.preventDefault();
            if (mainContent) {
                mainContent.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
                mainContent.style.opacity = '0';
                mainContent.style.transform = 'translateY(-8px)';
            }

            setTimeout(() => {
                window.location.href = targetUrl.href;
            }, 300);
        });
    }

    // ----------------------------------------------------------------------
    // 3. Masked Text Reveal & Staggered Scroll Reveal System
    // ----------------------------------------------------------------------
    function initMaskedTextReveals() {
        const headings = document.querySelectorAll('h1, .section-title, .hero-slide__heading, .section-heading, .product__title, .wishlist-title, .cart-title');
        headings.forEach(heading => {
            if (heading.classList.contains('text-masked') || heading.children.length > 3) return;
            heading.classList.add('text-masked');
        });
    }

    function initScrollRevealSystem() {
        const revealSelectors = '.product-card, .category-card, .section-header, .testimonial-card, .feature-card, .blog-card, .wishlist-card, .order-info-card, .checkout-section, .text-masked, [data-reveal]';
        const elements = document.querySelectorAll(revealSelectors);

        elements.forEach(el => {
            if (!el.hasAttribute('data-reveal')) {
                el.setAttribute('data-reveal', 'up');
            }
        });

        // Grid column staggering
        const gridSelectors = '.products-grid, .categories-grid, .testimonials-grid, .features-grid, .wishlist-grid, .shop-products-grid, .blogs-grid, .gt-order-info-cards-grid';
        document.querySelectorAll(gridSelectors).forEach(grid => {
            const items = grid.querySelectorAll('[data-reveal]');
            items.forEach((item, idx) => {
                const delay = (idx % 4) * 80;
                item.style.transitionDelay = `${delay}ms`;
            });
        });

        const revealElements = document.querySelectorAll('[data-reveal]');
        if (!revealElements.length) return;

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        obs.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.08,
                rootMargin: '0px 0px -30px 0px'
            });

            revealElements.forEach(el => {
                if (el.getBoundingClientRect().top < window.innerHeight - 20) {
                    el.classList.add('is-revealed');
                } else {
                    observer.observe(el);
                }
            });
        } else {
            revealElements.forEach(el => el.classList.add('is-revealed'));
        }
    }

    // ----------------------------------------------------------------------
    // 4. Hero Parallax & Scroll Depth
    // ----------------------------------------------------------------------
    function initHeroParallax() {
        const heroSection = document.getElementById('homepageHeroSlider');
        if (!heroSection) return;

        window.addEventListener('scroll', () => {
            if (isTouchOrMobile() || isReducedMotion()) return;

            const scrollY = window.scrollY;
            if (scrollY > heroSection.offsetHeight) return;

            const bgImgs = heroSection.querySelectorAll('.hero-slide__bg-img');
            const contents = heroSection.querySelectorAll('.hero-slide__content');

            bgImgs.forEach(img => {
                img.style.transform = `scale(${1 + scrollY * 0.00015}) translateY(${scrollY * 0.2}px)`;
            });

            contents.forEach(content => {
                content.style.transform = `translateY(${scrollY * 0.12}px)`;
                content.style.opacity = `${Math.max(0, 1 - scrollY * 0.002)}`;
            });
        }, { passive: true });
    }

    // ----------------------------------------------------------------------
    // 5. Product Card 3D Depth, Parallax & Light Sheen Effect
    // ----------------------------------------------------------------------
    function initProductCardDepthEffect() {
        if (isTouchOrMobile() || isReducedMotion()) return;

        document.querySelectorAll('.product-card').forEach(card => {
            const img = card.querySelector('.product-image img, .product-card__image img, img');

            // Light sheen overlay creation
            if (!card.querySelector('.product-card-sheen')) {
                const sheen = document.createElement('div');
                sheen.className = 'product-card-sheen';
                card.appendChild(sheen);
            }

            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;

                const tiltX = (-y * 4).toFixed(2);
                const tiltY = (x * 4).toFixed(2);

                card.style.transform = `perspective(1000px) rotateX(${tiltX}deg) rotateY(${tiltY}deg) translateY(-5px)`;

                if (img) {
                    img.style.transform = `scale(1.04) translate3d(${(x * 8).toFixed(2)}px, ${(y * 8).toFixed(2)}px, 0)`;
                }

                // Update sheen radial position
                const sheenX = ((e.clientX - rect.left) / rect.width) * 100;
                const sheenY = ((e.clientY - rect.top) / rect.height) * 100;
                card.style.setProperty('--sheen-x', `${sheenX}%`);
                card.style.setProperty('--sheen-y', `${sheenY}%`);
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
                if (img) img.style.transform = '';
            });
        });
    }

    // ----------------------------------------------------------------------
    // 6. Magnetic CTA Buttons (Desktop)
    // ----------------------------------------------------------------------
    function initMagneticButtons() {
        if (isTouchOrMobile() || isReducedMotion()) return;

        const magneticTargets = '.hero-slide__btn, .btn-primary, .shop-now-btn, .view-all-btn, .btn-magnetic';
        document.querySelectorAll(magneticTargets).forEach(btn => {
            btn.addEventListener('mousemove', (e) => {
                const rect = btn.getBoundingClientRect();
                const x = e.clientX - rect.left - rect.width / 2;
                const y = e.clientY - rect.top - rect.height / 2;

                btn.style.transform = `translate3d(${x * 0.2}px, ${y * 0.2 - 2}px, 0)`;
            });

            btn.addEventListener('mouseleave', () => {
                btn.style.transform = '';
            });
        });
    }

    // ----------------------------------------------------------------------
    // 7. Add To Cart Flying Thumbnail Effect
    // ----------------------------------------------------------------------
    function initAddToCartFlyEffect() {
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-add-to-cart], .btn-add-to-cart');
            if (!btn) return;

            const card = btn.closest('.product-card, .product-details-container, .product__info');
            const img = card ? card.querySelector('img') : null;
            const cartBadge = document.getElementById('cartBtn') || document.getElementById('cartCount');

            if (!img || !cartBadge || isTouchOrMobile() || isReducedMotion()) return;

            const imgRect = img.getBoundingClientRect();
            const cartRect = cartBadge.getBoundingClientRect();

            const flyer = img.cloneNode(true);
            flyer.className = 'gt-add-to-cart-flyer';
            flyer.style.position = 'fixed';
            flyer.style.top = `${imgRect.top}px`;
            flyer.style.left = `${imgRect.left}px`;
            flyer.style.width = `${imgRect.width}px`;
            flyer.style.height = `${imgRect.height}px`;
            flyer.style.zIndex = '99999';
            flyer.style.pointerEvents = 'none';
            flyer.style.borderRadius = '12px';
            flyer.style.transition = 'all 0.65s cubic-bezier(0.16, 1, 0.3, 1)';
            document.body.appendChild(flyer);

            requestAnimationFrame(() => {
                flyer.style.top = `${cartRect.top + 10}px`;
                flyer.style.left = `${cartRect.left + 10}px`;
                flyer.style.width = '24px';
                flyer.style.height = '24px';
                flyer.style.opacity = '0.2';
                flyer.style.transform = 'scale(0.3) rotate(15deg)';
            });

            setTimeout(() => {
                flyer.remove();
                cartBadge.classList.add('badge-pop-animate');
                setTimeout(() => cartBadge.classList.remove('badge-pop-animate'), 400);
            }, 650);
        });
    }

    // ----------------------------------------------------------------------
    // 8. Category Cards Scroll-Driven Parallax
    // ----------------------------------------------------------------------
    function initCategoryCardsParallax() {
        if (isTouchOrMobile() || isReducedMotion()) return;

        window.addEventListener('scroll', () => {
            const cards = document.querySelectorAll('.category-card');
            cards.forEach(card => {
                const rect = card.getBoundingClientRect();
                if (rect.top < window.innerHeight && rect.bottom > 0) {
                    const offset = ((rect.top - window.innerHeight / 2) / window.innerHeight) * 14;
                    const img = card.querySelector('img');
                    if (img) {
                        img.style.transform = `translateY(${offset.toFixed(2)}px)`;
                    }
                }
            });
        }, { passive: true });
    }

    // ----------------------------------------------------------------------
    // 9. Page-Specific Motion Enhancements
    // ----------------------------------------------------------------------
    function initPageSpecificMotions() {
        // Product Detail page variant active state transitions
        document.querySelectorAll('.variant-option, .color-option, .size-option').forEach(option => {
            option.addEventListener('click', () => {
                const parent = option.parentElement;
                if (parent) {
                    parent.querySelectorAll('.variant-option, .color-option, .size-option').forEach(o => o.classList.remove('active'));
                    option.classList.add('active');
                }
            });
        });

        // Checkout Payment Method Selection Animation
        document.querySelectorAll('.payment-radio-card').forEach(card => {
            const radio = card.querySelector('input[type="radio"]');
            if (radio) {
                radio.addEventListener('change', () => {
                    document.querySelectorAll('.payment-radio-card').forEach(c => c.classList.remove('active'));
                    if (radio.checked) {
                        card.classList.add('active');
                    }
                });
            }
        });
    }

    // Initialize all modules once DOM is ready
    document.addEventListener('DOMContentLoaded', () => {
        initScrollProgress();
        initPageEntrance();
        initMaskedTextReveals();
        initScrollRevealSystem();
        initHeroParallax();
        initProductCardDepthEffect();
        initMagneticButtons();
        initAddToCartFlyEffect();
        initCategoryCardsParallax();
        initPageSpecificMotions();
    });

})();
