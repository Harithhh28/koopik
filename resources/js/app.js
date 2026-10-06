import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const clearHash = () => {
        history.replaceState(null, '', window.location.pathname + window.location.search);
    };

    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const target = document.getElementById(link.getAttribute('href').slice(1));

            if (!target) {
                return;
            }

            event.preventDefault();
            target.scrollIntoView();
            clearHash();
        });
    });

    if (window.location.hash) {
        const target = document.getElementById(window.location.hash.slice(1));

        if (target) {
            target.scrollIntoView();
        }

        clearHash();
    }

    const navbar = document.getElementById('navbar');
    const menuButton = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    const updateNavbar = () => {
        navbar?.classList.toggle('is-scrolled', window.scrollY > 16);
    };

    updateNavbar();
    window.addEventListener('scroll', updateNavbar, { passive: true });

    const setMenuOpen = (isOpen) => {
        mobileMenu?.classList.toggle('is-open', isOpen);
        menuButton?.setAttribute('aria-expanded', String(isOpen));
        navbar?.classList.toggle('is-scrolled', isOpen || window.scrollY > 16);
    };

    menuButton?.addEventListener('click', () => {
        setMenuOpen(!mobileMenu.classList.contains('is-open'));
    });

    mobileMenu?.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setMenuOpen(false));
    });

    const revealElements = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12 },
        );

        revealElements.forEach((element) => revealObserver.observe(element));
    } else {
        revealElements.forEach((element) => element.classList.add('is-visible'));
    }

    const navLinks = document.querySelectorAll('#navbar .nav-link');
    const sections = [...navLinks]
        .map((link) => document.querySelector(link.getAttribute('href')))
        .filter(Boolean);

    if ('IntersectionObserver' in window && sections.length > 0) {
        const spyObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    navLinks.forEach((link) => {
                        link.classList.toggle('is-active', link.getAttribute('href') === `#${entry.target.id}`);
                    });
                });
            },
            { rootMargin: '-40% 0px -55% 0px' },
        );

        sections.forEach((section) => spyObserver.observe(section));
    }
});
