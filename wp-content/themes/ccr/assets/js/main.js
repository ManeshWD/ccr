/**
 * CCR Theme - Main JavaScript
 * Handles mobile menu panel toggling and sub-menu accordion.
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {

        /* ----- Mobile menu panel toggle ----- */
        var hamburger = document.querySelector('.mobile-nav-bar__toggle');
        var panel = document.getElementById('mobile-menu-panel');
        var closeBtn = document.querySelector('.mobile-menu-panel__close');

        function openPanel() {
            if (panel) {
                panel.classList.add('active');
                document.body.style.overflow = 'hidden';
                if (hamburger) hamburger.setAttribute('aria-expanded', 'true');
            }
        }

        function closePanel() {
            if (panel) {
                panel.classList.remove('active');
                document.body.style.overflow = '';
                if (hamburger) hamburger.setAttribute('aria-expanded', 'false');
            }
        }

        if (hamburger) {
            hamburger.addEventListener('click', openPanel);
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', closePanel);
        }

        /* ----- Mobile sub-menu accordion ----- */
        var parentItems = document.querySelectorAll('.mobile-menu > .menu-item-has-children');

        parentItems.forEach(function (item) {
            var link = item.querySelector(':scope > a');

            if (link) {
                link.addEventListener('click', function (e) {
                    if (window.innerWidth <= 768) {
                        e.preventDefault();
                        item.classList.toggle('sub-menu-open');
                    }
                });
            }
        });

        /* ----- Desktop sub-menu accordion (for main-menu too) ----- */
        var desktopParents = document.querySelectorAll('.main-menu > .menu-item-has-children');

        desktopParents.forEach(function (item) {
            var link = item.querySelector(':scope > a');
            if (link) {
                link.addEventListener('click', function (e) {
                    if (window.innerWidth <= 768) {
                        e.preventDefault();
                        item.classList.toggle('sub-menu-open');
                    }
                });
            }
        });

        /* ----- Close panel on resize to desktop ----- */
        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) {
                closePanel();
                parentItems.forEach(function (item) {
                    item.classList.remove('sub-menu-open');
                });
            }
        });

        /* ----- Entrance Animations (Intersection Observer) ----- */
        var revealElements = document.querySelectorAll('.reveal');

        if ('IntersectionObserver' in window) {
            var revealObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('reveal--active');
                        // Once shown, we can stop observing this element
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.15,
                rootMargin: '0px 0px -50px 0px'
            });

            revealElements.forEach(function (el) {
                revealObserver.observe(el);
            });
        } else {
            // Fallback for older browsers: just show everything
            revealElements.forEach(function (el) {
                el.classList.add('reveal--active');
            });
        }
        /* ----- Search Overlay Toggle ----- */
        var searchTriggers = document.querySelectorAll('#search-trigger, #mobile-search-trigger');
        var searchOverlay = document.getElementById('search-overlay');
        var searchClose = document.querySelector('.search-overlay__close');
        var searchInput = document.getElementById('search-input');

        function openSearch() {
            if (searchOverlay) {
                // If mobile menu is open, close it quietly
                if (typeof panel !== 'undefined' && panel && panel.classList.contains('active')) {
                    panel.classList.remove('active');
                }

                searchOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
                setTimeout(function () {
                    if (searchInput) searchInput.focus();
                }, 100);
            }
        }

        function closeSearch() {
            if (searchOverlay) {
                searchOverlay.classList.remove('active');
                if (!panel || !panel.classList.contains('active')) {
                    document.body.style.overflow = '';
                }
            }
        }

        searchTriggers.forEach(function (trigger) {
            trigger.addEventListener('click', function (e) {
                e.preventDefault();
                openSearch();
            });
        });

        if (searchClose) {
            searchClose.addEventListener('click', closeSearch);
        }

        // Close on ESC key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeSearch();
            }
        });

    });

})();
