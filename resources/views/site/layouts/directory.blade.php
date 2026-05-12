<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ __('Справочник по функциям Python — Python Academy') }}</title>
  <meta name="description" content="{{ __('Детальный справочник по функциям Python с примерами') }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&amp;family=Manrope:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
  <style>
    :root {
      --hb-bg: #f8fbff;
      --hb-surface: rgba(255, 255, 255, 0.95);
      --hb-text: #24345d;
      --hb-muted: #5e6e92;
      --hb-border: rgba(221, 230, 255, 0.95);
      --hb-link: #3553a6;
      --hb-link-hover: #243b78;
      --hb-active-bg: rgba(53, 83, 166, 0.12);
      --hb-shadow: 0 14px 30px rgba(44, 66, 122, 0.1);
      --hb-radius-xl: 24px;
      --hb-radius-lg: 16px;
      --hb-radius-md: 12px;
    }

    body.theme-dark {
      --hb-bg: #0f172c;
      --hb-surface: rgba(18, 27, 49, 0.96);
      --hb-text: #eef3fb;
      --hb-muted: #b5bfd4;
      --hb-border: rgba(38, 52, 86, 0.95);
      --hb-link: #90a4e4;
      --hb-link-hover: #eef3ff;
      --hb-active-bg: rgba(144, 164, 228, 0.16);
      --hb-shadow: 0 20px 48px rgba(3, 7, 18, 0.46);
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: "Manrope", "Roboto", sans-serif;
      color: var(--hb-text);
      background:
        radial-gradient(circle at 18% 8%, rgba(81, 109, 199, 0.18), transparent 24%),
        radial-gradient(circle at 88% 0%, rgba(243, 199, 106, 0.16), transparent 24%),
        linear-gradient(180deg, #fbfdff 0%, #f1f5ff 100%);
      transition: background 0.25s ease, color 0.25s ease;
    }

    body.theme-dark {
      background:
        radial-gradient(circle at 14% 8%, rgba(140, 163, 239, 0.2), transparent 24%),
        radial-gradient(circle at 88% 2%, rgba(240, 195, 106, 0.12), transparent 20%),
        linear-gradient(180deg, #11192f 0%, #18223f 100%);
    }

    a {
      text-decoration: none;
      color: inherit;
    }

    .hb-header {
      position: sticky;
      top: 0;
      z-index: 40;
      background: rgba(255, 255, 255, 0.86);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--hb-border);
      box-shadow: 0 8px 24px rgba(44, 66, 122, 0.08);
    }

    body.theme-dark .hb-header {
      background: rgba(17, 25, 47, 0.9);
      border-bottom-color: var(--hb-border);
      box-shadow: none;
    }

    .hb-shell {
      width: min(1180px, calc(100% - 2rem));
      margin: 0 auto;
    }

    .hb-nav {
      min-height: 72px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
    }

    .hb-nav-left {
      display: flex;
      align-items: center;
      gap: 1.25rem;
      min-width: 0;
      flex-wrap: wrap;
    }

    .hb-brand {
      display: inline-flex;
      align-items: center;
      gap: 0.7rem;
      min-width: 0;
    }

    .hb-brand img {
      width: 40px;
      height: 40px;
      object-fit: contain;
      flex-shrink: 0;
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

    .hb-brand-mark {
      display: flex;
      flex-direction: column;
      line-height: 1;
      white-space: nowrap;
    }

    .hb-brand-mark strong {
      font-family: "Fjalla One", sans-serif;
      font-size: 1.06rem;
      letter-spacing: 0.02em;
      color: var(--hb-text);
    }

    .hb-brand-mark span {
      margin-top: 0.2rem;
      font-size: 0.7rem;
      font-weight: 700;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--hb-muted);
    }

    .hb-nav-links {
      display: flex;
      align-items: center;
      gap: 0.3rem;
      flex-wrap: wrap;
      justify-content: flex-start;
    }

    .hb-nav-actions {
      display: flex;
      align-items: center;
      gap: 0.4rem;
      margin-left: auto;
      flex-wrap: wrap;
      justify-content: flex-end;
    }

    .hb-nav-link {
      padding: 0.46rem 0.75rem;
      border: 1px solid transparent;
      border-radius: 999px;
      font-size: 0.92rem;
      font-weight: 700;
      color: var(--hb-text);
      transition: background 0.2s ease, color 0.2s ease;
      white-space: nowrap;
    }

    button.hb-nav-link {
      background: transparent;
      cursor: pointer;
    }

    .hb-nav-link:hover {
      background: rgba(81, 109, 199, 0.08);
      color: var(--hb-link);
    }

    .hb-more {
      position: relative;
    }

    .hb-more-toggle {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      -webkit-tap-highlight-color: transparent;
    }

    .hb-more-menu {
      position: absolute;
      top: calc(100% + 0.75rem);
      left: 0;
      z-index: 45;
      min-width: 240px;
      padding: 0.7rem;
      border: 1px solid var(--hb-border);
      border-radius: 16px;
      background: rgba(255, 255, 255, 0.98);
      box-shadow: var(--hb-shadow);
      opacity: 0;
      visibility: hidden;
      transform: translateY(6px);
      transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
    }

    body.theme-dark .hb-more-menu {
      background: rgba(18, 27, 49, 0.98);
    }

    .hb-more:hover .hb-more-menu,
    .hb-more:focus-within .hb-more-menu {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .hb-more-menu a {
      display: block;
      padding: 0.62rem 0.72rem;
      border-radius: 10px;
      font-size: 0.9rem;
      font-weight: 700;
      color: var(--hb-text);
      white-space: nowrap;
      text-decoration: none;
    }

    .hb-more-menu a:hover {
      background: rgba(81, 109, 199, 0.1);
      color: var(--hb-link);
    }

    .hb-theme-toggle {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      border: 1px solid var(--hb-border);
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.86);
      color: var(--hb-text);
      cursor: pointer;
      transition: transform 0.2s ease, background 0.2s ease;
      box-shadow: 0 6px 16px rgba(44, 66, 122, 0.08);
    }

    .hb-theme-toggle:hover {
      transform: translateY(-1px);
    }

    body.theme-dark .hb-theme-toggle {
      background: rgba(18, 27, 49, 0.92);
    }

    .hb-theme-toggle [data-theme-icon] {
      line-height: 1;
    }

    body.theme-dark .hb-theme-toggle [data-theme-icon] {
      color: #eef3ff;
    }

    .hb-main {
      padding: 1.5rem 0 2rem;
    }

    .hb-title {
      margin: 0;
      font-family: "Fjalla One", sans-serif;
      font-size: clamp(1.9rem, 3.7vw, 2.8rem);
      letter-spacing: 0.01em;
      color: var(--hb-text);
    }

    .hb-subtitle {
      margin: 0.72rem 0 1.2rem;
      color: var(--hb-muted);
      font-size: 0.98rem;
      line-height: 1.58;
      max-width: 760px;
    }

    .hb-toolbar {
      display: flex;
      align-items: center;
      gap: 0.9rem;
      flex-wrap: wrap;
      margin-bottom: 1.2rem;
    }

    .hb-tab {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.48rem 0.88rem;
      border-radius: var(--hb-radius-md);
      border: 1px solid rgba(81, 109, 199, 0.22);
      background: var(--hb-active-bg);
      color: var(--hb-link);
      font-size: 0.9rem;
      font-weight: 800;
      letter-spacing: 0.01em;
    }

    .hb-search-wrap {
      flex: 1 1 320px;
      min-width: 220px;
    }

    .hb-search {
      width: 100%;
      padding: 0.72rem 0.9rem;
      border-radius: var(--hb-radius-md);
      border: 1px solid var(--hb-border);
      background: var(--hb-surface);
      color: var(--hb-text);
      font-size: 0.95rem;
      font-weight: 600;
      outline: none;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .hb-search:focus {
      border-color: rgba(81, 109, 199, 0.58);
      box-shadow: 0 0 0 4px rgba(81, 109, 199, 0.12);
    }

    .hb-panel {
      background: var(--hb-surface);
      border: 1px solid var(--hb-border);
      border-radius: var(--hb-radius-xl);
      box-shadow: var(--hb-shadow);
      padding: 1.3rem 1.3rem 0.2rem;
    }

    .hb-section {
      margin-bottom: 1.45rem;
    }

    .hb-section h2 {
      margin: 0 0 0.76rem;
      font-size: 1.2rem;
      line-height: 1.25;
      color: var(--hb-text);
      font-family: "Manrope", sans-serif;
      font-weight: 800;
    }

    .hb-links {
      display: flex;
      flex-wrap: wrap;
      gap: 0.58rem 0.78rem;
    }

    .hb-item {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.32rem 0;
      font-size: 0.97rem;
      line-height: 1.4;
      font-weight: 600;
      color: var(--hb-link);
      border-bottom: 1px solid transparent;
      transition: color 0.2s ease, border-color 0.2s ease;
    }

    .hb-item:hover {
      color: var(--hb-link-hover);
      border-color: rgba(62, 85, 177, 0.32);
    }

    .hb-empty {
      display: none;
      margin: 0.35rem 0 1.25rem;
      padding: 1rem;
      border-radius: var(--hb-radius-lg);
      border: 1px dashed var(--hb-border);
      color: var(--hb-muted);
      font-weight: 600;
      background: var(--hb-surface);
    }

    .hb-roadmap {
      margin-top: 1.2rem;
      background: var(--hb-surface);
      border: 1px solid var(--hb-border);
      border-radius: var(--hb-radius-xl);
      box-shadow: var(--hb-shadow);
      padding: 1.3rem;
    }

    .hb-roadmap-head h2 {
      margin: 0;
      font-size: 1.46rem;
      line-height: 1.2;
      font-family: "Fjalla One", sans-serif;
      letter-spacing: 0.01em;
      color: var(--hb-text);
    }

    .hb-roadmap-head p {
      margin: 0.62rem 0 0;
      color: var(--hb-muted);
      font-size: 0.95rem;
      line-height: 1.6;
      max-width: 760px;
    }

    .hb-roadmap-grid {
      margin-top: 1rem;
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 0.82rem;
    }

    .hb-roadmap-step {
      border: 1px solid var(--hb-border);
      border-radius: var(--hb-radius-lg);
      background:
        radial-gradient(circle at top right, rgba(81, 109, 199, 0.14), transparent 36%),
        linear-gradient(180deg, var(--hb-surface) 0%, rgba(245, 249, 255, 0.92) 100%);
      padding: 0.95rem;
    }

    body.theme-dark .hb-roadmap-step {
      background:
        radial-gradient(circle at top right, rgba(144, 164, 228, 0.16), transparent 36%),
        linear-gradient(180deg, rgba(19, 28, 48, 0.98) 0%, rgba(17, 24, 41, 0.94) 100%);
    }

    .hb-roadmap-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.24rem 0.58rem;
      border-radius: 999px;
      background: var(--hb-active-bg);
      border: 1px solid rgba(81, 109, 199, 0.22);
      color: var(--hb-link);
      font-size: 0.74rem;
      font-weight: 800;
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }

    .hb-roadmap-step h3 {
      margin: 0.66rem 0 0;
      font-size: 1.04rem;
      line-height: 1.3;
      color: var(--hb-text);
      font-weight: 800;
    }

    .hb-roadmap-step p {
      margin: 0.46rem 0 0;
      font-size: 0.89rem;
      line-height: 1.55;
      color: var(--hb-muted);
    }

    .hb-roadmap-links {
      margin-top: 0.58rem;
      display: flex;
      flex-wrap: wrap;
      gap: 0.42rem 0.62rem;
    }

    .hb-roadmap-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.19rem 0;
      color: var(--hb-link);
      font-size: 0.86rem;
      font-weight: 700;
      border-bottom: 1px solid transparent;
      transition: color 0.2s ease, border-color 0.2s ease;
    }

    .hb-roadmap-link:hover {
      color: var(--hb-link-hover);
      border-bottom-color: rgba(62, 85, 177, 0.35);
    }

    @media (max-width: 860px) {
      .hb-shell {
        width: min(1060px, calc(100% - 1.15rem));
      }

      .hb-nav {
        min-height: 68px;
      }

      .hb-nav-links {
        gap: 0.25rem;
      }

      .hb-main {
        padding-top: 1.3rem;
      }

      .hb-panel {
        padding: 1rem 0.95rem 0.1rem;
      }

      .hb-section h2 {
        font-size: 1.08rem;
      }

      .hb-item {
        font-size: 0.92rem;
      }

      .hb-roadmap {
        padding: 1rem;
      }

      .hb-roadmap-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 640px) {
      .hb-nav {
        flex-direction: column;
        align-items: flex-start;
        padding: 0.7rem 0;
      }

      .hb-nav-left {
        width: 100%;
      }

      .hb-nav-links {
        width: 100%;
        justify-content: flex-start;
      }

      .hb-nav-actions {
        width: 100%;
        justify-content: flex-end;
      }

      .hb-brand-mark strong {
        font-size: 0.98rem;
      }

      .hb-brand-mark span {
        font-size: 0.68rem;
      }

      .hb-toolbar {
        gap: 0.6rem;
      }

      .hb-tab {
        width: 100%;
        justify-content: flex-start;
      }

      .hb-search-wrap {
        flex-basis: 100%;
      }
    }
  </style>
  @include('partials.public-animations-head')
