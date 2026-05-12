<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">{{ __('Модуль') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ $module->course ? route('courses.show', $module->course) : route('modules.index') }}" class="crud-btn">
                {{ $module->course ? __('Назад к курсу') : __('Назад к модулям') }}
            </a>

            <article class="crud-panel mt-4">
                <h1 class="crud-title text-2xl">{{ __($module->title) }}</h1>
                <p class="crud-meta mt-2">
                    {{ __('Курс') }}:
                    @if($module->course)
                        <a href="{{ route('courses.show', $module->course) }}" class="font-semibold text-blue-600 hover:underline">{{ __($module->course->title) }}</a>
                    @else
                        {{ __('Не указан') }}
                    @endif
                    · {{ __('Уроков') }}: {{ $module->lessons_count }}
                </p>

                <section class="crud-section">
                    <div class="crud-section-head">
                        <div>
                            <p class="crud-kicker">{{ __('Наполнение модуля') }}</p>
                            <h3 class="crud-section-title mb-0">{{ __('Уроки внутри модуля') }}</h3>
                        </div>
                        <a href="{{ route('lessons.index') }}" class="crud-btn">{{ __('Открыть все уроки') }}</a>
                    </div>

                    @if($module->lessons->isEmpty())
                        <div class="crud-empty mt-3">{{ __('В этом модуле пока нет уроков.') }}</div>
                    @else
                        <div class="crud-list-compact">
                            @foreach($module->lessons as $lesson)
                                <article class="crud-list-item">
                                    <div>
                                        <a href="{{ route('lessons.show', $lesson) }}" class="crud-card-title hover:text-sky-700">
                                            {{ \App\Support\LocalizedCrudValue::lessonTitle($lesson->title) }}
                                        </a>
                                        <p class="crud-list-item-copy">{{ __('Урок относится к модулю «:module» и доступен для дальнейшего редактирования.', ['module' => __($module->title)]) }}</p>
                                    </div>
                                    <a href="{{ route('lessons.edit', $lesson) }}" class="crud-btn">{{ __('Редактировать') }}</a>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>

                <div class="crud-actions mt-6">
                    <a href="{{ route('modules.edit', $module) }}" class="crud-btn">{{ __('Редактировать') }}</a>
                    <form method="POST" action="{{ route('modules.destroy', $module) }}" onsubmit="return confirm('{{ __('Удалить модуль?') }}');" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="crud-btn-danger">{{ __('Удалить') }}</button>
                    </form>
                </div>
            </article>
        </div>
    </div>
</x-app-layout>
