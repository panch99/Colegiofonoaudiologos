/**
 * Colfonos Santa Fe — JavaScript principal
 * Mobile menu, dropdown, scroll reveal, animaciones sutiles
 */
(function () {
    'use strict';

    /* ─── Mobile Navbar ──────────────────────────────────────────── */
    const toggle  = document.querySelector('.navbar__toggle');
    const navList = document.querySelector('.nav__list');

    if (toggle && navList) {
        toggle.addEventListener('click', () => {
            const isOpen = navList.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            toggle.setAttribute('aria-label', isOpen ? 'Cerrar menú' : 'Abrir menú');
            document.body.style.overflow = isOpen ? 'hidden' : '';
        });

        // Cerrar con Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && navList.classList.contains('is-open')) {
                navList.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.setAttribute('aria-label', 'Abrir menú');
                document.body.style.overflow = '';
                toggle.focus();
            }
        });

        // Cerrar al clickear fuera
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.navbar__inner') && navList.classList.contains('is-open')) {
                navList.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            }
        });
    }

    /* ─── Mobile Dropdown (acordeón) ────────────────────────────── */
    const dropdownTriggers = document.querySelectorAll('.nav__link--has-dropdown');
    dropdownTriggers.forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            // Solo aplicar en móvil (nav__list visible con is-open)
            if (!navList || !navList.classList.contains('is-open')) return;
            e.preventDefault();
            const parent = trigger.closest('.nav__item--dropdown');
            if (!parent) return;
            const isOpen = parent.classList.toggle('is-open');
            trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    });

    /* ─── Scroll Reveal ──────────────────────────────────────────── */
    const revealItems = document.querySelectorAll('.reveal');
    if (revealItems.length > 0 && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, i) => {
                if (entry.isIntersecting) {
                    // Stagger delay para múltiples elementos simultáneos
                    const delay = (entry.target.dataset.revealDelay || 0) * 100;
                    setTimeout(() => {
                        entry.target.classList.add('is-visible');
                    }, delay);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        // Agregar stagger automático a elementos siblings
        const containers = new Set();
        revealItems.forEach(el => {
            const parent = el.parentElement;
            containers.add(parent);
        });
        containers.forEach(container => {
            const siblings = container.querySelectorAll('.reveal');
            siblings.forEach((el, idx) => {
                el.dataset.revealDelay = idx;
            });
        });

        revealItems.forEach(el => observer.observe(el));
    } else {
        // Fallback: mostrar todo si no hay IntersectionObserver
        revealItems.forEach(el => el.classList.add('is-visible'));
    }

    /* ─── Sticky header sombra al hacer scroll ───────────────────── */
    const siteHeader = document.querySelector('.site-header');
    if (siteHeader) {
        const onScroll = () => {
            if (window.scrollY > 8) {
                siteHeader.classList.add('is-scrolled');
            } else {
                siteHeader.classList.remove('is-scrolled');
            }
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    /* ─── Auto-submit del buscador (Enter en inputs) ─────────────── */
    const searchForm = document.getElementById('search-form');
    if (searchForm) {
        // El form ya tiene submit button, esto solo es UX extra
        const inputs = searchForm.querySelectorAll('.form-input, .form-select');
        inputs.forEach(input => {
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') searchForm.submit();
            });
        });
    }

    /* ─── Smooth scroll para anclas internas ─────────────────────── */
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

})();
