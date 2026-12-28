/**
 * Interactions UI légères (sans dépendance) pour le portfolio de Cheikh Oumar Sy.
 */
(function () {
    'use strict';

    var root = document.documentElement;
    var header = document.getElementById('site-header');
    var themeToggle = document.getElementById('theme-toggle');
    var navToggle = document.getElementById('nav-toggle');
    var mainNav = document.getElementById('main-nav');
    var toastEl = document.getElementById('toast');
    var toastTimer = null;

    function showToast(message) {
        if (!toastEl) return;
        toastEl.textContent = message;
        toastEl.classList.add('is-visible');
        if (toastTimer) {
            clearTimeout(toastTimer);
        }
        toastTimer = setTimeout(function () {
            toastEl.classList.remove('is-visible');
        }, 2600);
    }

    // 1. Thème clair / sombre
    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            try {
                localStorage.setItem('portfolio-theme', next);
            } catch (e) {}
        });
    }

    // 2. Menu mobile
    if (navToggle && mainNav) {
        navToggle.addEventListener('click', function () {
            var isOpen = mainNav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', String(isOpen));
        });

        mainNav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                mainNav.classList.remove('is-open');
                navToggle.setAttribute('aria-expanded', 'false');
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && mainNav.classList.contains('is-open')) {
                mainNav.classList.remove('is-open');
                navToggle.setAttribute('aria-expanded', 'false');
                navToggle.focus();
            }
        });
    }

    // 3. Ombre de la barre de navigation au défilement + lien actif
    var sections = Array.prototype.slice.call(document.querySelectorAll('main section[id]'));
    var navLinks = mainNav ? Array.prototype.slice.call(mainNav.querySelectorAll('a[href^="#"]')) : [];

    function onScroll() {
        if (header) {
            header.classList.toggle('is-scrolled', window.scrollY > 12);
        }

        if (sections.length === 0 || navLinks.length === 0) return;
        var currentId = '';
        var offset = window.scrollY + 140;

        sections.forEach(function (section) {
            if (section.offsetTop <= offset) {
                currentId = section.id;
            }
        });

        navLinks.forEach(function (link) {
            var target = link.getAttribute('href').slice(1);
            link.classList.toggle('is-active', target === currentId);
        });
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // 4. Filtres interactifs (Parcours, Projets, Certifications)
    document.querySelectorAll('[data-filter-group]').forEach(function (bar) {
        var groupName = bar.getAttribute('data-filter-group');
        var target = document.querySelector('[data-filter-target="' + groupName + '"]');
        if (!target) return;

        var buttons = bar.querySelectorAll('[data-filter]');
        var items = target.querySelectorAll('[data-categories]');

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var value = btn.getAttribute('data-filter');

                buttons.forEach(function (b) {
                    var active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-selected', String(active));
                });

                items.forEach(function (item) {
                    var cats = (item.getAttribute('data-categories') || '').split(/\s+/);
                    var match = value === 'all' || cats.indexOf(value) !== -1;
                    item.classList.toggle('is-hidden', !match);
                    if (match) {
                        item.classList.add('is-visible');
                    }
                });
            });
        });
    });

    // 5. Copie rapide e-mail / téléphone
    function copyText(text, successLabel) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(function () {
                showToast(successLabel || 'Copié dans le presse-papiers');
            }).catch(function () {
                fallbackCopy(text, successLabel);
            });
        } else {
            fallbackCopy(text, successLabel);
        }
    }

    function fallbackCopy(text, successLabel) {
        var area = document.createElement('textarea');
        area.value = text;
        area.setAttribute('readonly', '');
        area.style.position = 'fixed';
        area.style.left = '-9999px';
        document.body.appendChild(area);
        area.select();
        try {
            document.execCommand('copy');
            showToast(successLabel || 'Copié dans le presse-papiers');
        } catch (e) {
            showToast('Impossible de copier automatiquement');
        }
        document.body.removeChild(area);
    }

    document.querySelectorAll('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var value = btn.getAttribute('data-copy');
            var label = btn.getAttribute('data-label') || 'Copié';
            if (value) {
                copyText(value, label);
            }
        });
    });

    // 6. Apparition douce au défilement
    var revealEls = document.querySelectorAll('.reveal');
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!reduceMotion && 'IntersectionObserver' in window && revealEls.length > 0) {
        root.classList.add('js-reveal-ready');
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.08,
            rootMargin: '0px 0px -32px 0px',
        });

        revealEls.forEach(function (el) {
            observer.observe(el);
        });
    }
})();
