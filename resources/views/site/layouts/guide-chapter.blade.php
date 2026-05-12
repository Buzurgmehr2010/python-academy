<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $chapter['title'] }} — Python Academy</title>
  <meta name="description" content="{{ $chapter['title'] }} — {{ $module['title'] }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('site/assets/img/python-academy-mark.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #f5f8fe;
      --surface: #ffffff;
      --text: #1d2842;
      --muted: #68758f;
      --primary: #516dc7;
      --border: #d7e0f4;
      --shadow: 0 16px 38px rgba(44, 66, 122, 0.08);
    }

    body.theme-dark {
      --bg: #0d1424;
      --surface: #131c30;
      --text: #eef3fb;
      --muted: #b5bfd4;
      --primary: #90a4e4;
      --border: #283652;
      --shadow: 0 20px 48px rgba(3, 7, 18, 0.46);
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: "Manrope", "Roboto", sans-serif;
      color: var(--text);
      background:
        radial-gradient(circle at top left, rgba(127, 151, 234, 0.16), transparent 25%),
        radial-gradient(circle at top right, rgba(243, 199, 106, 0.1), transparent 22%),
        linear-gradient(180deg, #fcfdff 0%, var(--bg) 100%);
      transition: background 0.25s ease, color 0.25s ease;
    }

    body.theme-dark {
      background:
        radial-gradient(circle at top left, rgba(140, 163, 239, 0.16), transparent 22%),
        radial-gradient(circle at top right, rgba(240, 195, 106, 0.08), transparent 18%),
        linear-gradient(180deg, #11192f 0%, #18223f 100%);
    }

    .wrap {
      width: min(1040px, calc(100% - 2rem));
      margin: 0 auto;
    }

    .topbar {
      position: sticky;
      top: 0;
      z-index: 20;
      border-bottom: 1px solid rgba(221, 230, 255, 0.85);
      background: rgba(252, 253, 255, 0.92);
      backdrop-filter: blur(16px);
    }

    body.theme-dark .topbar {
      background: rgba(17, 25, 47, 0.9);
      border-bottom-color: rgba(43, 61, 104, 0.9);
    }

    .topbar-row {
      min-height: 72px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      flex-wrap: wrap;
    }

    .topbar-left {
      display: flex;
      align-items: center;
      gap: 1.1rem;
      flex-wrap: wrap;
    }

    .pa-brand {
      display: inline-flex;
      align-items: center;
      gap: 0.8rem;
      text-decoration: none;
      color: inherit;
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
      color: var(--text);
      font-family: "Fjalla One", sans-serif;
      letter-spacing: 0.02em;
    }

    .pa-brand-mark span {
      margin-top: 0.22rem;
      font-size: 0.76rem;
      font-weight: 700;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--muted);
    }

    .links {
      display: flex;
      align-items: center;
      gap: 0.45rem;
      flex-wrap: wrap;
    }

    .links a,
    .links button {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.5rem 0.85rem;
      border-radius: 999px;
      border: 1px solid transparent;
      background: transparent;
      color: var(--text);
      font-size: 0.9rem;
      font-weight: 700;
      text-decoration: none;
      cursor: pointer;
    }

    .links a:hover,
    .links button:hover {
      background: rgba(81, 109, 199, 0.1);
      color: var(--primary);
    }

    .links a.active {
      border-color: rgba(81, 109, 199, 0.25);
      background: rgba(81, 109, 199, 0.12);
      color: var(--primary);
    }

    .top-more {
      position: relative;
    }

    .top-more-toggle {
      gap: 0.35rem;
      -webkit-tap-highlight-color: transparent;
    }

    .top-more-menu {
      position: absolute;
      top: calc(100% + 0.75rem);
      left: 50%;
      z-index: 30;
      min-width: 240px;
      padding: 0.7rem;
      border: 1px solid var(--border);
      border-radius: 16px;
      background: rgba(255, 255, 255, 0.98);
      box-shadow: var(--shadow);
      opacity: 0;
      visibility: hidden;
      transform: translateX(-50%) translateY(6px);
      transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
    }

    body.theme-dark .top-more-menu {
      background: rgba(18, 27, 49, 0.98);
    }

    .top-more:hover .top-more-menu,
    .top-more:focus-within .top-more-menu {
      opacity: 1;
      visibility: visible;
      transform: translateX(-50%) translateY(0);
    }

    .top-more-menu a {
      display: block;
      padding: 0.62rem 0.72rem;
      border-radius: 10px;
      white-space: nowrap;
    }

    .top-more-menu a:hover {
      background: rgba(81, 109, 199, 0.1);
      color: var(--primary);
    }

    .top-inline-form {
      margin: 0;
    }

    .theme-toggle {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      border: 1px solid var(--border);
      background: var(--surface);
      box-shadow: var(--shadow);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: var(--text);
      cursor: pointer;
      transition: transform 0.2s ease, background 0.2s ease;
    }

    .theme-toggle:hover {
      transform: translateY(-1px);
    }

    body.theme-dark .theme-toggle {
      background: rgba(18, 27, 49, 0.92);
    }

    .theme-toggle [data-theme-icon] {
      color: #243a78;
      line-height: 1;
    }

    body.theme-dark .theme-toggle [data-theme-icon] {
      color: #eef3ff;
    }

    main {
      padding: 2rem 0 2.4rem;
    }

    .chapter-layout {
      display: grid;
      grid-template-columns: minmax(280px, 0.82fr) minmax(0, 1.7fr);
      gap: 1.25rem;
      align-items: start;
    }

    .chapter-main {
      min-width: 0;
      grid-column: 2;
      display: grid;
      gap: 1rem;
    }

    .chapter-sidebar {
      display: grid;
      gap: 1rem;
      position: sticky;
      top: 5.9rem;
      align-self: start;
      grid-column: 1;
    }

    .hero {
      border: 1px solid var(--border);
      background: var(--surface);
      border-radius: 24px;
      box-shadow: var(--shadow);
      padding: 1.2rem 1.25rem;
    }

    .meta {
      margin: 0;
      color: var(--muted);
      font-size: 0.82rem;
      font-weight: 700;
      letter-spacing: 0.03em;
      text-transform: uppercase;
    }

    h1 {
      margin: 0.35rem 0 0;
      font-family: "Fjalla One", sans-serif;
      font-size: clamp(1.8rem, 3.4vw, 2.8rem);
      letter-spacing: 0.02em;
      color: var(--text);
    }

    .task-pill {
      margin-top: 0.75rem;
      display: inline-flex;
      align-items: center;
      max-width: 100%;
      padding: 0.28rem 0.62rem;
      border-radius: 999px;
      background: rgba(81, 109, 199, 0.12);
      color: var(--primary);
      font-size: 0.78rem;
      font-weight: 800;
      white-space: normal;
      overflow-wrap: anywhere;
    }

    .content {
      margin-top: 1rem;
      color: var(--text);
      line-height: 1.72;
      white-space: pre-line;
    }

    .examples-card {
      border: 1px solid var(--border);
      background: var(--surface);
      border-radius: 24px;
      box-shadow: var(--shadow);
      padding: 1.1rem 1.2rem;
    }

    .examples-card h2 {
      margin: 0;
      font-family: "Fjalla One", sans-serif;
      font-size: 1.25rem;
      letter-spacing: 0.02em;
    }

    .examples-subtitle {
      margin: 0.45rem 0 0;
      color: var(--muted);
      line-height: 1.6;
      font-size: 0.92rem;
    }

    .examples-grid {
      margin-top: 0.95rem;
      display: grid;
      gap: 0.85rem;
    }

    .example-item {
      border: 1px solid var(--border);
      border-radius: 14px;
      background: rgba(81, 109, 199, 0.06);
      padding: 0.82rem;
    }

    body.theme-dark .example-item {
      background: rgba(144, 164, 228, 0.08);
    }

    .example-item h3 {
      margin: 0;
      font-size: 1rem;
      font-family: "Fjalla One", sans-serif;
      letter-spacing: 0.02em;
    }

    .example-code {
      margin: 0.65rem 0 0;
      border-radius: 12px;
      border: 1px solid rgba(81, 109, 199, 0.22);
      background: #111a30;
      color: #edf2ff;
      padding: 0.72rem;
      font-size: 0.84rem;
      line-height: 1.55;
      overflow-x: auto;
      white-space: pre;
      font-family: "SFMono-Regular", Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    }

    .example-open {
      margin-top: 0.7rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.45rem 0.72rem;
      border-radius: 999px;
      border: 1px solid rgba(81, 109, 199, 0.28);
      color: var(--primary);
      font-size: 0.86rem;
      font-weight: 800;
      text-decoration: none;
      background: rgba(81, 109, 199, 0.1);
      transition: transform 0.2s ease, background 0.2s ease;
    }

    .example-open:hover {
      transform: translateY(-1px);
      background: rgba(81, 109, 199, 0.16);
    }

    .next {
      border: 1px solid var(--border);
      background: var(--surface);
      border-radius: 20px;
      box-shadow: var(--shadow);
      padding: 1rem;
    }

    .next h2 {
      margin: 0 0 0.7rem;
      font-size: 1.1rem;
      font-family: "Fjalla One", sans-serif;
      letter-spacing: 0.02em;
    }

    .next-list {
      display: grid;
      gap: 0.5rem;
    }

    .next-list a {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      padding: 0.6rem 0.7rem;
      border-radius: 12px;
      border: 1px solid var(--border);
      color: var(--text);
      text-decoration: none;
      font-weight: 700;
      font-size: 0.92rem;
    }

    .next-list a.is-completed {
      border-color: rgba(29, 163, 110, 0.28);
      background: rgba(29, 163, 110, 0.08);
    }

    .next-list a.active {
      border-color: rgba(81, 109, 199, 0.35);
      background: rgba(81, 109, 199, 0.12);
      color: var(--primary);
    }

    .next-list a:hover {
      border-color: rgba(81, 109, 199, 0.35);
      color: var(--primary);
    }

    .next-list-label {
      min-width: 0;
    }

    .next-list-check {
      width: 24px;
      height: 24px;
      border-radius: 50%;
      border: 1px solid var(--border);
      background: rgba(81, 109, 199, 0.06);
      color: transparent;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex: 0 0 auto;
      font-size: 0.85rem;
      font-weight: 900;
      transition: border-color 0.2s ease, background 0.2s ease, color 0.2s ease;
    }

    .next-list a.is-completed .next-list-check {
      border-color: rgba(29, 163, 110, 0.32);
      background: rgba(29, 163, 110, 0.16);
      color: #1da36e;
    }

    .next-list a.active .next-list-check {
      border-color: rgba(81, 109, 199, 0.28);
      background: rgba(81, 109, 199, 0.16);
      color: rgba(81, 109, 199, 0.55);
    }

    .sidebar-card {
      border: 1px solid var(--border);
      background: var(--surface);
      border-radius: 20px;
      box-shadow: var(--shadow);
      padding: 1rem;
    }

    .sidebar-card h3 {
      margin: 0;
      font-size: 1rem;
      font-family: "Fjalla One", sans-serif;
      letter-spacing: 0.02em;
    }

    .sidebar-card p {
      margin: 0.7rem 0 0;
      color: var(--muted);
      line-height: 1.65;
      font-size: 0.92rem;
    }

    .sidebar-stats {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 0.65rem;
      margin-top: 0.9rem;
    }

    .sidebar-stat {
      padding: 0.75rem 0.8rem;
      border-radius: 14px;
      background: rgba(81, 109, 199, 0.08);
      border: 1px solid rgba(81, 109, 199, 0.12);
    }

    .sidebar-stat strong {
      display: block;
      font-size: 1rem;
      color: var(--pa-primary-dark, var(--primary));
    }

    .sidebar-stat span {
      display: block;
      margin-top: 0.22rem;
      color: var(--muted);
      font-size: 0.8rem;
      font-weight: 700;
      line-height: 1.45;
    }

    .chapter-route {
      display: grid;
      gap: 0.55rem;
      margin-top: 0.9rem;
    }

    .chapter-route a,
    .chapter-route span {
      display: block;
      padding: 0.72rem 0.8rem;
      border-radius: 14px;
      border: 1px solid var(--border);
      background: rgba(81, 109, 199, 0.05);
      color: var(--text);
      font-weight: 700;
    }

    .chapter-route small {
      display: block;
      margin-bottom: 0.18rem;
      color: var(--muted);
      font-size: 0.76rem;
      font-weight: 800;
      letter-spacing: 0.04em;
      text-transform: uppercase;
    }

    .chapter-route a:hover {
      border-color: rgba(81, 109, 199, 0.35);
      color: var(--primary);
    }

    .sidebar-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-top: 0.9rem;
      padding: 0.72rem 0.92rem;
      border-radius: 999px;
      background: rgba(81, 109, 199, 0.12);
      color: var(--primary);
      font-weight: 800;
      text-decoration: none;
    }

    @media (max-width: 991.98px) {
      .chapter-layout {
        grid-template-columns: 1fr;
      }

      .chapter-sidebar {
        position: static;
      }
    }
  </style>
  @include('partials.public-animations-head')
