<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">{{ __('Курсы') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container">
            <div class="crud-topbar">
                <div>
                    <h1 class="crud-title">{{ __('Список курсов') }}</h1>
                    <p class="crud-subtitle">{{ __('Управляйте программами обучения и сразу смотрите, какие модули уже входят в каждый курс.') }}</p>
                </div>
                <a href="{{ route('courses.create') }}" class="crud-btn-primary">{{ __('Создать курс') }}</a>
            </div>

            @if($courses->isEmpty())
                <div class="crud-empty">{{ __('Пока нет курсов. Добавьте первый курс, чтобы начать.') }}</div>
            @else
                <section class="crud-section">
                    <div class="crud-panel">
                        <div class="crud-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>{{ __('Курс') }}</th>
                                        <th>{{ __('Описание') }}</th>
                                        <th>{{ __('Структура') }}</th>
                                        <th>{{ __('Действия') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($courses as $course)
                                        <tr>
                                            <td>
                                                <div class="crud-cell-stack">
                                                    <a href="{{ route('courses.show', $course) }}" class="crud-card-title hover:text-sky-700">
                                                        {{ __($course->title) }}
                                                    </a>
                                                    <p class="crud-meta">{{ __('Модулей') }}: {{ $course->modules_count }} · {{ __('Уроков') }}: {{ $course->lessons_count }}</p>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="crud-cell-copy">{{ \Illuminate\Support\Str::limit(__($course->description ?: __('Описание пока не добавлено.')), 140) }}</p>
                                            </td>
                                            <td>
                                                @if($course->modules->isNotEmpty())
                                                    <div class="crud-badge-row mt-0">
                                                        @foreach($course->modules as $module)
                                                            <a href="{{ route('modules.show', $module) }}" class="crud-badge">
                                                                {{ __($module->title) }}
                                                            </a>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="crud-meta">{{ __('Пока без модулей') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="crud-actions crud-actions-compact">
                                                    <a href="{{ route('courses.show', $course) }}" class="crud-btn">{{ __('Просмотр') }}</a>
                                                    <a href="{{ route('courses.edit', $course) }}" class="crud-btn">{{ __('Редактировать') }}</a>
                                                    <form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('{{ __('Удалить курс?') }}');" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="crud-btn-danger">{{ __('Удалить') }}</button>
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
                    {{ $courses->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
