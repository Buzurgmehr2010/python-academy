<x-app-layout>
    @php
        $user = auth()->user();

        $courseCount = \App\Models\Course::count();
        $moduleCount = \App\Models\Module::count();
        $lessonCount = \App\Models\Lesson::count();
        $taskCount = \App\Models\Task::count();
        $submissionCount = \App\Models\Submission::count();
        $progressCount = \App\Models\Progress::count();
        $certificateCount = \App\Models\Certificate::count();
        $userCount = \App\Models\User::count();

        $contentTotal = $courseCount + $moduleCount + $lessonCount;
        $practiceTotal = $taskCount + $submissionCount;
        $trustTotal = $certificateCount + $userCount;

        $heroMetrics = [
            ['label' => __('Контент'), 'value' => number_format($contentTotal), 'note' => __('курсы, модули и уроки')],
            ['label' => __('Практика'), 'value' => number_format($practiceTotal), 'note' => __('задания и решения')],
            ['label' => __('Люди и доверие'), 'value' => number_format($trustTotal), 'note' => __('пользователи и сертификаты')],
        ];

        $stats = [
            ['index' => '01', 'label' => __('Курсы'), 'value' => number_format($courseCount), 'note' => __('Программы, с которых начинается учебный путь.')],
            ['index' => '02', 'label' => __('Модули'), 'value' => number_format($moduleCount), 'note' => __('Скелет курса и логика движения внутри него.')],
            ['index' => '03', 'label' => __('Уроки'), 'value' => number_format($lessonCount), 'note' => __('Основной слой теории, примеров и объяснений.')],
            ['index' => '04', 'label' => __('Задания'), 'value' => number_format($taskCount), 'note' => __('Практика, которая превращает материал в навык.')],
        ];

        $controlDeck = [
            [
                'eyebrow' => __('Учебный контур'),
                'title' => __('Контент и архитектура обучения'),
                'copy' => __('Соберите сильную программу: обновляйте курсы, держите модули в порядке и выстраивайте уроки так, чтобы студентам было легко двигаться по траектории.'),
                'metric' => number_format($contentTotal),
                'metricLabel' => __('единиц учебного контура'),
                'links' => [
                    ['title' => __('Курсы'), 'copy' => __('Описания, структура и ключевые треки.'), 'route' => route('courses.index')],
                    ['title' => __('Модули'), 'copy' => __('Навигация по блокам и смысловая логика.'), 'route' => route('modules.index')],
                    ['title' => __('Уроки'), 'copy' => __('Теория, контент и учебные объяснения.'), 'route' => route('lessons.index')],
                ],
            ],
            [
                'eyebrow' => __('Практический поток'),
                'title' => __('Задания, решения и реальный прогресс'),
                'copy' => __('Следите, как учебный материал превращается в практику: редактируйте задания, проверяйте решения и анализируйте, где студентам нужен дополнительный импульс.'),
                'metric' => number_format($taskCount + $submissionCount + $progressCount),
                'metricLabel' => __('точек практики и наблюдения'),
                'links' => [
                    ['title' => __('Задания'), 'copy' => __('Сложность, формулировки и учебные сценарии.'), 'route' => route('tasks.index')],
                    ['title' => __('Решения'), 'copy' => __('Проверка отправок и качество выполнения.'), 'route' => route('submissions.index')],
                    ['title' => __('Прогресс'), 'copy' => __('Статусы прохождения и динамика обучения.'), 'route' => route('progress.index')],
                ],
            ],
            [
                'eyebrow' => __('Платформа и люди'),
                'title' => __('Пользователи, доверие и итоговый результат'),
                'copy' => __('Поддерживайте экосистему вокруг обучения: управляйте аккаунтами, отслеживайте выдачу сертификатов и смотрите, насколько платформа выглядит зрелой целиком.'),
                'metric' => number_format($userCount + $certificateCount),
                'metricLabel' => __('аккаунтов и подтверждений'),
                'links' => [
                    ['title' => __('Пользователи'), 'copy' => __('Состав платформы и управление доступом.'), 'route' => route('users.index')],
                    ['title' => __('Сертификаты'), 'copy' => __('Выдача, привязка и контроль прохождения.'), 'route' => route('site.certificates.list')],
                    ['title' => __('Guide'), 'copy' => __('Публичная витрина обучения для студентов.'), 'route' => route('site.layouts.guide')],
                ],
            ],
        ];

        $focusActions = [
            ['title' => __('Открыть guide'), 'copy' => __('Проверить, как учебный маршрут выглядит снаружи для студента.'), 'route' => route('site.layouts.guide')],
            ['title' => __('Перейти в simulator'), 'copy' => __('Сверить практическую часть, тренажёр и сценарии отработки.'), 'route' => route('site.layouts.simulator')],
            ['title' => __('Зайти в sandbox'), 'copy' => __('Проверить свободные эксперименты и живой кодовый поток.'), 'route' => route('site.layouts.sandbox2')],
        ];

        $pulse = [
            ['label' => __('Каталог обучения'), 'value' => number_format($courseCount), 'note' => __('курсов формируют верхний уровень продукта')],
            ['label' => __('Каркас программы'), 'value' => number_format($moduleCount), 'note' => __('модулей распределяют материал по смысловым блокам')],
            ['label' => __('Рабочий темп'), 'value' => number_format($submissionCount), 'note' => __('решений уже проходят через систему')],
            ['label' => __('Сигналы доверия'), 'value' => number_format($certificateCount), 'note' => __('сертификатов показывают итоговый результат')],
        ];
    @endphp

    <x-slot name="header">
        <div class="dashboard-header-bar">
            <div>
                <p class="dashboard-header-label">{{ __('Control room') }}</p>
                <h2 class="text-2xl font-semibold leading-tight">
                    {{ __('Личный кабинет') }}
                </h2>
            </div>
            <p class="dashboard-header-meta">
                {{ __('Управление контентом, практикой и платформой в одном месте.') }}
            </p>
        </div>
    </x-slot>

    <div class="dashboard-page">
        <section class="dashboard-hero">
            <div class="dashboard-hero-grid">
                <div class="dashboard-hero-copy">
                    <p class="dashboard-kicker">{{ __('Python Academy Control Deck') }}</p>
                    <h1 class="dashboard-title">
                        {{ __('Добро пожаловать, :name!', ['name' => $user->name]) }}
                    </h1>
                    <p class="dashboard-description">
                        {{ __('Это не просто список ссылок, а точка управления всей платформой: здесь видно масштаб контента, интенсивность практики и самые важные маршруты, к которым вы возвращаетесь каждый день.') }}
                    </p>

                    <div class="dashboard-badge-row">
                        <span class="dashboard-badge">{{ $user->email }}</span>
                        <span class="dashboard-badge">{{ __('Панель администратора') }}</span>
                        <span class="dashboard-badge">{{ __('В центре внимания: структура, практика, рост') }}</span>
                    </div>

                    <div class="dashboard-actions">
                        <a href="{{ route('site.layouts.guide') }}" class="dashboard-btn">
                            {{ __('Открыть публичный guide') }}
                        </a>
                        <a href="{{ route('progress.index') }}" class="dashboard-btn dashboard-btn-secondary">
                            {{ __('Посмотреть прогресс') }}
                        </a>
                    </div>
                </div>

                <aside class="dashboard-hero-panel">
                    <p class="dashboard-panel-kicker">{{ __('Пульс платформы') }}</p>
                    <div class="dashboard-hero-metrics">
                        @foreach ($heroMetrics as $metric)
                            <article class="dashboard-mini-stat">
                                <span class="dashboard-mini-label">{{ $metric['label'] }}</span>
                                <strong class="dashboard-mini-value">{{ $metric['value'] }}</strong>
                                <span class="dashboard-mini-note">{{ $metric['note'] }}</span>
                            </article>
                        @endforeach
                    </div>
                    <p class="dashboard-hero-note">
                        {{ __('Сейчас в системе :users пользователей, :tasks заданий и :progress записей прогресса. Это хороший ориентир, чтобы видеть, где платформа уже плотная, а где еще можно усилить опыт.', ['users' => number_format($userCount), 'tasks' => number_format($taskCount), 'progress' => number_format($progressCount)]) }}
                    </p>
                </aside>
            </div>
        </section>

        <section class="dashboard-section">
            <div class="dashboard-section-head">
                <div>
                    <h3 class="dashboard-section-title">{{ __('Ключевые метрики') }}</h3>
                    <p class="dashboard-section-copy">
                        {{ __('Четыре числа, которые помогают быстро считать состояние академии без перехода по десятку отдельных экранов.') }}
                    </p>
                </div>
            </div>

            <div class="dashboard-stats">
                @foreach ($stats as $stat)
                    <article class="dashboard-stat-card">
                        <div class="dashboard-stat-head">
                            <span class="dashboard-stat-index">{{ $stat['index'] }}</span>
                            <span class="dashboard-stat-label">{{ $stat['label'] }}</span>
                        </div>
                        <p class="dashbcoard-stat-value">{{ $stat['value'] }}</p>
                        <p class="dashboard-stat-note">{{ $stat['note'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="dashboard-section">
            <div class="dashboard-section-head">
                <div>
                    <h3 class="dashboard-section-title">{{ __('Операционный контур') }}</h3>
                    <p class="dashboard-section-copy">
                        {{ __('Разделы сгруппированы так, чтобы вы не просто переходили по CRUD-экранам, а видели логику платформы: от содержания до практики и доверия.') }}
                    </p>
                </div>
            </div>

            <div class="dashboard-clusters">
                @foreach ($controlDeck as $cluster)
                    <article class="dashboard-cluster-card">
                        <div class="dashboard-cluster-head">
                            <div>
                                <p class="dashboard-cluster-kicker">{{ $cluster['eyebrow'] }}</p>
                                <h4 class="dashboard-cluster-title">{{ $cluster['title'] }}</h4>
                                <p class="dashboard-cluster-copy">{{ $cluster['copy'] }}</p>
                            </div>

                            <div class="dashboard-cluster-meta">
                                <strong>{{ $cluster['metric'] }}</strong>
                                <span>{{ $cluster['metricLabel'] }}</span>
                            </div>
                        </div>

                        <div class="dashboard-cluster-links">
                            @foreach ($cluster['links'] as $link)
                                <a href="{{ $link['route'] }}" class="dashboard-cluster-link">
                                    <span class="dashboard-cluster-link-label">{{ $link['title'] }}</span>
                                    <span class="dashboard-cluster-link-copy">{{ $link['copy'] }}</span>
                                    <span class="dashboard-link-arrow">{{ __('Открыть раздел') }}</span>
                                </a>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="dashboard-bottom-grid">
            <article class="dashboard-panel dashboard-panel-compact">
                <div class="dashboard-section-head">
                    <div>
                        <h3 class="dashboard-section-title">{{ __('Следующие шаги') }}</h3>
                        <p class="dashboard-section-copy">
                            {{ __('Три быстрых маршрута, если хочется сразу проверить учебный продукт глазами пользователя и разработчика курса.') }}
                        </p>
                    </div>
                </div>

                <div class="dashboard-focus-list">
                    @foreach ($focusActions as $action)
                        <a href="{{ $action['route'] }}" class="dashboard-focus-item">
                            <span class="dashboard-focus-title">{{ $action['title'] }}</span>
                            <span class="dashboard-focus-copy">{{ $action['copy'] }}</span>
                        </a>
                    @endforeach
                </div>
            </article>

            <article class="dashboard-panel dashboard-panel-compact">
                <div class="dashboard-section-head">
                    <div>
                        <h3 class="dashboard-section-title">{{ __('Системный обзор') }}</h3>
                        <p class="dashboard-section-copy">
                            {{ __('Короткие ориентиры, которые помогают понимать масштаб платформы даже без глубокого анализа.') }}
                        </p>
                    </div>
                </div>

                <div class="dashboard-pulse-grid">
                    @foreach ($pulse as $item)
                        <article class="dashboard-pulse-item">
                            <span class="dashboard-pulse-label">{{ $item['label'] }}</span>
                            <strong class="dashboard-pulse-value">{{ $item['value'] }}</strong>
                            <p class="dashboard-pulse-note">{{ $item['note'] }}</p>
                        </article>
                    @endforeach
                </div>
            </article>
        </section>
    </div>
</x-app-layout>
