@once
    <style>
        .pa-shared-footer {
            padding: 3rem 0 2rem;
            border-top: 1px solid rgba(221, 230, 255, 0.95);
            background: rgba(255, 255, 255, 0.72);
        }

        .pa-shared-footer .pa-footer-shell {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .pa-shared-footer .pa-footer-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(0, 0.8fr) minmax(0, 1fr);
            gap: 1.5rem;
        }

        .pa-shared-footer .pa-footer-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 1rem;
            text-decoration: none;
        }

        .pa-shared-footer .pa-footer-brand img {
            width: 44px;
            height: 44px;
            object-fit: contain;
        }

        .pa-shared-footer .theme-logo-dark {
            display: none;
        }

        body.theme-dark .pa-shared-footer .theme-logo-light {
            display: none;
        }

        body.theme-dark .pa-shared-footer .theme-logo-dark {
            display: inline-block;
        }

        .pa-shared-footer .pa-brand-mark {
            display: flex;
            flex-direction: column;
            line-height: 1;
        }

        .pa-shared-footer .pa-brand-mark strong {
            font-size: 1.08rem;
            color: var(--pa-text, #1d2842);
        }

        .pa-shared-footer .pa-brand-mark span {
            margin-top: 0.22rem;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--pa-muted, #68758f);
        }

        body.theme-dark .pa-shared-footer .pa-brand-mark strong {
            color: #eef3ff;
        }

        body.theme-dark .pa-shared-footer .pa-brand-mark span {
            color: rgba(238, 243, 255, 0.82);
        }

        .pa-shared-footer h5 {
            margin: 0 0 1rem;
            font-size: 1.05rem;
            color: var(--pa-text, #1d2842);
        }

        body.theme-dark .pa-shared-footer h5 {
            color: #eef3ff;
        }

        .pa-shared-footer p,
        .pa-shared-footer a {
            color: var(--pa-muted, #68758f);
            text-decoration: none;
        }

        .pa-shared-footer a {
            display: block;
            margin-bottom: 0.65rem;
        }

        .pa-shared-footer a:hover {
            color: var(--pa-primary, #516dc7);
        }

        .pa-shared-footer .pa-footer-copy {
            margin: 0;
        }

        body.theme-dark .pa-shared-footer {
            background: rgba(17, 25, 47, 0.8);
            border-top-color: rgba(43, 61, 104, 0.95);
        }

        body.theme-dark .pa-shared-footer p,
        body.theme-dark .pa-shared-footer a {
            color: #b5bfd4;
        }

        @media (max-width: 991.98px) {
            .pa-shared-footer .pa-footer-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endonce

<footer class="pa-footer pa-shared-footer">
    <div class="pa-footer-shell">
        <div class="pa-footer-grid">
            <div>
                <a href="{{ route('site.layouts.app') }}" class="pa-footer-brand">
                    <img class="theme-logo-light" src="{{ asset('site/assets/img/python-academy-mark-white.svg') }}" alt="{{ __('Логотип python academy') }}">
                    <img class="theme-logo-dark" src="{{ asset('site/assets/img/python-academy-mark.svg') }}" alt="" aria-hidden="true">
                    <span class="pa-brand-mark">
                        <strong>PYTHON ACADEMY</strong>
                        <span>{{ __('Interactive learning') }}</span>
                    </span>
                </a>
                <p class="pa-footer-copy">{{ __('Мы с вами на связи') }}</p>
            </div>

            <div>
                <h5>{{ __('Для пользователей') }}</h5>
                <a href="{{ route('site.layouts.terms') }}">{{ __('Пользовательское соглашение') }}</a>
            </div>

            <div>
                <h5>{{ __('Навигация') }}</h5>
                <a href="{{ route('site.layouts.guide') }}">{{ __('Guide') }}</a>
                <a href="{{ route('site.layouts.trainer') }}">{{ __('Trainer') }}</a>
                <a href="{{ route('site.layouts.sandbox2') }}">{{ __('Sandbox') }}</a>
                <a href="{{ route('site.layouts.directory') }}">{{ __('Directory') }}</a>
                <a href="{{ route('site.layouts.interview') }}">{{ __('Interview Questions') }}</a>
            </div>
        </div>
    </div>
</footer>
