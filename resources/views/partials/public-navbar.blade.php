@once
    <style>
        .pa-navbar-shared {
            position: sticky;
            top: 0;
            z-index: 120;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(221, 230, 255, 0.85);
            background: rgba(252, 253, 255, 0.92);
            backdrop-filter: blur(16px);
        }

        body.theme-dark .pa-navbar-shared {
            background: rgba(17, 25, 47, 0.9);
            border-bottom-color: rgba(43, 61, 104, 0.9);
        }

        .pa-navbar-shared .pa-shell-nav {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 0.75rem;
        }

        .pa-navbar-shared .pa-navbar-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .pa-navbar-shared .pa-nav-left {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            flex-wrap: wrap;
        }

        .pa-navbar-shared .pa-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            text-decoration: none;
        }

        .pa-navbar-shared .pa-brand img {
            width: 44px;
            height: 44px;
            object-fit: contain;
        }

        .pa-navbar-shared .theme-logo-dark {
            display: none;
        }

        body.theme-dark .pa-navbar-shared .theme-logo-light {
            display: none;
        }

        body.theme-dark .pa-navbar-shared .theme-logo-dark {
            display: inline-block;
        }

        .pa-navbar-shared .pa-brand-mark {
            display: flex;
            flex-direction: column;
            line-height: 1;
        }

        .pa-navbar-shared .pa-brand-mark strong {
            font-size: 1.08rem;
            color: var(--pa-text, #1d2842);
        }

        .pa-navbar-shared .pa-brand-mark span {
            margin-top: 0.22rem;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--pa-muted, #68758f);
        }

        body.theme-dark .pa-navbar-shared .pa-brand-mark strong {
            color: #eef3ff;
        }

        body.theme-dark .pa-navbar-shared .pa-brand-mark span {
            color: rgba(238, 243, 255, 0.82);
        }

        .pa-navbar-shared .pa-nav {
            display: flex;
            align-items: center;
            gap: 1.35rem;
            flex-wrap: wrap;
        }

        .pa-navbar-shared .pa-nav a,
        .pa-navbar-shared .pa-nav button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.55rem 0.95rem;
            border: 1px solid transparent;
            border-radius: 999px;
            background: transparent;
            color: var(--pa-text, #1d2842);
            font: inherit;
            font-size: 0.95rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: color 0.2s ease, border-color 0.2s ease, background 0.2s ease, transform 0.2s ease;
            -webkit-tap-highlight-color: transparent;
        }

        .pa-navbar-shared .pa-nav a:hover,
        .pa-navbar-shared .pa-nav button:hover,
        .pa-navbar-shared .pa-nav a:focus-visible,
        .pa-navbar-shared .pa-nav button:focus-visible,
        .pa-navbar-shared .pa-nav a.is-active,
        .pa-navbar-shared .pa-nav button.is-active {
            color: var(--pa-primary, #516dc7);
            background: rgba(81, 109, 199, 0.08);
            transform: translateY(-1px);
        }

        .pa-navbar-shared .pa-inline-form {
            margin: 0;
        }

        .pa-navbar-shared .pa-more {
            position: relative;
        }

        .pa-navbar-shared .pa-more-toggle {
            gap: 0.35rem;
        }

        .pa-navbar-shared .pa-more-menu {
            position: absolute;
            top: calc(100% + 0.9rem);
            left: 50%;
            z-index: 20;
            min-width: 230px;
            padding: 0.8rem;
            border: 1px solid rgba(215, 224, 244, 0.95);
            border-radius: 1.1rem;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 24px 44px rgba(44, 66, 122, 0.16);
            opacity: 0;
            pointer-events: none;
            transform: translateX(-50%) translateY(6px);
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .pa-navbar-shared .pa-more-menu a {
            width: 100%;
            justify-content: flex-start;
            padding: 0.7rem 0.85rem;
            border-radius: 0.85rem;
        }

        .pa-navbar-shared .pa-more:hover .pa-more-menu,
        .pa-navbar-shared .pa-more:focus-within .pa-more-menu,
        .pa-navbar-shared .pa-more-toggle[aria-expanded="true"] + .pa-more-menu {
            opacity: 1;
            pointer-events: auto;
            transform: translateX(-50%) translateY(0);
        }

        .pa-navbar-shared .pa-theme-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            padding: 0;
            border: 1px solid var(--pa-border, #d7e0f4);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.86);
            box-shadow: 0 6px 16px rgba(44, 66, 122, 0.08);
        }

        .pa-navbar-shared .pa-theme-toggle [data-theme-icon] {
            color: var(--pa-primary-dark, #243a78);
            line-height: 1;
        }

        body.theme-dark .pa-navbar-shared .pa-nav a,
        body.theme-dark .pa-navbar-shared .pa-nav button {
            color: var(--pa-text, #eef3fb);
        }

        body.theme-dark .pa-navbar-shared .pa-nav a:hover,
        body.theme-dark .pa-navbar-shared .pa-nav button:hover,
        body.theme-dark .pa-navbar-shared .pa-nav a:focus-visible,
        body.theme-dark .pa-navbar-shared .pa-nav button:focus-visible,
        body.theme-dark .pa-navbar-shared .pa-nav a.is-active,
        body.theme-dark .pa-navbar-shared .pa-nav button.is-active {
            color: #eef3ff;
            background: rgba(144, 164, 228, 0.1);
        }

        body.theme-dark .pa-navbar-shared .pa-more-menu {
            border-color: rgba(43, 61, 104, 0.95);
            background: rgba(17, 25, 47, 0.96);
            box-shadow: 0 24px 44px rgba(3, 7, 18, 0.4);
        }

        body.theme-dark .pa-navbar-shared .pa-theme-toggle {
            background: rgba(18, 27, 49, 0.92);
        }

        body.theme-dark .pa-navbar-shared .pa-theme-toggle [data-theme-icon] {
            color: #eef3ff;
        }

        @media (max-width: 991.98px) {
            .pa-navbar-shared .pa-more-menu {
                left: 0;
                transform: translateX(0) translateY(6px);
            }

            .pa-navbar-shared .pa-more:hover .pa-more-menu,
            .pa-navbar-shared .pa-more:focus-within .pa-more-menu,
            .pa-navbar-shared .pa-more-toggle[aria-expanded="true"] + .pa-more-menu {
                transform: translateX(0) translateY(0);
            }
        }
    </style>
@endonce

@php

    $currentLocale = app()->getLocale();
    $availableLocales = config('app.available_locales', []);
    $localeRedirectUrl = url()->full();
@endphp

<nav class="pa-navbar pa-navbar-shared fixed-top">
    <div class="pa-shell-nav">
        <div class="pa-navbar-row">
            <div class="pa-nav-left">
                <a href="{{ route('site.layouts.app') }}" class="pa-brand">
                    <img class="theme-logo-light" src="{{ asset('site/assets/img/python-academy-mark-white.svg') }}" alt="{{ __('Логотип python academy') }}">
                    <img class="theme-logo-dark" src="{{ asset('site/assets/img/python-academy-mark.svg') }}" alt="" aria-hidden="true">
                    <span class="pa-brand-mark">
                        <strong>PYTHON ACADEMY</strong>
                        <span>{{ __('Interactive learning') }}</span>
                    </span>
                </a>

                <div class="pa-nav">
                    <a href="{{ route('site.layouts.guide') }}" class="{{ request()->routeIs('site.layouts.guide') || request()->routeIs('site.layouts.guide.chapter') ? 'is-active' : '' }}">{{ __('Course') }}</a>
                    <a href="{{ route('site.layouts.simulator') }}" class="{{ request()->routeIs('site.layouts.simulator') || request()->routeIs('site.layouts.trainer') || request()->routeIs('site.layouts.ru.trainer') ? 'is-active' : '' }}">{{ __('Trainer') }}</a>
                    <div class="pa-more">
                        <button
                            type="button"
                            class="pa-more-toggle {{ request()->routeIs('site.layouts.sandbox') || request()->routeIs('site.layouts.sandbox2') || request()->routeIs('site.layouts.ru.sandbox') || request()->routeIs('site.layouts.directory') || request()->routeIs('site.layouts.function') || request()->routeIs('site.layouts.interview') ? 'is-active' : '' }}"
                            aria-haspopup="true"
                            aria-expanded="false"
                        >
                            <span>{{ __('More') }}</span>
                            <span>▾</span>
                        </button>

                        <div class="pa-more-menu">
                            <a href="{{ route('site.layouts.sandbox') }}">{{ __('Sandbox') }}</a>
                            <a href="{{ route('site.layouts.directory') }}">{{ __('Directory') }}</a>
                            <a href="{{ route('site.layouts.interview') }}">{{ __('Interview Questions') }}</a>
                            <a href="{{ route('site.certificates.list') }}">{{ __('Сертификаты') }}</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pa-nav">
                <div class="pa-more">
                    <button type="button" class="pa-more-toggle" aria-haspopup="true" aria-expanded="false">
                        <span>🌐 {{ strtoupper($currentLocale) }}</span>
                        <span>▾</span>
                    </button>

                    <div class="pa-more-menu">
                        @foreach($availableLocales as $localeCode => $localeMeta)
                            <a href="{{ route('locale.switch', ['locale' => $localeCode, 'redirect' => $localeRedirectUrl]) }}" class="{{ $currentLocale === $localeCode ? 'is-active' : '' }}">
                                {{ $currentLocale === $localeCode ? '✓ ' : '' }}{{ $localeMeta['native'] }}
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- <a href="{{ route('site.layouts.app') }}#premium">{{ __('Premium') }}</a> --}}
                @auth
                    <a href="{{ route('dashboard') }}">{{ __('Cabinet') }}</a>
                    <form method="POST" action="{{ route('logout') }}" class="pa-inline-form">
                        @csrf
                        <button type="submit">{{ __('Log Out') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'is-active' : '' }}">{{ __('Sign In') }}</a>
                    <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'is-active' : '' }}">{{ __('Register') }}</a>
                @endauth

                <button type="button" class="pa-theme-toggle" data-theme-toggle aria-label="{{ __('Change theme') }}" title="{{ __('Change theme') }}">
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
