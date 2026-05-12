{{-- resources/views/site/layouts/terms.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ __('Пользовательское соглашение') }} — Python Academy</title>
  
  {{-- 🔹 Фавиконки --}}
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('site/assets/img/favicons/apple-touch-icon.png') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('site/assets/img/favicons/favicon-32x32.png') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('site/assets/img/favicons/favicon-16x16.png') }}">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('site/assets/img/favicons/favicon.ico') }}">
  
  {{-- 🔹 Шрифты --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  
  <style>
    :root {
      --pa-bg: #fbfcff;
      --pa-surface: #ffffff;
      --pa-text: #1d2842;
      --pa-muted: #68758f;
      --pa-primary: #516dc7;
      --pa-primary-dark: #243a78;
      --pa-border: #d7e0f4;
      --pa-shadow: 0 8px 24px rgba(44, 66, 122, 0.08);
      --pa-radius: 18px;
    }
    body.theme-dark {
      --pa-bg: #0d1424;
      --pa-surface: #131c30;
      --pa-text: #eef3fb;
      --pa-muted: #b5bfd4;
      --pa-primary: #90a4e4;
      --pa-primary-dark: #eef3ff;
      --pa-border: #283652;
      --pa-shadow: 0 8px 24px rgba(3, 7, 18, 0.35);
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: "Manrope", sans-serif;
      background: var(--pa-bg);
      color: var(--pa-text);
      line-height: 1.6;
      transition: background 0.25s ease, color 0.25s ease;
    }
    .legal-page { min-height: 100vh; padding: 3rem 1rem 4rem; }
    .legal-shell { max-width: 900px; margin: 0 auto; }
    .legal-header { text-align: center; margin-bottom: 2.5rem; }
    .legal-title {
      font-family: "Fjalla One", sans-serif;
      font-size: clamp(1.8rem, 3.5vw, 2.5rem);
      margin-bottom: 0.5rem;
    }
    .legal-date { color: var(--pa-muted); font-size: 0.9rem; }
    .legal-content {
      background: var(--pa-surface);
      padding: 2rem;
      border-radius: var(--pa-radius);
      border: 1px solid var(--pa-border);
      box-shadow: var(--pa-shadow);
    }
    .legal-content h2 {
      font-family: "Fjalla One", sans-serif;
      font-size: 1.4rem;
      margin: 2rem 0 1rem;
      padding-bottom: 0.5rem;
      border-bottom: 2px solid var(--pa-border);
    }
    .legal-content h2:first-child { margin-top: 0; }
    .legal-content p, .legal-content ul {
      margin-bottom: 1rem;
      line-height: 1.75;
    }
    .legal-content ul { padding-left: 1.25rem; }
    .legal-content li { margin-bottom: 0.5rem; }
    .legal-content a {
      color: var(--pa-primary);
      text-decoration: none;
      border-bottom: 1px dashed var(--pa-primary);
    }
    .legal-content a:hover {
      color: var(--pa-primary-dark);
      border-bottom-color: transparent;
    }
    .legal-footer {
      text-align: center;
      color: var(--pa-muted);
      font-size: 0.9rem;
      margin-top: 3rem;
      padding-top: 1.5rem;
      border-top: 1px solid var(--pa-border);
    }
    @media (max-width: 768px) {
      .legal-page { padding: 2rem 1rem 3rem; }
      .legal-content { padding: 1.25rem; }
      .legal-content h2 { font-size: 1.25rem; }
    }
    @media (prefers-reduced-motion: reduce) {
      * { transition: none !important; }
    }
  </style>
</head>
<body>
  {{-- 🔹 Навбар (содержит переключатель темы и языка) --}}
  @include('partials.public-navbar')
  
  <main class="legal-page">
    <div class="legal-shell">
      
      <header class="legal-header">
        <h1 class="legal-title">{{ __('Пользовательское соглашение') }}</h1>
        <p class="legal-date">{{ __('Последнее обновление: 10 мая 2026 г.') }}</p>
      </header>

      <section class="legal-content">
        <p class="legal-intro">
          {{ __('Настоящее Пользовательское соглашение («Соглашение») регулирует порядок использования платформы Python Academy («Платформа», «Сервис»). Регистрируя учётную запись или используя Сервис, вы подтверждаете, что ознакомились, поняли и принимаете все условия настоящего Соглашения.') }}
        </p>

        <h2 id="general">{{ __('1. Общие положения') }}</h2>
        <p>1.1. {{ __('Платформа предоставляет образовательные услуги в форме интерактивных курсов, тренажёра программирования и системы выдачи сертификатов об обучении.') }}</p>
        <p>1.2. {{ __('Использование Сервиса доступно лицам, достигшим 16 лет. Для лиц младше указанного возраста требуется согласие законного представителя.') }}</p>
        <p>1.3. {{ __('Администрация оставляет за собой право вносить изменения в настоящее Соглашение. Новая редакция вступает в силу с момента её публикации на Платформе.') }}</p>

        <h2 id="account">{{ __('2. Регистрация и учётная запись') }}</h2>
        <p>2.1. {{ __('Для доступа к расширенным функциям Платформы необходимо создать учётную запись, предоставив достоверную информацию.') }}</p>
        <p>2.2. {{ __('Пользователь несёт ответственность за сохранность своих учётных данных и все действия, совершённые под его учётной записью.') }}</p>
        <p>2.3. {{ __('Запрещается создание более одной учётной записи, передача учётных данных третьим лицам или использование аккаунта в коммерческих целях без письменного согласия Администрации.') }}</p>
        <p>2.4. {{ __('Администрация вправе приостановить или удалить учётную запись при нарушении условий настоящего Соглашения, нарушении законодательства или подозрении на мошенничество.') }}</p>

        <h2 id="usage">{{ __('3. Правила использования Сервиса') }}</h2>
        <p>3.1. {{ __('Платформа предназначена исключительно для личного обучения и повышения квалификации.') }}</p>
        <p>3.2. {{ __('Пользователь обязуется не использовать Сервис для распространения вредоносного кода, спама, мошеннических схем или действий, нарушающих работу серверов.') }}</p>
        <p>3.3. {{ __('Запрещается обход технических ограничений, попытка взлома, автоматический сбор данных (скрапинг) или использование ботов без согласования с Администрацией.') }}</p>
        <p>3.4. {{ __('Результаты выполнения заданий в тренажёре сохраняются для отслеживания прогресса. Администрация вправе использовать обезличенную статистику для улучшения качества обучения.') }}</p>

        <h2 id="ip">{{ __('4. Интеллектуальная собственность') }}</h2>
        <p>4.1. {{ __('Все материалы Платформы (курсы, тексты, изображения, логотипы, код тренажёра, шаблоны сертификатов и программный код) являются интеллектуальной собственностью Python Academy или используются на законных основаниях.') }}</p>
        <p>4.2. {{ __('Пользователю предоставляется ограниченная, неисключительная, непередаваемая лицензия на использование материалов исключительно в личных образовательных целях.') }}</p>
        <p>4.3. {{ __('Копирование, распространение, перепродажа, модификация или публичное использование материалов Платформы без письменного разрешения запрещено.') }}</p>
        <p>4.4. {{ __('Выданные сертификаты подтверждают прохождение обучения и носят информационный характер. Они не являются документами государственного образца и не заменяют официальное образование.') }}</p>

        <h2 id="liability">{{ __('5. Ответственность сторон') }}</h2>
        <p>5.1. {{ __('Платформа предоставляется на условиях «как есть» (as is). Администрация не гарантирует бесперебойную, безошибочную работу Сервиса.') }}</p>
        <p>5.2. {{ __('Администрация не несёт ответственности за прямой или косвенный ущерб, возникший в результате использования или невозможности использования Сервиса.') }}</p>
        <p>5.3. {{ __('Пользователь самостоятельно несёт ответственность за код, который он пишет и запускает в тренажёре, а также за корректность введённых данных.') }}</p>
        <p>5.4. {{ __('Администрация не отвечает за содержание внешних ресурсов, на которые могут вести ссылки на Платформе.') }}</p>

        <h2 id="privacy">{{ __('6. Конфиденциальность и обработка данных') }}</h2>
        <p>6.1. {{ __('Обработка персональных данных осуществляется в соответствии с Политикой конфиденциальности, размещённой на Платформе.') }}</p>
        <p>6.2. {{ __('Пользователь соглашается на сбор и анализ обезличенных данных о прогрессе обучения, времени выполнения заданий и ошибках для улучшения алгоритмов обучения и качества контента.') }}</p>
        <p>6.3. {{ __('Администрация обязуется не передавать персональные данные третьим лицам, за исключением случаев, предусмотренных законодательством или с явного согласия пользователя.') }}</p>

        <h2 id="changes">{{ __('7. Изменение и расторжение') }}</h2>
        <p>7.1. {{ __('Пользователь вправе в любой момент отказаться от использования Сервиса, удалив свою учётную запись через настройки профиля или направив запрос в поддержку.') }}</p>
        <p>7.2. {{ __('Администрация вправе изменить, приостановить или прекратить работу отдельных функций Сервиса без предварительного уведомления, уведомляя пользователей через интерфейс Платформы или электронную почту.') }}</p>
        <p>7.3. {{ __('Продолжение использования Сервиса после внесения изменений означает согласие Пользователя с новой редакцией Соглашения.') }}</p>

        <h2 id="final">{{ __('8. Заключительные положения') }}</h2>
        <p>8.1. {{ __('Настоящее Соглашение регулируется действующим законодательством страны регистрации Администрации.') }}</p>
        <p>8.2. {{ __('Все споры, возникающие из настоящего Соглашения, решаются путём переговоров. При невозможности достижения согласия споры передаются на рассмотрение в судебные органы по месту нахождения Администрации.') }}</p>
        <p>8.3. {{ __('Если какое-либо положение Соглашения будет признано недействительным, остальные положения сохраняют свою силу.') }}</p>

        <h2 id="contacts">{{ __('9. Контактная информация') }}</h2>
        <p>{{ __('По всем вопросам, связанным с использованием Платформы, нарушениями условий Соглашения или вопросами конфиденциальности, обращайтесь:') }}</p>
        <ul>
          <li>{{ __('Email:') }} <a href="mailto:support@pythonacademy.ru">support@pythonacademy.ru</a></li>
          <li>{{ __('Форма обратной связи:') }} <a href="{{ url('/contact') }}">/contact</a></li>
        </ul>
      </section>

      <footer class="legal-footer">
        <p>© {{ date('Y') }} Python Academy. {{ __('Все права защищены.') }}</p>
      </footer>

    </div>
  </main>
  
  {{-- 🔹 Футер --}}
  @include('partials.public-footer')

  {{-- 🔹 Скрипт синхронизации темы и языка --}}
  <script>
    (function() {
      'use strict';
      
      const THEME_KEY = 'python-academy-theme';
      const THEME_CLASS = 'theme-dark';
      
      // 🔹 Применение темы к body
      function applyTheme(theme) {
        const isDark = theme === 'dark';
        document.body.classList.toggle(THEME_CLASS, isDark);
        
        // Обновляем иконки в навбаре (если есть)
        document.querySelectorAll('[data-theme-toggle]').forEach(function(btn) {
          btn.setAttribute('data-theme-current', theme);
          const sun = btn.querySelector('[data-icon-sun]');
          const moon = btn.querySelector('[data-icon-moon]');
          if (sun && moon) {
            sun.style.display = isDark ? 'block' : 'none';
            moon.style.display = isDark ? 'none' : 'block';
          }
        });
        
        // Сохраняем в localStorage
        try { localStorage.setItem(THEME_KEY, theme); } catch(e) {}
        
        // Сообщаем другим скриптам
        document.dispatchEvent(new CustomEvent('themeChanged', { 
          detail: { theme: theme, isDark: isDark } 
        }));
      }
      
      // 🔹 Инициализация темы при загрузке
      function initTheme() {
        let saved = null;
        try { saved = localStorage.getItem(THEME_KEY); } catch(e) {}
        
        if (!saved || (saved !== 'dark' && saved !== 'light')) {
          saved = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }
        
        applyTheme(saved);
      }
      
      // 🔹 Обработчик клика по переключателю темы (для совместимости)
      function setupThemeToggle() {
        document.querySelectorAll('[data-theme-toggle]').forEach(function(btn) {
          btn.addEventListener('click', function(e) {
            e.preventDefault();
            const current = document.body.classList.contains(THEME_CLASS) ? 'dark' : 'light';
            applyTheme(current === 'dark' ? 'light' : 'dark');
          });
        });
      }
      
      // 🔹 Слушаем изменения темы от навбара
      function listenForThemeChanges() {
        document.addEventListener('themeChanged', function(e) {
          if (e.detail && e.detail.theme) {
            applyTheme(e.detail.theme);
          }
        });
      }
      
      // 🔹 Запуск
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
          initTheme();
          setupThemeToggle();
          listenForThemeChanges();
        });
      } else {
        initTheme();
        setupThemeToggle();
        listenForThemeChanges();
      }
      
      // 🔹 Реакция на системную тему (если пользователь не выбрал явно)
      if (window.matchMedia) {
        const mq = window.matchMedia('(prefers-color-scheme: dark)');
        const handler = function(e) {
          try {
            const saved = localStorage.getItem(THEME_KEY);
            if (!saved || (saved !== 'dark' && saved !== 'light')) {
              applyTheme(e.matches ? 'dark' : 'light');
            }
          } catch(err) {}
        };
        if (mq.addEventListener) {
          mq.addEventListener('change', handler);
        } else if (mq.addListener) {
          mq.addListener(handler);
        }
      }
    })();
  </script>
</body>
</html>