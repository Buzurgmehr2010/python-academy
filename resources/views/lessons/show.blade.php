<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">{{ __('Урок') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('lessons.index') }}" class="crud-btn">{{ __('Назад к урокам') }}</a>

            <article class="crud-panel mt-4">
                <h1 class="crud-title text-2xl">{{ \App\Support\LocalizedCrudValue::lessonTitle($lesson->title) }}</h1>
                <p class="crud-meta mt-2">{{ __('Модуль') }}: {{ $lesson->module ? __($lesson->module->title) : __('Не указан') }}</p>

                <div class="mt-5">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">{{ __('Содержание') }}</h3>
                    <p class="crud-card-description">{!! nl2br(e(__($lesson->content ?: __('Содержание пока не заполнено.')))) !!}</p>
                </div>

                <div class="crud-actions mt-6">
                    <a href="{{ route('lessons.edit', $lesson) }}" class="crud-btn">{{ __('Редактировать') }}</a>
                    <form method="POST" action="{{ route('lessons.destroy', $lesson) }}" onsubmit="return confirm('{{ __('Удалить урок?') }}');" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="crud-btn-danger">{{ __('Удалить') }}</button>
                    </form>
                </div>
            </article>
        </div>
    </div>
</x-app-layout>