</head>
<body>
  @include('partials.public-navbar')

  <main>
    <div class="wrap">
      <div class="chapter-layout">
        <aside class="chapter-sidebar">
          <section class="next">
            <h2>{{ __('Темы этого модуля') }}</h2>
            <div class="next-list">
              @foreach ($module['chapters'] as $moduleChapter)
                <a
                  href="{{ route('site.layouts.guide.chapter', ['chapter' => $moduleChapter['id']]) }}"
                  class="{{ $moduleChapter['id'] === $chapter['id'] ? 'active' : '' }}"
                  data-module-chapter-id="{{ $moduleChapter['id'] }}"
                  data-complete-on-leave
                >
                  <span class="next-list-label">{{ $moduleChapter['title'] }}</span>
                  <span class="next-list-check" aria-hidden="true">✓</span>
                </a>
              @endforeach
            </div>
          </section>

          <section class="sidebar-card">
            <h3>{{ __('О модуле') }}</h3>
            <p>{{ $module['description'] }}</p>
            <div class="sidebar-stats">
              <div class="sidebar-stat">
                <strong>{{ $chapterIndex + 1 }}/{{ $totalChapters }}</strong>
                <span>{{ __('текущая тема') }}</span>
              </div>
              <div class="sidebar-stat">
                <strong>{{ $topicsWithTasks }}</strong>
                <span>{{ __('тем с заданиями') }}</span>
              </div>
            </div>
          </section>

          <section class="sidebar-card">
            <h3>{{ __('Навигация') }}</h3>
            <p>{{ __('Переходите между соседними темами модуля и возвращайтесь к общей карте курса.') }}</p>
            <div class="chapter-route">
              @if ($previousChapter)
                <a href="{{ route('site.layouts.guide.chapter', ['chapter' => $previousChapter['id']]) }}" data-complete-on-leave>
                  <small>{{ __('Предыдущая тема') }}</small>
                  {{ $previousChapter['title'] }}
                </a>
              @endif

              @if ($nextChapter)
                <a href="{{ route('site.layouts.guide.chapter', ['chapter' => $nextChapter['id']]) }}" data-complete-on-leave>
                  <small>{{ __('Следующая тема') }}</small>
                  {{ $nextChapter['title'] }}
                </a>
              @endif
            </div>
            <a class="sidebar-link" href="{{ route('site.layouts.guide') }}">{{ __('Открыть весь курс') }}</a>
          </section>
        </aside>

        <section class="chapter-main">
          <article class="hero">
            <p class="meta">{{ $module['title'] }}</p>
            <h1>{{ $chapter['title'] }}</h1>
            @if (!empty($chapter['tasks']))
              <span class="task-pill">{{ $chapter['tasks'] }}</span>
            @endif
            <p class="content">{{ $chapterContent }}</p>
          </article>

          @if (!empty($sandboxExamples))
            <section class="examples-card">
              <h2>{{ __('Примеры для песочницы') }}</h2>
              <p class="examples-subtitle">{{ __('Каждый пример можно открыть и запустить в песочнице одним кликом.') }}</p>
              <div class="examples-grid">
                @foreach ($sandboxExamples as $example)
                  <article class="example-item">
                    <h3>{{ $example['title'] }}</h3>
                    <pre class="example-code">{{ $example['code'] }}</pre>
                    <a href="{{ $example['sandbox_url'] }}" class="example-open">{{ __('Открыть в песочнице') }}</a>
                  </article>
                @endforeach
              </div>
            </section>
          @endif
        </section>
      </div>
    </div>
  </main>

  @include('partials.public-footer')

  <script>
    (function () {
      var storageKey = 'python-academy-guide-progress-v1';
      var currentChapterId = @json($chapter['id']);
      var chapterLinks = document.querySelectorAll('[data-module-chapter-id]');
      var completionLinks = document.querySelectorAll('[data-complete-on-leave]');
      var progress = {};

      try {
        progress = JSON.parse(localStorage.getItem(storageKey) || '{}') || {};
      } catch (error) {
        progress = {};
      }

      function saveProgress() {
        localStorage.setItem(storageKey, JSON.stringify(progress));
      }

      function applyProgressState() {
        chapterLinks.forEach(function (link) {
          var chapterId = link.getAttribute('data-module-chapter-id');
          var isCompleted = Boolean(progress[chapterId]);
          link.classList.toggle('is-completed', isCompleted);
        });
      }

      function markCurrentChapterCompleted() {
        if (!currentChapterId || progress[currentChapterId]) {
          return;
        }

        progress[currentChapterId] = 1;
        saveProgress();
        applyProgressState();
      }

      completionLinks.forEach(function (link) {
        link.addEventListener('click', function () {
          markCurrentChapterCompleted();
        });
      });

      applyProgressState();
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
          toggle.setAttribute('title', isDark ? @json(__('Тёмная тема')) : @json(__('Светлая тема')));
          toggle.setAttribute('aria-label', isDark ? @json(__('Включена тёмная тема')) : @json(__('Включена светлая тема')));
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
