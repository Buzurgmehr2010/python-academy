{{-- <style>
  @media (prefers-reduced-motion: no-preference) {
    body.pa-motion-ready [data-pa-reveal] {
      opacity: 0;
      filter: blur(10px);
      transform: translate3d(0, var(--pa-reveal-distance, 34px), 0) scale(0.985);
      transition:
        opacity 760ms cubic-bezier(0.22, 1, 0.36, 1),
        transform 760ms cubic-bezier(0.22, 1, 0.36, 1),
        filter 760ms cubic-bezier(0.22, 1, 0.36, 1);
      transition-delay: var(--pa-reveal-delay, 0ms);
      will-change: opacity, transform, filter;
    }

    body.pa-motion-ready [data-pa-reveal="left"] {
      transform: translate3d(-38px, 22px, 0) scale(0.985);
    }

    body.pa-motion-ready [data-pa-reveal="right"] {
      transform: translate3d(38px, 22px, 0) scale(0.985);
    }

    body.pa-motion-ready [data-pa-reveal="hero"] {
      transform: translate3d(0, 48px, 0) scale(0.97);
    }

    body.pa-motion-ready [data-pa-reveal].is-visible {
      opacity: 1;
      filter: blur(0);
      transform: translate3d(0, 0, 0) scale(1);
    }

    body.pa-motion-ready [data-pa-float] {
      animation: pa-public-float 8.4s ease-in-out infinite;
      animation-delay: var(--pa-float-delay, 0ms);
      will-change: transform;
    }

    body.pa-motion-ready [data-pa-glow] {
      position: relative;
      isolation: isolate;
    }

    body.pa-motion-ready [data-pa-glow]::after {
      content: "";
      position: absolute;
      inset: auto -16% -18% auto;
      width: 11rem;
      height: 11rem;
      border-radius: 999px;
      background: radial-gradient(circle, rgba(81, 109, 199, 0.18) 0%, rgba(81, 109, 199, 0) 70%);
      z-index: -1;
      pointer-events: none;
      animation: pa-public-pulse 10s ease-in-out infinite;
    }
  }

  @keyframes pa-public-float {
    0%,
    100% {
      transform: translate3d(0, 0, 0);
    }

    50% {
      transform: translate3d(0, -10px, 0);
    }
  }

  @keyframes pa-public-pulse {
    0%,
    100% {
      transform: scale(1);
      opacity: 0.14;
    }

    50% {
      transform: scale(1.08);
      opacity: 0.24;
    }
  }

  @media (prefers-reduced-motion: reduce) {
    body.pa-motion-ready [data-pa-reveal] {
      opacity: 1 !important;
      filter: none !important;
      transform: none !important;
      transition: none !important;
    }

    body.pa-motion-ready [data-pa-float],
    body.pa-motion-ready [data-pa-glow]::after {
      animation: none !important;
    }
  }
</style> --}}
