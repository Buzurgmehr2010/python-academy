<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Python Academy') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link href="{{ asset('site/assets/css/theme.css') }}" rel="stylesheet">

        <style>
          :root {
            --pa-bg: #fbfcff;
            --pa-surface: #ffffff;
            --pa-surface-soft: #f3f6fd;
            --pa-border: #d7e0f4;
            --pa-primary: #516dc7;
            --pa-primary-dark: #243a78;
            --pa-primary-soft: #7f96d9;
            --pa-text: #1d2842;
            --pa-muted: #68758f;
            --pa-shadow: 0 16px 38px rgba(44, 66, 122, 0.08);
          }
          body.theme-dark {
            --pa-bg: #0d1424;
            --pa-surface: #131c30;
            --pa-surface-soft: #1a243a;
            --pa-border: #283652;
            --pa-primary: #90a4e4;
            --pa-text: #eef3fb;
            --pa-muted: #b5bfd4;
            --pa-shadow: 0 20px 48px rgba(3, 7, 18, 0.46);
          }
          * { margin: 0; padding: 0; box-sizing: border-box; }
          html { scroll-behavior: smooth; }
          body {
            font-family: "Manrope", "Roboto", sans-serif;
            color: var(--pa-text);
            background: linear-gradient(180deg, #fcfdff 0%, #f5f8fe 100%);
            transition: background 0.25s ease, color 0.25s ease;
            min-height: 100vh;
          }
          body.theme-dark {
            background: linear-gradient(180deg, #11192f 0%, #18223f 100%);
          }
          
          .pa-navbar {
            padding: 1rem 0;
            border-bottom: 1px solid rgba(221, 230, 255, 0.85);
            background: rgba(252, 253, 255, 0.92);
            backdrop-filter: blur(16px);
            position: sticky;
            top: 0;
            z-index: 100;
          }
          body.theme-dark .pa-navbar {
            background: rgba(17, 25, 47, 0.9);
            border-bottom-color: rgba(43, 61, 104, 0.9);
          }
          
          .pa-shell { max-width: 1180px; margin: 0 auto; padding: 0 1rem; }
          .container-fluid { width: 100%; padding: 0 1rem; margin: 0 auto; }
          
          .pa-brand { display: inline-flex; align-items: center; gap: 0.8rem; text-decoration: none; }
          .pa-brand img { width: 44px; height: 44px; object-fit: contain; }
          .theme-logo-dark { display: none; }
          body.theme-dark .theme-logo-light { display: none; }
          body.theme-dark .theme-logo-dark { display: inline-block; }
          
          .pa-brand-mark { display: flex; flex-direction: column; line-height: 1; }
          .pa-brand-mark strong { font-size: 1.08rem; color: var(--pa-text); }
          .pa-brand-mark span { margin-top: 0.22rem; font-size: 0.76rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--pa-muted); }
          
          .pa-nav { display: flex; align-items: center; gap: 1rem; }
          .pa-nav a { padding: 0.55rem 0.95rem; border-radius: 999px; background: transparent; color: var(--pa-text); font-size: 0.95rem; font-weight: 700; text-decoration: none; transition: all 0.2s ease; }
          .pa-nav a:hover { color: var(--pa-primary); background: rgba(81, 109, 199, 0.08); }
          
          .pa-theme-toggle {
            display: inline-flex; align-items: center; justify-content: center; width: 42px; height: 42px;
            border: 1px solid var(--pa-border); border-radius: 999px; background: rgba(255, 255, 255, 0.86);
            color: var(--pa-text); font-size: 1rem; cursor: pointer; transition: all 0.2s ease;
            box-shadow: 0 6px 16px rgba(44, 66, 122, 0.08);
          }
          body.theme-dark .pa-theme-toggle { background: rgba(18, 27, 49, 0.92); }
          .pa-theme-toggle [data-theme-icon] { color: #243a78; line-height: 1; }
          body.theme-dark .pa-theme-toggle [data-theme-icon] { color: #eef3ff; }
          .pa-theme-toggle:hover { transform: translateY(-1px); }
          
          .d-flex { display: flex; }
          .align-items-center { align-items: center; }
          .justify-content-between { justify-content: space-between; }
          .gap-3 { gap: 1rem; }
          .flex-wrap { flex-wrap: wrap; }
          
          main { display: flex; align-items: center; justify-content: center; min-height: calc(100vh - 100px); padding: 3rem 1rem; }
          .auth-container { width: 100%; max-width: 450px; background: var(--pa-surface); border: 1px solid var(--pa-border); border-radius: 2rem; padding: 3rem 2rem; box-shadow: var(--pa-shadow); }
          
          h1, h2 { color: var(--pa-text); }
          a { color: var(--pa-primary); text-decoration: none; }
          a:hover { text-decoration: underline; }
        </style>
    </head>
    <body>
        @include('partials.public-navbar')

        <main>
            <div class="auth-container">
                {{ $slot }}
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
                    if (toggle) {
                        toggle.setAttribute('title', isDark ? @json(__('Тёмная тема')) : @json(__('Светлая тема')));
                        toggle.setAttribute('aria-label', isDark ? @json(__('Включена тёмная тема')) : @json(__('Включена светлая тема')));
                    }
                }

                var savedTheme = null;
                try {
                    savedTheme = localStorage.getItem(storageKey);
                } catch (error) {
                    savedTheme = null;
                }

                if (savedTheme !== 'dark' && savedTheme !== 'light') {
                    savedTheme = 'light';
                }

                applyTheme(savedTheme);

                if (toggle) {
                    toggle.addEventListener('click', function () {
                        var nextTheme = body.classList.contains('theme-dark') ? 'light' : 'dark';
                        try {
                            localStorage.setItem(storageKey, nextTheme);
                        } catch (error) {
                            // Ignore storage errors and still switch theme.
                        }
                        applyTheme(nextTheme);
                    });
                }
            }());
        </script>
    </body>
</html>
