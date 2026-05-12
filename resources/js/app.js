import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

function bootAcademyMotion() {
    const body = document.body;

    if (!body || body.dataset.paMotionBooted === 'true') {
        return;
    }

    body.dataset.paMotionBooted = 'true';

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const targets = [];
    const seen = new Set();
    let order = 0;

    const register = (node, variant = 'up') => {
        if (!(node instanceof HTMLElement) || seen.has(node)) {
            return;
        }

        seen.add(node);
        node.dataset.paReveal = variant;
        node.style.setProperty('--pa-reveal-delay', `${Math.min(order * 70, 420)}ms`);

        if (node.matches('.dashboard-hero, .dashboard-hero-panel, .profile-hero')) {
            node.dataset.paFloat = '';
            node.style.setProperty('--pa-float-delay', `${order * 140}ms`);
        }

        targets.push(node);
        order += 1;
    };

    document.querySelectorAll('.academy-header, .crud-panel, .crud-card, .crud-empty, .crud-section, .profile-hero, .dashboard-hero, .dashboard-hero-panel, .dashboard-stat-card, .dashboard-cluster-card, .dashboard-panel, .dashboard-link-card, .dashboard-focus-item, .dashboard-pulse-item').forEach((node) => {
        const variant = node.matches('.dashboard-hero, .profile-hero, .academy-header')
            ? 'hero'
            : node.matches('.dashboard-hero-panel')
                ? 'right'
                : 'up';

        register(node, variant);
    });

    document.querySelectorAll('.crud-topbar > *, .profile-top-grid > *, .dashboard-hero-copy, .dashboard-actions > *, .dashboard-badge-row > *, .dashboard-hero-metrics > *, .dashboard-cluster-links > *').forEach((node, index) => {
        register(node, index % 2 === 0 ? 'left' : 'right');
    });

    if (targets.length === 0) {
        return;
    }

    body.classList.add('pa-motion-ready');

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        targets.forEach((node) => node.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        });
    }, {
        threshold: 0.16,
        rootMargin: '0px 0px -12% 0px',
    });

    targets.forEach((node) => {
        if (node.getBoundingClientRect().top <= window.innerHeight * 0.88) {
            node.classList.add('is-visible');
            return;
        }

        observer.observe(node);
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootAcademyMotion, { once: true });
} else {
    bootAcademyMotion();
}
