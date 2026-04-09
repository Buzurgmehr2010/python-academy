<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Интерактивный онлайн курс по Python — Python Academy</title>
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('site/assets/img/favicons/apple-touch-icon.png') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('site/assets/img/favicons/favicon-32x32.png') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('site/assets/img/favicons/favicon-16x16.png') }}">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('site/assets/img/favicons/favicon.ico') }}">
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

    html {
      scroll-behavior: smooth;
    }

    body {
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
    }

    .pa-shell-nav {
      max-width: 1280px;
      padding-left: 0.5rem !important;
      padding-right: 0.5rem !important;
    }

    .pa-navbar {
      padding: 1rem 0;
      border-bottom: 1px solid rgba(221, 230, 255, 0.85);
      background: rgba(252, 253, 255, 0.92);
      backdrop-filter: blur(16px);
    }

    body.theme-dark .pa-navbar {
      background: rgba(17, 25, 47, 0.9);
      border-bottom-color: rgba(43, 61, 104, 0.9);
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
      color: #243a78;
      line-height: 1;
    }

    body.theme-dark .pa-theme-toggle [data-theme-icon] {
      color: #eef3ff;
    }

    .pa-theme-toggle:hover {
      transform: translateY(-1px);
    }

    .pa-link-pill {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.82rem 1.25rem;
      border-radius: 999px;
      color: #fff;
      background: var(--pa-cta-4);
      box-shadow: 0 14px 24px rgba(20, 166, 127, 0.24);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      position: relative;
      overflow: hidden;
    }

    .pa-link-pill:hover {
      color: #fff;
      transform: translateY(-2px);
      box-shadow: 0 18px 28px rgba(20, 166, 127, 0.3);
    }

    .pa-hero {
      position: relative;
      overflow: hidden;
      padding: 8.8rem 0 5.4rem;
      background: linear-gradient(180deg, var(--pa-hero-start) 0%, var(--pa-hero-end) 100%);
    }

    .pa-hero::before {
      content: "";
      position: absolute;
      top: 11.5rem;
      right: 22%;
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: #88d86f;
      box-shadow: 0 0 10px rgba(136, 216, 111, 0.45);
    }

    body.theme-dark .pa-hero::before {
      background: #8df07b;
      box-shadow: 0 0 16px rgba(141, 240, 123, 0.55);
    }

    .pa-hero-stage {
      position: relative;
      z-index: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
    }

    .pa-hero-heading {
      max-width: 56rem;
      margin: 0 auto 1.5rem;
      font-family: "Fjalla One", sans-serif;
      font-size: clamp(3.4rem, 7vw, 6.1rem);
      line-height: 1.04;
      letter-spacing: 0.01em;
      color: var(--pa-hero-heading);
      text-shadow: 0 1px 0 rgba(255, 255, 255, 0.9), 0 6px 16px rgba(73, 93, 137, 0.12);
    }

    body.theme-dark .pa-hero-heading {
      text-shadow: none;
    }

    .pa-hero-subcopy {
      max-width: 50rem;
      margin: 0 auto 1.7rem;
      color: var(--pa-hero-subcopy);
      font-size: 1.14rem;
      line-height: 1.72;
      font-weight: 500;
    }

    .pa-hero-rating-row {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.9rem;
      margin-bottom: 2rem;
    }

    .pa-avatars {
      display: flex;
    }

    .pa-avatars span {
      width: 42px;
      height: 42px;
      margin-right: -10px;
      border: 3px solid #fff;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 0.76rem;
      font-weight: 800;
    }

    .pa-avatars span:nth-child(1) {
      background: linear-gradient(135deg, #5f4b32, #ae7d45);
    }

    .pa-avatars span:nth-child(2) {
      background: linear-gradient(135deg, #8d6e65, #ddb79a);
    }

    .pa-avatars span:nth-child(3) {
      background: linear-gradient(135deg, #3b332c, #7d6b57);
    }

    .pa-rating {
      display: flex;
      align-items: center;
      gap: 0.85rem;
      text-align: left;
    }

    .pa-rating strong {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: #f1a73a;
      color: #3a2f1d;
      font-family: "Manrope", sans-serif;
      font-size: 0.95rem;
      font-weight: 800;
    }

    .pa-rating span {
      position: relative;
      display: block;
      padding-top: 1.25rem;
      color: var(--pa-hero-rating);
      font-weight: 800;
    }

    .pa-rating span::before {
      content: "★★★★★";
      position: absolute;
      top: 0;
      left: 0;
      color: #f4bf47;
      letter-spacing: 0.12em;
      font-size: 0.98rem;
    }

    .pa-top-card {
      width: 100%;
      max-width: 820px;
      margin: 0 auto;
    }

    .pa-top-card-links {
      display: grid;
      grid-template-columns: 1.5fr 1.5fr 1.1fr;
      gap: 0.7rem;
    }

    .pa-top-card-links a {
      min-height: 110px;
      padding: 1rem 1.25rem;
      border-radius: 18px;
      display: inline-flex;
      flex-direction: column;
      align-items: flex-start;
      justify-content: space-between;
      border: 0;
      color: var(--pa-card-text);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      background-size: 200% 200%;
      animation: paButtonShift 7s ease infinite;
      position: relative;
      overflow: hidden;
    }

    .pa-top-card-links a:hover {
      transform: translateY(-2px);
      color: var(--pa-card-text);
      animation-duration: 3.2s;
    }

    .pa-top-card-links .primary-link {
      background: var(--pa-cta-1);
      box-shadow: 0 16px 26px rgba(138, 92, 246, 0.24);
    }

    .pa-top-card-links .secondary-link {
      background: var(--pa-cta-2);
    }

    .pa-top-card-links a:last-child {
      background: var(--pa-cta-3);
    }

    body.theme-dark .pa-top-card-links .primary-link {
      box-shadow: 0 16px 28px rgba(11, 18, 36, 0.34);
    }

    .pa-top-card-links .secondary-link {
      box-shadow: 0 16px 26px rgba(67, 184, 255, 0.24);
    }

    .pa-top-card-links a:last-child {
      box-shadow: 0 16px 26px rgba(59, 109, 244, 0.24);
    }

    body.theme-dark .pa-top-card-links .secondary-link,
    body.theme-dark .pa-top-card-links a:last-child {
      box-shadow: 0 16px 28px rgba(11, 18, 36, 0.3);
    }

    .pa-top-card-links a::after,
    .pa-link-pill::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(120deg, rgba(255, 255, 255, 0.24), transparent 45%, rgba(255, 255, 255, 0.12));
      opacity: 0;
      transition: opacity 0.2s ease;
    }

    .pa-top-card-links a::before {
      content: "";
      position: absolute;
      inset: -35%;
      background: radial-gradient(circle, rgba(255, 255, 255, 0.26) 0%, rgba(255, 255, 255, 0) 60%);
      opacity: 0.55;
      transform: translate3d(-18%, -12%, 0);
      animation: paButtonGlow 6.5s ease-in-out infinite;
      pointer-events: none;
    }

    .pa-top-card-links a:hover::after,
    .pa-link-pill:hover::after {
      opacity: 1;
    }

    @keyframes paButtonShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    @keyframes paButtonGlow {
      0% {
        transform: translate3d(-20%, -14%, 0) scale(0.92);
        opacity: 0.42;
      }
      50% {
        transform: translate3d(18%, 14%, 0) scale(1.08);
        opacity: 0.72;
      }
      100% {
        transform: translate3d(-20%, -14%, 0) scale(0.92);
        opacity: 0.42;
      }
    }

    .pa-card-heading {
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.8rem;
      font-size: 1.12rem;
    }

    .pa-card-arrow {
      width: 34px;
      height: 34px;
      flex: 0 0 auto;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: var(--pa-card-arrow-bg);
      color: var(--pa-card-arrow-text);
      font-size: 1.05rem;
    }

    .pa-card-text {
      margin-top: 0.8rem;
      color: var(--pa-card-text);
      line-height: 1.5;
      font-weight: 600;
    }

    .pa-section {
      padding: 5rem 0;
      background: var(--pa-section-bg);
    }

    .pa-section-compact {
      padding: 2rem 0 1rem;
      background: var(--pa-section-bg-alt);
    }

    .pa-standalone {
      max-width: 860px;
      margin: 0 auto;
      text-align: center;
    }

    .pa-standalone .pa-section-title {
      margin-bottom: 0;
    }

    .pa-section-title {
      font-size: clamp(2.05rem, 3vw, 3.2rem);
      line-height: 1.04;
      margin-bottom: 1rem;
    }

    .pa-section-copy {
      margin-bottom: 0;
      color: var(--pa-muted);
      font-size: 1.02rem;
      line-height: 1.8;
    }

    .pa-section-label {
      margin-bottom: 0.75rem;
      color: var(--pa-primary);
      font-size: 0.82rem;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.14em;
    }

    .pa-card,
    .pa-module,
    .pa-company,
    .pa-faq details,
    .pa-certificate-card {
      background: rgba(255, 255, 255, 0.95);
      border: 1px solid rgba(221, 230, 255, 0.95);
      box-shadow: var(--pa-shadow);
    }

    body.theme-dark .pa-card,
    body.theme-dark .pa-module,
    body.theme-dark .pa-company,
    body.theme-dark .pa-faq details,
    body.theme-dark .pa-certificate-card {
      background: rgba(18, 27, 49, 0.96);
      border-color: rgba(38, 52, 86, 0.95);
    }

    .pa-card {
      padding: 1.5rem;
      border-radius: var(--pa-radius-lg);
      height: 100%;
    }

    .pa-card-icon {
      width: 56px;
      height: 56px;
      margin-bottom: 1rem;
      border-radius: 18px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, rgba(75, 107, 219, 0.14), rgba(243, 199, 106, 0.2));
      color: var(--pa-primary-dark);
      font-weight: 800;
    }

    .pa-card p,
    .pa-module p {
      margin-top: 0.8rem;
      margin-bottom: 0;
      color: var(--pa-muted);
      line-height: 1.75;
    }

    .pa-module {
      padding: 1.6rem;
      border-radius: var(--pa-radius-lg);
      height: 100%;
    }

    .pa-module-badge {
      display: inline-block;
      margin-bottom: 1rem;
      padding: 0.45rem 0.9rem;
      border-radius: 999px;
      background: var(--pa-surface-soft);
      color: var(--pa-primary-dark);
      font-size: 0.8rem;
      font-weight: 800;
    }

    .pa-module-links {
      display: flex;
      flex-wrap: wrap;
      gap: 0.55rem;
      margin-top: 1rem;
    }

    .pa-module-links span {
      padding: 0.45rem 0.8rem;
      border-radius: 999px;
      background: var(--pa-surface-soft);
      color: var(--pa-primary-dark);
      font-size: 0.82rem;
      font-weight: 700;
    }

    .pa-practice {
      padding: 2.2rem;
      border-radius: 36px;
      background:
        radial-gradient(circle at top right, rgba(232, 190, 102, 0.12), transparent 30%),
        linear-gradient(135deg, #3553a6 0%, #6177ce 100%);
      color: #fff;
      box-shadow: 0 22px 44px rgba(53, 83, 166, 0.18);
    }

    .pa-practice .pa-section-label,
    .pa-practice .pa-section-copy {
      color: rgba(255, 255, 255, 0.78);
    }

    .pa-practice .pa-section-title {
      color: #fff;
    }

    .pa-practice-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 1rem;
      margin-top: 1.75rem;
    }

    .pa-practice-card {
      padding: 1.15rem;
      border-radius: 22px;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .pa-practice-card p {
      margin: 0.55rem 0 0;
      color: rgba(255, 255, 255, 0.8);
    }

    .pa-company-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 1rem;
    }

    .pa-company {
      padding: 1.25rem 1rem;
      border-radius: var(--pa-radius-md);
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 112px;
    }

    .pa-company img {
      max-width: 150px;
      max-height: 50px;
      width: auto;
      height: auto;
    }

    .pa-certificate {
      padding: 0;
      background: transparent;
      border: 0;
      box-shadow: none;
    }

    .pa-certificate-gallery {
      position: relative;
      min-height: 560px;
      margin-top: 2rem;
      --pa-cert-fold: 0;
    }

    .pa-certificate-card {
      position: absolute;
      overflow: hidden;
      border-radius: 28px;
      background:
        linear-gradient(135deg, rgba(37, 37, 42, 0.98), rgba(19, 19, 22, 0.98)),
        #1d1d22;
      border: 1px solid rgba(255, 255, 255, 0.06);
      box-shadow: 0 28px 60px rgba(11, 15, 29, 0.22);
      transition: transform 0.95s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.95s ease, box-shadow 0.95s ease;
      will-change: transform, opacity;
    }

    .pa-certificate-card::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(120deg, rgba(255, 255, 255, 0.03), transparent 45%, rgba(255, 255, 255, 0.01));
      pointer-events: none;
    }

    .pa-certificate-card--main {
      top: 24px;
      left: 50%;
      z-index: 3;
      width: min(900px, calc(100% - 140px));
      min-height: 470px;
      transform:
        translateX(-50%)
        scale(calc(1 + (var(--pa-cert-fold) * 0.008)));
    }

    .pa-certificate-card--left,
    .pa-certificate-card--right {
      top: 118px;
      z-index: 1;
      width: 260px;
      min-height: 340px;
      opacity: 0.95;
    }

    .pa-certificate-card--left {
      left: 18px;
      transform:
        translateX(calc(var(--pa-cert-fold) * 110px))
        translateY(calc(var(--pa-cert-fold) * -10px))
        scale(calc(1 - (var(--pa-cert-fold) * 0.025)))
        rotate(calc(-9deg + (var(--pa-cert-fold) * 2.2deg)));
    }

    .pa-certificate-card--right {
      right: 18px;
      transform:
        translateX(calc(var(--pa-cert-fold) * -110px))
        translateY(calc(var(--pa-cert-fold) * -10px))
        scale(calc(1 - (var(--pa-cert-fold) * 0.025)))
        rotate(calc(9deg - (var(--pa-cert-fold) * 2.2deg)));
    }

    .pa-certificate-gallery.is-folded .pa-certificate-card--left,
    .pa-certificate-gallery.is-folded .pa-certificate-card--right {
      opacity: 0.88;
      box-shadow: 0 24px 44px rgba(11, 15, 29, 0.2);
    }

    .pa-certificate-inner {
      position: relative;
      display: grid;
      grid-template-columns: minmax(0, 1fr) 220px;
      min-height: 470px;
      z-index: 1;
    }

    .pa-certificate-brand {
      position: absolute;
      top: 1.2rem;
      left: 1.2rem;
      z-index: 2;
      display: inline-flex;
      align-items: center;
      gap: 0.65rem;
      color: #fff;
      font-weight: 800;
      letter-spacing: 0.02em;
    }

    .pa-certificate-brand img {
      width: 30px;
      height: 30px;
      object-fit: contain;
    }

    .pa-certificate-brand span {
      font-size: 1.05rem;
    }

    .pa-certificate-content {
      position: relative;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 5.6rem 3rem 2.4rem;
      color: #fff;
    }

    .pa-certificate-meta {
      display: flex;
      align-items: center;
      gap: 0.85rem;
      color: rgba(255, 255, 255, 0.72);
      font-size: 0.82rem;
      font-weight: 800;
      letter-spacing: 0.12em;
      text-transform: uppercase;
    }

    .pa-certificate-meta span:last-child {
      padding: 0.45rem 0.8rem;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.08);
      color: rgba(255, 255, 255, 0.84);
      letter-spacing: 0.08em;
    }

    .pa-certificate-copy {
      max-width: 470px;
    }

    .pa-certificate-copy .eyebrow {
      display: block;
      margin-bottom: 1rem;
      color: rgba(255, 255, 255, 0.78);
      font-size: 0.96rem;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.08em;
    }

    .pa-certificate-copy h3 {
      margin-bottom: 1.2rem;
      color: #fff;
      font-family: "Manrope", sans-serif;
      font-size: clamp(2.3rem, 4.2vw, 4rem);
      line-height: 0.98;
      font-weight: 800;
      letter-spacing: -0.04em;
    }

    .pa-certificate-copy p {
      margin: 0;
      color: rgba(255, 255, 255, 0.82);
      font-size: 1.02rem;
      line-height: 1.65;
      font-weight: 600;
    }

    .pa-certificate-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      margin-top: 2rem;
    }

    .pa-certificate-signature strong,
    .pa-certificate-id strong {
      display: block;
      color: #fff;
      font-size: 0.95rem;
      font-weight: 800;
    }

    .pa-certificate-signature span,
    .pa-certificate-id span {
      display: block;
      margin-top: 0.3rem;
      color: rgba(255, 255, 255, 0.62);
      font-size: 0.84rem;
      font-weight: 700;
    }

    .pa-certificate-badge {
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 6rem 1.6rem 2rem;
    }

    .pa-certificate-seal {
      width: 138px;
      height: 138px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background:
        radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.4), transparent 30%),
        linear-gradient(135deg, #e8be66, #f1d490);
      box-shadow: 0 18px 40px rgba(232, 190, 102, 0.22);
      color: #3d2f10;
      text-align: center;
    }

    .pa-certificate-seal strong {
      display: block;
      font-size: 1.6rem;
      line-height: 1;
      font-weight: 900;
    }

    .pa-certificate-seal span {
      display: block;
      margin-top: 0.45rem;
      font-size: 0.72rem;
      font-weight: 800;
      line-height: 1.2;
      letter-spacing: 0.12em;
      text-transform: uppercase;
    }

    .pa-certificate-pattern {
      position: absolute;
      right: -22px;
      bottom: 30px;
      font-family: "Fjalla One", sans-serif;
      font-size: 6.8rem;
      line-height: 0.85;
      letter-spacing: 0.04em;
      color: rgba(255, 255, 255, 0.02);
      -webkit-text-stroke: 1px rgba(154, 161, 255, 0.12);
      transform: rotate(-90deg);
      transform-origin: bottom right;
    }

    .pa-certificate-card--left .pa-certificate-pattern,
    .pa-certificate-card--right .pa-certificate-pattern {
      right: -42px;
      bottom: 44px;
      font-size: 5rem;
      color: rgba(255, 255, 255, 0.018);
    }

    .pa-certificate-mini {
      position: absolute;
      left: 1.6rem;
      right: 1.6rem;
      bottom: 1.7rem;
      z-index: 1;
      color: #fff;
      font-family: "Manrope", sans-serif;
      font-size: 0.88rem;
      line-height: 1.4;
      font-weight: 800;
    }

    .pa-certificate-mini span {
      display: block;
      margin-top: 0.45rem;
      color: rgba(255, 255, 255, 0.58);
      font-size: 0.76rem;
      font-weight: 700;
    }

    @media (max-width: 991.98px) {
      .pa-certificate-gallery {
        min-height: auto;
      }

      .pa-certificate-card {
        position: relative;
      }

      .pa-certificate-card--main,
      .pa-certificate-card--left,
      .pa-certificate-card--right {
        inset: auto;
        width: 100%;
        height: auto;
        transform: none;
      }

      .pa-certificate-card--left,
      .pa-certificate-card--right {
        display: none;
      }

      .pa-certificate-inner {
        grid-template-columns: 1fr;
        min-height: 420px;
      }
    }

    @media (max-width: 767.98px) {
      .pa-certificate-content {
        padding: 5rem 1.4rem 1.6rem;
      }

      .pa-certificate-footer {
        flex-direction: column;
        align-items: flex-start;
      }

      .pa-certificate-badge {
        padding: 0 1.4rem 1.8rem;
        justify-content: flex-start;
      }

      .pa-certificate-seal {
        width: 110px;
        height: 110px;
      }

      .pa-certificate-pattern {
        display: none;
      }
    }

    .pa-faq details {
      padding: 1.3rem 1.45rem;
      border-radius: 22px;
    }

    .pa-faq summary {
      list-style: none;
      cursor: pointer;
      font-weight: 800;
      color: var(--pa-text);
    }

    .pa-faq summary::-webkit-details-marker {
      display: none;
    }

    .pa-faq p,
    .pa-faq ul {
      margin-top: 0.95rem;
      color: var(--pa-muted);
      line-height: 1.8;
    }

    .pa-footer {
      padding: 3rem 0 2rem;
      border-top: 1px solid rgba(221, 230, 255, 0.95);
      background: rgba(255, 255, 255, 0.72);
    }

    body.theme-dark .pa-footer {
      background: rgba(17, 25, 47, 0.8);
      border-top-color: rgba(43, 61, 104, 0.95);
    }

    .pa-footer h5 {
      font-size: 1.05rem;
      margin-bottom: 1rem;
    }

    .pa-footer a,
    .pa-footer p {
      color: var(--pa-muted);
    }

    .pa-footer a:hover {
      color: var(--pa-primary);
    }

    @media (max-width: 991.98px) {
      .pa-practice-grid,
      .pa-company-grid,
      .pa-certificate-gallery,
      .pa-top-card-links {
        grid-template-columns: 1fr;
      }

      .pa-hero {
        padding-top: 7.4rem;
      }
    }

    @media (max-width: 767.98px) {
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

      .pa-hero-heading {
        font-size: 2.9rem;
      }

      .pa-hero-subcopy {
        font-size: 1rem;
      }

      .pa-hero-rating-row {
        flex-direction: column;
      }

      .pa-practice,
      .pa-certificate {
        padding: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <nav class="pa-navbar fixed-top">
    <div class="container-fluid px-2 px-lg-2 pa-shell pa-shell-nav">
      <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
        <div class="pa-nav-left">
          <a href="#top" class="pa-brand">
            <img src="{{ asset('site/assets/img/python-academy-mark.svg') }}" alt="Логотип python academy">
            <span class="pa-brand-mark">
              <strong>PYTHON ACADEMY</strong>
              <span>Interactive learning</span>
            </span>
          </a>
          <div class="pa-nav">
            <a href="#course">Курс</a>
            <a href="#trainer">Тренажёр</a>
            <div class="pa-more">
              <button type="button" class="pa-more-toggle" aria-haspopup="true" aria-expanded="false">
                <span>Ещё</span>
                <span>▾</span>
              </button>
              <div class="pa-more-menu">
                <a href="#!">Песочница</a>
                <a href="#!">Справочник</a>
                <a href="#interview">Вопросы с собеседований</a>
              </div>
            </div>
          </div>
        </div>

        <div class="pa-nav">
          <a href="#premium">Премиум</a>
          <a href="#faq">Войти</a>
          <button type="button" class="pa-theme-toggle" data-theme-toggle aria-label="Переключить тему" title="Переключить тему">
            <span data-theme-icon aria-hidden="true">
              <svg data-icon-sun xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="4.5"></circle>
                <path d="M12 2.5v2.2"></path>
                <path d="M12 19.3v2.2"></path>
                <path d="M4.93 4.93l1.56 1.56"></path>
                <path d="M17.51 17.51l1.56 1.56"></path>
                <path d="M2.5 12h2.2"></path>
                <path d="M19.3 12h2.2"></path>
                <path d="M4.93 19.07l1.56-1.56"></path>
                <path d="M17.51 6.49l1.56-1.56"></path>
              </svg>
              <svg data-icon-moon xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                <path d="M21 12.8A8.8 8.8 0 1 1 11.2 3a7 7 0 1 0 9.8 9.8Z"></path>
              </svg>
            </span>
          </button>
        </div>
      </div>
    </div>
  </nav>

  <main id="top">
    <section class="pa-hero">
      <div class="container pa-shell">
        <div class="pa-hero-stage">
          <h1 class="pa-hero-heading">Интерактивный онлайн<br>курс по Python</h1>
          <p class="pa-hero-subcopy">
            Освойте Python, обучаясь на упражнениях, приближенных к реальным профессиональным задачам.
          </p>

          <div class="pa-hero-rating-row">
            <div class="pa-avatars">
              <span>PY</span>
              <span>DEV</span>
              <span>QA</span>
            </div>
            <div class="pa-rating">
              <strong>10 k+</strong>
              <span>более 10k довольных пользователей</span>
            </div>
          </div>

          <div class="pa-top-card">
            <div class="pa-top-card-links">
              <a class="primary-link" href="#course">
                <span class="pa-card-heading">Онлайн курс по Python <span class="pa-card-arrow">→</span></span>
                <span class="pa-card-text">Пошаговый интерактивный курс с практическими заданиями</span>
              </a>
              <a class="secondary-link" href="#trainer">
                <span class="pa-card-heading">Тренажёр с Python задачами <span class="pa-card-arrow">→</span></span>
                <span class="pa-card-text">Более 50 Python упражнений и задач с собеседований крупных компаний</span>
              </a>
              <a class="secondary-link" href="https://t.me" target="_blank" rel="noreferrer">
                <span class="pa-card-heading">Telegram <span class="pa-card-arrow">→</span></span>
                <span class="pa-card-text">Ещё больше контента</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="pa-section pt-0" id="course">
      <div class="container pa-shell">
        <div class="text-center mb-5">
          <div class="pa-section-label">Для кого подойдет курс</div>
          <h2 class="pa-section-title">Для аналитиков, разработчиков, тестировщиков и студентов</h2>
        </div>

        <div class="row g-4">
          <div class="col-md-6 col-xl-3">
            <div class="pa-card">
              <div class="pa-card-icon">A</div>
              <h4>Для аналитиков</h4>
              <p>Автоматизируйте обработку данных и создавайте эффективные инструменты для анализа.</p>
            </div>
          </div>
          <div class="col-md-6 col-xl-3">
            <div class="pa-card">
              <div class="pa-card-icon">D</div>
              <h4>Для разработчиков</h4>
              <p>Освойте один из самых востребованных языков программирования для разработки приложений и сервисов.</p>
            </div>
          </div>
          <div class="col-md-6 col-xl-3">
            <div class="pa-card">
              <div class="pa-card-icon">T</div>
              <h4>Для тестировщиков</h4>
              <p>Автоматизируйте процессы тестирования и создавайте надежные тестовые сценарии.</p>
            </div>
          </div>
          <div class="col-md-6 col-xl-3">
            <div class="pa-card">
              <div class="pa-card-icon">S</div>
              <h4>Для студентов</h4>
              <p>Получите практические навыки программирования на Python, которые высоко ценятся на рынке труда.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="pa-section-compact">
      <div class="container pa-shell">
        <div class="pa-standalone">
          <h2 class="pa-section-title">С нами вы учитесь в удобное для вас время и в удобном для вас темпе</h2>
        </div>
      </div>
    </section>

    <section class="pa-section">
      <div class="container pa-shell">
        <div class="pa-standalone mb-5">
          <h2 class="pa-section-title">С нами вы пройдёте более 40 тем для глубокого понимания Python</h2>
        </div>

        <div class="row g-4">
          <div class="col-lg-4">
            <article class="pa-module">
              <span class="pa-module-badge">Модуль 0</span>
              <h3>Введение</h3>
              <p>В этом коротком модуле мы познакомимся с тем как работает платформа данного курса и узнаем как получить максимум от него. А также получим информацию о нашем сообществе.</p>
              <div class="pa-module-links">
                <span>Введение</span>
                <span>Структура курса</span>
                <span>Сообщество</span>
                <span>Установка Python</span>
              </div>
            </article>
          </div>
          <div class="col-lg-4">
            <article class="pa-module">
              <span class="pa-module-badge">Модуль 1</span>
              <h3>Основы Python I</h3>
              <p>Этот модуль сделан, чтобы бегло ознакомиться с фундаментальными основами Python и восполнить потенциальные пробелы.</p>
              <div class="pa-module-links">
                <span>Переменные</span>
                <span>Область видимости</span>
                <span>Типы данных</span>
                <span>Функции</span>
                <span>if</span>
                <span>Списки</span>
                <span>Кортежи</span>
                <span>Множества</span>
                <span>Словари</span>
                <span>Итерации и циклы</span>
              </div>
            </article>
          </div>
          <div class="col-lg-4">
            <article class="pa-module">
              <span class="pa-module-badge">Модуль 2</span>
              <h3>Основы Python II</h3>
              <p>В этом модуле мы продолжим изучение базовых возможностей Python: библиотеки, файлы, ООП и базовая обработка исключений.</p>
              <div class="pa-module-links">
                <span>Библиотеки</span>
                <span>pip</span>
                <span>Модули</span>
                <span>Файлы</span>
                <span>JSON, CSV</span>
                <span>ООП</span>
                <span>Классы</span>
                <span>Наследование</span>
                <span>Полиморфизм</span>
                <span>Декораторы</span>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>

    <section class="pa-section-compact">
      <div class="container pa-shell">
        <div class="pa-standalone">
          <h2 class="pa-section-title">У нас действительно интерактивный курс, который делает обучение эффективнее</h2>
        </div>
      </div>
    </section>

    <section class="pa-section" id="trainer">
      <div class="container pa-shell">
        <div class="pa-practice">
          <div class="row align-items-center g-4">
            <div class="col-lg-8">
              <div class="pa-section-label">Практика</div>
              <h2 class="pa-section-title">Практикуйтесь на приближенных к реальным рабочим задачам</h2>
              <p class="pa-section-copy">Закрепляйте изученные темы на задачах, которые ближе к рабочим сценариям и техническим интервью.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
              <a class="pa-link-pill" href="#interview">Перейти в тренажёр</a>
            </div>
          </div>

          <div class="pa-practice-grid">
            <div class="pa-practice-card">
              <h5 class="text-white">Более 50 заданий</h5>
              <p>Задания приближены к реальным рабочим ситуациям.</p>
            </div>
            <div class="pa-practice-card">
              <h5 class="text-white">Несколько уровней сложности</h5>
              <p>Постепенное повышение сложности помогает идти без стресса.</p>
            </div>
            <div class="pa-practice-card">
              <h5 class="text-white">Сохранение прогресса</h5>
              <p>Весь ваш прогресс сохраняется и доступен в удобном темпе.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="pa-section" id="interview">
      <div class="container pa-shell">
        <div class="pa-standalone mb-5">
          <div class="pa-section-label">Интервью-задачи</div>
          <h2 class="pa-section-title">Мы предоставляем доступ к задачам с собеседований в эти компании</h2>
        </div>

        <div class="pa-company-grid">
          <div class="pa-company"><img src="https://python-academy.org/static/companiesLogo/amazon.png" alt="Amazon"></div>
          <div class="pa-company"><img src="https://python-academy.org/static/companiesLogo/avito.png" alt="Avito"></div>
          <div class="pa-company"><img src="https://python-academy.org/static/companiesLogo/magnit.png" alt="Magnit"></div>
          <div class="pa-company"><img src="https://python-academy.org/static/companiesLogo/vk.png" alt="VK"></div>
          <div class="pa-company"><img src="https://python-academy.org/static/companiesLogo/x5.png" alt="X5"></div>
          <div class="pa-company"><img src="https://python-academy.org/static/companiesLogo/google.png" alt="Google"></div>
          <div class="pa-company"><img src="https://python-academy.org/static/companiesLogo/sber.png" alt="Сбербанк"></div>
          <div class="pa-company"><img src="https://python-academy.org/static/companiesLogo/capitalOne.png" alt="Capital One"></div>
        </div>
      </div>
    </section>

    <section class="pa-section" id="premium">
      <div class="container pa-shell">
        <div class="pa-certificate">
          <div class="pa-standalone mb-4">
            <div class="pa-section-label">Сертификат</div>
            <h2 class="pa-section-title">Получите сертификат</h2>
            <p class="pa-section-copy">Увеличьте свои шансы в поиске работы с признанным индустрией сертификатом.</p>
          </div>

          <div class="pa-certificate-gallery" data-certificate-gallery>
            <article class="pa-certificate-card pa-certificate-card--left" aria-hidden="true">
              <div class="pa-certificate-brand">
                <img src="{{ asset('site/assets/img/python-academy-mark.svg') }}" alt="Логотип Python Academy">
                <span>ACADEMY</span>
              </div>
              <div class="pa-certificate-pattern">PYTHON</div>
              <div class="pa-certificate-mini">
                Foundations Track
                <span>Issued after completing practical exercises and final assessment</span>
              </div>
            </article>
            <article class="pa-certificate-card pa-certificate-card--main">
              <div class="pa-certificate-brand">
                <img src="{{ asset('site/assets/img/python-academy-mark.svg') }}" alt="Логотип Python Academy">
                <span>ACADEMY</span>
              </div>
              <div class="pa-certificate-inner">
                <div class="pa-certificate-content">
                  <div>
                    <div class="pa-certificate-meta">
                      <span>Python Academy</span>
                      <span>Certificate</span>
                    </div>
                  </div>
                  <div class="pa-certificate-copy">
                    <span class="eyebrow">Certificate stating that</span>
                    <h3>Lastname Firstname</h3>
                    <p>successfully completed the Python course and demonstrated strong understanding of syntax, problem solving and practical coding workflow.</p>
                  </div>
                  <div class="pa-certificate-footer">
                    <div class="pa-certificate-signature">
                      <strong>Python Academy Team</strong>
                      <span>Authorized signature</span>
                    </div>
                    <div class="pa-certificate-id">
                      <strong>Certificate ID: PA-2026-0412</strong>
                      <span>Verified by internal academy record</span>
                    </div>
                  </div>
                </div>
                <div class="pa-certificate-badge">
                  <div class="pa-certificate-seal">
                    <div>
                      <strong>100%</strong>
                      <span>Verified Completion</span>
                    </div>
                  </div>
                  <div class="pa-certificate-pattern">CERTIFIED</div>
                </div>
              </div>
            </article>
            <article class="pa-certificate-card pa-certificate-card--right" aria-hidden="true">
              <div class="pa-certificate-brand">
                <img src="{{ asset('site/assets/img/python-academy-mark.svg') }}" alt="Логотип Python Academy">
                <span>ACADEMY</span>
              </div>
              <div class="pa-certificate-pattern">ACADEMY</div>
              <div class="pa-certificate-mini">
                Applied Practice
                <span>Recognition of completed modules, interview tasks and learning progress</span>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>

    <section class="pa-section pa-faq" id="faq">
      <div class="container pa-shell">
        <div class="text-center mb-5">
          <div class="pa-section-label">FAQ</div>
          <h2 class="pa-section-title">Частые вопросы</h2>
        </div>

        <div class="row g-3">
          <div class="col-12">
            <details open>
              <summary>Почему стоит выбрать именно ваши курсы?</summary>
              <ul class="mb-0 ps-3">
                <li>Большая часть функционала доступна бесплатно, поэтому можно начать учиться без вложений.</li>
                <li>Курс включает много практических задач, которые помогают закреплять знания на практике.</li>
                <li>Лояльная стоимость делает обучение доступнее.</li>
              </ul>
            </details>
          </div>
          <div class="col-12">
            <details>
              <summary>Сколько времени нужно уделять обучению?</summary>
              <p>Это зависит только от вас. Вы можете учиться в удобном для вас темпе и распределять нагрузку так, как комфортно именно вам.</p>
            </details>
          </div>
          <div class="col-12">
            <details>
              <summary>Когда можно начать обучение?</summary>
              <p>Курсы проходят в автономном режиме, поэтому начать можно в любое удобное время.</p>
            </details>
          </div>
          <div class="col-12">
            <details>
              <summary>Остались вопросы?</summary>
              <p>Если вы не нашли ответ на ваш вопрос, его можно задать по адресу <a href="mailto:feedback@python-academy.org">feedback@python-academy.org</a>.</p>
            </details>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="pa-footer">
    <div class="container pa-shell">
      <div class="row g-4">
        <div class="col-lg-4">
          <a href="#top" class="pa-brand mb-3">
            <img src="{{ asset('site/assets/img/python-academy-mark.svg') }}" alt="Логотип python academy">
            <span class="pa-brand-mark">
              <strong>PYTHON ACADEMY</strong>
              <span>Interactive learning</span>
            </span>
          </a>
          <p class="mb-0">Мы с вами на связи</p>
        </div>
        <div class="col-sm-6 col-lg-4">
          <h5>Для пользователей</h5>
          <a class="d-block mb-2" href="#!">Пользовательское соглашение</a>
        </div>
        <div class="col-sm-6 col-lg-4">
          <h5>Навигация</h5>
          <a class="d-block mb-2" href="#course">Курс по Python</a>
          <a class="d-block mb-2" href="#trainer">Тренажер Python заданий</a>
          <a class="d-block mb-2" href="#!">Python песочница</a>
          <a class="d-block mb-2" href="#!">Справочник по Python функциям</a>
          <a class="d-block" href="#interview">Вопросы с собеседований</a>
        </div>
      </div>
    </div>
  </footer>

  <script>
    (function () {
      var storageKey = 'python-academy-theme';
      var body = document.body;
      var toggle = document.querySelector('[data-theme-toggle]');
      var sunIcon = document.querySelector('[data-icon-sun]');
      var moonIcon = document.querySelector('[data-icon-moon]');
      var certificateGallery = document.querySelector('[data-certificate-gallery]');
      var lastScrollY = window.scrollY || window.pageYOffset || 0;
      var certificateTicking = false;

      function applyTheme(theme) {
        var isDark = theme === 'dark';
        body.classList.toggle('theme-dark', isDark);
        if (sunIcon) sunIcon.style.display = isDark ? 'none' : 'block';
        if (moonIcon) moonIcon.style.display = isDark ? 'block' : 'none';
        if (toggle) {
          toggle.setAttribute('title', isDark ? 'Тёмная тема' : 'Светлая тема');
          toggle.setAttribute('aria-label', isDark ? 'Включена тёмная тема' : 'Включена светлая тема');
        }
      }

      function updateCertificateCards() {
        if (!certificateGallery) {
          return;
        }

        if (window.innerWidth <= 991) {
          certificateGallery.style.setProperty('--pa-cert-fold', '0');
          certificateGallery.classList.remove('is-folded');
          lastScrollY = window.scrollY || window.pageYOffset || 0;
          return;
        }

        var currentScrollY = window.scrollY || window.pageYOffset || 0;
        var direction = currentScrollY < lastScrollY ? 'up' : 'down';
        var rect = certificateGallery.getBoundingClientRect();
        var viewportHeight = window.innerHeight || document.documentElement.clientHeight;
        var isActive = rect.top < viewportHeight * 0.82 && rect.bottom > viewportHeight * 0.18;
        var nextFold = isActive && direction === 'up' ? 1 : 0;

        certificateGallery.style.setProperty('--pa-cert-fold', String(nextFold));
        certificateGallery.classList.toggle('is-folded', nextFold === 1);
        lastScrollY = currentScrollY;
      }

      function requestCertificateUpdate() {
        if (certificateTicking) {
          return;
        }

        certificateTicking = true;
        window.requestAnimationFrame(function () {
          updateCertificateCards();
          certificateTicking = false;
        });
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
      updateCertificateCards();
      window.addEventListener('scroll', requestCertificateUpdate, { passive: true });
      window.addEventListener('resize', requestCertificateUpdate);
    }());
  </script>
</body>
</html>
