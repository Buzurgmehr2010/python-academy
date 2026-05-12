<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ __('Интерактивный курс по Python — Python Academy') }}</title>
  <meta name="description" content="{{ __('Всесторонний интерактивный бесплатный онлайн курс по Python, спроектированный так, чтобы навсегда изменить твоё отношение к Python.') }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link href="{{ asset('site/assets/css/theme.css') }}" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&amp;family=Manrope:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
  <style>
    :root {
      --pa-bg: #fbfcff;
      --pa-surface: #ffffff;
      --pa-surface-soft: #f3f6fd;
      --pa-border: #d7e0f4;
      --pa-primary: #516dc7;
      --pa-primary-dark: #243a78;
      --pa-primary-soft: #7f96d9;
      --pa-accent: #e8be66;
      --pa-text: #1d2842;
      --pa-muted: #68758f;
      --pa-shadow: 0 16px 38px rgba(44, 66, 122, 0.08);
      --pa-radius-xl: 34px;
      --pa-radius-lg: 26px;
      --pa-radius-md: 20px;
      --pa-hero-start: #fafcff;
      --pa-hero-end: #eef2f9;
      --pa-hero-heading: #bac3d6;
      --pa-hero-subcopy: #5d6880;
      --pa-hero-rating: #4d5871;
      --pa-section-bg: transparent;
      --pa-section-bg-alt: transparent;
      --pa-card-1: linear-gradient(135deg, #90a3dd, #a6b6e6);
      --pa-card-2: linear-gradient(135deg, #9cacdf, #b0bfe9);
      --pa-card-3: linear-gradient(135deg, #a8b7e3, #bcc8ec);
      --pa-card-text: #223159;
      --pa-card-arrow-bg: rgba(255, 255, 255, 0.38);
      --pa-card-arrow-text: #395086;
      --pa-cta-1: linear-gradient(135deg, #6b39e8 0%, #8550ef 34%, #a469f5 68%, #7b68eb 100%);
      --pa-cta-2: linear-gradient(135deg, #1a97e8 0%, #31b5f1 34%, #55caf7 68%, #39a8ea 100%);
      --pa-cta-3: linear-gradient(135deg, #2550da 0%, #3767e6 34%, #4f84f2 68%, #4867df 100%);
      --pa-cta-4: linear-gradient(135deg, #169d8e 0%, #27bcaa 50%, #3ad4bf 100%);
    }

    body.theme-dark {
      --pa-bg: #0d1424;
      --pa-surface: #131c30;
      --pa-surface-soft: #1a243a;
      --pa-border: #283652;
      --pa-primary: #90a4e4;
      --pa-primary-dark: #eef3ff;
      --pa-primary-soft: #a9bae9;
      --pa-accent: #d8b46a;
      --pa-text: #eef3fb;
      --pa-muted: #b5bfd4;
      --pa-shadow: 0 20px 48px rgba(3, 7, 18, 0.46);
      color: var(--pa-text);
      --pa-hero-start: #141b28;
      --pa-hero-end: #0c1119;
      --pa-hero-heading: #e4e9f3;
      --pa-hero-subcopy: rgba(238, 243, 251, 0.86);
      --pa-hero-rating: rgba(238, 243, 251, 0.88);
      --pa-section-bg: #121925;
      --pa-section-bg-alt: #161f2d;
      --pa-card-1: linear-gradient(135deg, #26344d, #32415e);
      --pa-card-2: linear-gradient(135deg, #223047, #2d3b56);
      --pa-card-3: linear-gradient(135deg, #1f2b42, #29354d);
      --pa-card-text: #eef3fb;
      --pa-card-arrow-bg: rgba(255, 255, 255, 0.1);
      --pa-card-arrow-text: #eef3ff;
      --pa-cta-1: linear-gradient(135deg, #5430c9 0%, #6f43dd 34%, #8b57e5 68%, #6659d3 100%);
      --pa-cta-2: linear-gradient(135deg, #147fc5 0%, #2097d8 34%, #35afe6 68%, #287fca 100%);
      --pa-cta-3: linear-gradient(135deg, #1f43bc 0%, #2d58d0 34%, #3d70e0 68%, #3b57c9 100%);
      --pa-cta-4: linear-gradient(135deg, #127d71 0%, #1d9e8e 50%, #2cb8a7 100%);
    }

    * {
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: "Manrope", "Roboto", sans-serif;
      color: var(--pa-text);
      background:
        radial-gradient(circle at top left, rgba(127, 151, 234, 0.16), transparent 25%),
        radial-gradient(circle at top right, rgba(243, 199, 106, 0.1), transparent 22%),
        linear-gradient(180deg, #fcfdff 0%, #f5f8fe 100%);
      transition: background 0.25s ease, color 0.25s ease;
    }

    body.theme-dark {
      background:
        radial-gradient(circle at top left, rgba(140, 163, 239, 0.16), transparent 22%),
        radial-gradient(circle at top right, rgba(240, 195, 106, 0.08), transparent 18%),
        linear-gradient(180deg, #11192f 0%, #18223f 100%);
    }

    h1, h2, h3, h4, h5, h6 {
      margin: 0;
      font-family: "Fjalla One", sans-serif;
      color: var(--pa-text);
      letter-spacing: 0.02em;
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    .pa-shell {
      max-width: 1180px;
      margin: 0 auto;
    }

    .pa-shell-nav {
      max-width: 1280px;
      padding-left: 0.5rem !important;
      padding-right: 0.5rem !important;
    }

    .pa-navbar {
      position: sticky;
      top: 0;
      z-index: 40;
      padding: 1rem 0;
      border-bottom: 1px solid rgba(221, 230, 255, 0.85);
      background: rgba(252, 253, 255, 0.92);
      backdrop-filter: blur(16px);
    }

    body.theme-dark .pa-navbar {
      background: rgba(17, 25, 47, 0.9);
      border-bottom-color: rgba(43, 61, 104, 0.9);
    }

    .pa-navbar-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      flex-wrap: wrap;
    }

    .pa-brand {
      display: inline-flex;
      align-items: center;
      gap: 0.8rem;
    }

    .pa-nav-left {
      display: flex;
      align-items: center;
      gap: 1.25rem;
      flex-wrap: wrap;
    }

    .pa-brand img {
      width: 44px;
      height: 44px;
      object-fit: contain;
    }

    .theme-logo-dark {
      display: none;
    }

    body.theme-dark .theme-logo-light {
      display: none;
    }

    body.theme-dark .theme-logo-dark {
      display: inline-block;
    }

    .pa-brand-mark {
      display: flex;
      flex-direction: column;
      line-height: 1;
    }

    .pa-brand-mark strong {
      font-size: 1.08rem;
      color: var(--pa-text);
    }

    .pa-brand-mark span {
      margin-top: 0.22rem;
      font-size: 0.76rem;
      font-weight: 700;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--pa-muted);
    }

    .pa-nav {
      display: flex;
      align-items: center;
      gap: 1.35rem;
      flex-wrap: wrap;
    }

    .pa-nav a,
    .pa-nav button {
      padding: 0.55rem 0.95rem;
      border: 1px solid transparent;
      border-radius: 999px;
      background: transparent;
      color: var(--pa-text);
      font-size: 0.95rem;
      font-weight: 700;
      transition: color 0.2s ease, border-color 0.2s ease, background 0.2s ease, transform 0.2s ease;
      -webkit-tap-highlight-color: transparent;
    }

    .pa-inline-form {
      margin: 0;
    }

    .pa-nav a.is-active {
      color: var(--pa-primary-dark);
      border-color: rgba(81, 109, 199, 0.18);
      background: rgba(81, 109, 199, 0.12);
    }

    .pa-nav a:hover,
    .pa-nav button:hover,
    .pa-nav a:focus-visible,
    .pa-nav button:focus-visible,
    .pa-nav a:active,
    .pa-nav button:active {
      color: var(--pa-primary);
      background: rgba(81, 109, 199, 0.08);
      transform: translateY(-1px);
    }

    body.theme-dark .pa-nav a,
    body.theme-dark .pa-nav button {
      border-color: transparent;
      background: transparent;
    }

    body.theme-dark .pa-nav a:hover,
    body.theme-dark .pa-nav button:hover,
    body.theme-dark .pa-nav a:focus-visible,
    body.theme-dark .pa-nav button:focus-visible,
    body.theme-dark .pa-nav a:active,
    body.theme-dark .pa-nav button:active {
      color: #eef3ff;
      background: rgba(144, 164, 228, 0.1);
    }

    .pa-more {
      position: relative;
    }

    .pa-more-toggle {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      cursor: pointer;
      background: transparent;
      border: none;
      padding: 0;
      font: inherit;
    }

    .pa-more-menu {
      position: absolute;
      top: calc(100% + 0.9rem);
      left: 50%;
      z-index: 20;
      min-width: 230px;
      padding: 0.8rem;
      border: 1px solid var(--pa-border);
      border-radius: 18px;
      background: rgba(255, 255, 255, 0.98);
      box-shadow: var(--pa-shadow);
      opacity: 0;
      visibility: hidden;
      transform: translateX(-50%) translateY(6px);
      transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
    }

    body.theme-dark .pa-more-menu {
      background: rgba(18, 27, 49, 0.98);
    }

    .pa-more:hover .pa-more-menu,
    .pa-more:focus-within .pa-more-menu {
      opacity: 1;
      visibility: visible;
      transform: translateX(-50%) translateY(0);
    }

    .pa-more-menu a {
      display: block;
      padding: 0.7rem 0.8rem;
      border-radius: 12px;
      font-size: 0.92rem;
    }

    .pa-more-menu a:hover {
      background: var(--pa-surface-soft);
    }

    .pa-theme-toggle {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 42px;
      height: 42px;
      border: 1px solid var(--pa-border);
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.86);
      color: var(--pa-text);
      font-size: 1rem;
      font-weight: 800;
      cursor: pointer;
      transition: transform 0.2s ease, background 0.2s ease;
      box-shadow: 0 6px 16px rgba(44, 66, 122, 0.08);
    }

    body.theme-dark .pa-theme-toggle {
      background: rgba(18, 27, 49, 0.92);
    }

    .pa-theme-toggle [data-theme-icon] {
      line-height: 1;
    }

    body.theme-dark .pa-theme-toggle [data-theme-icon] {
      color: #eef3ff;
    }

    .pa-theme-toggle:hover {
      transform: translateY(-1px);
    }

    .pg-shell {
      max-width: 1180px;
      margin: 0 auto;
      padding: 0 0.5rem;
    }

    .pg-cover {
      position: relative;
      overflow: hidden;
      padding: 3rem 0 7.5rem;
      background: linear-gradient(180deg, #eef2f9 0%, #ffffff 100%);
    }

    body.theme-dark .pg-cover {
      background: linear-gradient(180deg, #141b28 0%, #0c1119 100%);
    }

    .pg-cover::before {
      content: "";
      position: absolute;
      inset: 0;
      pointer-events: none;
      background:
        radial-gradient(circle at 82% 18%, rgba(243, 199, 106, 0.14), transparent 30%),
        radial-gradient(circle at 18% 28%, rgba(127, 151, 234, 0.16), transparent 24%);
    }

    body.theme-dark .pg-cover::before {
      background:
        radial-gradient(circle at 82% 18%, rgba(240, 195, 106, 0.1), transparent 30%),
        radial-gradient(circle at 18% 28%, rgba(140, 163, 239, 0.14), transparent 24%);
    }

    .pg-cover-card {
      position: relative;
      z-index: 2;
      max-width: 760px;
      margin: 0 auto;
      padding: 0;
      border-radius: 0;
      background: transparent;
      border: none;
      box-shadow: none;
      text-align: center;
    }

    .pg-cover-card h1 {
      margin: 0;
      font-family: "Fjalla One", sans-serif;
      font-size: clamp(2.4rem, 4.2vw, 3.8rem);
      line-height: 1.02;
      color: var(--pa-primary-dark);
    }

    .pg-cover-card p {
      margin: 1rem 0 0;
      max-width: 720px;
      color: var(--pa-muted);
      font-size: 1.03rem;
      line-height: 1.75;
      font-weight: 600;
    }

    .pg-reset-btn {
      margin-top: 1.15rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.58rem 0.95rem;
      border: 1px solid rgba(81, 109, 199, 0.25);
      border-radius: 999px;
      background: rgba(81, 109, 199, 0.1);
      color: var(--pa-primary-dark);
      font-size: 0.9rem;
      font-weight: 800;
      cursor: pointer;
      transition: background 0.2s ease, transform 0.2s ease;
    }

    .pg-reset-btn:hover {
      background: rgba(81, 109, 199, 0.16);
      transform: translateY(-1px);
    }

    body.theme-dark .pg-reset-btn {
      border-color: rgba(144, 164, 228, 0.34);
      background: rgba(144, 164, 228, 0.12);
      color: #eef3ff;
    }

    .pg-course {
      position: relative;
      z-index: 2;
      margin-top: 0;
      padding: 0 0 2rem;
    }

    .pg-course-title {
      margin: 0 0 1rem;
      font-size: 1.55rem;
      line-height: 1.1;
      color: var(--pa-primary-dark);
      font-family: "Fjalla One", sans-serif;
      letter-spacing: 0.03em;
      text-transform: uppercase;
    }

    .pg-module-zigzag {
      position: relative;
      margin-top: 0.72rem;
      padding: 1.4rem 1.25rem;
      border: none;
      border-radius: var(--pa-radius-xl);
      background: rgba(255, 255, 255, 0.95);
      box-shadow: var(--pa-shadow);
    }

    body.theme-dark .pg-module-zigzag {
      background: rgba(18, 27, 49, 0.96);
    }

    .pg-empty {
      margin-top: 0.72rem;
      padding: 1.8rem 1.6rem;
      border-radius: var(--pa-radius-xl);
      background: rgba(255, 255, 255, 0.95);
      box-shadow: var(--pa-shadow);
    }

    body.theme-dark .pg-empty {
      background: rgba(18, 27, 49, 0.96);
    }

    .pg-empty h2 {
      margin: 0;
      color: var(--pa-text);
      font-size: clamp(1.4rem, 2vw, 1.9rem);
      font-weight: 800;
    }

    .pg-empty p {
      margin: 0.85rem 0 0;
      max-width: 46rem;
      color: var(--pa-muted);
      font-size: 1rem;
      line-height: 1.7;
      font-weight: 600;
    }

    .pg-module {
      position: relative;
      margin-top: 0;
      padding: 0.25rem 0.1rem;
      display: grid;
      grid-template-columns: minmax(0, 45%) minmax(0, 55%);
      gap: 1.25rem;
    }

    .pg-module + .pg-module {
      margin-top: 1.7rem;
      padding-top: 1.75rem;
      border-top: none;
    }

    .pg-module-meta {
      padding-right: 0.25rem;
    }

    .pg-module-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.45rem 0.85rem;
      border-radius: 999px;
      background: rgba(81, 109, 199, 0.1);
      color: var(--pa-primary-dark);
      font-size: 0.92rem;
      font-weight: 700;
      letter-spacing: 0.02em;
      text-transform: uppercase;
    }

    .pg-module-badge.is-completed {
      background: linear-gradient(135deg, #d7efdc, #c4dfcd);
      color: #1e4f33;
    }

    .pg-module-progress {
      margin: 0.7rem 0 0;
      color: var(--pa-muted);
      font-size: 0.82rem;
      font-weight: 700;
      letter-spacing: 0.02em;
      text-transform: uppercase;
    }

    .pg-module-meta h2 {
      margin: 0.22rem 0 0;
      font-size: clamp(1.55rem, 2.4vw, 2.15rem);
      line-height: 1.1;
      color: var(--pa-text);
      font-weight: 800;
    }

    .pg-module-meta > p:not(.pg-module-progress) {
      margin: 0.65rem 0 0;
      color: var(--pa-muted);
      font-size: 0.98rem;
      line-height: 1.56;
      font-weight: 600;
    }

    .pg-tree {
      position: relative;
      width: 100%;
    }

    .pg-chapter {
      position: relative;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      min-width: 0;
      min-height: 48px;
      padding: 0.8rem 0.85rem 0.8rem 2.35rem;
      border-radius: 22px;
      background: rgba(255, 255, 255, 0.95);
      border: none;
      color: var(--pa-text);
      width: 100%;
      text-align: left;
      cursor: pointer;
      font: inherit;
      transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
    }

    body.theme-dark .pg-chapter {
      background: rgba(18, 27, 49, 0.94);
    }

    .pg-chapter:hover {
      background: rgba(81, 109, 199, 0.1);
      transform: translateY(-1px);
    }

    body.theme-dark .pg-chapter:hover {
      background: rgba(144, 164, 228, 0.12);
    }

    .pg-chapter::before {
      display: none;
    }

    body.theme-dark .pg-chapter::before {
      display: none;
    }

    .pg-chapter.is-first::before {
      display: none;
    }

    .pg-chapter.is-last::before {
      display: none;
    }

    .pg-dot {
      position: absolute;
      left: 0.82rem;
      top: 50%;
      width: 12px;
      height: 12px;
      margin-top: -6px;
      border-radius: 50%;
      background: var(--pa-primary);
      border: 2px solid rgba(81, 109, 199, 0.3);
      box-shadow: 0 0 0 2px rgba(81, 109, 199, 0.08);
    }

    .pg-chapter.is-child {
      margin-left: 1.95rem;
      padding-left: 2.2rem;
    }

    .pg-chapter.is-child .pg-dot {
      left: -1.14rem;
    }

    .pg-chapter.is-child::before {
      display: none;
    }

    .pg-chapter.is-child::after {
      display: none;
    }

    body.theme-dark .pg-chapter.is-child::after {
      display: none;
    }

    .pg-chapter-title {
      flex: 1 1 auto;
      min-width: 0;
      font-size: 1.02rem;
      line-height: 1.32;
      font-weight: 700;
      overflow-wrap: anywhere;
    }

    .pg-chapter-copy {
      display: block;
      margin-top: 0.38rem;
      color: var(--pa-muted);
      font-size: 0.84rem;
      line-height: 1.5;
      font-weight: 500;
      overflow-wrap: anywhere;
    }

    .pg-chapter.is-completed .pg-chapter-title {
      color: var(--pa-primary-dark);
    }

    .pg-chapter.is-completed .pg-dot {
      background: #47ae7a;
      border-color: #2f8258;
    }


    .pg-chapter-meta {
      display: inline-flex;
      align-items: center;
      justify-content: flex-end;
      flex-wrap: wrap;
      gap: 0.45rem;
      min-width: 0;
    }

    .pg-chapter-task {
      max-width: 100%;
      padding: 0.22rem 0.5rem;
      border-radius: 999px;
      background: rgba(81, 109, 199, 0.1);
      color: var(--pa-primary-dark);
      font-size: 0.75rem;
      font-weight: 800;
      letter-spacing: 0.02em;
      text-align: center;
      white-space: normal;
      overflow-wrap: anywhere;
    }

    .pg-chapter-status {
      display: none;
    }

    .pg-chapter.is-completed .pg-chapter-status {
      border-color: transparent;
      background: linear-gradient(145deg, #4fbd83, #3ea06e);
      color: #fff;
    }

    .pg-footer-note {
      margin-top: 1.15rem;
      padding: 0.92rem 1rem;
      border-radius: var(--pa-radius-lg);
      border: 1px solid rgba(215, 224, 244, 0.85);
      background: rgba(255, 255, 255, 0.92);
      color: var(--pa-muted);
      font-size: 0.9rem;
      line-height: 1.55;
    }

    body.theme-dark .pg-footer-note {
      border-color: rgba(43, 61, 104, 0.86);
      background: rgba(18, 27, 49, 0.92);
    }

    .pg-footer-note a {
      color: var(--pa-primary);
      font-weight: 700;
      text-decoration: underline;
      text-underline-offset: 3px;
    }


    @media (max-width: 980px) {
      .pg-cover {
        padding-bottom: 6.6rem;
      }

      .pg-module-zigzag {
        padding: 1.05rem;
      }

      .pg-module {
        grid-template-columns: 1fr;
        gap: 1rem;
        padding: 0.65rem 0;
      }

      .pg-module + .pg-module {
        margin-top: 1.25rem;
        padding-top: 1.35rem;
      }
    }

    @media (max-width: 760px) {
      .pa-navbar {
        padding: 0.8rem 0;
      }

      .pa-navbar-row {
        align-items: flex-start;
      }

      .pa-nav {
        gap: 0.9rem 1rem;
      }

      .pa-more-menu {
        left: 0;
        transform: translateX(0) translateY(6px);
      }

      .pa-more:hover .pa-more-menu,
      .pa-more:focus-within .pa-more-menu {
        transform: translateX(0) translateY(0);
      }

      .pg-cover {
        padding-top: 1.6rem;
        padding-bottom: 5.8rem;
      }

      .pg-cover-card h1 {
        font-size: 2.2rem;
      }

      .pg-cover-card p {
        font-size: 0.98rem;
      }

      .pg-reset-btn {
        margin-top: 1rem;
        font-size: 0.84rem;
      }

      .pg-module {
        padding: 0.7rem 0;
      }

      .pg-chapter {
        padding-right: 0.55rem;
      }

      .pg-chapter-title {
        font-size: 0.95rem;
      }

      .pg-chapter-copy {
        font-size: 0.78rem;
      }

      .pg-chapter-task {
        font-size: 0.72rem;
      }
    }
  </style>
  @include('partials.public-animations-head')
</head>
<body>
  @php
    $modules = $modules ?? [];
  @endphp

  @include('partials.public-navbar')

  <section class="pg-cover" id="top">
    <div class="pg-shell">
      <div class="pg-cover-card">
        <h1>{{ __('Интерактивный курс по Python') }}</h1>
        <p>{{ __('Всесторонний курс по Python, спроектированный так, чтобы навсегда изменить твоё отношение к Python. Мы вместе пройдём путь, чтобы понять как этот язык работает, и получим все необходимые навыки для эффективного применения его на работе.') }}</p>
        <button type="button" class="pg-reset-btn" data-reset-progress>{{ __('Сбросить прогресс') }}</button>
      </div>
    </div>
  </section>

  <main class="pg-course">
    <div class="pg-shell">
      {{-- <h2 class="pg-course-title">Модули курса</h2> --}}

      @if (empty($modules))
        <section class="pg-empty">
          <h2>{{ __('Курс пока пуст') }}</h2>
          <p>{{ __('После migrate:fresh здесь не будет модулей, пока вы не создадите их в CRUD или не заполните базу через сидеры.') }}</p>
        </section>
      @else
        <div class="pg-module-zigzag">
          @foreach ($modules as $module)
            <article class="pg-module">
              <div class="pg-module-meta">
                <span class="pg-module-badge">{{ __('Модуль :order', ['order' => $module['order']]) }}</span>
                <h2>{{ $module['title'] }}</h2>
                <p>{{ $module['description'] }}</p>
                <p
                  class="pg-module-progress"
                  data-module-progress
                  data-progress-template="{{ __('Пройдено :completed из :total') }}"
                >{{ __('Пройдено :completed из :total', ['completed' => 0, 'total' => count($module['chapters'])]) }}</p>
              </div>

              <div class="pg-tree" data-module-id="module-{{ $module['order'] }}">
                @foreach ($module['chapters'] as $chapter)
                  <a
                    class="pg-chapter {{ $chapter['level'] === 1 ? 'is-child' : '' }} {{ $loop->first ? 'is-first' : '' }} {{ $loop->last ? 'is-last' : '' }}"
                    data-chapter-id="{{ $chapter['id'] }}"
                    href="{{ route('site.layouts.guide.chapter', ['chapter' => $chapter['id']]) }}">
                    <span class="pg-dot"></span>
                    <span class="pg-chapter-title">
                      {{ $chapter['title'] }}
                      @if (!empty($chapter['summary']))
                        <span class="pg-chapter-copy">{{ $chapter['summary'] }}</span>
                      @endif
                    </span>
                    <span class="pg-chapter-meta">
                      @if ($chapter['tasks'])
                        <span class="pg-chapter-task">{{ $chapter['tasks'] }}</span>
                      @endif
                      <span class="pg-chapter-status" data-chapter-toggle title="{{ __('Отметить как пройдено') }}">✓</span>
                    </span>
                  </a>
                @endforeach
              </div>
            </article>
          @endforeach
        </div>
      @endif

    </div>
  </main>

  @include('partials.public-footer')

  <script>
    (function () {
      var storageKey = 'python-academy-guide-progress-v1';
      var guideI18n = {
        darkTitle: @json(__('Тёмная тема')),
        lightTitle: @json(__('Светлая тема')),
        darkAria: @json(__('Включена тёмная тема')),
        lightAria: @json(__('Включена светлая тема'))
      };
      window.guideI18n = guideI18n;
      var chapters = document.querySelectorAll('[data-chapter-id]');
      var moduleTrees = document.querySelectorAll('[data-module-id]');
      var resetButton = document.querySelector('[data-reset-progress]');

      if (!chapters.length || !moduleTrees.length) {
        return;
      }

      var progress = {};
      try {
        progress = JSON.parse(localStorage.getItem(storageKey) || '{}') || {};
      } catch (error) {
        progress = {};
      }

      function saveProgress() {
        localStorage.setItem(storageKey, JSON.stringify(progress));
      }

      function setChapterState(chapterNode, completed) {
        chapterNode.classList.toggle('is-completed', completed);
      }

      function markChapterCompleted(chapterNode, chapterId) {
        if (!chapterId || progress[chapterId]) {
          return;
        }

        progress[chapterId] = 1;
        saveProgress();
        setChapterState(chapterNode, true);
        updateModuleProgress();
      }

      function updateModuleProgress() {
        moduleTrees.forEach(function (moduleTree) {
          var moduleCard = moduleTree.closest('.pg-module');
          if (!moduleCard) {
            return;
          }

          var moduleChapters = moduleTree.querySelectorAll('[data-chapter-id]');
          var completed = moduleTree.querySelectorAll('.pg-chapter.is-completed').length;
          var progressText = moduleCard.querySelector('[data-module-progress]');
          var badge = moduleCard.querySelector('.pg-module-badge');

          if (progressText) {
            var progressTemplate = progressText.getAttribute('data-progress-template') || '';

            progressText.textContent = progressTemplate
              .replace(':completed', String(completed))
              .replace(':total', String(moduleChapters.length));
          }

          if (badge) {
            badge.classList.toggle('is-completed', moduleChapters.length > 0 && completed === moduleChapters.length);
          }
        });
      }

      function resetProgress() {
        progress = {};
        localStorage.removeItem(storageKey);
        chapters.forEach(function (chapterNode) {
          setChapterState(chapterNode, false);
        });
        updateModuleProgress();
      }

      chapters.forEach(function (chapterNode) {
        var chapterId = chapterNode.getAttribute('data-chapter-id');
        if (!chapterId) {
          return;
        }

        if (progress[chapterId]) {
          setChapterState(chapterNode, true);
        }

        chapterNode.addEventListener('click', function () {
          markChapterCompleted(chapterNode, chapterId);
        });

        var toggle = chapterNode.querySelector('[data-chapter-toggle]');
        if (!toggle) {
          return;
        }

        toggle.addEventListener('click', function (event) {
          event.preventDefault();
          event.stopPropagation();

          var nextState = !chapterNode.classList.contains('is-completed');
          if (nextState) {
            progress[chapterId] = 1;
          } else {
            delete progress[chapterId];
          }

          saveProgress();
          setChapterState(chapterNode, nextState);
          updateModuleProgress();
        });
      });

      if (resetButton) {
        resetButton.addEventListener('click', function () {
          resetProgress();
        });
      }

      updateModuleProgress();
    }());
  </script>
  <script>
    (function () {
      var storageKey = 'python-academy-theme';
      var body = document.body;
      var toggle = document.querySelector('[data-theme-toggle]');
      var sunIcon = document.querySelector('[data-icon-sun]');
      var moonIcon = document.querySelector('[data-icon-moon]');

      function applyTheme(theme) {
        var isDark = theme === 'dark';
        body.classList.toggle('theme-dark', isDark);
        if (sunIcon) sunIcon.style.display = isDark ? 'none' : 'block';
        if (moonIcon) moonIcon.style.display = isDark ? 'block' : 'none';
        if (toggle) {
          toggle.setAttribute('title', isDark ? window.guideI18n.darkTitle : window.guideI18n.lightTitle);
          toggle.setAttribute('aria-label', isDark ? window.guideI18n.darkAria : window.guideI18n.lightAria);
        }
      }

      var savedTheme = localStorage.getItem(storageKey);
      if (savedTheme !== 'dark' && savedTheme !== 'light') {
        savedTheme = 'light';
      }

      applyTheme(savedTheme);

      if (toggle) {
        toggle.addEventListener('click', function () {
          var nextTheme = body.classList.contains('theme-dark') ? 'light' : 'dark';
          localStorage.setItem(storageKey, nextTheme);
          applyTheme(nextTheme);
        });
      }
    }());
  </script>
  @include('partials.public-animations-script')
</body>
</html>
