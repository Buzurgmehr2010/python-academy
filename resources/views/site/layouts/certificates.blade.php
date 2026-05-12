<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Реестр сертификатов — Python Academy') }}</title>
    <meta name="description" content="{{ __('Публичный реестр сертификатов выпускников Python Academy') }}">
    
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
            --pa-bg: #fbfcff; --pa-surface: #ffffff; --pa-surface-soft: #f3f6fd;
            --pa-border: #d7e0f4; --pa-primary: #516dc7; --pa-primary-dark: #243a78;
            --pa-primary-soft: #7f96d9; --pa-accent: #e8be66; --pa-text: #1d2842;
            --pa-muted: #68758f; --pa-shadow: 0 16px 38px rgba(44, 66, 122, 0.08);
            --pa-shadow-lg: 0 24px 56px rgba(44, 66, 122, 0.12);
            --pa-radius-xl: 34px; --pa-radius-lg: 26px; --pa-radius-md: 20px;
        }
        body.theme-dark {
            --pa-bg: #0d1424; --pa-surface: #131c30; --pa-surface-soft: #1a243a;
            --pa-border: #283652; --pa-primary: #90a4e4; --pa-primary-dark: #eef3ff;
            --pa-primary-soft: #a9bae9; --pa-accent: #d8b46a; --pa-text: #eef3fb;
            --pa-muted: #b5bfd4; --pa-shadow: 0 20px 48px rgba(3, 7, 18, 0.46);
            --pa-shadow-lg: 0 28px 64px rgba(3, 7, 18, 0.55);
        }
        html { scroll-behavior: smooth; }
        body {
            font-family: "Manrope", "Roboto", sans-serif; color: var(--pa-text);
            background: radial-gradient(circle at top left, rgba(127, 151, 234, 0.16), transparent 25%),
                radial-gradient(circle at top right, rgba(243, 199, 106, 0.1), transparent 22%),
                linear-gradient(180deg, var(--pa-bg) 0%, var(--pa-surface) 100%);
            transition: background 0.3s ease, color 0.3s ease; margin: 0; padding: 0; min-height: 100vh;
        }
        body.theme-dark {
            background: radial-gradient(circle at top left, rgba(140, 163, 239, 0.16), transparent 22%),
                radial-gradient(circle at top right, rgba(240, 195, 106, 0.08), transparent 18%),
                linear-gradient(180deg, #11192f 0%, #18223f 100%);
        }
        .cert-header { text-align: center; padding: 3rem 1rem 2rem; position: relative; }
        /* .cert-header::after {
            content: ""; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%);
            width: 80px; height: 4px; background: linear-gradient(90deg, var(--pa-primary), var(--pa-accent));
            border-radius: 2px;
        } */
        .cert-header h1 {
            font-family: "Fjalla One", sans-serif; font-size: clamp(2rem, 5vw, 3.2rem);
            margin: 0 0 0.75rem; color: var(--pa-text); letter-spacing: 0.02em;
        }
        .cert-header p { color: var(--pa-muted); margin: 0; font-size: 1.1rem; max-width: 500px; margin-inline: auto; line-height: 1.6; }
        .cert-search { max-width: 480px; margin: 0 auto 2.5rem; position: relative; }
        .cert-search input {
            width: 100%; padding: 1rem 1rem 1rem 3rem; border: 2px solid var(--pa-border);
            border-radius: 999px; background: var(--pa-surface); color: var(--pa-text);
            font-size: 1rem; font-weight: 500; outline: none; transition: all 0.2s ease;
            box-shadow: var(--pa-shadow);
        }
        .cert-search input::placeholder { color: var(--pa-muted); opacity: 0.8; }
        .cert-search input:focus { border-color: var(--pa-primary); box-shadow: 0 0 0 4px rgba(81, 109, 199, 0.15); transform: translateY(-1px); }
        .cert-search svg {
            position: absolute; left: 1.1rem; top: 50%; transform: translateY(-50%);
            width: 20px; height: 20px; color: var(--pa-muted); pointer-events: none;
        }
        .cert-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 1.5rem; padding: 0 1rem 2rem; }
        .cert-card {
            position: relative; background: linear-gradient(135deg, var(--pa-surface) 0%, var(--pa-surface-soft) 100%);
            border: 2px solid var(--pa-border); border-radius: var(--pa-radius-lg); padding: 1.75rem;
            box-shadow: var(--pa-shadow); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden; display: flex; flex-direction: column;
        }
        /* .cert-card::before {
            content: ""; position: absolute; top: 0; left: 0; right: 0; height: 4px;
            background: linear-gradient(90deg, var(--pa-primary), var(--pa-accent));
            opacity: 0; transition: opacity 0.3s ease;
        } */
        .cert-card:hover { transform: translateY(-6px); box-shadow: var(--pa-shadow-lg); border-color: var(--pa-primary-soft); }
        .cert-card:hover::before { opacity: 1; }
        /* .cert-card::after {
            content: ""; position: absolute; inset: 2px; border-radius: calc(var(--pa-radius-lg) - 2px);
            border: 1px solid transparent; background: linear-gradient(135deg, var(--pa-accent), transparent 40%) border-box;
            -webkit-mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor; mask-composite: exclude; pointer-events: none; opacity: 0.5;
        } */
        .cert-badge {
            display: inline-flex; align-items: center; gap: 0.4rem; font-family: "Fjalla One", sans-serif;
            font-size: 1rem; color: var(--pa-primary); margin-bottom: 0.5rem; padding: 0.3rem 0.6rem;
            background: rgba(81, 109, 199, 0.08); border-radius: 8px; width: fit-content;
        }
        .cert-badge::before { content: "🎓"; font-size: 1.1rem; }
        .cert-date { font-size: 0.85rem; color: var(--pa-muted); margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.4rem; }
        .cert-date::before { content: "📅"; }
        .cert-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 1.25rem; padding: 0.75rem; background: var(--pa-surface-soft); border-radius: var(--pa-radius-md); }
        .cert-stat { font-size: 0.9rem; text-align: center; }
        .cert-stat strong { display: block; font-size: 1.2rem; color: var(--pa-primary); font-weight: 800; margin-bottom: 0.2rem; }
        .cert-stat span { color: var(--pa-muted); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; }
        .cert-code {
            background: linear-gradient(135deg, rgba(232, 190, 102, 0.15), rgba(232, 190, 102, 0.05));
            border: 1px solid rgba(232, 190, 102, 0.3); padding: 0.8rem; border-radius: 12px;
            font-family: 'SF Mono', 'Fira Code', monospace; font-size: 0.95rem; font-weight: 600;
            text-align: center; color: var(--pa-primary-dark); letter-spacing: 0.05em; margin-bottom: 1.25rem;
            position: relative; overflow: hidden;
        }
        .cert-code::before { content: "🔑"; position: absolute; left: 0.6rem; top: 50%; transform: translateY(-50%); opacity: 0.6; }
        .cert-code span { margin-left: 1.5rem; }
        body.theme-dark .cert-code { color: var(--pa-accent); background: linear-gradient(135deg, rgba(216, 180, 106, 0.12), rgba(216, 180, 106, 0.03)); border-color: rgba(216, 180, 106, 0.25); }
        .cert-actions { display: flex; gap: 0.6rem; margin-top: auto; }
        .btn-view {
            flex: 1; text-align: center; padding: 0.8rem 1rem;
            background: linear-gradient(135deg, var(--pa-primary) 0%, var(--pa-primary-dark) 100%);
            color: #fff; text-decoration: none; border-radius: 12px; font-weight: 700; font-size: 0.9rem;
            transition: all 0.2s ease; box-shadow: 0 4px 12px rgba(81, 109, 199, 0.25); border: none; cursor: pointer;
            position: relative; overflow: hidden;
        }
        .btn-view::after {
            content: ""; position: absolute; inset: 0; background: linear-gradient(120deg, transparent, rgba(255,255,255,0.2), transparent);
            transform: translateX(-100%); transition: transform 0.4s ease;
        }
        .btn-view:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(81, 109, 199, 0.35); }
        .btn-view:hover::after { transform: translateX(100%); }
        .btn-verify {
            padding: 0.8rem; background: var(--pa-surface-soft); color: var(--pa-primary);
            text-decoration: none; border-radius: 12px; font-weight: 700; font-size: 1.1rem;
            border: 2px solid var(--pa-border); transition: all 0.2s ease; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; min-width: 44px;
        }
        .btn-verify:hover { background: var(--pa-primary); color: #fff; border-color: var(--pa-primary); transform: translateY(-2px); box-shadow: 0 6px 16px rgba(81, 109, 199, 0.2); }
        .btn-verify.verified { background: rgba(29, 163, 110, 0.12); color: var(--pa-success); border-color: var(--pa-success); cursor: default; }
        .btn-verify.verified:hover { transform: none; box-shadow: none; }
        .empty-state { grid-column: 1 / -1; text-align: center; padding: 4rem 2rem; background: var(--pa-surface-soft); border: 2px dashed var(--pa-border); border-radius: var(--pa-radius-lg); color: var(--pa-muted); margin: 1rem 0; }
        .empty-state::before { content: "📜"; display: block; font-size: 3rem; margin-bottom: 1rem; opacity: 0.6; }
        .pagination { display: flex; justify-content: center; align-items: center; gap: 0.4rem; flex-wrap: wrap; padding: 2rem 1rem; }
        .pagination a, .pagination span {
            padding: 0.6rem 0.9rem; border-radius: 10px; background: var(--pa-surface);
            border: 1px solid var(--pa-border); color: var(--pa-text); text-decoration: none;
            font-weight: 600; font-size: 0.9rem; transition: all 0.2s ease; min-width: 40px; text-align: center;
        }
        .pagination a:hover { background: var(--pa-surface-soft); border-color: var(--pa-primary-soft); transform: translateY(-2px); color: var(--pa-primary); }
        .pagination .active { background: linear-gradient(135deg, var(--pa-primary), var(--pa-primary-dark)); color: #fff; border-color: var(--pa-primary); box-shadow: 0 4px 12px rgba(81, 109, 199, 0.25); cursor: default; }
        .pagination .disabled { opacity: 0.5; cursor: not-allowed; }
        .pagination .dots { border: none; background: transparent; cursor: default; }
        @media (max-width: 768px) {
            .cert-grid { grid-template-columns: 1fr; padding: 0 0.5rem 2rem; }
            .cert-header { padding: 2rem 1rem 1.5rem; }
            .cert-header h1 { font-size: 2rem; }
            .cert-actions { flex-direction: column; }
            .btn-view, .btn-verify { width: 100%; }
        }
        .theme-toggle-wrapper { position: fixed; top: 1rem; right: 1rem; z-index: 1000; }
        .pa-theme-toggle {
            display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px;
            border: 2px solid var(--pa-border); border-radius: 999px; background: var(--pa-surface);
            color: var(--pa-text); font-size: 1.2rem; cursor: pointer; transition: all 0.2s ease;
            box-shadow: var(--pa-shadow);
        }
        .pa-theme-toggle:hover { transform: translateY(-2px); border-color: var(--pa-primary); box-shadow: var(--pa-shadow-lg); }
        .pa-theme-toggle [data-theme-icon] { transition: opacity 0.2s ease; }
        body.theme-dark .theme-icon-light { display: none !important; }
        body:not(.theme-dark) .theme-icon-dark { display: none !important; }
        @keyframes certFadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .cert-card { animation: certFadeIn 0.4s ease forwards; animation-delay: calc(var(--i, 0) * 0.05s); }
    </style>
</head>
<body>
    <!-- ✅ Переключатель темы -->
    {{-- <div class="theme-toggle-wrapper">
        <button type="button" class="pa-theme-toggle" data-theme-toggle aria-label="{{ __('Переключить тему') }}" title="{{ __('Переключить тему') }}">
            <span data-theme-icon class="theme-icon-light">🌙</span>
            <span data-theme-icon class="theme-icon-dark">☀️</span>
        </button>
    </div> --}}

    @include('partials.public-navbar')
    
    <main class="cert-shell" style="max-width: 1200px; margin: 0 auto; padding: 1rem;">
        <header class="cert-header">
            <h1>🎓 {{ __('Реестр сертификатов') }}</h1>
            <p>{{ __('Участники, успешно завершившие курс Python Academy') }}</p>
        </header>

        <form method="GET" action="{{ route('site.certificates.list') }}" class="cert-search" role="search">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="search" name="search" placeholder="{{ __('Поиск по коду сертификата...') }}" value="{{ request('search') }}" aria-label="{{ __('Поиск сертификатов') }}">
        </form>

        <div class="cert-grid">
            @forelse($certificates as $index => $cert)
                @php 
                    $meta = json_decode($cert->metadata, true) ?? [];
                    $issuedDate = \Carbon\Carbon::parse($cert->issued_at ?? $cert->created_at);
                @endphp
                <article class="cert-card" style="--i: {{ $index }}">
                    <div class="cert-badge">{{ __('Сертификат') }}</div>
                    <div class="cert-date">{{ $issuedDate->locale(app()->getLocale())->isoFormat('LL') }}</div>
                    <div class="cert-stats">
                        <div class="cert-stat"><strong>55/55</strong><span>{{ __('задач') }}</span></div>
                        <div class="cert-stat"><strong>{{ $meta['total_points'] ?? 550 }}</strong><span>{{ __('баллов') }}</span></div>
                    </div>
                    <div class="cert-code"><span>{{ $cert->unique_id }}</span></div>
                    <div class="cert-actions">
                        <a href="{{ route('trainer.certificate.view', $cert->unique_id) }}" target="_blank" class="btn-view" rel="noopener noreferrer">{{ __('Открыть') }} ↗</a>
                        <button type="button" class="btn-verify" title="{{ __('Проверить подлинность') }}" onclick="verifyCertificate('{{ $cert->unique_id }}', this)">✓</button>
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    @if(request('search'))
                        <strong>{{ __('Ничего не найдено') }}</strong><p style="margin: 0.5rem 0 0;">{{ __('Попробуйте изменить запрос') }}</p>
                    @else
                        <strong>{{ __('Сертификаты пока не выданы') }}</strong><p style="margin: 0.5rem 0 0;">{{ __('Первые выпускники появятся здесь скоро') }}</p>
                    @endif
                </div>
            @endforelse
        </div>

        @if ($certificates->hasPages())
            <nav class="pagination" aria-label="{{ __('Навигация по страницам') }}">
                {{ $certificates->appends(request()->query())->links() }}
            </nav>
        @endif
    </main>

    @include('partials.public-footer')

    <script>
        (function initTheme() {
            const storageKey = 'python-academy-theme';
            const body = document.body;
            const toggle = document.querySelector('[data-theme-toggle]');
            function applyTheme(theme) {
                const isDark = theme === 'dark';
                body.classList.toggle('theme-dark', isDark);
                if (toggle) {
                    toggle.setAttribute('aria-label', isDark ? '{{ __('Включена тёмная тема') }}' : '{{ __('Включена светлая тема') }}');
                }
            }
            const saved = localStorage.getItem(storageKey);
            if (saved === 'dark' || saved === 'light') { applyTheme(saved); }
            else {
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                applyTheme(prefersDark ? 'dark' : 'light');
            }
            if (toggle) {
                toggle.addEventListener('click', function() {
                    const isDark = body.classList.contains('theme-dark');
                    const nextTheme = isDark ? 'light' : 'dark';
                    localStorage.setItem(storageKey, nextTheme);
                    applyTheme(nextTheme);
                });
            }
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
                if (!localStorage.getItem(storageKey)) { applyTheme(e.matches ? 'dark' : 'light'); }
            });
        })();

        async function verifyCertificate(code, button) {
            if (button.classList.contains('verified')) return;
            const originalText = button.innerHTML;
            button.disabled = true; button.innerHTML = '⟳';
            try {
                const response = await fetch(`/certificate/verify/${code}`, {
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' }
                });
                const data = await response.json();
                if (data.valid) {
                    button.classList.add('verified'); button.innerHTML = '✓'; button.title = '{{ __('Подлинность подтверждена') }}';
                    showNotification('✅ ' + '{{ __('Сертификат действителен') }}', 'success');
                } else {
                    button.innerHTML = '✗'; button.style.borderColor = 'var(--pa-danger, #df5d67)'; button.style.color = 'var(--pa-danger, #df5d67)';
                    button.title = '{{ __('Сертификат не найден') }}'; showNotification('❌ ' + '{{ __('Сертификат не найден') }}', 'error');
                }
            } catch (error) {
                console.error('Verification failed:', error); button.innerHTML = '?'; button.title = '{{ __('Ошибка проверки') }}';
                showNotification('⚠️ ' + '{{ __('Не удалось проверить') }}', 'warning');
            } finally { button.disabled = false; }
        }

        function showNotification(message, type = 'info') {
            const old = document.querySelector('.cert-notification'); if (old) old.remove();
            const colors = { success: 'rgba(29, 163, 110, 0.95)', error: 'rgba(223, 93, 103, 0.95)', warning: 'rgba(238, 140, 51, 0.95)', info: 'rgba(81, 109, 199, 0.95)' };
            const notification = document.createElement('div');
            notification.className = 'cert-notification';
            notification.style.cssText = `position: fixed; bottom: 2rem; left: 50%; transform: translateX(-50%); padding: 0.9rem 1.5rem; background: ${colors[type] || colors.info}; color: #fff; border-radius: 14px; font-weight: 600; font-size: 0.95rem; box-shadow: 0 8px 24px rgba(0,0,0,0.2); z-index: 9999; animation: slideUp 0.3s ease, fadeOut 0.3s ease 2.7s forwards;`;
            notification.textContent = message;
            if (!document.querySelector('#cert-notify-styles')) {
                const style = document.createElement('style'); style.id = 'cert-notify-styles';
                style.textContent = `@keyframes slideUp { from { opacity: 0; transform: translate(-50%, 20px); } to { opacity: 1; transform: translate(-50%, 0); } } @keyframes fadeOut { to { opacity: 0; transform: translate(-50%, -10px); } }`;
                document.head.appendChild(style);
            }
            document.body.appendChild(notification); setTimeout(() => notification.remove(), 3000);
        }
    </script>
</body>
</html>