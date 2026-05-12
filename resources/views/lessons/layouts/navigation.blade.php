<nav x-data="{ open: false }" class="academy-navbar">
  @php
      $currentLocale = app()->getLocale();
      $availableLocales = config('app.available_locales', []);
      $localeRedirectUrl = url()->full();
  @endphp

  <!-- Primary Navigation Menu -->
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex h-20 items-center justify-between">
          <!-- Logo -->
          <div class="flex items-center gap-4 sm:gap-8">
              <div class="shrink-0">
                  <a href="{{ route('site.layouts.app') }}">
                      <span class="academy-brand">
                          <x-application-logo class="h-11 w-11" />
                          <span class="academy-brand-copy">
                              <strong>PYTHON ACADEMY</strong>
                              <span>{{ __('student space') }}</span>
                          </span>
                      </span>
                  </a>
              </div>

              <!-- Navigation Links -->
              <div class="academy-nav-group hidden items-center gap-2 sm:flex">
                  <a href="{{ route('dashboard') }}" class="academy-nav-pill {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                      🏠 {{ __('Dashboard') }}
                  </a>

                  <a href="{{ route('site.layouts.guide') }}" class="academy-nav-pill {{ request()->routeIs('site.layouts.guide') || request()->routeIs('site.layouts.guide.chapter') ? 'is-active' : '' }}">
                      📚 {{ __('Guide') }}
                  </a>

                  <a href="{{ route('site.layouts.simulator') }}" class="academy-nav-pill {{ request()->routeIs('site.layouts.simulator') || request()->routeIs('site.layouts.trainer') ? 'is-active' : '' }}">
                      🖥️ {{ __('Simulator') }}
                  </a>
              </div>
          </div>

          <!-- Settings Dropdown -->
          <div class="academy-nav-group hidden sm:flex sm:items-center sm:gap-4">
              <x-dropdown align="right" width="56" contentClasses="academy-dropdown-surface">
                  <x-slot name="trigger">
                      <button class="academy-user-trigger">
                          <div>🌐 {{ strtoupper($currentLocale) }}</div>
                          <div class="ms-1">
                              <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                  <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                              </svg>
                          </div>
                      </button>
                  </x-slot>

                  <x-slot name="content">
                      <div class="academy-dropdown-header">
                          <div class="academy-dropdown-name">🌐 {{ __('Language') }}</div>
                          <div class="academy-dropdown-email">{{ strtoupper($currentLocale) }}</div>
                      </div>

                      @foreach($availableLocales as $localeCode => $localeMeta)
                          <x-dropdown-link :href="route('locale.switch', ['locale' => $localeCode, 'redirect' => $localeRedirectUrl])">
                              {{ $currentLocale === $localeCode ? '✓ ' : '' }}{{ $localeMeta['native'] }}
                          </x-dropdown-link>
                      @endforeach
                  </x-slot>
              </x-dropdown>

              {{-- 🔹 Кнопка переключения темы --}}
              <button type="button" 
                      class="academy-theme-toggle js-theme-toggle" 
                      aria-label="{{ __('Переключить тему') }}" 
                      title="{{ __('Переключить тему') }}"
                      data-theme-current="light">
                  <svg class="theme-icon theme-icon-moon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="12" cy="12" r="5"></circle>
                      <line x1="12" y1="1" x2="12" y2="3"></line>
                      <line x1="12" y1="21" x2="12" y2="23"></line>
                      <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                      <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                      <line x1="1" y1="12" x2="3" y2="12"></line>
                      <line x1="21" y1="12" x2="23" y2="12"></line>
                      <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                      <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                  </svg>
                  <svg class="theme-icon theme-icon-sun" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                  </svg>
              </button>

              <x-dropdown align="right" width="56" contentClasses="academy-dropdown-surface">
                  <x-slot name="trigger">
                      <button class="academy-user-trigger">
                          <div>👤 {{ Auth::user()?->name ?? 'User' }}</div>
                          <div class="ms-1">
                              <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                  <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                              </svg>
                          </div>
                      </button>
                  </x-slot>

                  <x-slot name="content">
                      <div class="academy-dropdown-header">
                          <div class="academy-dropdown-name">👤 {{ Auth::user()?->name ?? 'User' }}</div>
                          <div class="academy-dropdown-email">📧 {{ Auth::user()?->email ?? 'email@example.com' }}</div>
                      </div>

                      <x-dropdown-link :href="route('profile.edit')">
                          ⚙️ {{ __('Profile') }}
                      </x-dropdown-link>

                      <!-- Authentication -->
                      <form method="POST" action="{{ route('logout') }}">
                          @csrf
                          <x-dropdown-link :href="route('logout')"
                                  onclick="event.preventDefault();
                                              this.closest('form').submit();">
                              🚪 {{ __('Log Out') }}
                          </x-dropdown-link>
                      </form>
                  </x-slot>
              </x-dropdown>
          </div>

          <!-- Hamburger -->
          <div class="-me-1 flex items-center gap-2 sm:hidden">
              <button type="button" 
                      class="academy-theme-toggle js-theme-toggle" 
                      aria-label="{{ __('Переключить тему') }}" 
                      title="{{ __('Переключить тему') }}"
                      data-theme-current="light">
                  <svg class="theme-icon theme-icon-sun" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="12" cy="12" r="5"></circle>
                      <line x1="12" y1="1" x2="12" y2="3"></line>
                      <line x1="12" y1="21" x2="12" y2="23"></line>
                      <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                      <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                      <line x1="1" y1="12" x2="3" y2="12"></line>
                      <line x1="21" y1="12" x2="23" y2="12"></line>
                      <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                      <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                  </svg>
                  <svg class="theme-icon theme-icon-moon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                  </svg>
              </button>

              <button @click="open = ! open" class="academy-hamburger">
                  <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                      <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                      <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
              </button>
          </div>
      </div>
  </div>

  <!-- Responsive Navigation Menu -->
  <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden" data-mobile-menu>
      <div class="academy-mobile-panel space-y-1">
          <a href="{{ route('dashboard') }}" class="academy-nav-pill {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
              🏠 {{ __('Dashboard') }}
          </a>
          <a href="{{ route('site.layouts.guide') }}" class="academy-nav-pill {{ request()->routeIs('site.layouts.guide') || request()->routeIs('site.layouts.guide.chapter') ? 'is-active' : '' }}">
              📚 {{ __('Guide') }}
          </a>
          <a href="{{ route('site.layouts.simulator') }}" class="academy-nav-pill {{ request()->routeIs('site.layouts.simulator') || request()->routeIs('site.layouts.trainer') ? 'is-active' : '' }}">
              🖥️ {{ __('Simulator') }}
          </a>
      </div>

      <!-- Responsive Settings Options -->
      <div class="academy-mobile-panel pt-4">
          <div class="px-4 pb-4 border-b border-slate-200 dark:border-slate-600">
              <div class="font-bold text-slate-900 dark:text-white">👤 {{ Auth::user()?->name ?? 'User' }}</div>
              <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">📧 {{ Auth::user()?->email ?? 'email@example.com' }}</div>
          </div>

          <div class="mt-3 space-y-1">
              <div class="px-4 pb-2 text-xs font-bold uppercase tracking-[0.18em] text-slate-500 dark:text-slate-400">
                  {{ __('Language') }}
              </div>

              @foreach($availableLocales as $localeCode => $localeMeta)
                  <a href="{{ route('locale.switch', ['locale' => $localeCode, 'redirect' => $localeRedirectUrl]) }}" 
                     class="academy-nav-pill {{ $currentLocale === $localeCode ? 'is-active' : '' }}">
                      {{ $currentLocale === $localeCode ? '✓ ' : '' }}{{ $localeMeta['native'] }}
                  </a>
              @endforeach

              <a href="{{ route('profile.edit') }}" class="academy-nav-pill">
                  ⚙️ {{ __('Profile') }}
              </a>

              <!-- Authentication -->
              <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="academy-nav-pill">
                      🚪 {{ __('Log Out') }}
                  </button>
              </form>
          </div>
      </div>
  </div>
