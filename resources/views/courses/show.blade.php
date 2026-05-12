<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">{{ __('Курс') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('courses.index') }}" class="crud-btn">{{ __('Назад к курсам') }}</a>

            <article class="crud-panel mt-4">
                <div class="crud-card-head">
                    <div>
                        <h1 class="crud-title text-2xl">{{ __($course->title) }}</h1>
                        <p class="crud-subtitle">{{ __('ID') }}: {{ $course->id }} · {{ __('Модулей') }}: {{ $course->modules_count }} · {{ __('Уроков') }}: {{ $course->lessons_count }}</p>
                    </div>
                </div>

                <div class="mt-5">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">{{ __('Описание') }}</h3>
                    <p class="crud-card-description">{{ __($course->description ?: __('Описание пока не заполнено.')) }}</p>
                </div>

                <section class="crud-section">
                    <div class="crud-section-head">
                        <div>
                            <p class="crud-kicker">{{ __('Структура курса') }}</p>
                            <h3 class="crud-section-title mb-0">{{ __('Модули курса') }}</h3>
                        </div>
                        <a href="{{ route('modules.create', ['course_id' => $course->id]) }}" class="crud-btn">{{ __('Добавить модуль') }}</a>
                    </div>

                    @if($course->modules->isEmpty())
                        <div class="crud-empty mt-3">{{ __('Для этого курса пока нет модулей.') }}</div>
                    @else
                        <div class="crud-card-grid mt-3">
                            @foreach($course->modules as $module)
                                <article class="crud-subcard">
                                    <p class="crud-kicker">{{ __('Модуль') }}</p>
                                    <a href="{{ route('modules.show', $module) }}" class="crud-card-title hover:text-sky-700">
                                        {{ __($module->title) }}
                                    </a>
                                    <p class="crud-meta">{{ __('Уроков в модуле') }}: {{ $module->lessons_count }}</p>
                                    <p class="crud-card-description">{{ __('Откройте модуль, чтобы увидеть все уроки и быстро перейти к редактированию содержимого.') }}</p>

                                    <div class="crud-actions">
                                        <a href="{{ route('modules.show', $module) }}" class="crud-btn">{{ __('Подробнее') }}</a>
                                        <a href="{{ route('modules.edit', $module) }}" class="crud-btn">{{ __('Редактировать') }}</a>
                                        <form method="POST" action="{{ route('modules.destroy', $module) }}" onsubmit="return confirm('{{ __('Удалить модуль?') }}');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="crud-btn-danger">{{ __('Удалить') }}</button>
                                        </form>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>

                <div class="crud-actions mt-6">
                    <a href="{{ route('courses.edit', $course) }}" class="crud-btn">{{ __('Редактировать') }}</a>
                    <form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('{{ __('Удалить курс?') }}');" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="crud-btn-danger">{{ __('Удалить') }}</button>
                    </form>
                </div>
            </article>
        </div>
    </div>
</x-app-layout>
