<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $functionName }} — {{ __('Справочник Python') }}</title>
  <meta name="description" content="{{ __('Подробная информация по функции') }} {{ $functionName }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&amp;family=Manrope:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
  <style>
    :root {
      --hf-surface: #ffffff;
      --hf-text: #1d2842;
      --hf-muted: #68758f;
      --hf-border: #dce3f3;
      --hf-shadow: 0 16px 38px rgba(44, 66, 122, 0.08);
      --hf-accent: #3f57ba;
    }

    body.theme-dark {
      --hf-surface: #131c30;
      --hf-text: #eef3fb;
      --hf-muted: #b5bfd4;
      --hf-border: #283652;
      --hf-shadow: 0 20px 48px rgba(3, 7, 18, 0.46);
      --hf-accent: #90a4e4;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: "Manrope", "Roboto", sans-serif;
      color: var(--hf-text);
      background:
        radial-gradient(circle at top left, rgba(127, 151, 234, 0.16), transparent 25%),
        radial-gradient(circle at top right, rgba(243, 199, 106, 0.1), transparent 22%),
        linear-gradient(180deg, #fcfdff 0%, #f5f8fe 100%);
      transition: background 0.25s ease, color 0.25s ease;
    }

    body.theme-dark {
      background:
        radial-gradient(circle at top left, rgba(140, 163, 239, 0.14), transparent 22%),
        radial-gradient(circle at top right, rgba(240, 195, 106, 0.1), transparent 18%),
        linear-gradient(180deg, #101827 0%, #17243d 100%);
    }

    a { color: inherit; text-decoration: none; }

    .hf-header {
      position: sticky;
      top: 0;
      z-index: 40;
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(220, 227, 243, 0.95);
    }

    body.theme-dark .hf-header {
      background: rgba(17, 25, 47, 0.9);
      border-bottom-color: rgba(43, 61, 104, 0.9);
    }

    .hf-shell { width: min(1100px, calc(100% - 2rem)); margin: 0 auto; }

    .hf-nav {
      min-height: 72px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      flex-wrap: wrap;
    }

    .hf-nav-left { display: flex; align-items: center; gap: 1.25rem; flex-wrap: wrap; }

    .hf-brand { display: inline-flex; align-items: center; gap: 0.7rem; }
    .hf-brand img { width: 40px; height: 40px; object-fit: contain; }
    .theme-logo-dark { display: none; }
    body.theme-dark .theme-logo-light { display: none; }
    body.theme-dark .theme-logo-dark { display: inline-block; }
    .hf-brand-mark {
      display: flex;
      flex-direction: column;
      line-height: 1;
      white-space: nowrap;
    }

    .hf-brand-mark strong {
      font-family: "Fjalla One", sans-serif;
      font-size: 1.06rem;
      color: var(--hf-text);
      letter-spacing: 0.02em;
    }

    .hf-brand-mark span {
      margin-top: 0.2rem;
      font-size: 0.7rem;
      font-weight: 700;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--hf-muted);
    }

    .hf-links, .hf-actions { display: flex; align-items: center; gap: 0.35rem; flex-wrap: wrap; }

    .hf-link {
      padding: 0.5rem 0.78rem;
      border: 1px solid transparent;
      border-radius: 999px;
      font-size: 0.92rem;
      font-weight: 700;
      color: var(--hf-text);
      transition: background 0.2s ease, color 0.2s ease;
    }

    button.hf-link {
      background: transparent;
      cursor: pointer;
    }

    .hf-link:hover { background: rgba(81, 109, 199, 0.08); color: var(--hf-accent); }

    .hf-more {
      position: relative;
    }

    .hf-more-toggle {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      -webkit-tap-highlight-color: transparent;
    }

    .hf-more-menu {
      position: absolute;
      top: calc(100% + 0.75rem);
      left: 0;
      z-index: 45;
      min-width: 240px;
      padding: 0.7rem;
      border: 1px solid var(--hf-border);
      border-radius: 16px;
      background: rgba(255, 255, 255, 0.98);
      box-shadow: var(--hf-shadow);
      opacity: 0;
      visibility: hidden;
      transform: translateY(6px);
      transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
    }

    body.theme-dark .hf-more-menu {
      background: rgba(18, 27, 49, 0.98);
    }

    .hf-more:hover .hf-more-menu,
    .hf-more:focus-within .hf-more-menu {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .hf-more-menu a {
      display: block;
      padding: 0.62rem 0.72rem;
      border-radius: 10px;
      font-size: 0.9rem;
      font-weight: 700;
      color: var(--hf-text);
      white-space: nowrap;
      text-decoration: none;
    }

    .hf-more-menu a:hover {
      background: rgba(81, 109, 199, 0.1);
      color: var(--hf-accent);
    }

    .hf-theme-toggle {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      border: 1px solid var(--hf-border);
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.86);
      color: var(--hf-text);
      cursor: pointer;
      box-shadow: 0 6px 16px rgba(44, 66, 122, 0.08);
    }

    body.theme-dark .hf-theme-toggle { background: rgba(18, 27, 49, 0.92); }

    .hf-main { padding: 6.45rem 0 2rem; }

    .hf-head { margin-bottom: 1rem; }

    .hf-back {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      padding: 0.46rem 0.75rem;
      border: 1px solid var(--hf-border);
      border-radius: 999px;
      background: var(--hf-surface);
      color: var(--hf-text);
      font-size: 0.88rem;
      font-weight: 700;
      transition: transform 0.2s ease, background 0.2s ease;
    }

    .hf-back:hover {
      background: rgba(81, 109, 199, 0.08);
      transform: translateY(-1px);
    }

    .hf-category {
      display: inline-flex;
      align-items: center;
      padding: 0.35rem 0.65rem;
      border-radius: 999px;
      background: rgba(81, 109, 199, 0.12);
      color: var(--hf-accent);
      font-size: 0.75rem;
      font-weight: 800;
      letter-spacing: 0.07em;
      text-transform: uppercase;
    }

    .hf-title {
      margin: 0.6rem 0 0;
      font-family: "Fjalla One", sans-serif;
      font-size: clamp(1.9rem, 4vw, 2.8rem);
      color: var(--hf-text);
      letter-spacing: 0.02em;
    }

    .hf-summary {
      margin: 0.55rem 0 0;
      color: var(--hf-muted);
      font-size: 0.98rem;
      line-height: 1.65;
      max-width: 900px;
    }

    .hf-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 0.95rem;
      margin-top: 1rem;
    }

    .hf-card {
      background: var(--hf-surface);
      border: 1px solid var(--hf-border);
      border-radius: 18px;
      box-shadow: var(--hf-shadow);
      padding: 1rem;
    }

    .hf-card h2 {
      margin: 0 0 0.6rem;
      font-size: 1.04rem;
      color: var(--hf-text);
      font-weight: 800;
    }

    .hf-code {
      margin: 0;
      padding: 0.85rem 0.9rem;
      border-radius: 12px;
      background: rgba(81, 109, 199, 0.08);
      border: 1px solid rgba(81, 109, 199, 0.2);
      color: var(--hf-text);
      font-size: 0.9rem;
      line-height: 1.58;
      overflow-x: auto;
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
      white-space: pre;
    }

    body.theme-dark .hf-code {
      background: rgba(144, 164, 228, 0.1);
      border-color: rgba(144, 164, 228, 0.25);
    }

    .hf-return {
      margin: 0;
      color: var(--hf-muted);
      line-height: 1.6;
      font-size: 0.95rem;
    }

    .hf-list {
      margin: 0;
      padding-left: 1.1rem;
      color: var(--hf-muted);
      line-height: 1.6;
      font-size: 0.95rem;
    }

    .hf-examples {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1rem;
      margin-top: 1rem;
    }

    .hf-example-card {
      background: var(--hf-surface);
      border: 1px solid var(--hf-border);
      border-radius: 18px;
      box-shadow: var(--hf-shadow);
      padding: 1rem;
      display: flex;
      flex-direction: column;
      gap: 0.85rem;
    }

    .hf-example-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      flex-wrap: wrap;
    }

    .hf-example-head h3 {
      margin: 0;
      font-size: 1rem;
      color: var(--hf-text);
    }

    .hf-example-copy {
      margin: 0;
      color: var(--hf-muted);
      line-height: 1.65;
      font-size: 0.94rem;
    }

    .hf-example-actions {
      display: flex;
      gap: 0.75rem;
      flex-wrap: wrap;
      margin-top: auto;
    }

    .hf-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.7rem 1rem;
      border-radius: 999px;
      border: 1px solid var(--hf-border);
      background: rgba(81, 109, 199, 0.08);
      color: var(--hf-accent);
      font-size: 0.9rem;
      font-weight: 800;
      transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }

    .hf-btn:hover {
      transform: translateY(-1px);
      border-color: rgba(81, 109, 199, 0.28);
      background: rgba(81, 109, 199, 0.14);
    }

    .hf-btn-primary {
      background: linear-gradient(135deg, #516dc7 0%, #7f96d9 100%);
      border-color: transparent;
      color: #ffffff;
    }

    .hf-btn-primary:hover {
      background: linear-gradient(135deg, #3f57ba 0%, #6d85cf 100%);
      color: #ffffff;
    }

    .hf-related {
      display: flex;
      gap: 0.7rem;
      flex-wrap: wrap;
    }

    .hf-related a {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.55rem 0.85rem;
      border-radius: 999px;
      background: rgba(81, 109, 199, 0.08);
      border: 1px solid rgba(81, 109, 199, 0.14);
      color: var(--hf-accent);
      font-size: 0.88rem;
      font-weight: 700;
      transition: transform 0.2s ease, background 0.2s ease;
    }

    .hf-related a:hover {
      transform: translateY(-1px);
      background: rgba(81, 109, 199, 0.14);
    }

    @media (max-width: 640px) {
      .hf-shell { width: min(1100px, calc(100% - 1rem)); }
      .hf-nav { align-items: flex-start; }
      .hf-brand-mark strong { font-size: 0.98rem; }
      .hf-brand-mark span { font-size: 0.68rem; }
      .hf-main { padding-top: 7rem; }
    }
  </style>
  @include('partials.public-animations-head')
</head>
<body>
  @include('partials.public-navbar')

  <main class="hf-main">
    <div class="hf-shell">
      <div class="hf-head">
        <a class="hf-back" href="{{ route('site.layouts.directory') }}">← {{ __('Назад') }}</a>
        <span class="hf-category">{{ $category }}</span>
        <h1 class="hf-title">{{ $functionName }}</h1>
        <p class="hf-summary">{{ $doc['summary'] }}</p>
      </div>

      <section class="hf-grid">
        <article class="hf-card">
          <h2>{{ __('Синтаксис') }}</h2>
          <pre class="hf-code">{{ $doc['syntax'] }}</pre>
        </article>

        <article class="hf-card">
          <h2>{{ __('Пример') }}</h2>
          <pre class="hf-code">{{ $doc['example'] }}</pre>
        </article>

        <article class="hf-card">
          <h2>{{ __('Что возвращает') }}</h2>
          <p class="hf-return">{{ $doc['returns'] }}</p>
        </article>

        <article class="hf-card">
          <h2>{{ __('Примечания') }}</h2>
          <ul class="hf-list">
            @foreach ($doc['notes'] as $note)
              <li>{{ $note }}</li>
            @endforeach
          </ul>
        </article>

        @if (!empty($doc['use_cases']))
          <article class="hf-card">
            <h2>{{ __('Где применяют') }}</h2>
            <ul class="hf-list">
              @foreach ($doc['use_cases'] as $item)
                <li>{{ $item }}</li>
              @endforeach
            </ul>
          </article>
        @endif

        @if (!empty($doc['pitfalls']))
          <article class="hf-card">
            <h2>{{ __('Частые ошибки') }}</h2>
            <ul class="hf-list">
              @foreach ($doc['pitfalls'] as $item)
                <li>{{ $item }}</li>
              @endforeach
            </ul>
          </article>
        @endif

        @if (!empty($doc['related']))
          <article class="hf-card">
            <h2>{{ __('Связанные функции') }}</h2>
            <div class="hf-related">
              @foreach ($doc['related'] as $relatedFunction)
                <a href="{{ route('site.layouts.function', ['function' => $relatedFunction]) }}">{{ $relatedFunction }}</a>
              @endforeach
            </div>
          </article>
        @endif
      </section>

      @if (!empty($doc['examples']))
        <section class="hf-examples">
          @foreach ($doc['examples'] as $example)
            <article class="hf-example-card">
              <div class="hf-example-head">
                <h3>{{ $example['title'] }}</h3>
                @if (!empty($example['sandbox_url']))
                  <a class="hf-btn hf-btn-primary" href="{{ $example['sandbox_url'] }}">{{ __('Запустить в песочнице') }}</a>
                @endif
              </div>

              @if (!empty($example['description']))
                <p class="hf-example-copy">{{ $example['description'] }}</p>
              @endif

              <pre class="hf-code">{{ $example['code'] }}</pre>
            </article>
          @endforeach
        </section>
      @endif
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

      function applyTheme(theme) {
        var isDark = theme === 'dark';
        body.classList.toggle('theme-dark', isDark);
        if (sunIcon) sunIcon.style.display = isDark ? 'none' : 'block';
        if (moonIcon) moonIcon.style.display = isDark ? 'block' : 'none';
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
