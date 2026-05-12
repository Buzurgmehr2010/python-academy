{{-- <script>
  (function () {
    if (window.__pythonAcademyPublicMotion) {
      return;
    }

    window.__pythonAcademyPublicMotion = true;

    var body = document.body;
    if (!body) {
      return;
    }

    var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var selectors = [
      '.pa-hero',
      '.pa-section',
      '.pa-section-compact',
      '.pa-top-card-links a',
      '.pa-card',
      '.pa-module',
      '.pa-company',
      '.pa-certificate-card',
      '.pa-faq details',
      '.pg-cover',
      '.pg-empty',
      '.pg-sidebar-card',
      '.pg-module-card',
      '.next',
      '.sidebar-card',
      '.chapter-main',
      '.examples-card',
      '.sb-intro',
      '.sb-card',
      '.pa-trainer-main',
      '.pa-trainer-list-panel',
      '.pa-trainer-sidebar-card',
      '.hf-grid > *',
      '.hf-examples > *',
      '.hb-panel',
      '.hb-section'
    ];
    var targets = [];
    var seen = new Set();
    var order = 0;

    function register(node, variant) {
      if (!(node instanceof HTMLElement) || seen.has(node)) {
        return;
      }

      seen.add(node);
      node.setAttribute('data-pa-reveal', variant);
      node.style.setProperty('--pa-reveal-delay', String(Math.min(order * 70, 420)) + 'ms');

      if (
        node.matches('.pa-top-card-links a, .pa-certificate-card, .pg-module-card, .sb-card, .pa-trainer-sidebar-card') ||
        node.matches('.chapter-main, .sidebar-card, .examples-card')
      ) {
        node.setAttribute('data-pa-glow', '');
      }

      if (
        node.matches('.pa-top-card-links a, .pa-certificate-card, .pg-sidebar-card, .sidebar-card, .pa-trainer-sidebar-card')
      ) {
        node.setAttribute('data-pa-float', '');
        node.style.setProperty('--pa-float-delay', String(order * 140) + 'ms');
      }

      targets.push(node);
      order += 1;
    }

    selectors.forEach(function (selector) {
      document.querySelectorAll(selector).forEach(function (node, index) {
        var variant = 'up';

        if (node.matches('.pa-hero, .pg-cover, .sb-intro')) {
          variant = 'hero';
        } else if (index % 3 === 1) {
          variant = 'left';
        } else if (index % 3 === 2) {
          variant = 'right';
        }

        register(node, variant);
      });
    });

    if (!targets.length) {
      return;
    }

    body.classList.add('pa-motion-ready');

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
      targets.forEach(function (node) {
        node.classList.add('is-visible');
      });
      return;
    }

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) {
          return;
        }

        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      });
    }, {
      threshold: 0.16,
      rootMargin: '0px 0px -12% 0px'
    });

    targets.forEach(function (node) {
      if (node.getBoundingClientRect().top <= window.innerHeight * 0.88) {
        node.classList.add('is-visible');
        return;
      }

      observer.observe(node);
    });
  }());
</script> --}}
