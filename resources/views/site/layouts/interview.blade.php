<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ __('Вопросы к собеседованиям — Python Academy') }}</title>
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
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
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    html { scroll-behavior: smooth; }

    body {
      font-family: "Manrope", "Roboto", sans-serif;
      color: var(--pa-text);
      background: radial-gradient(circle at top left, rgba(127, 151, 234, 0.16), transparent 25%), 
                  radial-gradient(circle at top right, rgba(243, 199, 106, 0.1), transparent 22%),
                  linear-gradient(180deg, #fcfdff 0%, #f5f8fe 100%);
      transition: background 0.25s ease, color 0.25s ease;
    }

    body.theme-dark {
      background: radial-gradient(circle at top left, rgba(140, 163, 239, 0.16), transparent 22%),
                  radial-gradient(circle at top right, rgba(240, 195, 106, 0.08), transparent 18%),
                  linear-gradient(180deg, #11192f 0%, #18223f 100%);
    }

    a { color: inherit; text-decoration: none; }
    button { font: inherit; cursor: pointer; border: none; }

    .container-fluid { width: 100%; padding-right: 0.75rem; padding-left: 0.75rem; margin-right: auto; margin-left: auto; }

    .d-flex { display: flex; }
    .align-items-center { align-items: center; }
    .justify-content-between { justify-content: space-between; }
    .flex-wrap { flex-wrap: wrap; }
    .fixed-top { position: fixed; top: 0; right: 0; left: 0; z-index: 1030; }
    .px-2 { padding-right: 0.5rem; padding-left: 0.5rem; }
    .px-lg-2 { padding-right: 0.5rem; padding-left: 0.5rem; }

    .gap-3 { gap: 1rem; }

    .pa-shell { max-width: 1180px; margin-left: auto; margin-right: auto; padding: 0 1rem; }
    .pa-shell-nav { max-width: 1280px; padding-left: 0.5rem !important; padding-right: 0.5rem !important; }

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

    .pa-nav-left { display: flex; align-items: center; gap: 1.25rem; flex-wrap: wrap; }

    .pa-brand { display: inline-flex; align-items: center; gap: 0.8rem; }

    .pa-brand img { width: 44px; height: 44px; object-fit: contain; }

    .theme-logo-dark { display: none; }

    body.theme-dark .theme-logo-light { display: none; }

    body.theme-dark .theme-logo-dark { display: inline-block; }

    .pa-brand-mark { display: flex; flex-direction: column; line-height: 1; }

    .pa-brand-mark strong { font-size: 1.08rem; color: var(--pa-text); }

    .pa-brand-mark span { margin-top: 0.22rem; font-size: 0.76rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--pa-muted); }

    .pa-nav { display: flex; align-items: center; gap: 1.35rem; flex-wrap: wrap; }

    .pa-nav a, .pa-nav button {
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

    .pa-nav a:hover, .pa-nav button:hover, .pa-nav a:focus-visible, .pa-nav button:focus-visible {
      color: var(--pa-primary);
      background: rgba(81, 109, 199, 0.08);
      transform: translateY(-1px);
    }

    .pa-inline-form { margin: 0; }

    .pa-more { position: relative; }

    .pa-more-toggle {
      display: flex;
      align-items: center;
      gap: 0.35rem;
    }

    .pa-more-menu {
      position: absolute;
      top: 100%;
      left: -0.5rem;
      margin-top: 0.5rem;
      padding: 0.5rem 0;
      min-width: 200px;
      background: var(--pa-surface);
      border: 1px solid var(--pa-border);
      border-radius: 12px;
      box-shadow: var(--pa-shadow);
      z-index: 1000;
      transform: translateX(-50%) translateY(22px);
      opacity: 0;
      visibility: hidden;
      transition: transform 0.2s ease, opacity 0.2s ease;
      pointer-events: none;
    }

    .pa-more:hover .pa-more-menu, .pa-more:focus-within .pa-more-menu {
      transform: translateX(-50%) translateY(0);
      opacity: 1;
      visibility: visible;
      pointer-events: auto;
    }

    .pa-more-menu a {
      display: block;
      padding: 0.7rem 1.2rem;
      color: var(--pa-text);
      font-weight: 600;
      font-size: 0.9rem;
      transition: background 0.15s ease;
    }

    .pa-more-menu a:hover {
      background: var(--pa-surface-soft);
      color: var(--pa-primary);
    }

    .pa-theme-toggle {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 44px;
      height: 44px;
      border-radius: 8px;
      background: transparent;
      color: var(--pa-text);
      transition: all 0.2s ease;
    }

    .pa-theme-toggle:hover {
      background: rgba(81, 109, 199, 0.08);
      color: var(--pa-primary);
    }

    .pa-theme-toggle svg {
      width: 18px;
      height: 18px;
    }

    .page {
      max-width: 1000px;
      margin: 0 auto;
      padding: 2rem 1.5rem 3rem;
      margin-top: 80px;
    }

    .hero {
      margin-bottom: 2rem;
      text-align: center;
    }

    .hero h1 {
      font-family: "Fjalla One", sans-serif;
      font-size: clamp(2rem, 4vw, 3rem);
      margin-bottom: 0.75rem;
      line-height: 1.1;
    }

    .hero p {
      color: var(--pa-muted);
      font-size: 1.05rem;
      line-height: 1.6;
      max-width: 600px;
      margin: 0 auto;
    }

    /* New PA Hero Styles */
    .pa-hero {
      position: relative;
      overflow: hidden;
      padding: 8.8rem 0 5.4rem;
      background: linear-gradient(180deg, rgba(127, 151, 234, 0.12) 0%, rgba(243, 199, 106, 0.08) 100%);
    }

    body.theme-dark .pa-hero {
      background: linear-gradient(180deg, rgba(140, 163, 239, 0.12) 0%, rgba(240, 195, 106, 0.06) 100%);
    }

    /* .pa-hero::before {
      content: "";
      position: absolute;
      top: 11.5rem;
      right: 22%;
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: #88d86f;
      box-shadow: 0 0 10px rgba(136, 216, 111, 0.45);
    } */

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
      color: var(--pa-primary);
      text-shadow: 0 1px 0 rgba(255, 255, 255, 0.9), 0 6px 16px rgba(73, 93, 137, 0.12);
    }

    body.theme-dark .pa-hero-heading {
      color: #90a4e4;
      text-shadow: none;
    }

    .pa-hero-subcopy {
      max-width: 50rem;
      margin: 0 auto 1.7rem;
      color: var(--pa-muted);
      font-size: 1.14rem;
      line-height: 1.72;
      font-weight: 500;
    }

    .pa-section {
      padding: 3rem 0;
    }

    .pa-btn {
      display: inline-block;
      padding: 0.9rem 2rem;
      border-radius: 999px;
      font-weight: 700;
      font-size: 1rem;
      transition: all 0.3s ease;
      border: none;
      cursor: pointer;
    }

    .pa-btn-primary {
      background: linear-gradient(135deg, var(--pa-primary) 0%, #7f96d9 100%);
      color: white;
      box-shadow: 0 10px 24px rgba(81, 109, 199, 0.2);
    }

    .pa-btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 16px 32px rgba(81, 109, 199, 0.28);
    }

    .pa-btn-primary:active {
      transform: translateY(0);
    }

    .pa-hero-actions {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.9rem;
      flex-wrap: wrap;
      margin-top: 0.25rem;
    }

    .pa-btn-secondary {
      background: rgba(255, 255, 255, 0.78);
      color: var(--pa-text);
      border: 1px solid var(--pa-border);
      box-shadow: 0 10px 24px rgba(44, 66, 122, 0.08);
    }

    .pa-btn-secondary:hover {
      transform: translateY(-2px);
      border-color: var(--pa-primary);
      color: var(--pa-primary);
      box-shadow: 0 16px 32px rgba(44, 66, 122, 0.12);
    }

    body.theme-dark .pa-btn-secondary {
      background: rgba(19, 28, 48, 0.84);
      color: var(--pa-text);
    }

    .pa-training-summary {
      margin-top: 1.15rem;
      color: var(--pa-muted);
      font-size: 0.96rem;
      font-weight: 600;
    }

    .questions-container {
      display: grid;
      gap: 1rem;
    }

    .question-card {
      background: var(--pa-surface);
      border: 1px solid var(--pa-border);
      border-radius: var(--pa-radius);
      box-shadow: var(--pa-shadow);
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .question-card:hover {
      box-shadow: 0 20px 48px rgba(44, 66, 122, 0.12);
      border-color: var(--pa-primary);
    }

    .question-header {
      padding: 1.5rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      cursor: pointer;
      background: var(--pa-surface);
      transition: background 0.2s ease;
    }

    .question-header:hover {
      background: var(--pa-surface-soft);
    }

    .question-header.active {
      background: rgba(81, 109, 199, 0.06);
    }

    .question-title {
      flex: 1;
      display: flex;
      align-items: flex-start;
      gap: 1rem;
    }

    .question-num {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 36px;
      height: 36px;
      background: rgba(81, 109, 199, 0.12);
      color: var(--pa-primary);
      border-radius: 10px;
      font-weight: 700;
      font-size: 0.9rem;
      flex-shrink: 0;
    }

    .question-text {
      font-size: 1rem;
      font-weight: 700;
      color: var(--pa-text);
      line-height: 1.5;
    }

    .toggle-icon {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 32px;
      height: 32px;
      border-radius: 8px;
      background: rgba(81, 109, 199, 0.1);
      color: var(--pa-primary);
      font-size: 1.2rem;
      flex-shrink: 0;
      transition: transform 0.3s ease, background 0.2s ease;
    }

    .question-header.active .toggle-icon {
      transform: rotate(180deg);
      background: rgba(81, 109, 199, 0.18);
    }

    .question-content {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease, padding 0.3s ease;
      border-top: 1px solid var(--pa-border);
    }

    .question-content.active {
      max-height: 1000px;
      padding: 1.5rem;
    }

    .answer {
      color: var(--pa-muted);
      line-height: 1.8;
      font-size: 0.95rem;
    }

    .answer p {
      margin-bottom: 1rem;
    }

    .answer p:last-child {
      margin-bottom: 0;
    }

    .code-block {
      background: #0f172a;
      border-radius: 10px;
      padding: 1rem;
      color: #e2e8f0;
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
      font-size: 0.85rem;
      overflow-x: auto;
      margin: 1rem 0;
      line-height: 1.5;
    }

    .answer strong {
      color: var(--pa-primary);
    }

    .tags {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
      margin-top: 0.75rem;
    }

    .tag {
      display: inline-block;
      padding: 0.3rem 0.75rem;
      background: rgba(81, 109, 199, 0.12);
      color: var(--pa-primary);
      border-radius: 999px;
      font-size: 0.75rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }

    .tab-selector {
      display: flex;
      gap: 0.5rem;
      margin-bottom: 2rem;
      flex-wrap: wrap;
    }

    .tab-btn {
      padding: 0.75rem 1.5rem;
      border: 2px solid var(--pa-border);
      border-radius: 999px;
      background: var(--pa-surface);
      color: var(--pa-muted);
      font-weight: 700;
      transition: all 0.2s ease;
    }

    .tab-btn:hover {
      border-color: var(--pa-primary);
      color: var(--pa-primary);
    }

    .tab-btn.active {
      background: var(--pa-primary);
      color: white;
      border-color: var(--pa-primary);
    }

    .training-navbar {
      position: sticky;
      top: 0;
      z-index: 2001;
      padding: 1rem 0;
      border-bottom: 1px solid rgba(221, 230, 255, 0.85);
      background: rgba(252, 253, 255, 0.92);
      backdrop-filter: blur(16px);
    }

    body.theme-dark .training-navbar {
      background: rgba(17, 25, 47, 0.9);
      border-bottom-color: rgba(43, 61, 104, 0.9);
    }

    .training-navbar .pa-brand {
      display: inline-flex;
      align-items: center;
      gap: 0.8rem;
    }

    .training-navbar .pa-brand img {
      width: 44px;
      height: 44px;
      object-fit: contain;
    }

    .training-navbar .pa-brand-mark {
      display: flex;
      flex-direction: column;
      line-height: 1;
    }

    .training-navbar .pa-brand-mark strong {
      font-size: 1.08rem;
      color: var(--pa-text);
    }

    .training-navbar .pa-brand-mark span {
      margin-top: 0.22rem;
      font-size: 0.76rem;
      font-weight: 700;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--pa-muted);
    }

    .training-navbar .pa-nav {
      display: flex;
      align-items: center;
      gap: 1rem;
      flex-wrap: wrap;
    }

    .training-status-pill {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.55rem 0.95rem;
      border: 1px solid var(--pa-border);
      border-radius: 999px;
      background: rgba(81, 109, 199, 0.08);
      color: var(--pa-text);
      font-size: 0.9rem;
      font-weight: 700;
    }

    .training-close-btn {
      padding: 0.55rem 0.95rem;
      border: 1px solid transparent;
      border-radius: 999px;
      background: transparent;
      color: var(--pa-text);
      font-size: 0.95rem;
      font-weight: 700;
      cursor: pointer;
      transition: color 0.2s ease, border-color 0.2s ease, background 0.2s ease, transform 0.2s ease;
    }

    .training-close-btn:hover {
      color: var(--pa-primary);
      background: rgba(81, 109, 199, 0.08);
      transform: translateY(-1px);
    }

    .training-mode {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: var(--pa-bg);
      z-index: 2000;
      overflow-y: auto;
    }

    .training-mode.active {
      display: flex;
      flex-direction: column;
    }

    .training-container {
      flex: 1;
      display: flex;
      flex-direction: column;
      max-width: 1180px;
      margin: 0 auto;
      width: 100%;
      padding: 2rem 1.5rem 3rem;
    }

    .training-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1.5rem;
      gap: 1rem;
    }

    .training-progress-card {
      width: 100%;
      padding: 1.25rem 1.35rem;
      border: 1px solid var(--pa-border);
      border-radius: 1.4rem;
      background: rgba(255, 255, 255, 0.78);
      box-shadow: var(--pa-shadow);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      flex-wrap: wrap;
    }

    body.theme-dark .training-progress-card {
      background: rgba(19, 28, 48, 0.84);
    }

    .training-counter {
      font-size: 0.95rem;
      color: var(--pa-muted);
      font-weight: 700;
    }

    .training-progress-note {
      color: var(--pa-muted);
      font-size: 0.88rem;
      font-weight: 600;
    }

    .training-close {
      padding: 0.5rem 1rem;
      border: 1px solid var(--pa-border);
      border-radius: 999px;
      background: transparent;
      color: var(--pa-text);
      font-weight: 700;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .training-close:hover {
      background: rgba(81, 109, 199, 0.08);
      color: var(--pa-primary);
    }

    .training-content {
      flex: 1;
      display: flex;
      flex-direction: column;
      margin-bottom: 1.5rem;
      padding: 2rem;
      border: 1px solid var(--pa-border);
      border-radius: 2rem;
      background: rgba(255, 255, 255, 0.84);
      box-shadow: var(--pa-shadow);
    }

    body.theme-dark .training-content {
      background: rgba(19, 28, 48, 0.84);
    }

    .training-question-num {
      font-size: 0.9rem;
      color: var(--pa-muted);
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .training-question-title {
      font-size: clamp(1.5rem, 4vw, 2.2rem);
      font-family: "Fjalla One", sans-serif;
      color: var(--pa-text);
      margin-bottom: 2rem;
      line-height: 1.3;
    }

    .training-answer {
      color: var(--pa-muted);
      line-height: 1.8;
      font-size: 0.95rem;
      margin-bottom: 2rem;
    }

    .training-answer p {
      margin-bottom: 1rem;
    }

    .training-answer p:last-child {
      margin-bottom: 0;
    }

    .training-answer ul {
      margin: 0.5rem 0 1rem 1.5rem;
      color: var(--pa-muted);
    }

    .training-answer li {
      margin-bottom: 0.5rem;
    }

    .training-answer strong {
      color: var(--pa-primary);
    }

    .training-answer .code-block {
      background: #0f172a;
      border-radius: 10px;
      padding: 1rem;
      color: #e2e8f0;
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
      font-size: 0.85rem;
      overflow-x: auto;
      margin: 1rem 0;
      line-height: 1.5;
    }

    .training-footer {
      margin-top: auto;
      padding: 1.4rem 1.5rem;
      border: 1px solid var(--pa-border);
      border-radius: 1.8rem;
      background: rgba(255, 255, 255, 0.8);
      box-shadow: var(--pa-shadow);
    }

    body.theme-dark .training-footer {
      background: rgba(19, 28, 48, 0.84);
    }

    .training-footer-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      flex-wrap: wrap;
      margin-bottom: 1rem;
    }

    .training-footer-brand {
      display: inline-flex;
      align-items: center;
      gap: 0.8rem;
    }

    .training-footer-brand img {
      width: 40px;
      height: 40px;
      object-fit: contain;
    }

    .training-footer-copy {
      display: flex;
      flex-direction: column;
      line-height: 1.1;
    }

    .training-footer-copy strong {
      color: var(--pa-text);
      font-size: 1rem;
    }

    .training-footer-copy span {
      margin-top: 0.2rem;
      color: var(--pa-muted);
      font-size: 0.76rem;
      font-weight: 700;
      letter-spacing: 0.12em;
      text-transform: uppercase;
    }

    .training-footer-meta {
      color: var(--pa-muted);
      font-size: 0.88rem;
      font-weight: 600;
    }

    .training-footer-actions {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
      align-items: center;
      justify-content: center;
      margin-bottom: 0.9rem;
    }

    .training-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.75rem 1.5rem;
      border: 2px solid var(--pa-border);
      border-radius: 999px;
      background: var(--pa-surface);
      color: var(--pa-text);
      font-weight: 700;
      font-size: 0.95rem;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .training-btn:hover {
      border-color: var(--pa-primary);
      color: var(--pa-primary);
      background: rgba(81, 109, 199, 0.06);
    }

    .training-btn.learned {
      background: var(--pa-primary);
      border-color: var(--pa-primary);
      color: white;
    }

    .training-btn.learned:hover {
      background: #243a78;
      border-color: #243a78;
    }

    .training-btn-secondary {
      background: var(--pa-surface-soft);
      border-color: var(--pa-border);
      color: var(--pa-text);
    }

    .training-btn-secondary:hover {
      background: var(--pa-surface);
      border-color: var(--pa-primary);
      color: var(--pa-primary);
    }

    .training-nav {
      display: flex;
      gap: 1rem;
      margin-left: auto;
      flex-wrap: wrap;
    }

    .training-nav button {
      padding: 0.5rem 1rem;
      border: 1px solid var(--pa-border);
      border-radius: 8px;
      background: transparent;
      color: var(--pa-text);
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .training-nav button:hover:not(:disabled) {
      background: rgba(81, 109, 199, 0.08);
      color: var(--pa-primary);
    }

    .training-nav button:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }

    @media (max-width: 768px) {
      .pa-nav-left { gap: 0.9rem; }
      .pa-more-menu { left: 0; transform: translateX(0) translateY(6px); }
      .pa-more:hover .pa-more-menu, .pa-more:focus-within .pa-more-menu { transform: translateX(0) translateY(0); }
      .page { padding: 1.5rem 1rem 2rem; margin-top: 100px; }
      .pa-hero-actions { flex-direction: column; }
      .pa-hero-actions .pa-btn { width: 100%; max-width: 320px; }
      .training-container { padding: 1.25rem 1rem 2rem; }
      .training-content { padding: 1.4rem; border-radius: 1.4rem; }
      .training-footer { padding: 1rem; border-radius: 1.35rem; }
      .training-progress-card { padding: 1rem; border-radius: 1.2rem; }
    }
  </style>
  @include('partials.public-animations-head')
</head>
<body>
  @include('partials.public-navbar')

  <main id="top">
    <section class="pa-hero">
      <div class="container pa-shell">
        <div class="pa-hero-stage">
          <h1 class="pa-hero-heading">{{ __('Вопросы к собеседованиям') }}</h1>
          <p class="pa-hero-subcopy">
            {{ __('Подготовленные вопросы и ответы к собеседованиям по Python. Приближённые к реальным задачам из компаний.') }}
          </p>

          <div class="pa-hero-actions">
            <button class="pa-btn pa-btn-primary" onclick="startTrainingMode()">{{ __('Начать тренировку') }}</button>
            <button class="pa-btn pa-btn-secondary" type="button" onclick="resetTrainingProgress()">{{ __('Начать заново') }}</button>
          </div>
          <p class="pa-training-summary" id="training-progress-summary">{{ __('Выучено: :learned из :total вопросов', ['learned' => 0, 'total' => 40]) }}</p>
        </div>
      </div>
    </section>

    <section class="pa-section">
      <div class="container pa-shell">
        <div class="tab-selector" id="tab-selector">
          <button class="tab-btn active" data-topic="all">{{ __('Все вопросы') }}</button>
          <button class="tab-btn" data-topic="basics">{{ __('Основы') }}</button>
          <button class="tab-btn" data-topic="functions">{{ __('Функции') }}</button>
          <button class="tab-btn" data-topic="oop">{{ __('ООП') }}</button>
        </div>

        <div class="questions-container" id="questions-container">
          <!-- Questions will be inserted here -->
        </div>
      </div>
    </section>

  <!-- Training Mode -->
  <div class="training-mode" id="training-mode">
    <!-- Navbar in Training Mode -->
    <nav class="training-navbar">
      <div class="container-fluid px-2 px-lg-2 pa-shell pa-shell-nav">
        <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
          <div class="pa-nav-left">
            <div class="pa-brand">
              <img class="theme-logo-light" src="{{ asset('site/assets/img/python-academy-mark-white.svg') }}" alt="{{ __('Логотип python academy') }}">
              <img class="theme-logo-dark" src="{{ asset('site/assets/img/python-academy-mark.svg') }}" alt="" aria-hidden="true">
              <span class="pa-brand-mark">
                <strong>PYTHON ACADEMY</strong>
                <span>{{ __('Режим тренировки') }}</span>
              </span>
            </div>
          </div>

          <div class="pa-nav">
            <span class="training-status-pill" id="training-status-pill">{{ __(':count выучено', ['count' => 0]) }}</span>
            <button type="button" class="pa-theme-toggle" data-theme-toggle aria-label="{{ __('Переключить тему') }}" title="{{ __('Переключить тему') }}">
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
            <button class="training-close-btn" onclick="exitTrainingMode()" title="Esc">✕ {{ __('Выход') }}</button>
          </div>
        </div>
      </div>
    </nav>

    <div class="training-container">
      <div class="training-header">
        <div class="training-progress-card">
          <div class="training-counter" id="training-counter">{{ __('Вопрос :current из :total | Осталось: :remaining', ['current' => 1, 'total' => 40, 'remaining' => 40]) }}</div>
          <div class="training-progress-note" id="training-progress-note">{{ __('Режим тренировки запоминает выученные вопросы') }}</div>
        </div>
      </div>

      <div class="training-content">
        <div class="training-question-num" id="training-question-num">{{ __('Вопрос №:id', ['id' => 1]) }}</div>
        <h1 class="training-question-title" id="training-question-title"></h1>
        <div class="training-answer" id="training-answer"></div>
      </div>

      <div class="training-footer">
        <div class="training-footer-top">
          <div class="training-footer-brand">
            <img class="theme-logo-light" src="{{ asset('site/assets/img/python-academy-mark-white.svg') }}" alt="{{ __('Логотип python academy') }}">
            <img class="theme-logo-dark" src="{{ asset('site/assets/img/python-academy-mark.svg') }}" alt="" aria-hidden="true">
            <span class="training-footer-copy">
              <strong>PYTHON ACADEMY</strong>
              <span>{{ __('Режим тренировки') }}</span>
            </span>
          </div>
          <div class="training-footer-meta" id="training-footer-meta">{{ __('Повторение и практика в одном месте') }}</div>
        </div>
        <div class="training-footer-actions">
          <button class="training-btn training-btn-secondary" onclick="prevQuestion()" id="prev-btn" disabled title="← или A">← {{ __('Назад') }}</button>
          <button class="training-btn training-btn-secondary" onclick="repeatLater()" style="background: var(--pa-warning, #ffc107);" title="R">↻ {{ __('Повторить позже') }}</button>
          <button class="training-btn training-btn-secondary" type="button" onclick="resetTrainingProgress()">⟲ {{ __('Начать заново') }}</button>
          <button class="training-btn" onclick="markAsLearned()" title="Enter или Пробел">✓ {{ __('Отметить выученным') }}</button>
          <button class="training-btn training-btn-secondary" onclick="nextQuestion()" id="next-btn" title="→ или D">{{ __('Вперёд') }} →</button>
        </div>
        <div style="text-align: center; margin-top: 1rem; font-size: 12px; color: var(--pa-text); opacity: 0.6;">
          <small>{{ __('Подсказка: ← A / → D для навигации | Enter/SpaceBar для выучено | R для повтора | Esc для выхода') }}</small>
        </div>
      </div>
    </div>
  </div>

  @include('partials.public-footer')

  @php
    $localizedInterviewQuestions = app()->getLocale() === 'ru' ? null : trans('interview.questions');
  @endphp

  <script>
    const interviewI18n = {
      summary: @json(__('Выучено: :learned из :total вопросов')),
      statusPill: @json(__(':count выучено')),
      counter: @json(__('Вопрос :current из :total | Осталось: :remaining')),
      questionNumber: @json(__('Вопрос №:id')),
      progressNote: @json(__('Выучено: :learned | Повторить позже: :repeat')),
      footerMeta: @json(__('Текущий прогресс: :learned выучено, :repeat на повтор')),
      emptyReset: @json(__('Сбрасывать пока нечего: прогресс по вопросам ещё не сохранён.')),
      resetConfirm: @json(__('Начать заново? Все отмеченные как выученные и отложенные вопросы будут сброшены.')),
      learnedAlert: @json(__('Отлично! Вы выучили :learned из :total вопросов!')),
      finishedAlert: @json(__('Вы прошли все вопросы. Выучено: :learned, повторить: :repeat.')),
      themeToggle: @json(__('Переключить тему')),
    };

    @if (is_array($localizedInterviewQuestions))
    const questions = @json($localizedInterviewQuestions, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    @else
    const questions = [
      {
        id: 1,
        topic: "basics",
        title: "Что такое Python и каковы его основные особенности?",
        answer: `<p><strong>Python</strong> — это высокоуровневый интерпретируемый язык программирования общего назначения с акцентом на читаемость кода и простоту синтаксиса.</p>
        <p><strong>Основные особенности:</strong></p>
        <ul style="margin: 0.5rem 0 1rem 1.5rem; color: var(--pa-muted);">
          <li>Интерпретируемый: код выполняется построчно без компиляции</li>
          <li>Динамическая типизация: тип определяется во время выполнения</li>
          <li>Автоматическое управление памятью: встроенный сборщик мусора</li>
          <li>Мультипарадигменность: ООП, функциональный, процедурный стили</li>
          <li>Кроссплатформенность: работает на Windows, macOS, Linux</li>
        </ul>`,
        tags: ["Python", "Основы"]
      },
      {
        id: 2,
        topic: "basics",
        title: "Какие основные типы данных существуют в Python?",
        answer: `<p><strong>Python предоставляет несколько встроенных типов данных:</strong></p>
        <p><strong>Числовые типы:</strong></p>
        <div class="code-block">int — целые числа: 42, -7, 1_000_000
float — числа с плавающей точкой: 3.14, -0.5
complex — комплексные числа: 3+4j</div>
        <p><strong>Текстовый тип:</strong> str (строка символов)</p>
        <p><strong>Логический тип:</strong> bool (True или False)</p>
        <p><strong>Специальный тип:</strong> NoneType (значение None)</p>`,
        tags: ["Типы данных", "Основы"]
      },
      {
        id: 3,
        topic: "basics",
        title: "В чём разница между списком и кортежем?",
        answer: `<p><strong>Список (list):</strong></p>
        <ul style="margin: 0.5rem 0 1rem 1.5rem; color: var(--pa-muted);">
          <li>Изменяемый: можно добавлять, удалять, изменять элементы</li>
          <li>Создаётся с помощью квадратных скобок []</li>
          <li>Занимает больше памяти из-за возможности изменения размера</li>
        </ul>
        <p><strong>Кортеж (tuple):</strong></p>
        <ul style="margin: 0.5rem 0 1rem 1.5rem; color: var(--pa-muted);">
          <li>Неизменяемый: после создания нельзя изменить</li>
          <li>Создаётся с помощью круглых скобок ()</li>
          <li>Работает быстрее и занимает меньше памяти</li>
          <li>Может использоваться как ключ словаря</li>
        </ul>`,
        tags: ["Коллекции", "Основы"]
      },
      {
        id: 4,
        topic: "functions",
        title: "Что такое функция в Python и как её определить?",
        answer: `<p><strong>Функция</strong> — это именованный блок кода, который можно вызывать многократно. Функции помогают избежать дублирования и делают код более читаемым.</p>
        <p><strong>Определение и вызов:</strong></p>
        <div class="code-block">def greet(name):
    return f"Привет, {name}!"

message = greet("Анна")
print(message)  # Привет, Анна!</div>
        <p><strong>Параметры и аргументы:</strong></p>
        <div class="code-block"># Значения по умолчанию
def power(base, exponent=2):
    return base ** exponent

power(3)     # 9
power(3, 3)  # 27</div>`,
        tags: ["Функции", "Основы"]
      },
      {
        id: 5,
        topic: "functions",
        title: "Что такое *args и **kwargs?",
        answer: `<p><strong>*args — произвольное число позиционных аргументов:</strong></p>
        <p>Собирает все лишние позиционные аргументы в кортеж:</p>
        <div class="code-block">def total(*args):
    return sum(args)

total(1, 2, 3)      # 6
total(10, 20)        # 30</div>
        <p><strong>**kwargs — произвольное число именованных аргументов:</strong></p>
        <p>Собирает все лишние именованные аргументы в словарь:</p>
        <div class="code-block">def build_profile(**kwargs):
    return kwargs

build_profile(name="Анна", age=25, city="Москва")
# {'name': 'Анна', 'age': 25, 'city': 'Москва'}</div>`,
        tags: ["Функции", "Advanced"]
      },
      {
        id: 6,
        topic: "oop",
        title: "Что такое классы и объекты в Python?",
        answer: `<p><strong>Класс</strong> — это шаблон (чертёж) для создания объектов. <strong>Объект</strong> — это конкретный экземпляр класса.</p>
        <div class="code-block">class Dog:
    species = "Canis familiaris"

    def __init__(self, name, age):
        self.name = name
        self.age = age

    def bark(self):
        return f"{self.name} говорит: Гав!"</div>
        <p><strong>Создание объектов:</strong></p>
        <div class="code-block">dog1 = Dog("Бобик", 3)
dog2 = Dog("Шарик", 5)

print(dog1.name)      # Бобик
print(dog2.bark())    # Шарик говорит: Гав!</div>`,
        tags: ["ООП", "Классы"]
      },
      {
        id: 7,
        topic: "oop",
        title: "Что такое наследование и как оно работает в Python?",
        answer: `<p><strong>Наследование</strong> — это механизм ООП, при котором дочерний класс получает атрибуты и методы родительского класса.</p>
        <div class="code-block">class Animal:
    def __init__(self, name):
        self.name = name

    def speak(self):
        return f"{self.name} издаёт звук"

class Dog(Animal):
    def speak(self):
        return f"{self.name} говорит: Гав!"

dog = Dog("Бобик")
print(dog.speak())  # Бобик говорит: Гав!</div>
        <p><strong>super() — вызов родительского метода:</strong></p>
        <div class="code-block">class Dog(Animal):
    def __init__(self, name, breed):
        super().__init__(name)  # Вызов __init__ родителя
        self.breed = breed</div>`,
        tags: ["ООП", "Наследование"]
      },
      {
        id: 8,
        topic: "oop",
        title: "Что такое инкапсуляция в Python?",
        answer: `<p><strong>Инкапсуляция</strong> — это принцип ООП, при котором внутренние данные объекта скрываются от прямого доступа извне.</p>
        <p><strong>Конвенции именования:</strong></p>
        <ul style="margin: 0.5rem 0 1rem 1.5rem; color: var(--pa-muted);">
          <li><strong>name</strong> — публичный атрибут</li>
          <li><strong>_name</strong> — «защищённый» по конвенции</li>
          <li><strong>__name</strong> — «приватный» (name mangling)</li>
        </ul>
        <div class="code-block">class BankAccount:
    def __init__(self, balance):
        self.__balance = balance

    def get_balance(self):
        return self.__balance

account = BankAccount(1000)
print(account.get_balance())  # 1000</div>`,
        tags: ["ООП", "Инкапсуляция"]
      },
      {
        id: 9,
        topic: "basics",
        title: "Чем отличаются set и frozenset?",
        answer: `<p><strong>set (множество):</strong> Изменяемая неупорядоченная коллекция уникальных элементов.</p>
        <div class="code-block">colors = {"красный", "зелёный", "синий"}
colors.add("жёлтый")
colors.discard("красный")</div>
        <p><strong>frozenset (замороженное множество):</strong> Неизменяемая версия множества.</p>
        <div class="code-block">immutable_set = frozenset([1, 2, 3])
# frozenset(_set.add(4)  # AttributeError</div>`,
        tags: ["Коллекции", "Основы"]
      },
      {
        id: 10,
        topic: "basics",
        title: "Что такое словарь и как он работает?",
        answer: `<p><strong>Словарь</strong> — это изменяемая коллекция пар «ключ — значение», реализованная на основе хеш-таблицы.</p>
        <div class="code-block">user = {
    "name": "Анна",
    "age": 25,
    "city": "Москва"
}

user["name"]              # Доступ по ключу
user.get("email", "—")    # Безопасный доступ
user.keys()               # Все ключи
user.values()             # Все значения</div>`,
        tags: ["Словари", "Основы"]
      },
      {
        id: 11,
        topic: "basics",
        title: "Что такое изменяемые и неизменяемые типы данных?",
        answer: `<p><strong>Неизменяемые типы:</strong> int, float, bool, str, tuple, frozenset</p>
        <p><strong>Изменяемые типы:</strong> list, dict, set</p>
        <p>При «изменении» неизменяемых типов создаётся новый объект. Изменяемые типы изменяются «на месте».</p>`,
        tags: ["Типы данных", "Основы"]
      },
      {
        id: 12,
        topic: "basics",
        title: "Как работает индексация и срезы в Python?",
        answer: `<p><strong>Индексация:</strong> Элементы нумеруются начиная с 0. Отрицательные индексы считаются с конца.</p>
        <div class="code-block">text = "Python"
text[0]    # 'P'
text[-1]   # 'n'</div>
        <p><strong>Срезы:</strong> Синтаксис [start:stop:step]</p>
        <div class="code-block">nums = [0, 1, 2, 3, 4, 5]
nums[2:5]     # [2, 3, 4]
nums[:3]      # [0, 1, 2]
nums[::2]     # [0, 2, 4]
nums[::-1]    # [5, 4, 3, 2, 1, 0]</div>`,
        tags: ["Индексация", "Основы"]
      },
      {
        id: 13,
        topic: "basics",
        title: "Что такое f-строки и чем они отличаются от других способов форматирования?",
        answer: `<p><strong>f-строки</strong> — самый читаемый и быстрый способ форматирования (Python 3.6+):</p>
        <div class="code-block">name = "Анна"
age = 25
print(f"Привет, {name}! Тебе {age} лет.")</div>
        <p><strong>Метод .format():</strong></p>
        <div class="code-block">print("Привет, {}! Тебе {} лет.".format(name, age))</div>
        <p><strong>Оператор %:</strong> Устаревший подход</p>
        <div class="code-block">print("Привет, %s! Тебе %d лет." % (name, age))</div>`,
        tags: ["Форматирование", "Основы"]
      },
      {
        id: 14,
        topic: "basics",
        title: "Как работают условные конструкции if / elif / else?",
        answer: `<p>Условные конструкции позволяют выполнять разные блоки кода в зависимости от условия.</p>
        <div class="code-block">age = 18

if age < 13:
    print("Ребёнок")
elif age < 18:
    print("Подросток")
else:
    print("Взрослый")</div>
        <p><strong>Тернарный оператор:</strong></p>
        <div class="code-block">status = "совершеннолетний" if age >= 18 else "несовершеннолетний"</div>`,
        tags: ["Условия", "Основы"]
      },
      {
        id: 15,
        topic: "basics",
        title: "Какие циклы существуют в Python и чем они отличаются?",
        answer: `<p><strong>Цикл for:</strong> Перебирает элементы итерируемого объекта</p>
        <div class="code-block">for i in range(5):
    print(i)  # 0, 1, 2, 3, 4</div>
        <p><strong>Цикл while:</strong> Выполняется пока условие истинно</p>
        <div class="code-block">count = 0
while count < 3:
    print(count)
    count += 1</div>
        <p><strong>Управляющие операторы:</strong> break, continue</p>`,
        tags: ["Циклы", "Основы"]
      },
      {
        id: 16,
        topic: "functions",
        title: "Что такое функция в Python и как её определить?",
        answer: `<p><strong>Функция</strong> — это именованный блок кода, который можно вызывать многократно.</p>
        <div class="code-block">def greet(name):
    return f"Привет, {name}!"

message = greet("Анна")
print(message)  # Привет, Анна!</div>
        <p><strong>Параметры по умолчанию:</strong></p>
        <div class="code-block">def power(base, exponent=2):
    return base ** exponent

power(3)     # 9
power(3, 3)  # 27</div>`,
        tags: ["Функции", "Основы"]
      },
      {
        id: 17,
        topic: "functions",
        title: "Что такое *args и **kwargs?",
        answer: `<p><strong>*args</strong> — собирает все лишние позиционные аргументы в кортеж:</p>
        <div class="code-block">def total(*args):
    return sum(args)

total(1, 2, 3)      # 6
total(10, 20)       # 30</div>
        <p><strong>**kwargs</strong> — собирает все лишние именованные аргументы в словарь:</p>
        <div class="code-block">def build_profile(**kwargs):
    return kwargs

build_profile(name="Анна", age=25, city="Москва")
# {'name': 'Анна', 'age': 25, 'city': 'Москва'}</div>`,
        tags: ["Функции", "Advanced"]
      },
      {
        id: 18,
        topic: "functions",
        title: "Что такое анонимная функция (lambda)?",
        answer: `<p><strong>Lambda</strong> — это анонимная (безымянная) функция в одну строку.</p>
        <div class="code-block"># Обычная функция
def square(x):
    return x ** 2

# Эквивалентная lambda
square = lambda x: x ** 2
square(5)  # 25</div>
        <p><strong>Использование с sorted и map:</strong></p>
        <div class="code-block">numbers = [1, 2, 3, 4, 5]
squares = list(map(lambda x: x ** 2, numbers))
# [1, 4, 9, 16, 25]</div>`,
        tags: ["Функции", "Advanced"]
      },
      {
        id: 19,
        topic: "basics",
        title: "Что такое области видимости переменных (LEGB)?",
        answer: `<p><strong>Правило LEGB:</strong></p>
        <ul style="margin: 0.5rem 0 1rem 1.5rem; color: var(--pa-muted);">
          <li><strong>L</strong> — Local: переменные внутри текущей функции</li>
          <li><strong>E</strong> — Enclosing: переменные во внешней функции</li>
          <li><strong>G</strong> — Global: переменные на уровне модуля</li>
          <li><strong>B</strong> — Built-in: встроенные имена Python</li>
        </ul>
        <div class="code-block">x = "глобальная"

def outer():
    x = "внешняя"
    def inner():
        x = "локальная"
        print(x)  # "локальная"
    inner()

outer()</div>`,
        tags: ["Областипомимодимости", "Основы"]
      },
      {
        id: 20,
        topic: "basics",
        title: "Что такое генератор списков (list comprehension)?",
        answer: `<p><strong>Генератор списков</strong> — это краткий способ создания нового списка в одну строку.</p>
        <div class="code-block"># Квадраты чисел
squares = [x ** 2 for x in range(6)]
# [0, 1, 4, 9, 16, 25]

# С условием
evens = [x for x in range(10) if x % 2 == 0]
# [0, 2, 4, 6, 8]</div>
        <p><strong>Аналоги для других типов:</strong></p>
        <div class="code-block">squares_dict = {x: x ** 2 for x in range(5)}
unique_lengths = {len(word) for word in ["кот", "собака"]}</div>`,
        tags: ["Генераторы", "Основы"]
      },
      {
        id: 21,
        topic: "basics",
        title: "Что такое генераторы и чем они отличаются от списков?",
        answer: `<p><strong>Генератор</strong> — это функция, которая возвращает элементы по одному через yield.</p>
        <div class="code-block">def count_up_to(n):
    i = 1
    while i <= n:
        yield i
        i += 1

for num in count_up_to(5):
    print(num)  # 1, 2, 3, 4, 5</div>
        <p><strong>Ключевые отличия:</strong></p>
        <ul style="margin: 0.5rem 0 1rem 1.5rem; color: var(--pa-muted);">
          <li>Память: генератор хранит только текущий элемент</li>
          <li>Одноразовость: генератор можно пройти только один раз</li>
          <li>Ленивость: элементы вычисляются по запросу</li>
        </ul>`,
        tags: ["Генераторы", "Advanced"]
      },
      {
        id: 22,
        topic: "functions",
        title: "Как работают встроенные функции map, filter и zip?",
        answer: `<p><strong>map</strong> — применяет функцию к каждому элементу:</p>
        <div class="code-block">numbers = [1, 2, 3, 4, 5]
squares = list(map(lambda x: x ** 2, numbers))
# [1, 4, 9, 16, 25]</div>
        <p><strong>filter</strong> — отбирает элементы по условию:</p>
        <div class="code-block">evens = list(filter(lambda x: x % 2 == 0, numbers))
# [2, 4]</div>
        <p><strong>zip</strong> — объединяет несколько коллекций:</p>
        <div class="code-block">names = ["Анна", "Борис"]
ages = [25, 30]
pairs = list(zip(names, ages))
# [('Анна', 25), ('Борис', 30)]</div>`,
        tags: ["Встроенные функции", "Advanced"]
      },
      {
        id: 23,
        topic: "basics",
        title: "Что такое распаковка в Python?",
        answer: `<p><strong>Множественное присваивание:</strong></p>
        <div class="code-block">a, b, c = [1, 2, 3]
print(a, b, c)  # 1 2 3</div>
        <p><strong>Распаковка с * (звёздочкой):</strong></p>
        <div class="code-block">first, *rest = [1, 2, 3, 4, 5]
print(first)  # 1
print(rest)   # [2, 3, 4, 5]</div>
        <p><strong>Распаковка в вызовах функций:</strong></p>
        <div class="code-block">data = ["Анна", 25, "Москва"]
greet(*data)  # Распаковка списка</div>`,
        tags: ["Распаковка", "Основы"]
      },
      {
        id: 24,
        topic: "basics",
        title: "Как работает обработка исключений в Python?",
        answer: `<p><strong>Синтаксис try/except:</strong></p>
        <div class="code-block">try:
    result = 10 / 0
except ZeroDivisionError:
    print("Деление на ноль!")</div>
        <p><strong>Полная конструкция try/except/else/finally:</strong></p>
        <div class="code-block">try:
    number = int(input("Введите число: "))
except ValueError:
    print("Это не число!")
else:
    print(f"Вы ввели: {number}")
finally:
    print("Завершение работы")</div>`,
        tags: ["Исключения", "Основы"]
      },
      {
        id: 25,
        topic: "oop",
        title: "Что такое классы и объекты в Python?",
        answer: `<p><strong>Класс</strong> — это шаблон (чертёж) для создания объектов. <strong>Объект</strong> — это конкретный экземпляр класса.</p>
        <div class="code-block">class Dog:
    def __init__(self, name, age):
        self.name = name
        self.age = age

    def bark(self):
        return f"{self.name} говорит: Гав!"

dog = Dog("Бобик", 3)
print(dog.name)      # Бобик
print(dog.bark())    # Бобик говорит: Гав!</div>`,
        tags: ["ООП", "Классы"]
      },
      {
        id: 26,
        topic: "oop",
        title: "Что такое наследование и как оно работает?",
        answer: `<p><strong>Наследование</strong> — это механизм ООП, при котором дочерний класс получает атрибуты и методы родительского.</p>
        <div class="code-block">class Animal:
    def speak(self):
        return f"{self.name} издаёт звук"

class Dog(Animal):
    def speak(self):
        return f"{self.name} говорит: Гав!"

dog = Dog("Бобик")
print(dog.speak())  # Бобик говорит: Гав!</div>
        <p><strong>super() — вызов родительского метода:</strong></p>
        <div class="code-block">class Dog(Animal):
    def __init__(self, name, breed):
        super().__init__(name)
        self.breed = breed</div>`,
        tags: ["ООП", "Наследование"]
      },
      {
        id: 27,
        topic: "oop",
        title: "Что такое полиморфизм в Python?",
        answer: `<p><strong>Полиморфизм</strong> — это способность объектов разных классов реагировать на одинаковый вызов по-разному.</p>
        <div class="code-block">class Cat:
    def speak(self):
        return "Мяу!"

class Dog:
    def speak(self):
        return "Гав!"

# Одинаковый интерфейс, разное поведение
animals = [Cat(), Dog()]
for animal in animals:
    print(animal.speak())</div>
        <p><strong>Утиная типизация:</strong> Если это выглядит как утка и крякает как утка — значит, это утка. Python не проверяет тип — важно наличие метода.</p>`,
        tags: ["ООП", "Полиморфизм"]
      },
      {
        id: 28,
        topic: "oop",
        title: "Что такое статические методы и методы класса?",
        answer: `<p><strong>@classmethod</strong> — получает ссылку на класс (cls):</p>
        <div class="code-block">class User:
    @classmethod
    def from_string(cls, data):
        name, age = data.split(",")
        return cls(name, int(age))</div>
        <p><strong>@staticmethod</strong> — не получает ни self, ни cls:</p>
        <div class="code-block">class MathUtils:
    @staticmethod
    def is_even(n):
        return n % 2 == 0

print(MathUtils.is_even(4))  # True</div>`,
        tags: ["ООП", "Методы"]
      },
      {
        id: 29,
        topic: "oop",
        title: "Что такое магические методы?",
        answer: `<p><strong>Магические методы</strong> (dunder methods) — это специальные методы, которые определяют поведение при стандартных операциях.</p>
        <div class="code-block">class Product:
    def __init__(self, name, price):
        self.name = name
        self.price = price

    def __str__(self):
        return f"{self.name}: {self.price} руб."

    def __repr__(self):
        return f"Product('{self.name}', {self.price})"</div>
        <p><strong>Другие магические методы:</strong> __len__, __getitem__, __contains__, __add__, __call__</p>`,
        tags: ["ООП", "Магические методы"]
      },
      {
        id: 30,
        topic: "functions",
        title: "Что такое декораторы и как они работают?",
        answer: `<p><strong>Декоратор</strong> — это функция, которая принимает другую функцию и расширяет её поведение.</p>
        <div class="code-block">def log_call(func):
    def wrapper(*args, **kwargs):
        print(f"Вызов функции: {func.__name__}")
        return func(*args, **kwargs)
    return wrapper

@log_call
def add(a, b):
    return a + b

add(3, 5)  # Вызов функции: add</div>
        <p><strong>@wraps</strong> сохраняет метаданные оригинальной функции:</p>
        <div class="code-block">from functools import wraps
@wraps(func)</div>`,
        tags: ["Функции", "Advanced"]
      },
      {
        id: 31,
        topic: "oop",
        title: "Что такое абстрактные классы и зачем они нужны?",
        answer: `<p><strong>Абстрактный класс</strong> — это класс, который нельзя создать напрямую. Он задаёт интерфейс для дочерних классов.</p>
        <div class="code-block">from abc import ABC, abstractmethod

class Shape(ABC):
    @abstractmethod
    def area(self):
        pass

# shape = Shape()  # TypeError</div>
        <p><strong>Реализация абстрактного класса:</strong></p>
        <div class="code-block">class Rectangle(Shape):
    def __init__(self, width, height):
        self.width = width
        self.height = height

    def area(self):
        return self.width * self.height</div>`,
        tags: ["ООП", "Абстракция"]
      },
      {
        id: 32,
        topic: "basics",
        title: "Как работает импорт модулей в Python?",
        answer: `<p><strong>Способы импорта:</strong></p>
        <div class="code-block"># Импорт всего модуля
import math
print(math.sqrt(16))  # 4.0

# Импорт конкретных объектов
from math import sqrt, pi
print(sqrt(16))  # 4.0

# Импорт с псевдонимом
import datetime as dt</div>
        <p><strong>__name__ == "__main__":</strong> Позволяет отличить прямой запуск от импорта</p>
        <div class="code-block">if __name__ == "__main__":
    main()</div>`,
        tags: ["Модули", "Основы"]
      },
      {
        id: 33,
        topic: "basics",
        title: "Что такое виртуальное окружение и зачем оно нужно?",
        answer: `<p><strong>Виртуальное окружение</strong> — это изолированная среда Python для конкретного проекта.</p>
        <p><strong>Зачем нужно:</strong> Разные проекты могут требовать разные версии библиотек.</p>
        <div class="code-block"># Создание
python -m venv venv

# Активация (macOS/Linux)
source venv/bin/activate

# Управление пакетами
pip install requests==2.31.0
pip freeze > requirements.txt</div>`,
        tags: ["Окружение", "Инструменты"]
      },
      {
        id: 34,
        topic: "basics",
        title: "Как работать с JSON в Python?",
        answer: `<p><strong>Основные функции модуля json:</strong></p>
        <div class="code-block">import json

# Сериализация (Python → JSON)
data = {"name": "Анна", "age": 25}
json_string = json.dumps(data, ensure_ascii=False)

# Десериализация (JSON → Python)
parsed = json.loads(json_string)

# Работа с файлами
with open("data.json", "w") as f:
    json.dump(data, f)</div>`,
        tags: ["JSON", "Инструменты"]
      },
      {
        id: 35,
        topic: "basics",
        title: "Что такое аннотации типов в Python?",
        answer: `<p><strong>Аннотации типов</strong> — это способ указать ожидаемые типы аргументов и возвращаемых значений.</p>
        <div class="code-block">def greet(name: str) -> str:
    return f"Привет, {name}!"

age: int = 25
price: float = 19.99

# Python 3.9+
def process(items: list[str]) -> dict[str, int]:
    return {item: len(item) for item in items}</div>
        <p><strong>Важно:</strong> Аннотации — это подсказки, а не ограничения. Python не проверяет типы во время выполнения.</p>`,
        tags: ["Типизация", "Advanced"]
      },
      {
        id: 36,
        topic: "basics",
        title: "Чем отличается глубокое копирование от поверхностного?",
        answer: `<p><strong>Поверхностное копирование:</strong> Создаёт новый объект, но вложенные объекты не копируются.</p>
        <div class="code-block">import copy
original = [[1, 2, 3], [4, 5, 6]]
shallow = copy.copy(original)
shallow[0][0] = 999
print(original[0][0])  # 999 — изменился оригинал!</div>
        <p><strong>Глубокое копирование:</strong> Создаёт полностью независимую копию.</p>
        <div class="code-block">deep = copy.deepcopy(original)
deep[0][0] = 999
print(original[0][0])  # 1 — оригинал не изменился</div>`,
        tags: ["Копирование", "Advanced"]
      },
      {
        id: 37,
        topic: "basics",
        title: "Что такое итераторы и протокол итерации?",
        answer: `<p><strong>Итератор</strong> — это объект с методами __iter__() и __next__().</p>
        <div class="code-block">class Countdown:
    def __init__(self, start):
        self.current = start

    def __iter__(self):
        return self

    def __next__(self):
        if self.current <= 0:
            raise StopIteration
        self.current -= 1
        return self.current</div>
        <p>Цикл for работает так: вызывает iter() для получения итератора, потом многократно вызывает next().</p>`,
        tags: ["Итераторы", "Advanced"]
      },
      {
        id: 38,
        topic: "basics",
        title: "В чём разница между is и ==?",
        answer: `<p><strong>== (сравнение по значению)</strong> — проверяет равенство значений:</p>
        <div class="code-block">a = [1, 2, 3]
b = [1, 2, 3]
print(a == b)  # True</div>
        <p><strong>is (сравнение по идентичности)</strong> — проверяет одинаковость объектов в памяти:</p>
        <div class="code-block">print(a is b)  # False — разные объекты
c = a
print(a is c)  # True — один объект</div>
        <p><strong>Правило:</strong> Используйте is только для сравнения с None.</p>`,
        tags: ["Сравнение", "Основы"]
      },
      {
        id: 39,
        topic: "basics",
        title: "Что такое контекстный менеджер и оператор with?",
        answer: `<p><strong>Контекстный менеджер</strong> — это объект, который автоматически выполняет действия при входе в блок и при выходе.</p>
        <div class="code-block"># Примеры: работа с файлами
with open("data.txt", "r") as f:
    content = f.read()
# Файл автоматически закрыт</div>
        <p><strong>Методы контекстного менеджера:</strong></p>
        <div class="code-block">class MyContext:
    def __enter__(self):
        # Входит в блок with
        return self

    def __exit__(self, exc_type, exc_val, exc_tb):
        # Выходит из блока with
        return False</div>`,
        tags: ["Контекст", "Advanced"]
      },
      {
        id: 40,
        topic: "basics",
        title: "Чем отличается многопоточность от многопроцессности?",
        answer: `<p><strong>Многопоточность (threading):</strong> Потоки работают в одном процессе, разделяют общую память.</p>
        <div class="code-block">import threading
def download(url):
    print(f"Скачиваю {url}")

for url in urls:
    t = threading.Thread(target=download, args=(url,))
    t.start()</div>
        <p><strong>GIL (Global Interpreter Lock):</strong> В CPython только один поток может выполнять Python-код одновременно.</p>
        <p><strong>Многопроцессность (multiprocessing):</strong> Каждый процесс имеет собственный интерпретатор и память. CPU-задачи ускоряются.</p>
        <p><strong>Когда что использовать:</strong> threading для I/O-задач (сеть, файлы), multiprocessing для CPU-задач (вычисления).</p>`,
        tags: ["Многопоточность", "Advanced"]
      }
    ];
    @endif

    const trainingLearnedKey = 'interview_learned';
    const trainingRepeatLaterKey = 'interview_repeat_later';

    // Training mode state
    let trainingQuestions = [...questions];
    let currentTrainingIndex = 0;
    let learned = new Set();
    let repeatLaterQuestions = new Set();

    function loadTrainingState() {
      try {
        const savedLearned = localStorage.getItem(trainingLearnedKey);
        const savedRepeatLater = localStorage.getItem(trainingRepeatLaterKey);
        learned = savedLearned ? new Set(JSON.parse(savedLearned)) : new Set();
        repeatLaterQuestions = savedRepeatLater ? new Set(JSON.parse(savedRepeatLater)) : new Set();
      } catch (error) {
        learned = new Set();
        repeatLaterQuestions = new Set();
      }
    }

    function saveTrainingState() {
      localStorage.setItem(trainingLearnedKey, JSON.stringify(Array.from(learned)));
      localStorage.setItem(trainingRepeatLaterKey, JSON.stringify(Array.from(repeatLaterQuestions)));
    }

    function updateTrainingSummary() {
      const summary = document.getElementById('training-progress-summary');
      if (summary) {
        summary.textContent = interviewI18n.summary
          .replace(':learned', String(learned.size))
          .replace(':total', String(trainingQuestions.length));
      }
    }

    function startTrainingMode() {
      loadTrainingState();
      currentTrainingIndex = 0;
      document.getElementById('training-mode').classList.add('active');
      document.body.style.overflow = 'hidden';
      updateTrainingDisplay();
    }

    function exitTrainingMode() {
      document.getElementById('training-mode').classList.remove('active');
      document.body.style.overflow = 'auto';
    }

    function updateTrainingDisplay() {
      const q = trainingQuestions[currentTrainingIndex];
      const remaining = trainingQuestions.length - learned.size;
      document.getElementById('training-question-num').textContent = interviewI18n.questionNumber
        .replace(':id', String(q.id));
      document.getElementById('training-question-title').textContent = q.title;
      document.getElementById('training-answer').innerHTML = q.answer;
      document.getElementById('training-counter').textContent = interviewI18n.counter
        .replace(':current', String(currentTrainingIndex + 1))
        .replace(':total', String(trainingQuestions.length))
        .replace(':remaining', String(remaining));
      document.getElementById('training-progress-note').textContent = interviewI18n.progressNote
        .replace(':learned', String(learned.size))
        .replace(':repeat', String(repeatLaterQuestions.size));
      document.getElementById('training-footer-meta').textContent = interviewI18n.footerMeta
        .replace(':learned', String(learned.size))
        .replace(':repeat', String(repeatLaterQuestions.size));
      document.getElementById('training-status-pill').textContent = interviewI18n.statusPill
        .replace(':count', String(learned.size));
      document.getElementById('prev-btn').disabled = currentTrainingIndex === 0;
      document.getElementById('next-btn').disabled = currentTrainingIndex === trainingQuestions.length - 1;
      updateTrainingSummary();
    }

    function nextQuestion() {
      if (currentTrainingIndex < trainingQuestions.length - 1) {
        currentTrainingIndex++;
        updateTrainingDisplay();
      }
    }

    function prevQuestion() {
      if (currentTrainingIndex > 0) {
        currentTrainingIndex--;
        updateTrainingDisplay();
      }
    }

    function markAsLearned() {
      const q = trainingQuestions[currentTrainingIndex];
      learned.add(q.id);
      repeatLaterQuestions.delete(q.id);
      saveTrainingState();
      if (currentTrainingIndex < trainingQuestions.length - 1) {
        nextQuestion();
      } else {
        alert(interviewI18n.learnedAlert
          .replace(':learned', String(learned.size))
          .replace(':total', String(trainingQuestions.length)));
        exitTrainingMode();
      }
    }

    function repeatLater() {
      const q = trainingQuestions[currentTrainingIndex];
      repeatLaterQuestions.add(q.id);
      learned.delete(q.id);
      saveTrainingState();
      if (currentTrainingIndex < trainingQuestions.length - 1) {
        nextQuestion();
      } else {
        alert(interviewI18n.finishedAlert
          .replace(':learned', String(learned.size))
          .replace(':repeat', String(repeatLaterQuestions.size)));
        exitTrainingMode();
      }
    }

    function resetTrainingProgress() {
      loadTrainingState();

      if (!learned.size && !repeatLaterQuestions.size) {
        alert(interviewI18n.emptyReset);
        return;
      }

      if (!confirm(interviewI18n.resetConfirm)) {
        return;
      }

      learned.clear();
      repeatLaterQuestions.clear();
      localStorage.removeItem(trainingLearnedKey);
      localStorage.removeItem(trainingRepeatLaterKey);
      currentTrainingIndex = 0;
      updateTrainingSummary();

      if (document.getElementById('training-mode').classList.contains('active')) {
        updateTrainingDisplay();
      }
    }

    let currentTopic = 'all';

    function renderQuestions(topic) {
      const container = document.getElementById('questions-container');
      const filtered = topic === 'all' ? questions : questions.filter(q => q.topic === topic);
      
      container.innerHTML = filtered.map((q, idx) => `
        <div class="question-card" data-question-id="${q.id}">
          <div class="question-header" onclick="toggleQuestion(this)">
            <div class="question-title">
              <div class="question-num">${q.id}</div>
              <div>
                <div class="question-text">${q.title}</div>
                <div class="tags">
                  ${q.tags.map(tag => `<span class="tag">${tag}</span>`).join('')}
                </div>
              </div>
            </div>
            <div class="toggle-icon">▼</div>
          </div>
          <div class="question-content">
            <div class="answer">${q.answer}</div>
          </div>
        </div>
      `).join('');
    }

    function toggleQuestion(headerEl) {
      headerEl.classList.toggle('active');
      headerEl.nextElementSibling.classList.toggle('active');
    }

    document.querySelectorAll('.tab-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        e.target.classList.add('active');
        currentTopic = e.target.dataset.topic;
        renderQuestions(currentTopic);
      });
    });

    // Initialize
    loadTrainingState();
    updateTrainingSummary();
    renderQuestions('all');

    const themeToggles = document.querySelectorAll('[data-theme-toggle]');

    themeToggles.forEach(function(toggle) {
      toggle.addEventListener('click', function() {
        const isDark = document.body.classList.toggle('theme-dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        updateThemeIcons(isDark);
      });
    });

    // Initialize theme from localStorage
    const savedTheme = localStorage.getItem('theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const initialDark = savedTheme === 'dark' || (!savedTheme && prefersDark);
    if (initialDark) {
      document.body.classList.add('theme-dark');
      updateThemeIcons(true);
    }

    function updateThemeIcons(isDark) {
      document.querySelectorAll('[data-icon-sun]').forEach(function(sun) {
        sun.style.display = isDark ? 'none' : 'inline';
      });

      document.querySelectorAll('[data-icon-moon]').forEach(function(moon) {
        moon.style.display = isDark ? 'inline' : 'none';
      });

      document.querySelectorAll('[data-theme-toggle]').forEach(function(toggle) {
        toggle.setAttribute('title', interviewI18n.themeToggle);
        toggle.setAttribute('aria-label', interviewI18n.themeToggle);
      });
    }

    // Dropdown menu
    document.querySelectorAll('.pa-more').forEach(more => {
      const toggle = more.querySelector('.pa-more-toggle');
      if (toggle) {
        toggle.addEventListener('click', (e) => {
          e.stopPropagation();
          const expanded = toggle.getAttribute('aria-expanded') === 'true';
          toggle.setAttribute('aria-expanded', !expanded);
        });
      }
    });

    document.addEventListener('click', () => {
      document.querySelectorAll('.pa-more-toggle').forEach(toggle => {
        toggle.setAttribute('aria-expanded', 'false');
      });
    });
  </script>
  @include('partials.public-animations-script')
</body>
</html>