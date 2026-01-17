/**
 * Cleopatra Jones - Main JavaScript
 */

(function() {
    'use strict';

    /**
     * Navbar scroll behavior
     */
    function initNavbar() {
        const navbar = document.getElementById('mainNav');

        if (!navbar) return;

        function handleScroll() {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        }

        window.addEventListener('scroll', handleScroll, { passive: true });
        handleScroll(); // Check initial state
    }

    /**
     * Experience grid filtering
     */
    function initFilters() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const experienceItems = document.querySelectorAll('.experience-item');

        if (!filterButtons.length || !experienceItems.length) return;

        filterButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                const filter = this.getAttribute('data-filter');

                // Update active button
                filterButtons.forEach(function(btn) {
                    btn.classList.remove('active');
                });
                this.classList.add('active');

                // Filter items
                experienceItems.forEach(function(item) {
                    const category = item.getAttribute('data-category');

                    if (filter === 'all' || category === filter) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    }

    /**
     * Smooth scroll for anchor links
     */
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
            anchor.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');

                if (targetId === '#') return;

                const targetElement = document.querySelector(targetId);

                if (targetElement) {
                    e.preventDefault();
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    /**
     * Lazy loading for images (native + fallback)
     */
    function initLazyLoading() {
        // Check for native lazy loading support
        if ('loading' in HTMLImageElement.prototype) {
            // Native lazy loading supported
            return;
        }

        // Fallback using Intersection Observer
        const lazyImages = document.querySelectorAll('img[loading="lazy"]');

        if (!lazyImages.length) return;

        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        const image = entry.target;
                        image.src = image.dataset.src || image.src;
                        observer.unobserve(image);
                    }
                });
            }, {
                rootMargin: '50px 0px'
            });

            lazyImages.forEach(function(image) {
                imageObserver.observe(image);
            });
        }
    }

    /**
     * Form validation
     */
    function initFormValidation() {
        const forms = document.querySelectorAll('.contact-form');

        forms.forEach(function(form) {
            form.addEventListener('submit', function(e) {
                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }

                form.classList.add('was-validated');
            });
        });
    }

    /**
     * Gallery lightbox (simple implementation)
     */
    function initGallery() {
        const galleryImages = document.querySelectorAll('.gallery-image');

        if (!galleryImages.length) return;

        galleryImages.forEach(function(image) {
            image.addEventListener('click', function() {
                const src = this.src;
                const alt = this.alt;

                // Create lightbox
                const lightbox = document.createElement('div');
                lightbox.className = 'lightbox';
                lightbox.innerHTML = `
                    <div class="lightbox-overlay"></div>
                    <div class="lightbox-content">
                        <button class="lightbox-close" aria-label="Close">&times;</button>
                        <img src="${src}" alt="${alt}">
                    </div>
                `;

                // Add styles
                lightbox.style.cssText = `
                    position: fixed;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    z-index: 9999;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                `;

                lightbox.querySelector('.lightbox-overlay').style.cssText = `
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: rgba(0, 0, 0, 0.9);
                `;

                lightbox.querySelector('.lightbox-content').style.cssText = `
                    position: relative;
                    max-width: 90vw;
                    max-height: 90vh;
                `;

                lightbox.querySelector('.lightbox-content img').style.cssText = `
                    max-width: 100%;
                    max-height: 90vh;
                    object-fit: contain;
                `;

                lightbox.querySelector('.lightbox-close').style.cssText = `
                    position: absolute;
                    top: -40px;
                    right: 0;
                    background: none;
                    border: none;
                    color: white;
                    font-size: 2rem;
                    cursor: pointer;
                    padding: 0.5rem;
                    line-height: 1;
                `;

                document.body.appendChild(lightbox);
                document.body.style.overflow = 'hidden';

                // Close handlers
                function closeLightbox() {
                    lightbox.remove();
                    document.body.style.overflow = '';
                }

                lightbox.querySelector('.lightbox-close').addEventListener('click', closeLightbox);
                lightbox.querySelector('.lightbox-overlay').addEventListener('click', closeLightbox);

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        closeLightbox();
                    }
                }, { once: true });
            });
        });
    }

    /**
     * Initialize all components
     */
    function init() {
        initNavbar();
        initFilters();
        initSmoothScroll();
        initLazyLoading();
        initFormValidation();
        initGallery();
    }

    // Run on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
