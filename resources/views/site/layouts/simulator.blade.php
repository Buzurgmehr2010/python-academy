  @php
  $currentLocale = app()->getLocale();
  $translatedTasks = \Illuminate\Support\Facades\Lang::hasForLocale('simulator.tasks', $currentLocale)
      ? trans('simulator.tasks', [], $currentLocale)
      : [];

  if (! is_array($translatedTasks)) {
      $translatedTasks = [];
  }

  $simulatorI18n = [
      'emptyState' => __('Не найдено ни одной подходящей задачи.'),
      'interviewTask' => __('Задача с собеседования'),
      'practiceTask' => __('Практическое упражнение'),
      'taskLabel' => __('Задание #:id'),
      'difficulty' => [
          'easy' => __('Лёгкая'),
          'medium' => __('Средняя'),
          'hard' => __('Сложная'),
      ],
      'difficultyPlural' => [
          'easy' => __('Лёгкие'),
          'medium' => __('Средние'),
          'hard' => __('Сложные'),
      ],
      'companyMore' => __('Показать ещё'),
      'companyLess' => __('Скрыть'),
      'themeTitleDark' => __('Тёмная тема'),
      'themeTitleLight' => __('Светлая тема'),
      'themeAriaDark' => __('Включена тёмная тема'),
      'themeAriaLight' => __('Включена светлая тема'),
      'categories' => [
          'Строки' => __('Строки'),
          'Множества' => __('Множества'),
          'Массивы' => __('Массивы'),
          'Словари' => __('Словари'),
          'Алгоритмы' => __('Алгоритмы'),
          'Стек' => __('Стек'),
          'Хеш-таблицы' => __('Хеш-таблицы'),
          'Поиск' => __('Поиск'),
          'Динамика' => __('Динамика'),
          'Матрицы' => __('Матрицы'),
          'Heap' => __('Heap'),
          'Очереди' => __('Очереди'),
          'Рекурсия' => __('Рекурсия'),
          'Графы' => __('Графы'),
          'BFS' => __('BFS'),
          'Списки' => __('Списки'),
          'Функции' => __('Функции'),
          'Интервалы' => __('Интервалы'),
          'Дизайн' => __('Дизайн'),
      ],
      'resetProgress' => __('Сбросить прогресс'),
      'resetConfirm' => __('Сбросить весь прогресс заданий? Это действие нельзя отменить.'),
      'resetDone' => __('✅ Прогресс сброшен!'),
      'completedTitle' => __('Курс завершен!'),
      'completedBody' => __('Вы выполнили все задания тренажёра. Ваш сертификат готов!'),
      'getCertificate' => __('Получить сертификат'),
  ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ __('Интерактивный тренажёр по Python — Python Academy') }}</title>
  <meta name="description" content="{{ __('Бесплатный интерактивный онлайн тренажёр с упражнениями для оттачивания навыков работы с Python.') }}">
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
      --pa-success: #1da36e;
      --pa-warning: #ee8c33;
      --pa-danger: #df5d67;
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

    html { scroll-behavior: smooth; }
    body {
      font-family: "Manrope", "Roboto", sans-serif; color: var(--pa-text);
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
    h1, h2, h3, h4, h5, h6 { margin: 0; font-family: "Fjalla One", sans-serif; color: var(--pa-text); letter-spacing: 0.02em; }
    a { color: inherit; text-decoration: none; }
    .pa-shell { max-width: 1180px; }
    .pa-shell-nav { max-width: 1280px; padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
    .pa-navbar {
      padding: 1rem 0; border-bottom: 1px solid rgba(221, 230, 255, 0.85);
      background: rgba(252, 253, 255, 0.92); backdrop-filter: blur(16px);
    }
    body.theme-dark .pa-navbar { background: rgba(17, 25, 47, 0.9); border-bottom-color: rgba(43, 61, 104, 0.9); }
    .pa-brand { display: inline-flex; align-items: center; gap: 0.8rem; }
    .pa-nav-left { display: flex; align-items: center; gap: 1.25rem; flex-wrap: wrap; }
    .pa-brand img { width: 44px; height: 44px; object-fit: contain; }
    .theme-logo-dark { display: none; }
    body.theme-dark .theme-logo-light { display: none; }
    body.theme-dark .theme-logo-dark { display: inline-block; }
    .pa-brand-mark { display: flex; flex-direction: column; line-height: 1; }
    .pa-brand-mark strong { font-size: 1.08rem; color: var(--pa-text); }
    .pa-brand-mark span { margin-top: 0.22rem; font-size: 0.76rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--pa-muted); }
    .pa-nav { display: flex; align-items: center; gap: 1.35rem; flex-wrap: wrap; }
    .pa-nav a, .pa-nav button {
      padding: 0.55rem 0.95rem; border: 1px solid transparent; border-radius: 999px;
      background: transparent; color: var(--pa-text); font-size: 0.95rem; font-weight: 700;
      transition: color 0.2s ease, border-color 0.2s ease, background 0.2s ease, transform 0.2s ease;
      -webkit-tap-highlight-color: transparent;
    }
    .pa-inline-form { margin: 0; }
    .pa-nav a:hover, .pa-nav button:hover, .pa-nav a:focus-visible, .pa-nav button:focus-visible,
    .pa-nav a:active, .pa-nav button:active {
      color: var(--pa-primary); background: rgba(81, 109, 199, 0.08); transform: translateY(-1px);
    }
    body.theme-dark .pa-nav a, body.theme-dark .pa-nav button { border-color: transparent; background: transparent; }
    body.theme-dark .pa-nav a:hover, body.theme-dark .pa-nav button:hover,
    body.theme-dark .pa-nav a:focus-visible, body.theme-dark .pa-nav button:focus-visible,
    body.theme-dark .pa-nav a:active, body.theme-dark .pa-nav button:active {
      color: #eef3ff; background: rgba(144, 164, 228, 0.1);
    }
    .pa-more { position: relative; }
    .pa-more-toggle { display: inline-flex; align-items: center; gap: 0.4rem; cursor: pointer; }
    .pa-more-menu {
      position: absolute; top: calc(100% + 0.9rem); left: 50%; z-index: 20;
      min-width: 230px; padding: 0.8rem; border: 1px solid var(--pa-border);
      border-radius: 18px; background: rgba(255, 255, 255, 0.98);
      box-shadow: var(--pa-shadow); opacity: 0; visibility: hidden;
      transform: translateX(-50%) translateY(6px);
      transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
    }
    body.theme-dark .pa-more-menu { background: rgba(18, 27, 49, 0.98); }
    .pa-more:hover .pa-more-menu, .pa-more:focus-within .pa-more-menu {
      opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0);
    }
    .pa-more-menu a { display: block; padding: 0.7rem 0.8rem; border-radius: 12px; font-size: 0.92rem; }
    .pa-more-menu a:hover { background: var(--pa-surface-soft); }
    .pa-theme-toggle {
      display: inline-flex; align-items: center; justify-content: center;
      width: 42px; height: 42px; border: 1px solid var(--pa-border);
      border-radius: 999px; background: rgba(255, 255, 255, 0.86);
      color: var(--pa-text); font-size: 1rem; font-weight: 800; cursor: pointer;
      transition: transform 0.2s ease, background 0.2s ease;
      box-shadow: 0 6px 16px rgba(44, 66, 122, 0.08);
    }
    body.theme-dark .pa-theme-toggle { background: rgba(18, 27, 49, 0.92); }
    .pa-theme-toggle [data-theme-icon] { color: #243a78; line-height: 1; }
    body.theme-dark .pa-theme-toggle [data-theme-icon] { color: #eef3ff; }
    .pa-theme-toggle:hover { transform: translateY(-1px); }
    .pa-link-pill {
      display: inline-flex; align-items: center; justify-content: center;
      padding: 0.82rem 1.25rem; border-radius: 999px; color: #fff;
      background: var(--pa-cta-4);
      box-shadow: 0 14px 24px rgba(20, 166, 127, 0.24);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      position: relative; overflow: hidden;
    }
    .pa-link-pill:hover {
      color: #fff; transform: translateY(-2px);
      box-shadow: 0 18px 28px rgba(20, 166, 127, 0.3);
    }
    .pa-hero {
      position: relative; overflow: hidden;
      padding: 8.8rem 0 5.4rem;
      background: linear-gradient(180deg, var(--pa-hero-start) 0%, var(--pa-hero-end) 100%);
    }
    .pa-hero::before {
      content: ""; position: absolute; top: 11.5rem; right: 22%;
      width: 12px; height: 12px; border-radius: 50%;
      background: #88d86f; box-shadow: 0 0 10px rgba(136, 216, 111, 0.45);
    }
    body.theme-dark .pa-hero::before {
      background: #8df07b; box-shadow: 0 0 16px rgba(141, 240, 123, 0.55);
    }
    .pa-hero-stage {
      position: relative; z-index: 1;
      display: flex; flex-direction: column;
      align-items: center; text-align: center;
    }
    .pa-hero-heading {
      max-width: 58rem; margin: 0 auto 1.5rem;
      font-size: clamp(3.2rem, 6vw, 5.8rem);
      line-height: 1.02; color: var(--pa-hero-heading);
      text-shadow: 0 1px 0 rgba(255, 255, 255, 0.9), 0 6px 16px rgba(73, 93, 137, 0.12);
    }
    body.theme-dark .pa-hero-heading { text-shadow: none; }
    .pa-hero-subcopy {
      max-width: 52rem; margin: 0 auto 1.7rem;
      color: var(--pa-hero-subcopy); font-size: 1.14rem;
      line-height: 1.72; font-weight: 500;
    }
    .pa-hero-rating-row {
      display: flex; align-items: center; justify-content: center;
      gap: 0.9rem; margin-bottom: 2rem;
    }
    .pa-avatars { display: flex; }
    .pa-avatars span {
      width: 42px; height: 42px; margin-right: -10px;
      border: 3px solid #fff; border-radius: 50%;
      display: inline-flex; align-items: center; justify-content: center;
      color: #fff; font-size: 0.76rem; font-weight: 800;
    }
    .pa-avatars span:nth-child(1) { background: linear-gradient(135deg, #5f4b32, #ae7d45); }
    .pa-avatars span:nth-child(2) { background: linear-gradient(135deg, #8d6e65, #ddb79a); }
    .pa-avatars span:nth-child(3) { background: linear-gradient(135deg, #3b332c, #7d6b57); }
    .pa-rating { display: flex; align-items: center; gap: 0.85rem; text-align: left; }
    .pa-rating strong {
      width: 50px; height: 50px; border-radius: 50%;
      display: inline-flex; align-items: center; justify-content: center;
      background: #f1a73a; color: #3a2f1d;
      font-family: "Manrope", sans-serif; font-size: 0.95rem; font-weight: 800;
    }
    .pa-rating span {
      position: relative; display: block; padding-top: 1.25rem;
      color: var(--pa-hero-rating); font-weight: 800;
    }
    .pa-rating span::before {
      content: "★★★★★"; position: absolute; top: 0; left: 0;
      color: #f4bf47; letter-spacing: 0.12em; font-size: 0.98rem;
    }
    .pa-top-card { width: 100%; max-width: 900px; margin: 0 auto; }
    .pa-top-card-links { display: grid; grid-template-columns: 1.4fr 1.4fr 1.1fr; gap: 0.7rem; }
    .pa-top-card-links a {
      min-height: 118px; padding: 1rem 1.25rem; border-radius: 18px;
      display: inline-flex; flex-direction: column; align-items: flex-start;
      justify-content: space-between; color: var(--pa-card-text);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      background-size: 200% 200%; animation: paButtonShift 7s ease infinite;
      position: relative; overflow: hidden;
    }
    .pa-top-card-links a:hover {
      transform: translateY(-2px); color: var(--pa-card-text);
      animation-duration: 3.2s;
    }
    .pa-top-card-links .primary-link {
      background: var(--pa-cta-1); box-shadow: 0 16px 26px rgba(138, 92, 246, 0.24);
    }
    .pa-top-card-links .secondary-link { background: var(--pa-cta-2); box-shadow: 0 16px 26px rgba(67, 184, 255, 0.24); }
    .pa-top-card-links a:last-child { background: var(--pa-cta-3); box-shadow: 0 16px 26px rgba(59, 109, 244, 0.24); }
    body.theme-dark .pa-top-card-links .primary-link,
    body.theme-dark .pa-top-card-links .secondary-link,
    body.theme-dark .pa-top-card-links a:last-child {
      box-shadow: 0 16px 28px rgba(11, 18, 36, 0.34);
    }
    .pa-top-card-links a::after, .pa-link-pill::after {
      content: ""; position: absolute; inset: 0;
      background: linear-gradient(120deg, rgba(255,255,255,0.24), transparent 45%, rgba(255,255,255,0.12));
      opacity: 0; transition: opacity 0.2s ease;
    }
    .pa-top-card-links a:hover::after, .pa-link-pill:hover::after { opacity: 1; }
    @keyframes paButtonShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    .pa-card-heading {
      width: 100%; display: flex; align-items: center;
      justify-content: space-between; gap: 0.8rem; font-size: 1.12rem;
    }
    .pa-card-arrow {
      width: 34px; height: 34px; flex: 0 0 auto; border-radius: 50%;
      display: inline-flex; align-items: center; justify-content: center;
      background: var(--pa-card-arrow-bg); color: var(--pa-card-arrow-text);
      font-size: 1.05rem;
    }
    .pa-card-text {
      margin-top: 0.8rem; color: var(--pa-card-text);
      line-height: 1.5; font-weight: 600;
    }
    .pa-section { padding: 5rem 0; background: var(--pa-section-bg); }
    .pa-section-compact { padding: 2rem 0 1rem; background: var(--pa-section-bg-alt); }
    .pa-section-title {
      font-size: clamp(2.05rem, 3vw, 3.2rem);
      line-height: 1.04; margin-bottom: 1rem;
    }
    .pa-section-copy {
      margin-bottom: 0; color: var(--pa-muted);
      font-size: 1.02rem; line-height: 1.8;
    }
    .pa-section-label {
      margin-bottom: 0.75rem; color: var(--pa-primary);
      font-size: 0.82rem; font-weight: 800;
      text-transform: uppercase; letter-spacing: 0.14em;
    }
    .pa-card, .pa-company, .pa-trainer-panel, .pa-trainer-sidebar-card {
      background: rgba(255, 255, 255, 0.95);
      border: 1px solid rgba(221, 230, 255, 0.95);
      box-shadow: var(--pa-shadow);
    }
    body.theme-dark .pa-card, body.theme-dark .pa-company,
    body.theme-dark .pa-trainer-panel, body.theme-dark .pa-trainer-sidebar-card {
      background: rgba(18, 27, 49, 0.96);
      border-color: rgba(38, 52, 86, 0.95);
    }
    .pa-card { padding: 1.5rem; border-radius: var(--pa-radius-lg); height: 100%; }
    .pa-card-icon {
      width: 56px; height: 56px; margin-bottom: 1rem;
      border-radius: 18px; display: inline-flex;
      align-items: center; justify-content: center;
      background: linear-gradient(135deg, rgba(75, 107, 219, 0.14), rgba(243, 199, 106, 0.2));
      color: var(--pa-primary-dark); font-weight: 800;
    }
    .pa-card p { margin-top: 0.8rem; margin-bottom: 0; color: var(--pa-muted); line-height: 1.75; }
    .pa-practice {
      padding: 2.2rem; border-radius: 36px;
      background:
        radial-gradient(circle at top right, rgba(232, 190, 102, 0.12), transparent 30%),
        linear-gradient(135deg, #3553a6 0%, #6177ce 100%);
      color: #fff; box-shadow: 0 22px 44px rgba(53, 83, 166, 0.18);
    }
    .pa-practice .pa-section-label, .pa-practice .pa-section-copy { color: rgba(255, 255, 255, 0.78); }
    .pa-practice .pa-section-title { color: #fff; }
    .pa-practice-grid {
      display: grid; grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 1rem; margin-top: 1.75rem;
    }
    .pa-practice-card {
      padding: 1.15rem; border-radius: 22px;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.16);
    }
    .pa-practice-card p { margin: 0.55rem 0 0; color: rgba(255, 255, 255, 0.8); }
    .pa-company-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem; }
    .pa-company {
      padding: 1.25rem 1rem; border-radius: var(--pa-radius-md);
      text-align: center; display: flex; align-items: center;
      justify-content: center; min-height: 112px; font-weight: 800;
    }
    .pa-trainer-toolbar { display: grid; gap: 0.8rem; margin-bottom: 1.4rem; }
    .pa-trainer-toolbar-row {
      display: flex; align-items: center; justify-content: space-between;
      gap: 0.9rem; flex-wrap: wrap;
    }
    .pa-search { position: relative; flex: 1 1 320px; }
    .pa-search input {
      width: 100%; height: 54px; padding: 0 1rem 0 3rem;
      border: 1px solid var(--pa-border); border-radius: 18px;
      background: rgba(255, 255, 255, 0.96); color: var(--pa-text);
      outline: none; box-shadow: var(--pa-shadow);
    }
    body.theme-dark .pa-search input { background: rgba(18, 27, 49, 0.92); }
    .pa-search input:focus {
      border-color: rgba(81, 109, 199, 0.4);
      box-shadow: 0 0 0 4px rgba(81, 109, 199, 0.1);
    }
    .pa-search svg {
      position: absolute; left: 1rem; top: 50%;
      transform: translateY(-50%); color: var(--pa-muted);
      pointer-events: none;
    }
    .pa-chip-group, .pa-sort-group {
      display: flex; align-items: center; gap: 0.55rem; flex-wrap: wrap;
    }
    .pa-chip, .pa-sort-button {
      border: 1px solid var(--pa-border); border-radius: 999px;
      background: rgba(255, 255, 255, 0.92); color: var(--pa-muted);
      padding: 0.72rem 0.95rem; font-weight: 800; cursor: pointer;
      transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
    }
    body.theme-dark .pa-chip, body.theme-dark .pa-sort-button { background: rgba(18, 27, 49, 0.92); }
    .pa-chip:hover, .pa-chip.active, .pa-sort-button:hover, .pa-sort-button.active {
      color: var(--pa-primary); background: rgba(81, 109, 199, 0.1);
      border-color: rgba(81, 109, 199, 0.18); transform: translateY(-1px);
    }
    
    .pa-sort-button .sort-indicator {
      margin-left: 0.3rem;
      font-size: 0.8rem;
      transition: transform 0.2s ease;
      display: inline-block;
    }
    .pa-sort-button[data-direction="desc"] .sort-indicator {
      transform: rotate(180deg);
    }
    
    .pa-trainer-layout {
      display: grid; grid-template-columns: minmax(0, 1.75fr) minmax(300px, 0.95fr);
      gap: 1.25rem; align-items: start;
    }
    .pa-trainer-panel, .pa-trainer-sidebar-card { border-radius: var(--pa-radius-lg); }
    .pa-trainer-panel { padding: 1.4rem; }
    .pa-trainer-sidebar { display: grid; gap: 1rem; }
    .pa-trainer-sidebar-card { padding: 1.35rem; }
    .pa-trainer-head {
      display: flex; align-items: flex-start; justify-content: space-between;
      gap: 1rem; margin-bottom: 1rem;
    }
    .pa-trainer-head p, .pa-trainer-sidebar-card p {
      margin: 0.55rem 0 0; color: var(--pa-muted); line-height: 1.75;
    }
    .pa-task-count {
      display: inline-flex; align-items: center; justify-content: center;
      min-width: 46px; height: 46px; padding: 0 0.95rem;
      border-radius: 999px; background: var(--pa-surface-soft);
      color: var(--pa-primary-dark); font-weight: 800;
    }
    .pa-task-list { display: grid; gap: 0.85rem; }
    .pa-task-card {
      display: grid; gap: 0.95rem; padding: 1.2rem;
      border-radius: 22px; border: 1px solid rgba(221, 230, 255, 0.95);
      background: linear-gradient(180deg, rgba(255, 255, 255, 0.98) 0%, rgba(246, 249, 255, 0.96) 100%);
      transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }
    body.theme-dark .pa-task-card {
      border-color: rgba(38, 52, 86, 0.95);
      background: linear-gradient(180deg, rgba(19, 28, 48, 0.98) 0%, rgba(21, 31, 54, 0.96) 100%);
    }
    .pa-task-card:hover {
      transform: translateY(-2px);
      border-color: rgba(81, 109, 199, 0.24);
      box-shadow: 0 18px 34px rgba(44, 66, 122, 0.1);
    }
    .pa-task-top, .pa-task-bottom {
      display: flex; align-items: center; justify-content: space-between;
      gap: 0.8rem; flex-wrap: wrap;
    }
    .pa-task-id {
      color: var(--pa-muted); font-size: 0.82rem;
      font-weight: 800; text-transform: uppercase; letter-spacing: 0.12em;
    }
    .pa-tags { display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; }
    .pa-tag {
      display: inline-flex; align-items: center; justify-content: center;
      padding: 0.42rem 0.72rem; border-radius: 999px;
      background: var(--pa-surface-soft); color: var(--pa-primary-dark);
      font-size: 0.8rem; font-weight: 800;
    }
    .pa-task-title { font-size: 1.12rem; line-height: 1.35; margin: 0; }
    .pa-task-desc { margin: 0.6rem 0 0; color: var(--pa-muted); line-height: 1.72; }
    .pa-task-meta { display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; justify-content: flex-start; }
    .pa-task-meta span { color: var(--pa-muted); font-size: 0.88rem; font-weight: 700; }
    .pa-difficulty {
      display: inline-flex; align-items: center; justify-content: center;
      padding: 0.42rem 0.75rem; border-radius: 999px;
      font-size: 0.8rem; font-weight: 800;
    }
    .pa-difficulty.easy { background: rgba(29, 163, 110, 0.12); color: var(--pa-success); }
    .pa-difficulty.medium { background: rgba(238, 140, 51, 0.14); color: var(--pa-warning); }
    .pa-difficulty.hard { background: rgba(223, 93, 103, 0.12); color: var(--pa-danger); }
    .pa-open-button {
      border: 0; border-radius: 999px; padding: 0.82rem 1.05rem;
      color: #fff; background: var(--pa-cta-4);
      box-shadow: 0 14px 24px rgba(20, 166, 127, 0.24);
      font-weight: 800; transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .pa-open-button:hover {
      transform: translateY(-1px);
      box-shadow: 0 18px 28px rgba(20, 166, 127, 0.3);
    }
    .pa-empty-state {
      padding: 1.2rem; border-radius: 18px;
      background: var(--pa-surface-soft); border: 1px dashed var(--pa-border);
      text-align: center; color: var(--pa-muted); line-height: 1.7;
    }
    .pa-sidebar-cta {
      background:
        radial-gradient(circle at top right, rgba(232, 190, 102, 0.12), transparent 30%),
        linear-gradient(135deg, #3553a6 0%, #6177ce 100%);
      color: #fff; box-shadow: 0 22px 44px rgba(53, 83, 166, 0.18); border: 0;
    }
    .pa-sidebar-cta h3 { color: #fff; }
    .pa-sidebar-cta p, .pa-sidebar-cta li { color: rgba(255, 255, 255, 0.82); }
    .pa-sidebar-cta .pa-link-pill {
      margin-top: 1rem; background: rgba(255, 255, 255, 0.16);
      box-shadow: none; border: 1px solid rgba(255, 255, 255, 0.18);
    }
    .pa-sidebar-list {
      list-style: none; margin: 1rem 0 0; padding: 0;
      display: grid; gap: 0.75rem;
    }
    .pa-sidebar-list li {
      padding: 0.95rem 1rem; border-radius: 18px;
      background: var(--pa-surface-soft); color: var(--pa-muted);
      line-height: 1.65;
    }
    .pa-sidebar-list strong {
      display: block; color: var(--pa-text); margin-bottom: 0.28rem;
    }
    .pa-sidebar-link {
      display: inline-flex; align-items: center; justify-content: center;
      margin-top: 1rem; padding: 0.8rem 1rem; border-radius: 999px;
      background: var(--pa-surface-soft); color: var(--pa-primary-dark);
      font-weight: 800;
    }
    
    .pa-reset-progress {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      width: 100%;
      padding: 0.85rem 1rem;
      border: 1px solid rgba(223, 93, 103, 0.3);
      border-radius: 18px;
      background: rgba(223, 93, 103, 0.08);
      color: var(--pa-danger);
      font-size: 0.9rem;
      font-weight: 700;
      cursor: pointer;
      transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease;
      margin-top: 0.5rem;
    }
    
    .pa-reset-progress:hover {
      transform: translateY(-1px);
      background: rgba(223, 93, 103, 0.14);
      border-color: rgba(223, 93, 103, 0.45);
    }
    
    .pa-reset-progress::before {
      content: "🗑️";
      font-size: 1.1rem;
    }
    
    body.theme-dark .pa-reset-progress {
      background: rgba(255, 138, 146, 0.12);
      border-color: rgba(255, 138, 146, 0.25);
      color: #ff8a92;
    }
    
    body.theme-dark .pa-reset-progress:hover {
      background: rgba(255, 138, 146, 0.2);
      border-color: rgba(255, 138, 146, 0.4);
    }

    /* === СТИЛИ ДЛЯ ОЧКОВ === */
    .pa-score-card {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
      border-radius: 24px;
      background: linear-gradient(135deg, #f6f9ff 0%, #ffffff 100%);
      border: 1px solid rgba(81, 109, 199, 0.15);
      box-shadow: 0 8px 24px rgba(81, 109, 199, 0.08);
      margin-bottom: 1rem;
      transition: transform 0.2s ease;
    }
    
    body.theme-dark .pa-score-card {
      background: linear-gradient(135deg, #1a243a 0%, #131c30 100%);
      border-color: rgba(144, 164, 228, 0.2);
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
    }

    .pa-score-value {
      font-family: "Fjalla One", sans-serif;
      font-size: 2.5rem;
      color: var(--pa-primary);
      line-height: 1;
      margin-bottom: 0.5rem;
      text-shadow: 0 2px 10px rgba(81, 109, 199, 0.2);
    }
    
    body.theme-dark .pa-score-value {
      color: #90a4e4;
      text-shadow: 0 2px 10px rgba(144, 164, 228, 0.3);
    }

    .pa-score-label {
      font-size: 0.9rem;
      font-weight: 700;
      color: var(--pa-muted);
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    /* === КОНЕЦ СТИЛЕЙ ДЛЯ ОЧКОВ === */
    
    .pa-trainer-layout { gap: 1.5rem; }
    .pa-trainer-main { display: grid; gap: 1rem; }
    .pa-board-header h2 { margin: 0; font-size: clamp(2rem, 3vw, 2.8rem); }
    .pa-board-header p {
      margin: 0.65rem 0 0; color: var(--pa-muted);
      font-size: 1rem; line-height: 1.7; max-width: 760px;
    }
    .pa-difficulty-pills { display: flex; gap: 0.75rem; flex-wrap: wrap; }
    .pa-difficulty-pill {
      display: inline-flex; align-items: center; gap: 0.7rem;
      padding: 0.78rem 1rem; border-radius: 999px;
      border: 1px solid rgba(81, 109, 199, 0.12);
      background: rgba(255, 255, 255, 0.96);
      box-shadow: var(--pa-shadow); font-weight: 800;
      color: var(--pa-text); cursor: pointer;
      transition: transform 0.2s ease, border-color 0.2s ease, background 0.2s ease, color 0.2s ease;
    }
    body.theme-dark .pa-difficulty-pill {
      background: rgba(19, 28, 48, 0.98);
      border-color: rgba(38, 52, 86, 0.95);
    }
    .pa-difficulty-pill .count {
      display: inline-flex; align-items: center; justify-content: center;
      min-width: 30px; height: 30px; padding: 0 0.55rem;
      border-radius: 999px; background: rgba(255, 255, 255, 0.08);
      color: inherit; font-size: 0.82rem;
    }
    .pa-pill-dots { display: inline-flex; align-items: center; gap: 0.42rem; min-width: 4rem; }
    .pa-pill-dots .pa-dot { width: 13px; height: 13px; }
    .pa-difficulty-pill.easy { color: #1da36e; }
    .pa-difficulty-pill.medium { color: #d6a11f; }
    .pa-difficulty-pill.hard { color: #df5d67; }
    .pa-difficulty-pill:hover { transform: translateY(-1px); }
    .pa-difficulty-pill.active .count { color: #ffffff; }
    .pa-difficulty-pill.easy.active {
      background: rgba(29, 163, 110, 0.12);
      border-color: rgba(29, 163, 110, 0.24);
    }
    .pa-difficulty-pill.easy.active .count { background: #1da36e; }
    .pa-difficulty-pill.medium.active {
      background: rgba(244, 191, 71, 0.16);
      border-color: rgba(244, 191, 71, 0.28);
    }
    .pa-difficulty-pill.medium.active .count { background: #f4bf47; color: #3a2f1d; }
    .pa-difficulty-pill.hard.active {
      background: rgba(223, 93, 103, 0.12);
      border-color: rgba(223, 93, 103, 0.24);
    }
    .pa-difficulty-pill.hard.active .count { background: #df5d67; }
    body.theme-dark .pa-difficulty-pill.easy.active { background: rgba(29, 163, 110, 0.18); }
    body.theme-dark .pa-difficulty-pill.medium.active { background: rgba(244, 191, 71, 0.2); }
    body.theme-dark .pa-difficulty-pill.hard.active { background: rgba(223, 93, 103, 0.18); }
    .pa-company-strip, .pa-trainer-list-panel {
      padding: 1rem 1.1rem; border-radius: 24px;
      background: rgba(255, 255, 255, 0.95);
      border: 1px solid rgba(221, 230, 255, 0.95);
      box-shadow: var(--pa-shadow);
    }
    body.theme-dark .pa-company-strip, body.theme-dark .pa-trainer-list-panel {
      background: rgba(18, 27, 49, 0.96);
      border-color: rgba(38, 52, 86, 0.95);
    }
    .pa-company-strip-head {
      display: flex; align-items: center; justify-content: space-between;
      gap: 1rem; margin-bottom: 0.85rem;
    }
    .pa-company-strip-head h3 { color: var(--pa-text); font-size: 1.02rem; }
    .pa-company-strip-head button {
      border: 1px solid var(--pa-border); border-radius: 999px;
      padding: 0.42rem 0.75rem; background: var(--pa-surface-soft);
      color: var(--pa-primary-dark); font-weight: 800; cursor: pointer;
      transition: transform 0.2s ease, border-color 0.2s ease, background 0.2s ease, color 0.2s ease;
    }
    .pa-company-strip-head button:hover { transform: translateY(-1px); }
    .pa-company-strip-head button.active {
      background: var(--pa-primary); border-color: var(--pa-primary); color: #ffffff;
    }
    .pa-company-chips { display: flex; gap: 0.65rem; flex-wrap: wrap; }
    .pa-company-chip {
      border: 1px solid var(--pa-border); border-radius: 999px;
      padding: 0.55rem 0.8rem; background: rgba(255, 255, 255, 0.92);
      color: var(--pa-text); font-weight: 800; cursor: pointer;
      transition: background 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
    }
    body.theme-dark .pa-company-chip { background: rgba(18, 27, 49, 0.92); }
    .pa-company-chip .count { margin-left: 0.35rem; color: var(--pa-muted); font-size: 0.82rem; transition: color 0.2s ease; }
    .pa-company-chip:hover, .pa-company-chip.active {
      background: rgba(81, 109, 199, 0.1); border-color: rgba(81, 109, 199, 0.18);
      color: var(--pa-primary); transform: translateY(-1px);
    }
    .pa-company-chip.active .count { color: currentColor; }
    body.theme-dark .pa-company-chip.active {
      background: rgba(144, 164, 228, 0.16);
      border-color: rgba(144, 164, 228, 0.3);
      color: #eef3ff;
    }
    body.theme-dark .pa-company-strip-head button.active {
      background: rgba(144, 164, 228, 0.2);
      border-color: rgba(144, 164, 228, 0.32);
      color: #eef3ff;
    }
    .pa-company-more {
      margin-top: 0.8rem; display: inline-flex; align-items: center;
      justify-content: center; width: 100%;
      border: 1px dashed var(--pa-border); border-radius: 16px;
      padding: 0.75rem 1rem; background: transparent;
      color: var(--pa-muted); font-weight: 700; font-size: 0.92rem;
      cursor: pointer; transition: transform 0.2s ease, border-color 0.2s ease, background 0.2s ease, color 0.2s ease;
    }
    .pa-company-more:hover {
      transform: translateY(-1px); border-color: rgba(81, 109, 199, 0.24);
      background: rgba(81, 109, 199, 0.06); color: var(--pa-primary);
    }
    body.theme-dark .pa-company-more {
      border-color: rgba(38, 52, 86, 0.95); background: rgba(18, 27, 49, 0.4);
    }
    body.theme-dark .pa-company-more:hover {
      border-color: rgba(144, 164, 228, 0.28);
      background: rgba(144, 164, 228, 0.08); color: #eef3ff;
    }
    .pa-trainer-toolbar { margin-bottom: 0; }
    .pa-search input, .pa-sort-button {
      height: 50px; border-radius: 14px; box-shadow: none;
      background: rgba(255, 255, 255, 0.96); color: var(--pa-text);
      border-color: var(--pa-border);
    }
    body.theme-dark .pa-search input, body.theme-dark .pa-sort-button {
      background: rgba(18, 27, 49, 0.92); color: var(--pa-text);
      border-color: rgba(38, 52, 86, 0.95);
    }
    .pa-search svg { color: var(--pa-muted); }
    .pa-search input::placeholder { color: var(--pa-muted); }
    .pa-sort-button { display: inline-flex; align-items: center; gap: 0.55rem; color: var(--pa-muted); }
    .pa-sort-button:hover, .pa-sort-button.active {
      color: var(--pa-primary); background: rgba(81, 109, 199, 0.1);
      border-color: rgba(81, 109, 199, 0.18);
    }
    .pa-trainer-panel { padding: 0; background: transparent; border: 0; box-shadow: none; }
    .pa-trainer-head { display: none; }
    .pa-task-list { gap: 0.95rem; }
    .pa-task-card {
      grid-template-columns: minmax(0, 1fr); align-items: flex-start;
      gap: 0.95rem; padding: 1.25rem; border-radius: 20px;
      border: 1px solid rgba(213, 224, 250, 0.95);
      background: linear-gradient(180deg, rgba(255, 255, 255, 0.98) 0%, rgba(246, 249, 255, 0.96) 100%);
      box-shadow: 0 10px 20px rgba(44, 66, 122, 0.08);
    }
    body.theme-dark .pa-task-card {
      background: linear-gradient(180deg, rgba(19, 28, 48, 0.98) 0%, rgba(21, 31, 54, 0.96) 100%);
      border-color: rgba(38, 52, 86, 0.95);
      box-shadow: 0 12px 24px rgba(3, 7, 18, 0.35);
    }
    .pa-task-card:hover {
      border-color: rgba(81, 109, 199, 0.24);
      box-shadow: 0 16px 30px rgba(44, 66, 122, 0.14);
      transform: translateY(-3px);
    }
    .pa-task-top, .pa-task-bottom {
      display: flex; align-items: center; justify-content: space-between;
      gap: 0.75rem; flex-wrap: wrap;
    }
    .pa-task-index {
      display: inline-flex; align-items: center; justify-content: center;
      width: 30px; height: 30px; border-radius: 50%;
      border: 2px solid rgba(81, 109, 199, 0.24);
      background: rgba(81, 109, 199, 0.08); flex: 0 0 auto;
      transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
      font-weight: 800;
    }
    .pa-task-card.solved .pa-task-index {
      background: #1da36e;
      border-color: #1da36e;
      color: #ffffff;
    }
    body.theme-dark .pa-task-index {
      border-color: rgba(255, 255, 255, 0.35);
    }
    .pa-task-main { min-width: 0; }
    .pa-task-id {
      display: inline-block; color: var(--pa-muted);
      font-size: 0.79rem; font-weight: 800;
      text-transform: uppercase; letter-spacing: 0.12em; margin-bottom: 0.45rem;
    }
    .pa-task-title {
      margin: 0; color: var(--pa-text);
      font-family: "Manrope", "Roboto", sans-serif;
      font-size: 1.05rem; font-weight: 800; line-height: 1.5;
    }
    .pa-task-desc {
      display: block; margin: 0.58rem 0 0;
      color: var(--pa-muted); line-height: 1.68; font-size: 0.95rem;
    }
    .pa-task-meta { justify-content: flex-start; gap: 1rem; }
    .pa-task-meta span:nth-child(2) { display: inline-flex; align-items: center; }
    .pa-difficulty { display: inline-flex; }
    .pa-row-dots {
      display: inline-flex; align-items: center; gap: 0.4rem;
      min-width: auto; justify-content: flex-start;
    }
    .pa-dot {
      display: inline-block; flex: 0 0 auto;
      width: 12px; height: 12px; border-radius: 50%;
      background: rgba(112, 127, 160, 0.18);
      border: 2px solid rgba(132, 147, 180, 0.72);
      box-shadow: none; opacity: 1;
    }
    body.theme-dark .pa-dot {
      background: rgba(176, 189, 214, 0.08);
      border-color: rgba(214, 224, 244, 0.78);
      box-shadow: none;
    }
    .pa-pill-dots.easy .pa-dot:nth-child(-n + 1),
    .pa-row-dots.easy .pa-dot:nth-child(-n + 1) {
      background: #1da36e;
      border-color: #1da36e;
      box-shadow: 0 0 0 2px rgba(29, 163, 110, 0.16);
    }
    .pa-pill-dots.medium .pa-dot:nth-child(-n + 2),
    .pa-row-dots.medium .pa-dot:nth-child(-n + 2) {
      background: #f4bf47;
      border-color: #f4bf47;
      box-shadow: 0 0 0 2px rgba(244, 191, 71, 0.16);
    }
    .pa-pill-dots.hard .pa-dot:nth-child(-n + 3),
    .pa-row-dots.hard .pa-dot:nth-child(-n + 3) {
      background: #df5d67;
      border-color: #df5d67;
      box-shadow: 0 0 0 2px rgba(223, 93, 103, 0.16);
    }
    
    .pa-open-button {
      padding: 0; width: 100%; text-align: left;
      background: transparent; box-shadow: none; color: inherit;
    }
    .pa-open-button:hover { color: inherit; }
    .pa-trainer-sidebar { gap: 1.1rem; }
    .pa-trainer-sidebar-card {
      border-radius: 24px; padding: 1.35rem;
      background: rgba(255, 255, 255, 0.95);
      border: 1px solid rgba(221, 230, 255, 0.95); box-shadow: none;
    }
    body.theme-dark .pa-trainer-sidebar-card {
      background: rgba(18, 27, 49, 0.96);
      border-color: rgba(38, 52, 86, 0.95);
    }
    .pa-sidebar-cta {
      background:
        radial-gradient(circle at top right, rgba(232, 190, 102, 0.12), transparent 30%),
        linear-gradient(135deg, #3553a6 0%, #6177ce 100%);
      border: 1px solid rgba(81, 109, 199, 0.22); box-shadow: none;
    }
    .pa-sidebar-cta h3, .pa-sidebar-cta p { color: #eef7f5; }
    .pa-sidebar-cta .pa-link-pill, .pa-section-label, .pa-trainer-sidebar-card .pa-section-label { display: none; }
    .pa-telegram-card {
      display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem;
    }
    .pa-telegram-card h3 { color: var(--pa-text); }
    .pa-telegram-card p { color: var(--pa-muted); margin-top: 0.7rem; }
    .pa-telegram-arrow {
      width: 44px; height: 44px; border-radius: 50%;
      display: inline-flex; align-items: center; justify-content: center;
      background: var(--pa-surface-soft); color: var(--pa-primary-dark);
      font-size: 1.25rem; flex: 0 0 auto;
    }
    .pa-sidebar-list, .pa-sidebar-link { display: none; }
    .pa-footer {
      padding: 3rem 0 2rem; border-top: 1px solid rgba(221, 230, 255, 0.95);
      background: rgba(255, 255, 255, 0.72);
    }
    body.theme-dark .pa-footer {
      background: rgba(17, 25, 47, 0.8);
      border-top-color: rgba(43, 61, 104, 0.95);
    }
    .pa-footer h5 { font-size: 1.05rem; margin-bottom: 1rem; }
    .pa-footer a, .pa-footer p { color: var(--pa-muted); }
    .pa-footer a:hover { color: var(--pa-primary); }
    @media (max-width: 991.98px) {
      .pa-practice-grid, .pa-company-grid, .pa-top-card-links, .pa-trainer-layout { grid-template-columns: 1fr; }
      .pa-hero { padding-top: 7.4rem; }
    }
    @media (max-width: 767.98px) {
      .pa-nav { gap: 0.9rem 1rem; }
      .pa-trainer-page { padding-top: 7rem; }
      .pa-more-menu { left: 0; transform: translateX(0) translateY(6px); }
      .pa-more:hover .pa-more-menu, .pa-more:focus-within .pa-more-menu { transform: translateX(0) translateY(0); }
      .pa-hero-heading { font-size: 2.9rem; }
      .pa-hero-subcopy { font-size: 1rem; }
      .pa-hero-rating-row { flex-direction: column; }
      .pa-practice { padding: 1.5rem; }
    }
      .pa-task-card {
        display: flex;
        align-items: stretch;
        gap: 1rem;
        padding: 1.4rem 1.6rem;
        border-radius: 24px;
        border: 1px solid rgba(221, 230, 255, 0.95);
        background: 
          linear-gradient(180deg, rgba(255,255,255,0.98) 0%, rgba(246,249,255,0.96) 100%),
          linear-gradient(135deg, rgba(81,109,199,0.08), transparent 40%);
        box-shadow: 
          0 4px 12px rgba(44, 66, 122, 0.06),
          0 12px 32px rgba(44, 66, 122, 0.12),
          inset 0 1px 0 rgba(255,255,255,0.9);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        position: relative;
        overflow: hidden;
        text-align: left;
      }
      
      .pa-task-card::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        opacity: 0.7;
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.3s ease;
      }
      
      .pa-task-card:hover {
        transform: translateY(-4px);
        border-color: rgba(81, 109, 199, 0.4);
        box-shadow: 
          0 8px 24px rgba(44, 66, 122, 0.1),
          0 24px 56px rgba(44, 66, 122, 0.2),
          inset 0 1px 0 rgba(255,255,255,1);
      }
      
      .pa-task-card:hover::before {
        transform: scaleX(1);
      }
      
      body.theme-dark .pa-task-card {
        border-color: rgba(38, 52, 86, 0.95);
        background: 
          linear-gradient(180deg, rgba(19,28,48,0.98) 0%, rgba(21,31,54,0.96) 100%),
          linear-gradient(135deg, rgba(144,164,228,0.1), transparent 40%);
        box-shadow: 
          0 4px 12px rgba(3, 7, 18, 0.3),
          0 16px 40px rgba(3, 7, 18, 0.5),
          inset 0 1px 0 rgba(255,255,255,0.05);
      }
      
      body.theme-dark .pa-task-card:hover {
        border-color: rgba(144, 164, 228, 0.5);
        box-shadow: 
          0 8px 24px rgba(3, 7, 18, 0.4),
          0 32px 64px rgba(3, 7, 18, 0.7),
          inset 0 1px 0 rgba(255,255,255,0.08);
      }
      .pa-task-top,
      .pa-task-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
        width: 100%;
      }
      
      .pa-task-meta {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.85rem;
        flex-wrap: wrap;
        margin-left: auto;
      }
      
      .pa-difficulty {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 0.95rem;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 800;
        box-shadow: 
          0 2px 6px rgba(0,0,0,0.08),
          inset 0 1px 0 rgba(255,255,255,0.6);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: 1px solid transparent;
      }
      
      .pa-difficulty:hover {
        transform: translateY(-1px);
        box-shadow: 
          0 4px 12px rgba(0,0,0,0.12),
          inset 0 1px 0 rgba(255,255,255,0.8);
      }
      
      .pa-difficulty.easy {
        background: linear-gradient(135deg, rgba(29,163,110,0.18), rgba(29,163,110,0.08));
        color: var(--pa-success);
        border-color: rgba(29,163,110,0.3);
      }
      
      .pa-difficulty.medium {
        background: linear-gradient(135deg, rgba(238,140,51,0.2), rgba(238,140,51,0.08));
        color: var(--pa-warning);
        border-color: rgba(238,140,51,0.35);
      }
      
      .pa-difficulty.hard {
        background: linear-gradient(135deg, rgba(223,93,103,0.18), rgba(223,93,103,0.08));
        color: var(--pa-danger);
        border-color: rgba(223,93,103,0.3);
      }
      
      body.theme-dark .pa-difficulty {
        box-shadow: 
          0 2px 6px rgba(0,0,0,0.2),
          inset 0 1px 0 rgba(255,255,255,0.08);
      }
      
      body.theme-dark .pa-difficulty.easy {
        background: linear-gradient(135deg, rgba(29,163,110,0.28), rgba(29,163,110,0.12));
      }
      
      body.theme-dark .pa-difficulty.medium {
        background: linear-gradient(135deg, rgba(244,191,71,0.24), rgba(244,191,71,0.1));
      }
      
      body.theme-dark .pa-difficulty.hard {
        background: linear-gradient(135deg, rgba(223,93,103,0.28), rgba(223,93,103,0.12));
      }
      .pa-task-title {
        font-size: 1.15rem;
        font-weight: 800;
        line-height: 1.4;
        margin: 0.2rem 0 0.4rem;
        color: var(--pa-text);
        text-shadow: 0 1px 0 rgba(255,255,255,0.6);
      }
      
      body.theme-dark .pa-task-title {
        text-shadow: none;
      }
      
      .pa-task-desc {
        margin: 0;
        color: var(--pa-muted);
        line-height: 1.65;
        font-size: 0.96rem;
        opacity: 0.95;
      }
      
      .pa-task-id {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.6rem;
        background: var(--pa-surface-soft);
        border-radius: 8px;
        color: var(--pa-primary-dark);
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.7);
      }
      
      body.theme-dark .pa-task-id {
        background: rgba(144,164,228,0.12);
        color: var(--pa-primary);
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.05);
      }
      @media (max-width: 767.98px) {
        .pa-task-card {
          flex-direction: column;
          align-items: flex-start;
          padding: 1.2rem;
        }
        
        .pa-task-top,
        .pa-task-bottom {
          width: 100%;
          justify-content: space-between;
        }
        
        .pa-task-meta {
          justify-content: flex-start;
          margin-left: 0;
          margin-top: 0.5rem;
        }
        
        .pa-difficulty {
          padding: 0.4rem 0.8rem;
          font-size: 0.78rem;
        }
      }
      
  </style>
  @include('partials.public-animations-head')
</head>
<body>
  @include('partials.public-navbar')

  <main id="top" class="pa-trainer-page">
    <section class="pa-section" id="trainer-board">
      <div class="container pa-shell">
        <div class="pa-trainer-layout">
          <section class="pa-trainer-main">
            <div class="pa-board-header">
              <h2>{{ __('Задания Python тренажёра') }}</h2>
              <p>{{ __('Упражнения по Python, приближенные к реальным профессиональным задачам') }}</p>
            </div>

            <div class="pa-difficulty-pills" id="difficulty-pills"></div>

            <div class="pa-company-strip">
              <div class="pa-company-strip-head">
                <h3>{{ __('Задания с собеседований') }}</h3>
                <button type="button" id="all-company-button">{{ __('Все') }} <span id="interview-total-count">0</span></button>
              </div>
              <div class="pa-company-chips" id="company-chips"></div>
              <button type="button" class="pa-company-more" id="company-more-button">{{ __('Показать ещё') }}</button>
            </div>

            <section class="pa-trainer-list-panel">
              <div class="pa-trainer-toolbar">
                <div class="pa-trainer-toolbar-row">
                  <label class="pa-search" aria-label="{{ __('Поиск') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="11" cy="11" r="7"></circle>
                      <path d="m20 20-3.5-3.5"></path>
                    </svg>
                    <input id="task-search" type="search" placeholder="{{ __('Поиск') }}">
                  </label>

                  <div class="pa-sort-group">
                    <button type="button" class="pa-sort-button active" data-sort="difficulty" data-direction="asc">
                      ⇅ {{ __('По сложности') }} <span class="sort-indicator">↑</span>
                    </button>
                  </div>
                </div>
              </div>

              <div class="pa-task-list" id="task-list"></div>
            </section>
          </section>

          <aside class="pa-trainer-sidebar">
            <!-- Карточка с очками -->
            <div class="pa-score-card">
              <div class="pa-score-value" id="total-score-display">0</div>
              <div class="pa-score-label">{{ __('Ваши очки') }}</div>
            </div>

            <section class="pa-trainer-sidebar-card pa-sidebar-cta" id="premium">
              <h3>{{ __('Увеличь шансы на трудоустройство') }}</h3>
              <p>{{ __('Решай задания в тренажёре и получи сертификат!') }}</p>
            </section>

            <a class="pa-trainer-sidebar-card pa-telegram-card" href="https://t.me/pythonacademyofficial" target="_blank" rel="noreferrer">
              <div>
                <h3>Telegram</h3>
                <p>{{ __('Ещё больше образовательного контента') }}</p>
              </div>
              <span class="pa-telegram-arrow">→</span>
            </a>
            
            <button type="button" class="pa-trainer-sidebar-card pa-reset-progress" onclick="resetProgress()">
              {{ __('Сбросить прогресс') }}
            </button>
          </aside>
        </div>
      </div>
    </section>
  </main>

  @include('partials.public-footer')

  <script>
    const currentLocale = @json(app()->getLocale());
    const taskTranslations = @json($translatedTasks, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    const i18n = @json($simulatorI18n, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    const taskStorageKey = 'python-academy-selected-task';
    const solvedTaskStorageKey = 'python-academy-solved-trainer-tasks';
    const sandboxUrl = @json(route('site.layouts.sandbox2'));
    const POINTS_PER_TASK = 10;

    let activeSort = 'difficulty';
    let sortDirection = 'asc';

    function isTaskSolved(taskId) {
      const awardKey = `python-academy-sandbox2-awarded::task-${taskId}`;
      const value = localStorage.getItem(awardKey);
      return value === '1';
    }

    function getSolvedTrainerTaskIds() {
      try {
        const raw = localStorage.getItem(solvedTaskStorageKey);
        const parsed = raw ? JSON.parse(raw) : [];
        return Array.isArray(parsed) ? parsed : [];
      } catch (error) { 
        console.error('❌ Error parsing solved tasks:', error);
        return []; 
      }
    }

    function createInterviewTask(id, title, difficulty, category, company, teaser, prompt, example, initial) {
      return {
        id: id, title: title, difficulty: difficulty, category: category,
        company: company, interview: true, teaser: teaser, prompt: prompt,
        example: example, initial: initial
      };
    }

    function localizeTaskExample(example) {
      if (!example) return example;
      if (currentLocale === 'en') {
        return example.replace(/^Ввод:/gm, 'Input:').replace(/^Вывод:/gm, 'Output:');
      }
      if (currentLocale === 'tg') {
        return example.replace(/^Ввод:/gm, 'Воридот:').replace(/^Вывод:/gm, 'Натиҷа:');
      }
      return example;
    }

    const baseTasks = [
      createInterviewTask(1, 'Проверка палиндрома', 'easy', 'Строки', 'Yandex', 'Проверьте, читается ли строка одинаково в обе стороны, игнорируя пробелы и регистр.', 'Напишите функцию, которая возвращает True, если строка является палиндромом.', 'Ввод: "А роза упала на лапу Азора"\nВывод: True', `def is_palindrome(text):\n    pass\n\nprint(is_palindrome('А роза упала на лапу Азора'))`),
      createInterviewTask(2, 'Количество уникальных значений', 'easy', 'Множества', 'VK', 'Посчитайте количество уникальных элементов в массиве чисел.', 'Дан список чисел. Верните число различных значений.', 'Ввод: [1, 2, 2, 3]\nВывод: 3', `def unique_count(items):\n    pass\n\nprint(unique_count([1, 2, 2, 3]))`),
      createInterviewTask(3, 'Второй максимум', 'medium', 'Массивы', 'Сбер', 'Найдите второе по величине уникальное число, корректно обработав дубликаты.', 'Верните второй максимум в списке. Повтор максимума не считается.', 'Ввод: [10, 5, 20, 20, 15]\nВывод: 15', `def second_max(nums):\n    pass\n\nprint(second_max([10, 5, 20, 20, 15]))`),
      createInterviewTask(4, 'Сжатие строки', 'medium', 'Строки', 'T-Bank', 'Преобразуйте строку в вид символ плюс количество подряд идущих повторов.', 'Реализуйте сжатие строки формата a3b2c1.', 'Ввод: "aaabbc"\nВывод: "a3b2c1"', `def compress(text):\n    pass\n\nprint(compress('aaabbc'))`),
      createInterviewTask(5, 'Сумма двух чисел', 'easy', 'Хеш-таблицы', 'Ozon', 'Найдите индексы двух элементов, сумма которых равна целевому значению.', 'Верните индексы двух чисел, дающих target.', 'Ввод: nums=[2, 7, 11, 15], target=9\nВывод: [0, 1]', `def two_sum(nums, target):\n    pass\n\nprint(two_sum([2, 7, 11, 15], 9))`),
      createInterviewTask(6, 'Группировка анаграмм', 'hard', 'Словари', 'Google', 'Соберите слова в группы так, чтобы анаграммы оказались рядом.', 'Дан список слов. Сгруппируйте анаграммы.', 'Ввод: ["eat", "tea", "tan", "ate", "nat", "bat"]\nВывод: [["eat", "tea", "ate"], ["tan", "nat"], ["bat"]]', `def group_anagrams(words):\n    pass\n\nprint(group_anagrams(['eat', 'tea', 'tan', 'ate', 'nat', 'bat']))`),
      createInterviewTask(7, 'Первый неповторяющийся символ', 'medium', 'Строки', 'Avito', 'Найдите первый символ, который встречается в строке ровно один раз.', 'Верните первый неповторяющийся символ строки или None.', 'Ввод: "swiss"\nВывод: "w"', `def first_unique_char(text):\n    pass\n\nprint(first_unique_char('swiss'))`),
      createInterviewTask(8, 'Слияние интервалов', 'hard', 'Алгоритмы', 'Magnit Tech', 'Объедините пересекающиеся интервалы в минимальный набор непересекающихся отрезков.', 'Дан список интервалов. Слейте пересечения.', 'Ввод: [[1, 3], [2, 6], [8, 10], [15, 18]]\nВывод: [[1, 6], [8, 10], [15, 18]]', `def merge_intervals(intervals):\n    pass\n\nprint(merge_intervals([[1, 3], [2, 6], [8, 10], [15, 18]]))`),
      createInterviewTask(9, 'Проверка корректности скобок', 'easy', 'Стек', 'Yandex', 'Проверьте, что все типы скобок в строке корректно открываются и закрываются.', 'Верните True, если строка со скобками валидна.', 'Ввод: "([]{})"\nВывод: True', `def is_valid_brackets(text):\n    pass\n\nprint(is_valid_brackets('([]{})'))`),
      createInterviewTask(10, 'Общий префикс строк', 'easy', 'Строки', 'JetBrains', 'Найдите самый длинный общий префикс у набора строк.', 'Верните longest common prefix для списка строк.', 'Ввод: ["flower", "flow", "flight"]\nВывод: "fl"', `def longest_common_prefix(words):\n    pass\n\nprint(longest_common_prefix(['flower', 'flow', 'flight']))`),
      createInterviewTask(11, 'Сдвиг массива вправо', 'medium', 'Массивы', 'VK', 'Сместите элементы массива вправо на k позиций без потери данных.', 'Верните массив после циклического сдвига вправо.', 'Ввод: nums=[1, 2, 3, 4, 5], k=2\nВывод: [4, 5, 1, 2, 3]', `def rotate_right(nums, k):\n    pass\n\nprint(rotate_right([1, 2, 3, 4, 5], 2))`),
      createInterviewTask(12, 'Перемещение нулей в конец', 'easy', 'Массивы', 'Ozon', 'Сместите все нули в конец массива, сохранив порядок остальных элементов.', 'Верните список, где все нули перенесены в конец.', 'Ввод: [0, 1, 0, 3, 12]\nВывод: [1, 3, 12, 0, 0]', `def move_zeroes(nums):\n    pass\n\nprint(move_zeroes([0, 1, 0, 3, 12]))`),
      createInterviewTask(13, 'Пересечение двух массивов', 'easy', 'Множества', 'Wildberries', 'Найдите общие элементы двух массивов с учётом повторов.', 'Верните пересечение двух списков.', 'Ввод: [1, 2, 2, 1] и [2, 2]\nВывод: [2, 2]', `def intersect(nums1, nums2):\n    pass\n\nprint(intersect([1, 2, 2, 1], [2, 2]))`),
      createInterviewTask(14, 'Сортировка символов по частоте', 'medium', 'Словари', 'Meta', 'Отсортируйте символы строки по убыванию частоты появления.', 'Верните новую строку, где символы идут по частоте.', 'Ввод: "tree"\nВывод: "eetr"', `def frequency_sort(text):\n    pass\n\nprint(frequency_sort('tree'))`),
      createInterviewTask(15, 'Максимальная сумма подмассива', 'medium', 'Динамика', 'Amazon', 'Найдите подмассив с максимальной суммой за линейное время.', 'Верните максимальную сумму непрерывного подмассива.', 'Ввод: [-2,1,-3,4,-1,2,1,-5,4]\nВывод: 6', `def max_subarray(nums):\n    pass\n\nprint(max_subarray([-2, 1, -3, 4, -1, 2, 1, -5, 4]))`),
      createInterviewTask(16, 'Произведение массива кроме себя', 'hard', 'Массивы', 'Google', 'Для каждого индекса посчитайте произведение всех остальных элементов без деления.', 'Верните массив произведений без использования деления.', 'Ввод: [1, 2, 3, 4]\nВывод: [24, 12, 8, 6]', `def product_except_self(nums):\n    pass\n\nprint(product_except_self([1, 2, 3, 4]))`),
      createInterviewTask(17, 'Бинарный поиск', 'easy', 'Поиск', 'Контур', 'Найдите индекс элемента в отсортированном массиве бинарным поиском.', 'Верните индекс target или -1, если элемента нет.', 'Ввод: nums=[1, 3, 5, 7], target=5\nВывод: 2', `def binary_search(nums, target):\n    pass\n\nprint(binary_search([1, 3, 5, 7], 5))`),
      createInterviewTask(18, 'Поиск в повёрнутом массиве', 'hard', 'Поиск', 'Yandex', 'Найдите элемент в отсортированном, но циклически сдвинутом массиве.', 'Верните индекс target в повёрнутом массиве.', 'Ввод: nums=[4,5,6,7,0,1,2], target=0\nВывод: 4', `def search_rotated(nums, target):\n    pass\n\nprint(search_rotated([4, 5, 6, 7, 0, 1, 2], 0))`),
      createInterviewTask(19, 'Самая длинная подстрока без повторов', 'medium', 'Строки', 'T-Bank', 'Определите максимальную длину подстроки, где все символы различны.', 'Верните длину самой длинной подстроки без повторяющихся символов.', 'Ввод: "abcabcbb"\nВывод: 3', `def longest_unique_substring(text):\n    pass\n\nprint(longest_unique_substring('abcabcbb'))`),
      createInterviewTask(20, 'Подсчёт слов в тексте', 'easy', 'Словари', 'hh.ru', 'Посчитайте, сколько раз каждое слово встречается в строке.', 'Верните словарь частот слов.', 'Ввод: "python python data"\nВывод: {"python": 2, "data": 1}', `def word_count(text):\n    pass\n\nprint(word_count('python python data'))`),
      createInterviewTask(21, 'Транспонирование матрицы', 'easy', 'Матрицы', 'JetBrains', 'Поменяйте местами строки и столбцы прямоугольной матрицы.', 'Верните транспонированную матрицу.', 'Ввод: [[1, 2, 3], [4, 5, 6]]\nВывод: [[1, 4], [2, 5], [3, 6]]', `def transpose(matrix):\n    pass\n\nprint(transpose([[1, 2, 3], [4, 5, 6]]))`),
      createInterviewTask(22, 'Обход матрицы по спирали', 'hard', 'Матрицы', 'Сбер', 'Считайте элементы матрицы по спирали, двигаясь по внешним границам к центру.', 'Верните список элементов матрицы в спиральном порядке.', 'Ввод: [[1,2,3],[4,5,6],[7,8,9]]\nВывод: [1,2,3,6,9,8,7,4,5]', `def spiral_order(matrix):\n    pass\n\nprint(spiral_order([[1, 2, 3], [4, 5, 6], [7, 8, 9]]))`),
      createInterviewTask(23, 'Отсутствующее число', 'easy', 'Массивы', 'Kaspi', 'В массиве чисел от 0 до n отсутствует один элемент. Найдите его.', 'Верните отсутствующее число.', 'Ввод: [3, 0, 1]\nВывод: 2', `def missing_number(nums):\n    pass\n\nprint(missing_number([3, 0, 1]))`),
      createInterviewTask(24, 'Поиск дубликата', 'medium', 'Хеш-таблицы', 'Wildberries', 'Найдите первое число, которое встречается в массиве больше одного раза.', 'Верните любое повторяющееся значение.', 'Ввод: [1, 3, 4, 2, 2]\nВывод: 2', `def find_duplicate(nums):\n    pass\n\nprint(find_duplicate([1, 3, 4, 2, 2]))`),
      createInterviewTask(25, 'Самая длинная последовательность', 'medium', 'Множества', 'Lamoda', 'Найдите длину самой длинной последовательности подряд идущих чисел.', 'Верните длину longest consecutive sequence.', 'Ввод: [100, 4, 200, 1, 3, 2]\nВывод: 4', `def longest_consecutive(nums):\n    pass\n\nprint(longest_consecutive([100, 4, 200, 1, 3, 2]))`),
      createInterviewTask(26, 'Очередь на двух стеках', 'medium', 'Стек', 'Avito', 'Реализуйте очередь, используя только два стека.', 'Опишите класс MyQueue с методами push, pop и peek.', 'Ввод: push(1), push(2), peek()\nВывод: 1', `class MyQueue:\n    def __init__(self):\n        pass\n\nqueue = MyQueue()`),
      createInterviewTask(27, 'Стек с минимумом', 'medium', 'Стек', 'Yandex', 'Реализуйте стек, который умеет возвращать минимум за O(1).', 'Опишите класс MinStack с методами push, pop и get_min.', 'Ввод: push(3), push(1), get_min()\nВывод: 1', `class MinStack:\n    def __init__(self):\n        pass\n\nstack = MinStack()`),
      createInterviewTask(28, 'K самых частых элементов', 'medium', 'Heap', 'Google', 'Найдите k элементов с наибольшей частотой встречаемости.', 'Верните k самых частых элементов массива.', 'Ввод: nums=[1,1,1,2,2,3], k=2\nВывод: [1,2]', `def top_k_frequent(nums, k):\n    pass\n\nprint(top_k_frequent([1, 1, 1, 2, 2, 3], 2))`),
      createInterviewTask(29, 'K-й по величине элемент', 'medium', 'Heap', 'Ozon', 'Найдите k-й по величине элемент в неотсортированном массиве.', 'Верните k-й максимальный элемент.', 'Ввод: nums=[3,2,1,5,6,4], k=2\nВывод: 5', `def kth_largest(nums, k):\n    pass\n\nprint(kth_largest([3, 2, 1, 5, 6, 4], 2))`),
      createInterviewTask(30, 'Максимум в каждом окне', 'hard', 'Очереди', 'VK', 'Для каждого окна фиксированного размера найдите максимальный элемент.', 'Верните список максимумов для каждого окна размера k.', 'Ввод: nums=[1,3,-1,-3,5,3,6,7], k=3\nВывод: [3,3,5,5,6,7]', `def sliding_window_max(nums, k):\n    pass\n\nprint(sliding_window_max([1, 3, -1, -3, 5, 3, 6, 7], 3))`),
      createInterviewTask(31, 'Ежедневные температуры', 'medium', 'Стек', 'Amazon', 'Для каждого дня определите, через сколько дней станет теплее.', 'Верните массив ожиданий по дням.', 'Ввод: [73,74,75,71,69,72,76,73]\nВывод: [1,1,4,2,1,1,0,0]', `def daily_temperatures(items):\n    pass\n\nprint(daily_temperatures([73, 74, 75, 71, 69, 72, 76, 73]))`),
      createInterviewTask(32, 'Разворот слов в строке', 'easy', 'Строки', 'T-Bank', 'Поменяйте порядок слов в строке, убрав лишние пробелы.', 'Верните строку со словами в обратном порядке.', 'Ввод: "  hello   world  "\nВывод: "world hello"', `def reverse_words(text):\n    pass\n\nprint(reverse_words('  hello   world  '))`),
      createInterviewTask(33, 'Сравнение версий', 'medium', 'Строки', 'Kaspersky', 'Сравните две версии вида 1.0.12 и 1.0.2 по числовым сегментам.', 'Верните 1, 0 или -1 в зависимости от сравнения.', 'Ввод: "1.0.1" и "1"\nВывод: 1', `def compare_versions(left, right):\n    pass\n\nprint(compare_versions('1.0.1', '1'))`),
      createInterviewTask(34, 'Римское число в integer', 'easy', 'Строки', 'EPAM', 'Преобразуйте римское число в обычное целое значение.', 'Верните integer для римской записи.', 'Ввод: "MCMXCIV"\nВывод: 1994', `def roman_to_int(value):\n    pass\n\nprint(roman_to_int('MCMXCIV'))`),
      createInterviewTask(35, 'Вставка интервала', 'hard', 'Алгоритмы', 'Сбер', 'Добавьте новый интервал в отсортированный список и объедините пересечения.', 'Верните список интервалов после вставки.', 'Ввод: intervals=[[1,3],[6,9]], new=[2,5]\nВывод: [[1,5],[6,9]]', `def insert_interval(intervals, new_interval):\n    pass\n\nprint(insert_interval([[1, 3], [6, 9]], [2, 5]))`),
      createInterviewTask(36, 'Переговорные комнаты', 'medium', 'Интервалы', 'Cian', 'Определите минимальное число переговорных, чтобы встречи не пересекались.', 'Верните минимальное количество комнат.', 'Ввод: [[0,30],[5,10],[15,20]]\nВывод: 2', `def min_meeting_rooms(intervals):\n    pass\n\nprint(min_meeting_rooms([[0, 30], [5, 10], [15, 20]]))`),
      createInterviewTask(37, 'Нормализация email', 'easy', 'Строки', 'Meta', 'Подсчитайте количество уникальных email после нормализации точек и плюсов.', 'Верните число уникальных адресов.', 'Ввод: ["test.email+alex@leetcode.com", "test.e.mail+bob@leetcode.com"]\nВывод: 1', `def unique_emails(emails):\n    pass\n\nprint(unique_emails(['test.email+alex@leetcode.com', 'test.e.mail+bob@leetcode.com']))`),
      createInterviewTask(38, 'Плоский список из вложенных списков', 'medium', 'Рекурсия', 'JetBrains', 'Разверните вложенный список в один плоский массив.', 'Верните список без вложенности.', 'Ввод: [1, [2, [3, 4]], 5]\nВывод: [1, 2, 3, 4, 5]', `def flatten(items):\n    pass\n\nprint(flatten([1, [2, [3, 4]], 5]))`),
      createInterviewTask(39, 'Глубина вложенного словаря', 'medium', 'Рекурсия', 'Контур', 'Определите максимальную глубину вложенности словаря.', 'Верните глубину рекурсивной структуры из dict.', 'Ввод: {"a": {"b": {"c": 1}}}\nВывод: 3', `def dict_depth(data):\n    pass\n\nprint(dict_depth({'a': {'b': {'c': 1}}}))`),
      createInterviewTask(40, 'Количество островов', 'hard', 'Графы', 'Google', 'Посчитайте число островов в бинарной матрице, где 1 означает сушу.', 'Верните количество островов.', 'Ввод: grid=[["1","1","0"],["1","0","0"],["0","0","1"]]\nВывод: 2', `def num_islands(grid):\n    pass\n\nprint(num_islands([['1', '1', '0'], ['1', '0', '0'], ['0', '0', '1']]))`),
      createInterviewTask(41, 'Кратчайший путь в сетке', 'hard', 'BFS', 'Yandex', 'Найдите длину кратчайшего пути от старта до финиша в сетке с препятствиями.', 'Верните длину пути или -1, если путь отсутствует.', 'Ввод: grid=[[0,0,0],[1,1,0],[0,0,0]]\nВывод: 4', `def shortest_path(grid):\n    pass\n\nprint(shortest_path([[0, 0, 0], [1, 1, 0], [0, 0, 0]]))`),
      createInterviewTask(42, 'Расписание курсов', 'hard', 'Графы', 'X5 Tech', 'Проверьте, можно ли пройти все курсы, если есть зависимости между ними.', 'Верните True, если граф зависимостей ацикличен.', 'Ввод: num_courses=2, prerequisites=[[1,0]]\nВывод: True', `def can_finish(num_courses, prerequisites):\n    pass\n\nprint(can_finish(2, [[1, 0]]))`),
      createInterviewTask(43, 'Проверка судоку', 'medium', 'Матрицы', 'Amazon', 'Проверьте, что текущая доска судоку не нарушает правила строк, столбцов и блоков.', 'Верните True, если состояние поля валидно.', 'Ввод: частично заполненная доска 9x9\nВывод: True', `def is_valid_sudoku(board):\n    pass\n\nboard = [['5', '3', '.', '.', '7', '.', '.', '.', '.']]\nprint(is_valid_sudoku(board))`),
      createInterviewTask(44, 'Слияние двух отсортированных списков', 'medium', 'Списки', 'hh.ru', 'Объедините два отсортированных списка в один без потери порядка.', 'Верните новый отсортированный список.', 'Ввод: [1,2,4] и [1,3,4]\nВывод: [1,1,2,3,4,4]', `def merge_sorted_lists(left, right):\n    pass\n\nprint(merge_sorted_lists([1, 2, 4], [1, 3, 4]))`),
      createInterviewTask(45, 'Декоратор измерения времени', 'easy', 'Функции', 'Kaspi', 'Напишите декоратор, который измеряет время выполнения функции.', 'Верните декорированную функцию, печатающую длительность вызова.', 'Ввод: функция hello()\nВывод: время выполнения и результат функции', `def timer(func):\n    pass\n\n@timer\ndef hello():\n    return 'hi'\n\nprint(hello())`),
      createInterviewTask(46, 'Мемоизированный Fibonacci', 'easy', 'Динамика', 'EPAM', 'Ускорьте вычисление чисел Фибоначчи с помощью кеширования.', 'Верните n-е число Фибоначчи, используя memoization.', 'Ввод: 10\nВывод: 55', `def fib(n, memo=None):\n    pass\n\nprint(fib(10))`),
      createInterviewTask(47, 'Топ транзакций по клиенту', 'medium', 'Словари', 'Альфа-Банк', 'Для каждого клиента найдите максимальную сумму транзакции и отсортируйте ответ.', 'Верните словарь или список агрегированных результатов.', 'Ввод: [{"user": "u1", "amount": 10}, {"user": "u1", "amount": 40}]\nВывод: {"u1": 40}', `def top_transactions(items):\n    pass\n\nprint(top_transactions([{'user': 'u1', 'amount': 10}, {'user': 'u1', 'amount': 40}]))`),
      createInterviewTask(48, 'Агрегация логов по минутам', 'medium', 'Словари', 'МТС', 'Сгруппируйте события по минутам и посчитайте количество записей в каждом интервале.', 'Верните агрегированные логи по минутам.', 'Ввод: ["10:01:10", "10:01:59", "10:02:00"]\nВывод: {"10:01": 2, "10:02": 1}', `def aggregate_logs(logs):\n    pass\n\nprint(aggregate_logs(['10:01:10', '10:01:59', '10:02:00']))`),
      createInterviewTask(49, 'Наиболее частый префикс', 'medium', 'Строки', 'Ростелеком', 'Найдите префикс, который чаще всего встречается в наборе строк заданной длины.', 'Верните самый частый префикс длины k.', 'Ввод: words=["start", "stack", "stone"], k=2\nВывод: "st"', `def most_common_prefix(words, k):\n    pass\n\nprint(most_common_prefix(['start', 'stack', 'stone'], 2))`),
      createInterviewTask(50, 'Проверка изоморфных строк', 'easy', 'Строки', 'Avito', 'Определите, можно ли взаимно однозначно заменить символы одной строки на другую.', 'Верните True, если строки изоморфны.', 'Ввод: "egg", "add"\nВывод: True', `def is_isomorphic(left, right):\n    pass\n\nprint(is_isomorphic('egg', 'add'))`),
      createInterviewTask(51, 'Сумма по диагоналям матрицы', 'easy', 'Матрицы', 'Ozon', 'Посчитайте сумму элементов главной и побочной диагоналей квадратной матрицы.', 'Верните сумму диагоналей без двойного учёта центра.', 'Ввод: [[1,2,3],[4,5,6],[7,8,9]]\nВывод: 25', `def diagonal_sum(matrix):\n    pass\n\nprint(diagonal_sum([[1, 2, 3], [4, 5, 6], [7, 8, 9]]))`),
      createInterviewTask(52, 'Минимальное окно с символами', 'hard', 'Строки', 'Google', 'Найдите минимальную подстроку, содержащую все символы другой строки.', 'Верните минимальное окно, содержащее все символы target.', 'Ввод: s="ADOBECODEBANC", t="ABC"\nВывод: "BANC"', `def min_window(text, target):\n    pass\n\nprint(min_window('ADOBECODEBANC', 'ABC'))`),
      createInterviewTask(53, 'Слияние k отсортированных списков', 'hard', 'Heap', 'Amazon', 'Объедините несколько отсортированных списков в один общий отсортированный поток.', 'Верните единый отсортированный список.', 'Ввод: [[1,4,5],[1,3,4],[2,6]]\nВывод: [1,1,2,3,4,4,5,6]', `def merge_k_lists(lists):\n    pass\n\nprint(merge_k_lists([[1, 4, 5], [1, 3, 4], [2, 6]]))`),
      createInterviewTask(54, 'Кэш LRU', 'hard', 'Дизайн', 'Meta', 'Реализуйте кэш фиксированного размера с вытеснением least recently used.', 'Опишите класс LRUCache с методами get и put.', 'Ввод: put(1,1), put(2,2), get(1)\nВывод: 1', `class LRUCache:\n    def __init__(self, capacity):\n        pass\n\ncache = LRUCache(2)`),
      createInterviewTask(55, 'Клонирование графа', 'hard', 'Графы', 'JetBrains', 'Создайте глубокую копию неориентированного графа.', 'Верните новый граф, не разделяющий ссылки с исходным.', 'Ввод: граф из 4 вершин\nВывод: новый граф той же структуры', `class Node:\n    def __init__(self, val, neighbors=None):\n        self.val = val\n        self.neighbors = neighbors or []\n\ndef clone_graph(node):\n    pass`)
    ];

    const tasks = baseTasks.map(function (task) {
      const translated = taskTranslations[task.id] || taskTranslations[String(task.id)] || {};
      return Object.assign({}, task, {
        title: translated.title || task.title,
        teaser: translated.teaser || task.teaser,
        prompt: translated.prompt || task.prompt,
        example: translated.example || localizeTaskExample(task.example),
        category: i18n.categories[task.category] || task.category
      });
    });

    let activeFilter = 'all';
    let activeCompany = 'all';
    let showAllCompanies = false;

    function difficultyLabel(level) {
      return i18n.difficulty[level] || i18n.difficulty.hard;
    }

    function difficultyDots(level) {
      return `<span class="pa-dot"></span><span class="pa-dot"></span><span class="pa-dot"></span>`;
    }

    function escapeHtml(value) {
      return String(value).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
    }

    function getDifficultyCounts() {
      return {
        easy: tasks.filter(t => t.difficulty === 'easy').length,
        medium: tasks.filter(t => t.difficulty === 'medium').length,
        hard: tasks.filter(t => t.difficulty === 'hard').length
      };
    }

    function getInterviewCompanies() {
      const counts = {};
      tasks.forEach(task => {
        if (!task.interview || !task.company) return;
        counts[task.company] = (counts[task.company] || 0) + 1;
      });
      return Object.entries(counts)
        .sort((a, b) => b[1] - a[1] || a[0].localeCompare(b[0], currentLocale))
        .map(([name, count]) => ({ name, count }));
    }

    function getVisibleTasks() {
      const query = document.getElementById('task-search').value.trim().toLowerCase();
      return tasks
        .filter(task => {
          const byDifficulty = activeFilter === 'all' || task.difficulty === activeFilter;
          const byInterview = activeFilter !== 'interview' || task.interview;
          const byCompany = activeCompany === 'all' || task.company === activeCompany;
          const matchesFilter = activeFilter === 'interview' ? byInterview : byDifficulty;
          const haystack = [task.title, task.category, task.company, task.teaser, task.prompt, difficultyLabel(task.difficulty)].join(' ').toLowerCase();
          const matchesSearch = !query || haystack.includes(query);
          return matchesFilter && byCompany && matchesSearch;
        })
        .sort((left, right) => {
          if (activeSort === 'difficulty') {
            const order = { easy: 1, medium: 2, hard: 3 };
            const diffLeft = order[left.difficulty] || 0;
            const diffRight = order[right.difficulty] || 0;
            let result = diffLeft - diffRight;
            if (sortDirection === 'desc') result = -result;
            return result || left.id - right.id;
          }
          return sortDirection === 'asc' ? left.id - right.id : right.id - left.id;
        });
    }

    function openInSandbox(taskId) {
      const task = tasks.find(item => item.id === taskId);
      if (!task) return;
      try { 
        localStorage.setItem(taskStorageKey, JSON.stringify(task)); 
        console.log('💾 Saved task to localStorage:', taskStorageKey);
      } catch (e) {
        console.error('❌ Failed to save task:', e);
      }
      window.location.href = sandboxUrl + '?task=' + encodeURIComponent(String(task.id));
    }

    // ✅ ИСПРАВЛЕННАЯ ФУНКЦИЯ: убраны номера из заголовков, в кружках только галочка для решённых
    function renderTasks() {
      const list = document.getElementById('task-list');
      const visibleTasks = getVisibleTasks();
      if (!visibleTasks.length) {
        list.innerHTML = '<div class="pa-empty-state">' + escapeHtml(i18n.emptyState) + '</div>';
        return;
      }
      list.innerHTML = visibleTasks.map(task => {
        const dots = difficultyDots(task.difficulty);
        const isSolved = isTaskSolved(task.id);
        const solvedClass = isSolved ? ' solved' : '';
        // ✅ Кружок: галочка для решённых, пусто для нерешённых (без номеров)
        const indexContent = isSolved ? '✓' : '';
        
        return `
          <button type="button" class="pa-task-card pa-open-button${solvedClass}" onclick="openInSandbox(${task.id})">
            <span class="pa-task-index" aria-hidden="true">${indexContent}</span>
            <div class="pa-task-main">
              <span class="pa-task-id">${escapeHtml(i18n.taskLabel.replace(':id', String(task.id)))}</span>
              <h3 class="pa-task-title">${escapeHtml(task.title)}</h3>
              <p class="pa-task-desc">${escapeHtml(task.teaser)}</p>
            </div>
            <div class="pa-task-meta">
              <span class="pa-difficulty ${task.difficulty}">${difficultyLabel(task.difficulty)}</span>
              <span>${task.interview ? escapeHtml(i18n.interviewTask) : escapeHtml(i18n.practiceTask)}</span>
              <span class="pa-row-dots ${task.difficulty}">${dots}</span>
            </div>
          </button>
        `;
      }).join('');
    }

    function renderDifficultyPills() {
      const container = document.getElementById('difficulty-pills');
      const counts = getDifficultyCounts();
      container.innerHTML = [
        { key: 'easy', label: i18n.difficultyPlural.easy, count: counts.easy },
        { key: 'medium', label: i18n.difficultyPlural.medium, count: counts.medium },
        { key: 'hard', label: i18n.difficultyPlural.hard, count: counts.hard }
      ].map(item => {
        const dots = difficultyDots(item.key);
        return `<button type="button" class="pa-difficulty-pill ${item.key} ${activeFilter === item.key ? 'active' : ''}" data-filter="${item.key}">
          <span class="pa-pill-dots ${item.key}">${dots}</span>
          <span>${item.label}</span>
          <span class="count">${item.count}</span>
        </button>`;
      }).join('');
      container.querySelectorAll('[data-filter]').forEach(button => {
        button.addEventListener('click', function () {
          const nextFilter = this.getAttribute('data-filter');
          activeFilter = activeFilter === nextFilter ? 'all' : nextFilter;
          activeCompany = 'all';
          renderAll();
        });
      });
    }

    function renderCompanyChips() {
      const container = document.getElementById('company-chips');
      const moreButton = document.getElementById('company-more-button');
      const companies = getInterviewCompanies();
      const total = tasks.filter(t => t.interview).length;
      const allButton = document.getElementById('all-company-button');
      const totalCount = document.getElementById('interview-total-count');
      const interviewMode = activeFilter === 'interview';
      const visibleLimit = 8;
      const shouldExpand = showAllCompanies || activeCompany !== 'all';
      const visibleCompanies = shouldExpand ? companies : companies.slice(0, visibleLimit);
      totalCount.textContent = String(total);
      allButton.classList.toggle('active', interviewMode && activeCompany === 'all');
      container.innerHTML = visibleCompanies.map(company => `
        <button type="button" class="pa-company-chip ${activeCompany === company.name ? 'active' : ''}" data-company="${escapeHtml(company.name)}">
          ${escapeHtml(company.name)} <span class="count">${company.count}</span>
        </button>
      `).join('');
      container.querySelectorAll('[data-company]').forEach(button => {
        button.addEventListener('click', function () {
          const companyName = this.getAttribute('data-company');
          activeCompany = activeCompany === companyName ? 'all' : companyName;
          activeFilter = 'interview';
          showAllCompanies = activeCompany !== 'all';
          renderAll();
        });
      });
      if (companies.length <= visibleLimit) { moreButton.hidden = true; return; }
      moreButton.hidden = false;
      moreButton.textContent = shouldExpand ? i18n.companyLess : i18n.companyMore;
    }

    function updateScoreDisplay() {
      const solvedIds = getSolvedTrainerTaskIds();
      let awardedCount = 0;
      solvedIds.forEach(taskId => {
        const awardKey = `python-academy-sandbox2-awarded::task-${taskId}`;
        if (localStorage.getItem(awardKey) === '1') {
          awardedCount++;
        }
      });
      const totalScore = awardedCount * POINTS_PER_TASK;
      const scoreElement = document.getElementById('total-score-display');
      if (scoreElement) {
        scoreElement.textContent = totalScore;
      }

      // Проверка завершения всех заданий
      const premiumCard = document.getElementById('premium');
      if (premiumCard && awardedCount === tasks.length && tasks.length > 0) {
        premiumCard.classList.add('pa-sidebar-cta');
        premiumCard.innerHTML = `
          <div style="text-align: center;">
            <h3 style="margin-bottom: 0.5rem;">🎉 ${escapeHtml(i18n.completedTitle)}</h3>
            <p style="font-size: 0.95rem; margin-bottom: 1.25rem;">${escapeHtml(i18n.completedBody)}</p>
            <a href="${@json(route('site.certificates.list'))}" class="pa-link-pill" style="background: var(--pa-accent); color: var(--pa-primary-dark); box-shadow: 0 10px 20px rgba(232, 190, 102, 0.3);">
              🏆 ${escapeHtml(i18n.getCertificate)}
            </a>
          </div>
        `;
        premiumCard.style.display = 'block';
      }
    }

    function renderAll() {
      renderDifficultyPills();
      renderCompanyChips();
      renderTasks();
      updateScoreDisplay();
    }

    document.getElementById('all-company-button').addEventListener('click', function () {
      activeCompany = 'all'; activeFilter = 'interview'; showAllCompanies = false; renderAll();
    });
    document.getElementById('company-more-button').addEventListener('click', function () {
      showAllCompanies = !showAllCompanies; renderAll();
    });
    document.querySelectorAll('.pa-sort-button').forEach(button => {
      button.addEventListener('click', function () {
        const sortType = this.getAttribute('data-sort');
        if (activeSort === sortType) {
          sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
          activeSort = sortType; sortDirection = 'asc';
        }
        document.querySelectorAll('.pa-sort-button').forEach(item => item.classList.remove('active'));
        this.classList.add('active');
        const indicator = this.querySelector('.sort-indicator');
        if (indicator) {
          indicator.textContent = sortDirection === 'asc' ? '↑' : '↓';
        }
        this.setAttribute('data-direction', sortDirection);
        renderTasks();
      });
    });
    document.getElementById('task-search').addEventListener('input', renderTasks);
    
    window.addEventListener('storage', function(e) {
      if (e.key && e.key.includes('python-academy-sandbox2-awarded')) {
        renderTasks();
      }
    });
    
    document.addEventListener('visibilitychange', function () {
      if (document.visibilityState === 'visible') renderTasks();
    });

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
          toggle.setAttribute('title', isDark ? i18n.themeTitleDark : i18n.themeTitleLight);
          toggle.setAttribute('aria-label', isDark ? i18n.themeAriaDark : i18n.themeAriaLight);
        }
      }
      var savedTheme = localStorage.getItem(storageKey);
      if (savedTheme !== 'dark' && savedTheme !== 'light') savedTheme = 'light';
      applyTheme(savedTheme);
      if (toggle) {
        toggle.addEventListener('click', function () {
          var nextTheme = body.classList.contains('theme-dark') ? 'light' : 'dark';
          localStorage.setItem(storageKey, nextTheme);
          applyTheme(nextTheme);
        });
      }
    }());

    function resetProgress() {
      if (!confirm(i18n.resetConfirm)) {
        return;
      }

      try {
        localStorage.removeItem(solvedTaskStorageKey);
        const awardedKeys = Object.keys(localStorage).filter(key => 
          key.startsWith('python-academy-sandbox2-awarded::task-')
        );
        awardedKeys.forEach(key => localStorage.removeItem(key));
        localStorage.removeItem(taskStorageKey);
        localStorage.removeItem('python-academy-sandbox2-history');
        const solutionKeys = Object.keys(localStorage).filter(key => 
          key.startsWith('python-academy-sandbox2-solution::')
        );
        solutionKeys.forEach(key => localStorage.removeItem(key));

        const resetEndpoint = '{{ route("site.layouts.sandbox2.reset") }}';
        if (resetEndpoint) {
          fetch(resetEndpoint, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            credentials: 'same-origin'
          }).catch(err => console.warn('⚠️ Backend reset failed:', err));
        }

        alert(i18n.resetDone);
        renderAll();
      } catch (error) {
        console.error('❌ Reset failed:', error);
        alert('⚠️ Ошибка при сбросе прогресса. Попробуйте обновить страницу.');
      }
    }

    document.addEventListener('DOMContentLoaded', function() {
      renderAll();
    });
  </script>
  @include('partials.public-animations-script')
</body>
</html>