</nav>

<style>
  /* =============================================================================
     ACADEMY NAV PILLS — прозрачные кнопки, без яркого синего
     ============================================================================= */
  :root {
    /* 🔹 Кнопки сливаются с фоном навбара */
    --pill-bg: transparent;
    --pill-hover-bg: rgba(0, 0, 0, 0.06);
    --pill-active-bg: rgba(0, 0, 0, 0.08);
    --pill-active-color: var(--pa-text);
    --pill-shadow: none;
    --pill-shadow-hover: none;
    --pill-shadow-active: none;
    --pill-radius: 999px;
    --pill-transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
    
    /* 🔹 Нейтральные цвета вместо синего */
    --pa-text: #1d2842;
    --pa-primary: #4b5563; /* Серый вместо синего */
    --pa-muted: #6b7280;
    
    /* 🔹 Мягкий эффект переливания (нейтральный) */
    --shimmer-gradient: linear-gradient(
      120deg,
      transparent 0%,
      rgba(255, 255, 255, 0.3) 30%,
      rgba(255, 255, 255, 0.5) 50%,
      rgba(255, 255, 255, 0.3) 70%,
      transparent 100%
    );
  }

  body.theme-dark {
    --pill-bg: transparent;
    --pill-hover-bg: rgba(255, 255, 255, 0.08);
    --pill-active-bg: rgba(255, 255, 255, 0.12);
    --pill-active-color: #e5e7eb;
    --pill-shadow: none;
    --pill-shadow-hover: none;
    --pill-shadow-active: none;
    
    --pa-text: #f3f4f6;
    --pa-primary: #9ca3af; /* Серый вместо синего */
    --pa-muted: #6b7280;
    
    --shimmer-gradient: linear-gradient(
      120deg,
      transparent 0%,
      rgba(255, 255, 255, 0.1) 30%,
      rgba(255, 255, 255, 0.2) 50%,
      rgba(255, 255, 255, 0.1) 70%,
      transparent 100%
    );
  }

  /* =============================================================================
     АНИМАЦИЯ ПЕРЕЛИВАНИЯ (очень мягкая)
     ============================================================================= */
  @keyframes shimmer-slide {
    0% { transform: translateX(-150%) skewX(-15deg); }
    100% { transform: translateX(150%) skewX(-15deg); }
  }

  /* =============================================================================
     ОСНОВНОЙ СТИЛЬ: прозрачные кнопки
     ============================================================================= */
  .academy-nav-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.45rem;
    min-height: 42px;
    padding: 0.65rem 1.1rem;
    border: none;
    border-radius: var(--pill-radius);
    background: var(--pill-bg);
    color: var(--pa-text);
    font-size: 0.9rem;
    font-weight: 600;
    white-space: nowrap;
    cursor: pointer;
    transition: var(--pill-transition);
    text-decoration: none;
    -webkit-tap-highlight-color: transparent;
    position: relative;
    overflow: hidden;
  }

  /* 🔹 Очень мягкий эффект переливания */
  .academy-nav-pill::before {
    content: "";
    position: absolute;
    top: 0;
    left: -150%;
    width: 100%;
    height: 100%;
    background: var(--shimmer-gradient);
    transform: skewX(-15deg);
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .academy-nav-pill:hover::before {
    opacity: 1;
    animation: shimmer-slide 2.5s ease-in-out infinite;
  }

  .academy-nav-pill:hover {
    color: var(--pa-text);
    background: var(--pill-hover-bg);
    transform: translateY(-1px);
  }

  .academy-nav-pill.is-active {
    color: var(--pill-active-color);
    background: var(--pill-active-bg);
    font-weight: 700;
    pointer-events: none;
  }

  /* 🔹 Активная кнопка — без переливания, просто чуть темнее */
  .academy-nav-pill.is-active::before {
    opacity: 0;
    animation: none;
  }

  /* =============================================================================
     Переключатель темы — прозрачный
     ============================================================================= */
  .academy-theme-toggle {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    border: none;
    border-radius: var(--pill-radius);
    background: var(--pill-bg);
    color: var(--pa-text);
    cursor: pointer;
    transition: var(--pill-transition);
    position: relative;
    overflow: hidden;
  }

  .academy-theme-toggle::before {
    content: "";
    position: absolute;
    top: 0;
    left: -150%;
    width: 100%;
    height: 100%;
    background: var(--shimmer-gradient);
    transform: skewX(-15deg);
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .academy-theme-toggle:hover::before {
    opacity: 1;
    animation: shimmer-slide 2.5s ease-in-out infinite;
  }

  .academy-theme-toggle:hover {
    background: var(--pill-hover-bg);
    transform: translateY(-1px);
  }

  /* Иконки темы */
  .theme-icon {
    position: absolute;
    transition: opacity 0.2s ease, transform 0.2s ease;
  }

  .theme-icon-sun { opacity: 1; transform: scale(1); }
  .theme-icon-moon { opacity: 0; transform: scale(0.8); }

  body:not(.theme-dark) .theme-icon-moon { opacity: 1; transform: scale(1); }
  body:not(.theme-dark) .theme-icon-sun { opacity: 0; transform: scale(0.8); }
  body.theme-dark .theme-icon-sun { opacity: 1; transform: scale(1); }
  body.theme-dark .theme-icon-moon { opacity: 0; transform: scale(0.8); }

  /* =============================================================================
     Пользователь/язык — прозрачный
     ============================================================================= */
  .academy-user-trigger {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    min-height: 42px;
    padding: 0.65rem 1rem;
    border: none;
    border-radius: var(--pill-radius);
    background: var(--pill-bg);
    color: var(--pa-text);
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--pill-transition);
    position: relative;
    overflow: hidden;
  }

  .academy-user-trigger::before {
    content: "";
    position: absolute;
    top: 0;
    left: -150%;
    width: 100%;
    height: 100%;
    background: var(--shimmer-gradient);
    transform: skewX(-15deg);
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .academy-user-trigger:hover::before {
    opacity: 1;
    animation: shimmer-slide 2.5s ease-in-out infinite;
  }

  .academy-user-trigger:hover {
    color: var(--pa-text);
    background: var(--pill-hover-bg);
    transform: translateY(-1px);
  }

  /* =============================================================================
     Гамбургер — прозрачный
     ============================================================================= */
  .academy-hamburger {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    border: none;
    border-radius: var(--pill-radius);
    background: var(--pill-bg);
    color: var(--pa-text);
    cursor: pointer;
    transition: var(--pill-transition);
    position: relative;
    overflow: hidden;
  }

  .academy-hamburger::before {
    content: "";
    position: absolute;
    top: 0;
    left: -150%;
    width: 100%;
    height: 100%;
    background: var(--shimmer-gradient);
    transform: skewX(-15deg);
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .academy-hamburger:hover::before {
    opacity: 1;
    animation: shimmer-slide 2.5s ease-in-out infinite;
  }

  .academy-hamburger:hover {
    background: var(--pill-hover-bg);
    transform: translateY(-1px);
  }

  /* =============================================================================
     Выпадающие меню — нейтральные
     ============================================================================= */
  .academy-dropdown-surface {
    background: var(--pill-bg);
    border: 1px solid rgba(0, 0, 0, 0.08);
    border-radius: 18px;
    padding: 0.5rem;
    min-width: 220px;
  }

  body.theme-dark .academy-dropdown-surface {
    border-color: rgba(255, 255, 255, 0.12);
  }

  .academy-dropdown-header {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid rgba(0, 0, 0, 0.06);
    margin-bottom: 0.25rem;
  }

  body.theme-dark .academy-dropdown-header {
    border-bottom-color: rgba(255, 255, 255, 0.1);
  }

  .academy-dropdown-name {
    font-weight: 700;
    color: var(--pa-text);
    font-size: 0.9rem;
  }

  .academy-dropdown-email {
    font-size: 0.8rem;
    color: var(--pa-muted);
    margin-top: 0.15rem;
  }

  .academy-dropdown-surface a,
  .academy-dropdown-surface button {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.65rem 0.85rem;
    border-radius: 12px;
    color: var(--pa-text);
    font-size: 0.9rem;
    font-weight: 600;
    transition: background 0.2s ease, color 0.2s ease;
    width: 100%;
    text-align: left;
    border: none;
    background: transparent;
    cursor: pointer;
    position: relative;
    overflow: hidden;
  }

  .academy-dropdown-surface a::before,
  .academy-dropdown-surface button::before {
    content: "";
    position: absolute;
    top: 0;
    left: -150%;
    width: 100%;
    height: 100%;
    background: var(--shimmer-gradient);
    transform: skewX(-15deg);
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .academy-dropdown-surface a:hover::before,
  .academy-dropdown-surface button:hover::before {
    opacity: 1;
    animation: shimmer-slide 2.5s ease-in-out infinite;
  }

  .academy-dropdown-surface a:hover,
  .academy-dropdown-surface button:hover {
    background: var(--pill-hover-bg);
    color: var(--pa-text);
  }

  .academy-dropdown-surface a.is-active,
  .academy-dropdown-surface button.is-active {
    background: var(--pill-active-bg);
    font-weight: 700;
  }

  /* =============================================================================
     Мобильное меню — прозрачное
     ============================================================================= */
  .academy-mobile-panel {
    background: transparent;
    border-bottom: 1px solid rgba(0, 0, 0, 0.08);
    padding: 0.75rem 1rem;
  }

  body.theme-dark .academy-mobile-panel {
    border-bottom-color: rgba(255, 255, 255, 0.12);
  }

  .academy-mobile-panel .academy-nav-pill,
  .academy-mobile-panel a {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1rem;
    border-radius: 14px;
    color: var(--pa-text);
    font-weight: 600;
    font-size: 0.95rem;
    transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
    width: 100%;
    text-align: left;
    border: none;
    background: transparent;
    position: relative;
    overflow: hidden;
  }

  .academy-mobile-panel .academy-nav-pill::before,
  .academy-mobile-panel a::before {
    content: "";
    position: absolute;
    top: 0;
    left: -150%;
    width: 100%;
    height: 100%;
    background: var(--shimmer-gradient);
    transform: skewX(-15deg);
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .academy-mobile-panel .academy-nav-pill:hover::before,
  .academy-mobile-panel a:hover::before {
    opacity: 1;
    animation: shimmer-slide 2.5s ease-in-out infinite;
  }

  .academy-mobile-panel .academy-nav-pill:hover,
  .academy-mobile-panel a:hover {
    background: var(--pill-hover-bg);
    color: var(--pa-text);
    transform: translateX(4px);
  }

  .academy-mobile-panel .academy-nav-pill.is-active,
  .academy-mobile-panel a.is-active {
    background: var(--pill-active-bg);
    color: var(--pill-active-color);
    font-weight: 700;
  }

  /* =============================================================================
     Адаптив
     ============================================================================= */
  @media (max-width: 640px) {
    .academy-nav-pill {
      min-height: 38px;
      padding: 0.55rem 0.9rem;
      font-size: 0.85rem;
    }
    .academy-user-trigger,
    .academy-theme-toggle,
    .academy-hamburger {
      width: 38px;
      height: 38px;
    }
  }

  /* =============================================================================
     Отключаем анимацию для prefers-reduced-motion
     ============================================================================= */
  @media (prefers-reduced-motion: reduce) {
    .academy-nav-pill,
    .academy-theme-toggle,
    .academy-user-trigger,
    .academy-hamburger,
    .theme-icon,
    .academy-nav-pill::before,
    .academy-theme-toggle::before,
    .academy-user-trigger::before,
    .academy-hamburger::before,
    .academy-dropdown-surface a::before,
    .academy-dropdown-surface button::before,
    .academy-mobile-panel .academy-nav-pill::before,
    .academy-mobile-panel a::before {
      transition: none !important;
      transform: none !important;
      animation: none !important;
    }
    .academy-nav-pill:hover::before,
    .academy-theme-toggle:hover::before,
    .academy-user-trigger:hover::before,
    .academy-hamburger:hover::before,
    .academy-dropdown-surface a:hover::before,
    .academy-dropdown-surface button:hover::before,
    .academy-mobile-panel .academy-nav-pill:hover::before,
    .academy-mobile-panel a:hover::before {
      opacity: 0 !important;
    }
  }

  /* =============================================================================
     Доступность — focus с мягкой подсветкой
     ============================================================================= */
  .academy-nav-pill:focus-visible,
  .academy-theme-toggle:focus-visible,
  .academy-user-trigger:focus-visible,
  .academy-hamburger:focus-visible {
    outline: none;
    background: var(--pill-hover-bg);
  }
</style>

<script>
  // =============================================================================
  // 🔹 Переключатель темы
  // =============================================================================
  (function() {
    'use strict';
    
    const THEME_STORAGE_KEY = 'python-academy-theme';
    const THEME_CLASS = 'theme-dark';
    
    function applyTheme(theme) {
      const isDark = theme === 'dark';
      document.body.classList.toggle(THEME_CLASS, isDark);
      
      document.querySelectorAll('.js-theme-toggle').forEach(function(btn) {
        btn.setAttribute('data-theme-current', theme);
        if (isDark) {
          btn.setAttribute('aria-label', 'Включена тёмная тема');
          btn.setAttribute('title', 'Переключить на светлую тему');
        } else {
          btn.setAttribute('aria-label', 'Включена светлая тема');
          btn.setAttribute('title', 'Переключить на тёмную тему');
        }
      });
      
      try {
        localStorage.setItem(THEME_STORAGE_KEY, theme);
      } catch (e) {
        console.warn('Не удалось сохранить тему:', e);
      }
      
      document.dispatchEvent(new CustomEvent('themeChanged', { 
        detail: { theme: theme, isDark: isDark } 
      }));
    }
    
    function toggleTheme() {
      const currentTheme = document.body.classList.contains(THEME_CLASS) ? 'dark' : 'light';
      const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
      applyTheme(newTheme);
    }
    
    function initTheme() {
      let savedTheme = null;
      try {
        savedTheme = localStorage.getItem(THEME_STORAGE_KEY);
      } catch (e) {
        console.warn('Не удалось прочитать тему:', e);
      }
      
      if (!savedTheme || (savedTheme !== 'dark' && savedTheme !== 'light')) {
        savedTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
      }
      
      applyTheme(savedTheme);
      
      document.querySelectorAll('.js-theme-toggle').forEach(function(btn) {
        btn.removeEventListener('click', toggleTheme);
        btn.addEventListener('click', toggleTheme);
      });
    }
    
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initTheme);
    } else {
      initTheme();
    }
    
    if (window.matchMedia) {
      const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
      
      function handleSystemThemeChange(e) {
        try {
          const savedTheme = localStorage.getItem(THEME_STORAGE_KEY);
          if (!savedTheme || (savedTheme !== 'dark' && savedTheme !== 'light')) {
            applyTheme(e.matches ? 'dark' : 'light');
          }
        } catch (err) {}
      }
      
      if (mediaQuery.addEventListener) {
        mediaQuery.addEventListener('change', handleSystemThemeChange);
      } else if (mediaQuery.addListener) {
        mediaQuery.addListener(handleSystemThemeChange);
      }
    }
  })();
</script>