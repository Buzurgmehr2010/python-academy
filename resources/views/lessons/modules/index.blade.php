<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">📦 {{ __('Модули') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container">
            <div class="crud-topbar">
                <div>
                    <h1 class="crud-title">📚 {{ __('Управление модулями') }}</h1>
                    <p class="crud-subtitle">{{ __('Быстрый обзор по курсам и ниже читаемый список модулей с курсом, количеством уроков и действиями.') }}</p>
                </div>
                <a href="{{ route('modules.create') }}" class="crud-btn-primary">➕ {{ __('Создать модуль') }}</a>
            </div>

            @if($courseOverview->isNotEmpty())
                <section class="crud-section">
                    <div class="crud-section-head">
                        <div>
                            <p class="crud-kicker">{{ __('Обзор по курсам') }}</p>
                            <h3 class="crud-section-title mb-0">{{ __('Какие модули уже входят в курсы') }}</h3>
                        </div>
                    </div>

                    <div class="crud-summary-grid">
                        @foreach($courseOverview as $course)
                            <article class="crud-summary-card">
                                <div class="crud-summary-head">
                                    <div>
                                        <p class="crud-kicker">{{ __('Курс') }}</p>
                                        <a href="{{ route('courses.show', $course) }}" class="crud-card-title hover:text-sky-700">
                                            {{ __($course->title) }}
                                        </a>
                                    </div>
                                    <div class="crud-summary-metrics">
                                        <span class="crud-chip">{{ $course->modules_count }} {{ __('мод.') }}</span>
                                        <span class="crud-chip">{{ $course->lessons_count }} {{ __('ур.') }}</span>
                                    </div>
                                </div>

                                @if($course->modules->isNotEmpty())
                                    <div class="crud-badge-row">
                                        @foreach($course->modules as $module)
                                            <a href="{{ route('modules.show', $module) }}" class="crud-badge">
                                                {{ __($module->title) }}
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="crud-card-description mt-4">{{ __('В этом курсе ещё нет модулей.') }}</p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            @if($modules->isEmpty())
                <div class="crud-empty">
                    <p class="text-lg font-semibold mb-2">📭 {{ __('Модулей ещё не создано') }}</p>
                    <p>{{ __('Нажмите кнопку выше, чтобы создать первый модуль.') }}</p>
                </div>
            @else
                <section class="crud-section">
                    <div class="crud-section-head">
                        <div>
                            <p class="crud-kicker">{{ __('Полный список') }}</p>
                            <h3 class="crud-section-title mb-0">{{ __('Все модули') }}</h3>
                        </div>
                    </div>

                    <div class="crud-panel">
                        <div class="crud-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>{{ __('Модуль') }}</th>
                                        <th>{{ __('Курс') }}</th>
                                        <th>{{ __('Уроки') }}</th>
                                        <th class="text-right">{{ __('Действия') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($modules as $module)
                                        <tr>
                                            <td>
                                                <a href="{{ route('modules.show', $module) }}" class="crud-card-title">
                                                    {{ __($module->title) }}
                                                </a>
                                            </td>
                                            <td>
                                                @if($module->course)
                                                    <a href="{{ route('courses.show', $module->course) }}" class="crud-table-link">
                                                        {{ __($module->course->title) }}
                                                    </a>
                                                @else
                                                    <span class="crud-meta">{{ __('Не указан') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="crud-chip">{{ $module->lessons_count }}</span>
                                            </td>
                                            <td>
                                                <div class="crud-actions crud-actions-compact justify-end">
                                                    <a href="{{ route('modules.show', $module) }}" class="crud-btn">👁️ {{ __('Просмотр') }}</a>
                                                    <a href="{{ route('modules.edit', $module) }}" class="crud-btn">✏️ {{ __('Редактировать') }}</a>
                                                    <form method="POST" action="{{ route('modules.destroy', $module) }}" onsubmit="return confirm('{{ __('Удалить модуль?') }}');" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="crud-btn-danger">🗑️ {{ __('Удалить') }}</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <div class="mt-5">
                    {{ $modules->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
