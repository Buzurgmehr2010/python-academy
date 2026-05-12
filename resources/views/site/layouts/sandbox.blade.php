<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ __('Песочница Python — Python Academy') }}</title>
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fira+Mono:wght@400;500&amp;family=Fjalla+One&amp;family=Manrope:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
  
  <!-- ✅ Pyodide — выполнение кода в браузере -->
  <script src="https://cdn.jsdelivr.net/pyodide/v0.25.0/full/pyodide.js"></script>
  
  <style>
    /* 🔹 ПОЛНЫЙ ЗАПРЕТ КРАСНОГО + ИСПРАВЛЕНИЕ ВВОДА */
    * { box-sizing: border-box; }
    
    /* Убираем красное подчёркивание орфографии */
    textarea, .editor textarea {
      spellcheck: false !important;
      -webkit-user-modify: read-write-plaintext-only !important;
    }
    
    /* Блокируем все красные классы */
    .text-red-400, .text-red-500, .text-red-600, .text-error, .text-danger,
    .status-error, [class*="text-red"], [class*="error"] {
      color: var(--pa-accent) !important;
    }
    .bg-red-400, .bg-red-500, .bg-error, [class*="bg-red"] {
      background-color: var(--pa-warning-soft) !important;
    }
    .border-red-400, .border-error, [class*="border-red"] {
      border-color: var(--pa-accent) !important;
    }
    
    /* Убираем красные маркеры браузера */
    input:invalid, textarea:invalid {
      border-color: var(--pa-border) !important;
      box-shadow: none !important;
    }

    :root {
      --pa-bg: #fbfcff;
      --pa-surface: #ffffff;
      --pa-surface-soft: #f3f6fd;
      --pa-border: #d7e0f4;
      --pa-primary: #516dc7;
      --pa-primary-dark: #243a78;
      --pa-primary-soft: #7f96d9;
      --pa-accent: #e8be66;
      --pa-warning: #f59e0b;
      --pa-warning-soft: #fef3c7;
      --pa-text: #1d2842;
      --pa-muted: #68758f;
      --pa-shadow: 0 16px 38px rgba(44, 66, 122, 0.08);
      --pa-radius-xl: 34px;
      --pa-radius-lg: 26px;
      --pa-radius-md: 20px;
      --code-bg: #151b2c;
      --code-bg-soft: #1b243b;
    }

    body.theme-dark {
      --pa-bg: #0d1424;
      --pa-surface: #131c30;
      --pa-surface-soft: #1a243a;
      --pa-border: #283652;
      --pa-primary: #90a4e4;
      --pa-primary-dark: #eef3ff;
      --pa-primary-soft: #a9bae9;
      --pa-accent: #fbbf24;
      --pa-warning: #fbbf24;
      --pa-warning-soft: #423619;
      --pa-text: #eef3fb;
      --pa-muted: #b5bfd4;
      --pa-shadow: 0 20px 48px rgba(3, 7, 18, 0.46);
      --code-bg: #0f1626;
      --code-bg-soft: #18243c;
    }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: "Manrope", "Roboto", sans-serif;
      color: var(--pa-text);
      background: radial-gradient(circle at top left, rgba(127, 151, 234, 0.16), transparent 25%), 
                  radial-gradient(circle at top right, rgba(243, 199, 106, 0.1), transparent 22%),
                  linear-gradient(180deg, #fcfdff 0%, #f5f8fe 100%);
      transition: background 0.3s ease, color 0.3s ease;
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
    .pa-more-toggle { display: flex; align-items: center; gap: 0.35rem; }
    .pa-more-menu {
      position: absolute; top: 100%; left: -0.5rem; margin-top: 0.5rem;
      padding: 0.5rem 0; min-width: 200px;
      background: var(--pa-surface); border: 1px solid var(--pa-border);
      border-radius: 12px; box-shadow: var(--pa-shadow); z-index: 1000;
      transform: translateX(-50%) translateY(22px); opacity: 0; visibility: hidden;
      transition: transform 0.2s ease, opacity 0.2s ease; pointer-events: none;
    }
    .pa-more:hover .pa-more-menu, .pa-more:focus-within .pa-more-menu {
      transform: translateX(-50%) translateY(0); opacity: 1; visibility: visible; pointer-events: auto;
    }
    .pa-more-menu a {
      display: block; padding: 0.7rem 1.2rem; color: var(--pa-text);
      font-weight: 600; font-size: 0.9rem; transition: background 0.15s ease;
    }
    .pa-more-menu a:hover { background: var(--pa-surface-soft); color: var(--pa-primary); }

    /* 🔹 ПЕРЕКЛЮЧАТЕЛЬ ТЕМЫ В НАВБАРЕ */
    .pa-theme-toggle {
      display: inline-flex; align-items: center; justify-content: center;
      width: 44px; height: 44px; border-radius: 8px;
      background: transparent; color: var(--pa-text); transition: all 0.2s ease;
      border: 1px solid var(--pa-border);
      cursor: pointer;
    }
    .pa-theme-toggle:hover {
      background: rgba(81, 109, 199, 0.08); color: var(--pa-primary);
    }
    .pa-theme-toggle svg { width: 18px; height: 18px; }
    .pa-theme-toggle [data-icon-sun] { display: none; }
    .pa-theme-toggle [data-icon-moon] { display: block; }
    body.theme-dark .pa-theme-toggle [data-icon-sun] { display: block; }
    body.theme-dark .pa-theme-toggle [data-icon-moon] { display: none; }

    .page { width: min(1340px, calc(100% - 1.6rem)); margin: 0 auto; padding: 6.25rem 0 1.2rem; }

    .sb-intro { margin-bottom: 0.75rem; padding: 0.25rem 0.1rem 0.5rem; border: 0; background: transparent; box-shadow: none; }
    .sb-intro h1 { margin: 0; font-size: clamp(1.25rem, 1.8vw, 1.6rem); line-height: 1.3; letter-spacing: 0.01em; }
    .sb-intro p { margin: 0.45rem 0 0; color: var(--pa-muted); font-size: 0.92rem; line-height: 1.6; }

    .sb-workspace {
      display: grid; grid-template-columns: 270px minmax(0, 1fr) minmax(330px, 0.95fr);
      gap: 0.7rem; min-height: 620px;
    }

    .sb-card { border: 0; border-radius: 0; background: transparent; box-shadow: none; }
    .sb-sidebar { display: flex; flex-direction: column; overflow: hidden; }

    .sb-side-tabs {
      display: flex; align-items: center; gap: 0.45rem;
      padding: 0.62rem 0.5rem 0.55rem;
      border-bottom: 1px solid rgba(206, 217, 244, 0.75); background: transparent;
    }
    .sb-side-tabs button {
      border: 1px solid transparent; border-radius: 999px;
      padding: 0.42rem 0.7rem; font-size: 0.8rem; font-weight: 800;
      background: transparent; color: var(--pa-muted); cursor: pointer;
    }
    .sb-side-tabs button.is-active {
      color: #ffffff; background: var(--pa-primary); border-color: rgba(81, 109, 199, 0.2);
    }

    .sb-side-scroll { padding: 0.62rem 0.5rem; overflow: auto; display: grid; gap: 0.7rem; }
    .section { margin: 0; }
    .section h3 { margin: 0 0 0.62rem; font-size: 0.9rem; color: var(--text); letter-spacing: 0.01em; }

    .task-context {
      padding: 0.72rem; border-radius: 10px;
      border: 1px dashed rgba(81, 109, 199, 0.34);
      background: rgba(81, 109, 199, 0.06);
    }
    body.theme-dark .task-context {
      border-color: rgba(144, 164, 228, 0.34); background: rgba(144, 164, 228, 0.1);
    }
    .task-context[hidden] { display: none; }
    .task-context h3 { margin: 0; font-size: 0.9rem; line-height: 1.45; }
    .task-context p { margin: 0.55rem 0 0; color: var(--pa-muted); font-size: 0.84rem; line-height: 1.5; }

    .task-badges { display: flex; flex-wrap: wrap; gap: 0.4rem; margin-top: 0.58rem; }
    .task-badge {
      display: inline-flex; align-items: center; justify-content: center;
      padding: 0.24rem 0.55rem; border-radius: 999px;
      background: rgba(81, 109, 199, 0.14); color: var(--pa-primary-dark);
      font-size: 0.72rem; font-weight: 800;
    }
    body.theme-dark .task-badge { background: rgba(144, 164, 228, 0.18); }

    .task-code {
      margin: 0.6rem 0 0; padding: 0.62rem; border-radius: 8px;
      border: 1px solid rgba(148, 163, 184, 0.24); background: var(--code-bg-soft);
      color: #e6ecff; font-size: 0.77rem; line-height: 1.5;
      white-space: pre-wrap; overflow-x: auto;
    }

    .task-links { display: flex; flex-wrap: wrap; gap: 0.44rem; margin-top: 0.62rem; }
    .task-links a, .task-links button {
      display: inline-flex; align-items: center; justify-content: center;
      border: 1px solid var(--pa-border); border-radius: 999px;
      padding: 0.5rem 0.72rem; font-size: 0.78rem; font-weight: 700;
      cursor: pointer; background: transparent; color: var(--pa-text);
    }
    .task-links a {
      border-color: rgba(81, 109, 199, 0.3); color: var(--pa-primary-dark);
      background: rgba(81, 109, 199, 0.06);
    }
    body.theme-dark .task-links a {
      border-color: rgba(144, 164, 228, 0.34); background: rgba(144, 164, 228, 0.12);
    }

    .steps { list-style: none; margin: 0; padding: 0; display: grid; gap: 0.46rem; }
    .step {
      padding: 0.62rem; border-radius: 8px; border: 0;
      background: transparent; color: var(--pa-muted);
      font-size: 0.82rem; line-height: 1.5;
    }
    .step strong { display: block; margin-bottom: 0.2rem; color: var(--pa-text); }

    .examples { display: grid; gap: 0.46rem; }
    .example-button {
      width: 100%; border: 0; border-radius: 8px; background: transparent;
      color: var(--pa-text); text-align: left; padding: 0.62rem 0.65rem;
      font-size: 0.82rem; font-weight: 700; cursor: pointer;
    }
    .example-button.active, .example-button:hover {
      background: rgba(81, 109, 199, 0.12); color: var(--pa-primary-dark);
    }
    body.theme-dark .example-button.active, body.theme-dark .example-button:hover {
      background: rgba(144, 164, 228, 0.18);
    }

    .hint {
      padding: 0.62rem; border-radius: 8px; border: 0;
      color: var(--pa-muted); font-size: 0.82rem; line-height: 1.5;
      background: transparent;
    }

    .sb-editor {
      overflow: hidden; background: var(--code-bg);
      border: 1px solid rgba(59, 74, 112, 0.9); border-radius: 12px;
      box-shadow: none; display: flex; flex-direction: column; color: #d9e2ff;
    }
    body.theme-dark .sb-editor, body.theme-dark .sb-console {
      border-color: rgba(66, 84, 128, 0.9);
    }

    .sb-editor-head {
      display: flex; align-items: center; justify-content: space-between;
      gap: 0.7rem; padding: 0.72rem 0.86rem;
      border-bottom: 1px solid rgba(148, 163, 184, 0.15); background: #1d2843;
    }

    .sb-editor-badges { display: flex; align-items: center; gap: 0.46rem; }
    .sb-editor-badge {
      display: inline-flex; align-items: center; justify-content: center;
      padding: 0.32rem 0.58rem; border-radius: 8px;
      border: 1px solid rgba(147, 171, 229, 0.3);
      background: rgba(102, 126, 188, 0.24); color: #dce6ff;
      font-size: 0.76rem; font-weight: 700; cursor: pointer;
    }

    .editor {
      flex: 1; border: 0; border-radius: 0; background: transparent;
      min-height: 0; display: flex; flex-direction: column; box-shadow: none;
    }
    .editor-top {
      padding: 0.62rem 0.84rem; background: #202c47;
      border-bottom: 1px solid rgba(148, 163, 184, 0.12);
      color: rgba(220, 230, 255, 0.9); font-size: 0.82rem;
      display: flex; align-items: center; justify-content: space-between;
    }
    .editor textarea {
      width: 100%; flex: 1; min-height: 360px; padding: 0.92rem 1rem;
      border: none; resize: none; background: #161f34; color: #e2e8ff;
      font-family: "Fira Mono", "SFMono-Regular", Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
      font-size: 0.9rem; line-height: 1.6; outline: none;
      /* 🔹 Исправление: отключаем спеллчек и красное подчёркивание */
      spellcheck: false;
      -webkit-user-modify: read-write-plaintext-only;
    }

    .sb-editor-footer {
      display: flex; align-items: center; justify-content: space-between;
      gap: 0.8rem; padding: 0.62rem 0.84rem;
      border-top: 1px solid rgba(148, 163, 184, 0.16); background: #1d2843;
    }

    .sb-status { font-size: 0.8rem; color: rgba(212, 221, 243, 0.92); transition: color 0.2s ease; }
    .sb-status.text-warning { color: var(--pa-accent) !important; }
    .sb-status.text-success { color: #22c55e !important; }
    .sb-status.text-neutral { color: var(--pa-muted) !important; }

    .toolbar { display: flex; align-items: center; gap: 0.46rem; margin: 0; }
    .toolbar button {
      border: 1px solid transparent; border-radius: 999px;
      padding: 0.58rem 0.92rem; font-size: 0.82rem; font-weight: 700; cursor: pointer;
    }
    .toolbar button.button {
      background: linear-gradient(135deg, var(--pa-primary) 0%, #7f96d9 100%); color: #ffffff;
    }
    .toolbar button.button-secondary {
      background: rgba(255, 255, 255, 0.14); color: #dbe6ff;
      border-color: rgba(148, 163, 184, 0.22);
    }

    .sb-console {
      overflow: hidden; background: var(--code-bg);
      border: 1px solid rgba(59, 74, 112, 0.9); border-radius: 12px;
      box-shadow: none; display: flex; flex-direction: column; color: #d9e2ff;
    }
    .sb-console-tabs {
      display: flex; align-items: center; gap: 0.28rem;
      padding: 0.62rem 0.72rem; border-bottom: 1px solid rgba(148, 163, 184, 0.15);
      background: #1d2843;
    }
    .sb-console-tabs button {
      border: 1px solid transparent; background: transparent;
      color: rgba(212, 221, 243, 0.92); border-radius: 8px;
      padding: 0.42rem 0.62rem; font-size: 0.8rem; font-weight: 700; cursor: default;
    }
    .sb-console-tabs button.is-active {
      background: rgba(102, 126, 188, 0.24); border-color: rgba(147, 171, 229, 0.3);
      color: #eef3ff;
    }

    .output {
      margin: 0; min-height: 100%; height: 100%; padding: 0.9rem;
      border-radius: 0; border: 0; background: #161f34; color: #e2e8ff;
      font-family: "Fira Mono", "SFMono-Regular", Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
      font-size: 0.86rem; line-height: 1.55; white-space: pre-wrap; overflow-x: auto;
    }

    .sandbox-input {
      width: 100%; min-height: 110px; resize: vertical;
      border: 1px solid var(--pa-border); border-radius: 18px;
      background: rgba(255, 255, 255, 0.9); color: var(--pa-text);
      padding: 0.9rem 1rem; font: 500 0.92rem/1.6 "Fira Mono", monospace;
    }
    body.theme-dark .sandbox-input {
      background: rgba(19, 28, 48, 0.92); color: var(--pa-text);
    }

    @media (max-width: 1240px) {
      .sb-workspace { grid-template-columns: 250px minmax(0, 1fr) minmax(280px, 0.9fr); }
    }
    @media (max-width: 1024px) {
      .sb-workspace { grid-template-columns: 1fr; }
      .sb-sidebar, .sb-editor, .sb-console { min-height: 360px; }
    }
    @media (max-width: 760px) {
      .topbar { padding: 0.55rem 0.65rem; }
      .topbar-left, .topbar-actions { width: 100%; }
      .topbar-actions { justify-content: flex-end; }
      .brand-mark strong { font-size: 0.95rem; }
      .brand-mark span { font-size: 0.62rem; }
      .links a, .links button { height: 38px; }
      .page { padding-top: 6.7rem; }
    }
  </style>
  @include('partials.public-animations-head')
</head>
<body>
  @include('partials.public-navbar')

  <div class="page">
    <section class="sb-intro">
      <h1 id="sandbox-title">{{ __('Песочница Python') }}</h1>
      <p id="sandbox-subtitle">{{ __('Тут вы можете свободно экспериментировать с Python: менять код, пробовать примеры и смотреть результат в реальном времени.') }}</p>
    </section>

    <div class="sb-workspace">
      <aside class="sb-card sb-sidebar">
        <div class="sb-side-tabs">
          <button type="button" class="is-active">{{ __('Примеры') }}</button>
          <button type="button">{{ __('Пакеты') }}</button>
        </div>
        <div class="sb-side-scroll">
          <div class="section task-context" id="trainer-task-context" hidden>
            <h3 id="task-context-title">{{ __('Задача из тренажёра') }}</h3>
            <p id="task-context-description"></p>
            <div class="task-badges">
              <span class="task-badge" id="task-context-difficulty"></span>
              <span class="task-badge" id="task-context-category"></span>
            </div>
            <pre class="task-code" id="task-context-example"></pre>
            <div class="task-links">
              <a href="{{ route('site.layouts.trainer') }}">{{ __('Вернуться в тренажёр') }}</a>
              <button type="button" id="task-context-clear">{{ __('Очистить задачу') }}</button>
            </div>
          </div>

          <div class="section">
            <h3>{{ __('Примеры кода') }}</h3>
            <div class="examples">
              <button type="button" class="example-button active" data-code="print('Python песочница')\n">Hello World</button>
              <button type="button" class="example-button" data-code="name = input('Как вас зовут? ')\nprint('Привет, ' + name + '!')\n">{{ __('Интерактивный ввод') }}</button>
              <button type="button" class="example-button" data-code="a = int(input('Первое число: '))\nb = int(input('Второе число: '))\nprint('Сумма =', a + b)\n">{{ __('Сложение чисел') }}</button>
              <button type="button" class="example-button" data-code="n = int(input('Введите число: '))\nif n > 5:\n    print('Больше 5')\nelse:\n    print('5 или меньше')\n">{{ __('Условный оператор') }}</button>
            </div>
          </div>

          <div class="section">
            <h3>{{ __('Рекомендованные задания') }}</h3>
            <ul class="steps">
              <li class="step"><strong>{{ __('1. Обычный вывод') }}</strong> {{ __('Напишите сообщение через') }} <code>print</code>.</li>
              <li class="step"><strong>{{ __('2. Ввод текста') }}</strong> {{ __('Используйте') }} <code>input()</code> {{ __('и выведите ответ.') }}</li>
              <li class="step"><strong>{{ __('3. Арифметика') }}</strong> {{ __('Сложите два числа, введённые пользователем.') }}</li>
              <li class="step"><strong>{{ __('4. Условие') }}</strong> {{ __('Проверьте, больше ли число 5.') }}</li>
              <li class="step"><strong>{{ __('5. Список') }}</strong> {{ __('Создайте список и выведите его длину.') }}</li>
            </ul>
          </div>

          <div class="section">
            <h3>{{ __('Совет') }}</h3>
            <div class="hint">{{ __('Пишите короткие фрагменты и чаще нажимайте «Запустить» — так проще отлаживать решение шаг за шагом.') }}</div>
          </div>

          {{-- <div class="section">
            <h3>{{ __('Установка пакетов') }}</h3>
            <div class="hint" style="font-size:0.78rem">
              <p style="margin:0 0 0.4rem">В режиме <strong>🌐 Браузер</strong> доступны:</p>
              <code style="display:block;padding:0.3rem 0.5rem;background:var(--code-bg-soft);border-radius:6px;font-size:0.75rem;margin:0.3rem 0">
                import micropip<br>
                await micropip.install('numpy')<br>
                import numpy as np
              </code>
              <p style="margin:0.4rem 0 0;font-size:0.75rem;color:var(--pa-muted)">
                ⚠️ Не все PyPI-пакеты совместимы с Pyodide.
                <a href="https://pyodide.org/en/stable/usage/packages-in-pyodide.html" target="_blank" style="color:var(--pa-primary)">Список поддерживаемых</a>
              </p>
            </div>
          </div> --}}

          <div class="section">
            <h3>{{ __('Ввод для программы') }}</h3>
            <textarea id="python-stdin" class="sandbox-input" placeholder="{{ __('Каждое значение с новой строки. Это содержимое попадёт в stdin программы.') }}"></textarea>
          </div>
        </div>
      </aside>

      <!-- 🔹 РЕДАКТОР С PYODIDE (код работает сразу) -->
      <section class="sb-card sb-editor">
        <div class="sb-editor-head">
          <div class="sb-editor-badges">
            <span class="sb-editor-badge">Python 3.11</span>
            <span class="sb-editor-badge">main.py</span>
            <span class="sb-editor-badge" id="modeBadge" style="cursor:pointer" title="Переключить режим">🌐 Браузер</span>
          </div>
          <div class="d-flex align-items-center gap-3">
            <span class="sb-status" id="pyodideStatus">
              <span id="pyodideLoading">⏳ Загрузка...</span>
              <span id="pyodideReady" style="display:none;color:#22c55e">● Готов</span>
              <span id="pyodideWarn" style="display:none;color:var(--pa-accent)">● Внимание</span>
            </span>
            <span class="sb-status" id="sandbox-status">{{ __('Sandbox готов') }}</span>
          </div>
        </div>

        <div class="editor">
          <div class="editor-top">
            <span>{{ __('Редактор Python') }}</span>
            <span id="executionLabel">🌐 Выполнение в браузере</span>
          </div>
          <!-- 🔹 Добавлено spellcheck="false" -->
          <textarea id="python-code" spellcheck="false" class="w-full h-full p-4 font-mono text-sm bg-[#161f34] text-[#e2e8ff] resize-none focus:outline-none" placeholder="{{ __('Напишите код на Python...') }}">print('Python песочница')

text = input('Введите что-нибудь: ')
print('Вы написали:', text)</textarea>
        </div>

        <div class="sb-editor-footer">
          <div class="d-flex align-items-center gap-3">
            <span class="sb-status" id="runningStatus" style="display:none">
              ⏳ Выполнение... <button id="stopBtn" style="background:none;border:none;cursor:pointer;color:var(--pa-accent);font-weight:600;font-size:0.75rem;margin-left:0.5rem">[Остановить]</button>
            </span>
            <span class="sb-status" id="sandbox-status">{{ __('Sandbox готов') }}</span>
          </div>
          <div class="toolbar">
            <button class="button" id="run-button">▶ {{ __('Запустить') }}</button>
            <button class="button button-secondary" id="reset-button">{{ __('Сбросить') }}</button>
          </div>
        </div>
      </section>

      <aside class="sb-card sb-console">
        <div class="sb-console-tabs">
          <button type="button" class="is-active">{{ __('Консоль') }}</button>
          <button type="button">{{ __('Графики') }}</button>
        </div>
        <div class="output" id="python-output">{{ __('Нажмите «Запустить», чтобы увидеть результат.') }}</div>
      </aside>
    </div>
  </div>

  @include('partials.public-footer')

  <script>
    // ========================
    // 🔹 ТЕМНАЯ/СВЕТЛАЯ ТЕМА — ЧЕРЕЗ НАВБАР
    // ========================
    (function initThemeToggle() {
      const storageKey = 'python-academy-theme';
      const body = document.body;
      
      // Ищем переключатель в навбаре по стандартным атрибутам
      const toggle = document.querySelector('[data-theme-toggle]');
      const sunIcon = document.querySelector('[data-icon-sun]');
      const moonIcon = document.querySelector('[data-icon-moon]');
      
      // Применяем тему
      function applyTheme(theme) {
        const isDark = theme === 'dark';
        body.classList.toggle('theme-dark', isDark);
        
        // Переключаем иконки, если они есть
        if (sunIcon) sunIcon.style.display = isDark ? 'block' : 'none';
        if (moonIcon) moonIcon.style.display = isDark ? 'none' : 'block';
        
        // Обновляем aria-label для доступности
        if (toggle) {
          toggle.setAttribute('title', isDark ? '{{ __("Светлая тема") }}' : '{{ __("Тёмная тема") }}');
          toggle.setAttribute('aria-label', isDark ? '{{ __("Включена светлая тема") }}' : '{{ __("Включена тёмная тема") }}');
        }
      }
      
      // Загружаем сохранённую тему или определяем по системе
      let savedTheme = null;
      try {
        savedTheme = localStorage.getItem(storageKey);
      } catch (e) { savedTheme = null; }
      
      if (savedTheme === 'dark' || savedTheme === 'light') {
        applyTheme(savedTheme);
      } else {
        // Автоопределение по системным настройкам
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        applyTheme(prefersDark ? 'dark' : 'light');
      }
      
      // Обработчик переключения
      if (toggle) {
        toggle.addEventListener('click', function() {
          const isDark = body.classList.contains('theme-dark');
          const nextTheme = isDark ? 'light' : 'dark';
          try {
            localStorage.setItem(storageKey, nextTheme);
          } catch (e) {}
          applyTheme(nextTheme);
        });
      }
    })();

    // ========================
    // 🔹 ГЛОБАЛЬНЫЕ ПЕРЕМЕННЫЕ ПЕСОЧНИЦЫ
    // ========================
    const codeEl = document.getElementById('python-code');
    const outputEl = document.getElementById('python-output');
    const runBtn = document.getElementById('run-button');
    const resetBtn = document.getElementById('reset-button');
    const statusEl = document.getElementById('sandbox-status');
    const modeBadge = document.getElementById('modeBadge');
    const executionLabel = document.getElementById('executionLabel');
    const pyodideStatus = document.getElementById('pyodideStatus');
    const pyodideLoading = document.getElementById('pyodideLoading');
    const pyodideReady = document.getElementById('pyodideReady');
    const pyodideWarn = document.getElementById('pyodideWarn');
    const runningStatus = document.getElementById('runningStatus');
    const stopBtn = document.getElementById('stopBtn');
    
    let pyodide = null;
    let isRunning = false;
    let executionMode = 'pyodide';
    let pyodideTimeout = null;
    
    // ========================
    // 🔹 PYODIDE: ИНИЦИАЛИЗАЦИЯ
    // ========================
    async function initPyodide() {
      if (typeof loadPyodide === 'undefined') {
        pyodideLoading.style.display = 'none';
        pyodideWarn.style.display = 'inline';
        return;
      }
      
      try {
        pyodide = await loadPyodide({
          indexURL: 'https://cdn.jsdelivr.net/pyodide/v0.25.0/full/',
          stdout: (text) => appendOutput(text + '\n'),
          stderr: (text) => appendOutput('⚠️ ' + text + '\n'),
          stdin: () => {
            const val = prompt('📥 Введите данные для input():');
            return val !== null ? val : '';
          }
        });
        
        await pyodide.loadPackage(['micropip']);
        
        pyodideLoading.style.display = 'none';
        pyodideReady.style.display = 'inline';
        appendOutput('🟢 Python 3.11 загружен в браузер.\n');
        appendOutput('💡 Поддерживаются: numpy, pandas, matplotlib.\n');
        appendOutput('   Пример: import micropip; await micropip.install("numpy")\n\n');
        
      } catch (err) {
        pyodideLoading.style.display = 'none';
        pyodideWarn.style.display = 'inline';
        appendOutput(`⚠️ Не удалось загрузить браузерный режим: ${err.message}\n`);
        console.warn('[Pyodide]', err);
      }
    }
    
    // ========================
    // 🔹 ВЫПОЛНЕНИЕ КОДА
    // ========================
    async function runCode() {
      if (isRunning) return;
      
      isRunning = true;
      runBtn.disabled = true;
      outputEl.textContent = '';
      runningStatus.style.display = 'inline';
      
      const code = codeEl.value;
      const stdin = document.getElementById('python-stdin')?.value || '';
      
      try {
        if (executionMode === 'pyodide' && pyodide) {
          await runPyodide(code, stdin);
        } else {
          await runServer(code, stdin);
        }
      } catch (e) {
        appendOutput(`\n⚠️ ${e.message || e}`);
        statusEl.textContent = '⚠️ Выполнено с предупреждением';
        statusEl.className = 'sb-status text-warning';
      } finally {
        cleanup();
      }
    }
    
    async function runPyodide(code, stdin) {
      executionLabel.textContent = '🌐 Выполнение в браузере';
      
      if (stdin) {
        pyodide.setStdin({
          stdin: () => {
            const lines = stdin.split('\n');
            return lines.shift() || '';
          }
        });
      }
      
      const timeout = 10000;
      pyodideTimeout = setTimeout(() => {
        try { pyodide.runPython('import sys; sys.exit()'); } catch(e) {}
        appendOutput('\n⚠️ Таймаут (10 сек)');
        statusEl.textContent = '⏱ Таймаут';
        statusEl.className = 'sb-status text-warning';
        cleanup();
      }, timeout);
      
      try {
        const result = await pyodide.runPythonAsync(code);
        clearTimeout(pyodideTimeout);
        if (result !== undefined && result !== null && result !== '') {
          appendOutput(`\n[Возвращено]: ${result}`);
        }
        statusEl.textContent = '✅ Выполнено';
        statusEl.className = 'sb-status text-success';
      } catch (err) {
        appendOutput('\n⚠️ Ошибка: ' + err.toString());
        statusEl.textContent = '⚠️ Ошибка';
        statusEl.className = 'sb-status text-warning';
      }
    }
    
    async function runServer(code, stdin) {
      executionLabel.textContent = '🖥 Выполнение на сервере';
      
      const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
      const endpoint = "{{ route('site.layouts.sandbox.run') }}";
      
      outputEl.textContent = '{{ __("Запуск...") }}';
      statusEl.textContent = '{{ __("Выполняем код...") }}';
      
      try {
        const res = await fetch(endpoint, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json'
          },
          body: JSON.stringify({ code, stdin })
        });
        
        const data = await res.json();
        
        if (!res.ok) {
          throw new Error(data.message || data.stderr || '{{ __("Ошибка сервера") }}');
        }
        
        let rendered = '';
        if (data.stdout) rendered += data.stdout;
        if (data.stderr) rendered += (rendered ? '\n' : '') + data.stderr;
        
        outputEl.textContent = rendered || '{{ __("Программа завершилась без вывода.") }}';
        statusEl.textContent = data.success 
          ? `✅ Успешно · ⏱ ${data.time || '?'}s`
          : `⚠️ Выполнено с предупреждением · Код ${data.exit_code || '?'}`;
        statusEl.className = data.success ? 'sb-status text-success' : 'sb-status text-warning';
          
      } catch (e) {
        outputEl.textContent = `💡 ${e.message}`;
        statusEl.textContent = 'Режим сервера временно недоступен';
        statusEl.className = 'sb-status text-neutral';
      }
    }
    
    function appendOutput(text) {
      outputEl.textContent += text;
      outputEl.scrollTop = outputEl.scrollHeight;
    }
    
    function cleanup() {
      isRunning = false;
      runBtn.disabled = false;
      runningStatus.style.display = 'none';
      if (pyodideTimeout) clearTimeout(pyodideTimeout);
    }
    
    function resetCode() {
      codeEl.value = `print('Python песочница')

text = input('Введите что-нибудь: ')
print('Вы написали:', text)`;
      outputEl.textContent = '{{ __("Нажмите «Запустить», чтобы увидеть результат.") }}';
      statusEl.textContent = '{{ __("Sandbox готов") }}';
      statusEl.className = 'sb-status text-neutral';
      cleanup();
    }
    
    function toggleMode() {
      executionMode = executionMode === 'server' ? 'pyodide' : 'server';
      
      if (executionMode === 'pyodide') {
        modeBadge.textContent = '🌐 Браузер';
        pyodideStatus.style.display = 'inline';
        executionLabel.textContent = '🌐 Выполнение в браузере';
        if (!pyodide) initPyodide();
      } else {
        modeBadge.textContent = '🖥 Сервер';
        pyodideStatus.style.display = 'none';
        executionLabel.textContent = '🖥 Выполнение на сервере';
      }
      localStorage.setItem('sandbox-mode', executionMode);
    }
    
    // ========================
    // 🔹 ОБРАБОТЧИКИ
    // ========================
    runBtn.addEventListener('click', runCode);
    resetBtn.addEventListener('click', resetCode);
    modeBadge.addEventListener('click', toggleMode);
    stopBtn.addEventListener('click', () => {
      if (pyodideTimeout) clearTimeout(pyodideTimeout);
      if (pyodide) {
        try { pyodide.runPython('import sys; sys.exit()'); } catch(e) {}
      }
      appendOutput('\n⚠️ Остановлено пользователем');
      cleanup();
    });
    
    document.querySelectorAll('.example-button').forEach(btn => {
      btn.addEventListener('click', function() {
        document.querySelectorAll('.example-button').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        codeEl.value = this.getAttribute('data-code');
        outputEl.textContent = '{{ __("Пример загружен. Нажмите «Запустить» ▶") }}';
      });
    });
    
    document.addEventListener('DOMContentLoaded', () => {
      initPyodide();
      if (localStorage.getItem('sandbox-mode') === 'server') {
        executionMode = 'server';
        toggleMode();
      }
    });

    // ========================
    // 🔹 ЗАДАЧИ, L10N (без Gemini)
    // ========================
    var sandboxI18n = {
      launching: @json(__('Запуск...')),
      running: @json(__('Выполняем код в sandbox...')),
      validationError: @json(__('Ошибка валидации запроса.')),
      executeError: @json(__('Не удалось выполнить код.')),
      requestError: @json(__('Ошибка запроса к sandbox')),
      finishedNoOutput: @json(__('Программа завершилась без вывода.')),
      timeout: @json(__('Остановлено по таймауту')),
      done: @json(__('Готово')),
      exitCode: @json(__('код выхода')),
      connectSandboxError: @json(__('Не удалось связаться с sandbox.')),
      sandboxUnavailable: @json(__('Sandbox недоступен')),
      ready: @json(__('Sandbox готов')),
      loadedExample: @json(__('Пример загружен. Нажмите «Запустить», чтобы увидеть результат.')),
      loadedTask: @json(__('Задача загружена. Нажмите «Запустить», чтобы проверить решение.')),
      taskLabel: @json(__('Задача #:id: :title')),
      easy: @json(__('Лёгкая')),
      medium: @json(__('Средняя')),
      hard: @json(__('Сложная')),
      trainer: @json(__('Тренажёр')),
      noExample: @json(__('Пример не указан.')),
      taskSandboxTitle: @json(__('Песочница Python для решения задачи')),
      taskSandboxSubtitle: @json(__('Задача загружена из тренажёра. Стартовый код уже подставлен в редактор, можно сразу приступать к решению.')),
      sandboxTitle: @json(__('Песочница Python')),
      sandboxSubtitle: @json(__('Тут вы можете свободно экспериментировать с Python: менять код, пробовать примеры и смотреть результат в реальном времени.')),
      exampleFromLessonTitle: @json(__('пример из урока')),
      exampleLoadedTitle: @json(__('Песочница Python: :title')),
      exampleLoadedSubtitle: @json(__('Код примера загружен из урока. Нажмите «Запустить» и меняйте код под свои эксперименты.'))
    };
    var defaultCode = "print('Python песочница')\n\ntext = input('Введите что-нибудь: ')\nprint('Вы написали:', text)";
    var defaultInput = "Привет из stdin\n";
    var taskStorageKey = 'python-academy-selected-task';
    var currentLocale = @json(app()->getLocale());
    var currentTask = null;
    var currentExampleCode = null;
    var runEndpoint = "{{ route('site.layouts.sandbox.run') }}";

    function localizeTaskExample(example) {
      if (!example) return example;
      if (currentLocale === 'en') return example.replace(/^Ввод:/gm, 'Input:').replace(/^Вывод:/gm, 'Output:');
      if (currentLocale === 'tg') return example.replace(/^Ввод:/gm, 'Воридот:').replace(/^Вывод:/gm, 'Натиҷа:');
      return example;
    }

    function setActiveExample(button) {
      document.querySelectorAll('.example-button').forEach(item => item.classList.remove('active'));
      if (button) button.classList.add('active');
    }

    function decodeBase64Url(value) {
      if (!value) return null;
      try {
        var normalized = value.replace(/-/g, '+').replace(/_/g, '/');
        while (normalized.length % 4 !== 0) normalized += '=';
        var binary = window.atob(normalized);
        var bytes = Uint8Array.from(binary, c => c.charCodeAt(0));
        return typeof TextDecoder !== 'undefined' ? new TextDecoder().decode(bytes) : binary;
      } catch (e) { return null; }
    }

    function initExampleFromGuide(params) {
      var encodedExample = params.get('example');
      if (!encodedExample) return false;
      var decodedCode = decodeBase64Url(encodedExample);
      if (!decodedCode) return false;
      var exampleTitle = params.get('example_title') || sandboxI18n.exampleFromLessonTitle;
      currentExampleCode = decodedCode;
      document.getElementById('sandbox-title').textContent = sandboxI18n.exampleLoadedTitle.replace(':title', exampleTitle);
      document.getElementById('sandbox-subtitle').textContent = sandboxI18n.exampleLoadedSubtitle;
      codeEl.value = decodedCode;
      document.getElementById('python-stdin').value = defaultInput;
      outputEl.textContent = sandboxI18n.loadedExample;
      statusEl.textContent = sandboxI18n.ready;
      statusEl.className = 'sb-status text-neutral';
      setActiveExample(null);
      return true;
    }

    (function initSandboxState() {
      var rawTask = null;
      var params = new URLSearchParams(window.location.search);
      if (params.get('task')) {
        try { rawTask = localStorage.getItem(taskStorageKey); } catch (e) { rawTask = null; }
        if (!rawTask) { codeEl.value = defaultCode; document.getElementById('python-stdin').value = defaultInput; return; }
        try {
          currentTask = JSON.parse(rawTask);
          if (currentTask?.example) currentTask.example = localizeTaskExample(currentTask.example);
        } catch (e) { currentTask = null; }
        if (!currentTask?.initial) { codeEl.value = defaultCode; document.getElementById('python-stdin').value = defaultInput; return; }
        document.getElementById('trainer-task-context').hidden = false;
        document.getElementById('task-context-title').textContent = sandboxI18n.taskLabel.replace(':id', currentTask.id).replace(':title', currentTask.title);
        document.getElementById('task-context-description').textContent = currentTask.prompt || currentTask.teaser || '';
        document.getElementById('task-context-difficulty').textContent = currentTask.difficulty === 'easy' ? sandboxI18n.easy : currentTask.difficulty === 'medium' ? sandboxI18n.medium : sandboxI18n.hard;
        document.getElementById('task-context-category').textContent = currentTask.category || sandboxI18n.trainer;
        document.getElementById('task-context-example').textContent = currentTask.example || sandboxI18n.noExample;
        document.getElementById('sandbox-title').textContent = sandboxI18n.taskSandboxTitle;
        document.getElementById('sandbox-subtitle').textContent = sandboxI18n.taskSandboxSubtitle;
        codeEl.value = currentTask.initial;
        document.getElementById('python-stdin').value = defaultInput;
        outputEl.textContent = sandboxI18n.loadedTask;
        statusEl.textContent = sandboxI18n.ready;
        statusEl.className = 'sb-status text-neutral';
        currentExampleCode = null;
        setActiveExample(null);
        return;
      }
      if (initExampleFromGuide(params)) return;
      currentExampleCode = null;
      codeEl.value = defaultCode;
      document.getElementById('python-stdin').value = defaultInput;
    })();

    document.getElementById('task-context-clear')?.addEventListener('click', function() {
      currentTask = null; currentExampleCode = null;
      try { localStorage.removeItem(taskStorageKey); } catch (e) {}
      document.getElementById('trainer-task-context').hidden = true;
      document.getElementById('sandbox-title').textContent = sandboxI18n.sandboxTitle;
      document.getElementById('sandbox-subtitle').textContent = sandboxI18n.sandboxSubtitle;
      codeEl.value = defaultCode;
      document.getElementById('python-stdin').value = defaultInput;
      outputEl.textContent = @json(__('Нажмите «Запустить», чтобы увидеть результат.'));
      statusEl.textContent = sandboxI18n.ready;
      statusEl.className = 'sb-status text-neutral';
      setActiveExample(null);
      window.history.replaceState({}, document.title, window.location.pathname);
    });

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
      document.querySelectorAll('.pa-more-toggle').forEach(toggle => toggle.setAttribute('aria-expanded', 'false'));
    });
  </script>
  @include('partials.public-animations-script')
</body>
</html>