</head>
<body>
  @php
    $categoryTitles = match (app()->getLocale()) {
        'en' => [
            'builtin' => 'Built-in functions',
            'string' => 'String methods',
            'numeric' => 'Numeric functions',
            'collections' => 'Collections',
            'iteration' => 'Iteration functions',
            'os' => 'OS module',
            'regex' => 'Regular expressions module',
        ],
        'tg' => [
            'builtin' => 'Функсияҳои дарунсохт',
            'string' => 'Методҳои сатр',
            'numeric' => 'Функсияҳои ададӣ',
            'collections' => 'Коллексияҳо',
            'iteration' => 'Функсияҳо барои итератсия',
            'os' => 'Модули OS',
            'regex' => 'Модули ифодаҳои регулярӣ',
        ],
        default => [
            'builtin' => 'Встроенные функции',
            'string' => 'Строковые методы',
            'numeric' => 'Числовые функции',
            'collections' => 'Коллекции',
            'iteration' => 'Функции для итераций',
            'os' => 'Модуль OS',
            'regex' => 'Модуль регулярных выражений',
        ],
    };

    $categories = [
      [
        'title' => $categoryTitles['builtin'],
        'items' => ['all', 'any', 'bool', 'dict', 'float', 'frozenset', 'getattr', 'hasattr', 'input', 'int', 'isinstance', 'issubclass', 'len', 'list', 'open', 'print', 'set', 'setattr', 'str', 'tuple', 'type'],
      ],
      [
        'title' => $categoryTitles['string'],
        'items' => ['capitalize', 'endswith', 'find', 'format', 'join', 'lower', 'lstrip', 'replace', 'rstrip', 'split', 'startswith', 'strip', 'title', 'upper'],
      ],
      [
        'title' => $categoryTitles['numeric'],
        'items' => ['abs', 'divmod', 'math.ceil', 'math.cos', 'math.degrees', 'math.exp', 'math.fabs', 'math.factorial', 'math.floor', 'math.gcd', 'math.log', 'math.log10', 'math.pow', 'math.radians', 'math.sin', 'math.sqrt', 'math.tan', 'max', 'min', 'pow', 'round', 'sum'],
      ],
      [
        'title' => $categoryTitles['collections'],
        'items' => ['add', 'append', 'copy', 'count', 'dict.pop', 'difference', 'discard', 'enumerate', 'extend', 'get', 'index', 'insert', 'intersection', 'issubset', 'issuperset', 'items', 'keys', 'pop', 'popitem', 'remove', 'reverse', 'reversed', 'set.copy', 'set.pop', 'set.remove', 'set.update', 'setdefault', 'sort', 'sorted', 'symmetric_difference', 'union', 'update', 'values', 'zip'],
      ],
      [
        'title' => $categoryTitles['iteration'],
        'items' => ['filter', 'iter', 'map', 'next'],
      ],
      [
        'title' => $categoryTitles['os'],
        'items' => ['os.getcwd', 'os.listdir', 'os.path.exists', 'os.path.join'],
      ],
      [
        'title' => $categoryTitles['regex'],
        'items' => ['re.compile', 're.findall', 're.match', 're.search', 're.sub'],
      ],
    ];

  @endphp

  @include('partials.public-navbar')

  <main class="hb-main">
    <div class="hb-shell">
      <h1 class="hb-title">{{ __('Справочник по функциям Python') }}</h1>
      <p class="hb-subtitle">{{ __('Структура и категории повторяют официальный handbook Python Academy. Выберите функцию и откройте подробное описание.') }}</p>

      <div class="hb-toolbar">
        <span class="hb-tab">{{ __('Функции') }}</span>
        <div class="hb-search-wrap">
          <input
            type="search"
            class="hb-search"
            placeholder="{{ __('Поиск по функциям') }}"
            autocomplete="off"
            data-handbook-search>
        </div>
      </div>

      <section class="hb-panel" data-handbook-panel>
        @foreach ($categories as $category)
          <section class="hb-section" data-handbook-section>
            <h2>{{ $category['title'] }}</h2>
            <div class="hb-links">
              @foreach ($category['items'] as $item)
                <a
                  class="hb-item"
                  href="{{ route('site.layouts.function', ['function' => $item]) }}"
                  data-handbook-item
                  data-name="{{ strtolower($item) }}">
                  {{ $item }}
                </a>
              @endforeach
            </div>
          </section>
        @endforeach

        <div class="hb-empty" data-handbook-empty>
          {{ __('По вашему запросу ничего не найдено.') }}
        </div>
      </section>

    </div>
  </main>

  @include('partials.public-footer')

  <script>
    (function () {
      var storageKey = 'python-academy-theme';
      var body = document.body;
      var toggle = document.querySelector('[data-theme-toggle]');
      var sunIcon = document.querySelector('[data-icon-sun]');
      var moonIcon = document.querySelector('[data-icon-moon]');
      var search = document.querySelector('[data-handbook-search]');
      var sections = document.querySelectorAll('[data-handbook-section]');
      var empty = document.querySelector('[data-handbook-empty]');

      if (!search || !sections.length || !empty) {
        return;
      }

      function applyTheme(theme) {
        var isDark = theme === 'dark';
        body.classList.toggle('theme-dark', isDark);
        if (sunIcon) sunIcon.style.display = isDark ? 'none' : 'block';
        if (moonIcon) moonIcon.style.display = isDark ? 'block' : 'none';
        if (toggle) {
          toggle.setAttribute('title', isDark ? @json(__('Тёмная тема')) : @json(__('Светлая тема')));
          toggle.setAttribute('aria-label', isDark ? @json(__('Включена тёмная тема')) : @json(__('Включена светлая тема')));
        }
      }

      function filterFunctions() {
        var query = (search.value || '').toLowerCase().trim();
        var hasVisibleSection = false;

        sections.forEach(function (section) {
          var hasVisibleItem = false;
          var items = section.querySelectorAll('[data-handbook-item]');

          items.forEach(function (item) {
            var name = item.getAttribute('data-name') || '';
            var visible = query === '' || name.indexOf(query) !== -1;
            item.style.display = visible ? 'inline-flex' : 'none';
            if (visible) {
              hasVisibleItem = true;
            }
          });

          section.style.display = hasVisibleItem ? 'block' : 'none';
          if (hasVisibleItem) {
            hasVisibleSection = true;
          }
        });

        empty.style.display = hasVisibleSection ? 'none' : 'block';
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

      search.addEventListener('input', filterFunctions);
    }());
  </script>
  @include('partials.public-animations-script')
</body>
</html>
