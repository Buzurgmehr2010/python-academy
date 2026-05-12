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

        <!-- Navbar Styles -->
        <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
        <link rel="stylesheet" href="{{ asset('css/app-fallback.css') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="academy-shell">
            @include('lessons.layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="academy-header">
                    <div class="academy-header-inner">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="academy-main">
                {{ $slot }}
            </main>
        </div>

        @unless (request()->routeIs('dashboard'))
            @include('partials.public-footer')
        @endunless

        <script>
            (function () {
                var storageKey = 'python-academy-theme';
                var body = document.body;
                var themeToggles = document.querySelectorAll('[data-theme-toggle]');
                var mobileToggle = document.querySelector('.academy-hamburger');
                var mobileMenu = document.querySelector('[data-mobile-menu]');

                function applyTheme(theme) {
                    var isDark = theme === 'dark';

                    body.classList.toggle('theme-dark', isDark);

                    themeToggles.forEach(function (toggle) {
                        var sunIcon = toggle.querySelector('[data-icon-sun]');
                        var moonIcon = toggle.querySelector('[data-icon-moon]');

                        if (sunIcon) {
                            sunIcon.style.display = isDark ? 'none' : 'block';
                        }

                        if (moonIcon) {
                            moonIcon.style.display = isDark ? 'block' : 'none';
                        }

                        toggle.setAttribute('title', isDark ? @json(__('Тёмная тема')) : @json(__('Светлая тема')));
                        toggle.setAttribute('aria-label', isDark ? @json(__('Включена тёмная тема')) : @json(__('Включена светлая тема')));
                    });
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

                themeToggles.forEach(function (toggle) {
                    toggle.addEventListener('click', function () {
                        var nextTheme = body.classList.contains('theme-dark') ? 'light' : 'dark';

                        try {
                            localStorage.setItem(storageKey, nextTheme);
                        } catch (error) {
                            // Ignore storage errors and still switch theme.
                        }

                        applyTheme(nextTheme);
                    });
                });

                if (mobileToggle && mobileMenu) {
                    mobileToggle.addEventListener('click', function () {
                        mobileMenu.classList.toggle('is-open');
                    });
                }

                document.querySelectorAll('[data-dropdown-root]').forEach(function (root) {
                    var trigger = root.querySelector('[data-dropdown-trigger]');
                    var panel = root.querySelector('[data-dropdown-panel]');

                    if (!trigger || !panel) {
                        return;
                    }

                    trigger.addEventListener('click', function (event) {
                        event.preventDefault();
                        event.stopPropagation();

                        document.querySelectorAll('[data-dropdown-panel].is-open').forEach(function (openedPanel) {
                            if (openedPanel !== panel) {
                                openedPanel.classList.remove('is-open');
                            }
                        });

                        panel.classList.toggle('is-open');
                    });
                });

                document.addEventListener('click', function (event) {
                    document.querySelectorAll('[data-dropdown-root]').forEach(function (root) {
                        var panel = root.querySelector('[data-dropdown-panel]');
                        if (panel && !root.contains(event.target)) {
                            panel.classList.remove('is-open');
                        }
                    });
                });
            }());
        </script>
    </body>
</html>
