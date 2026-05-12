<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">{{ __('Задание') }}</h2>
    </x-slot>

    @php
        $difficultyMap = [
            'easy' => [__('Лёгкий'), 'crud-chip-success'],
            'medium' => [__('Средний'), 'crud-chip-warning'],
            'hard' => [__('Сложный'), 'crud-chip-danger'],
        ];
        [$label, $chipClass] = $difficultyMap[$task->difficulty] ?? [__('Неизвестно'), 'crud-chip-muted'];
    @endphp

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('tasks.index') }}" class="crud-btn">{{ __('Назад к заданиям') }}</a>

            <article class="crud-panel mt-4">
                <div class="crud-card-head">
                    <div>
                        <h1 class="crud-title text-2xl">{{ \App\Support\LocalizedCrudValue::taskTitle($task->title) }}</h1>
                        <p class="crud-meta mt-2">{{ __('Урок') }}: {{ $task->lesson ? \App\Support\LocalizedCrudValue::lessonTitle($task->lesson->title) : __('Не указан') }}</p>
                    </div>
                    <span class="crud-chip {{ $chipClass }}">{{ $label }}</span>
                </div>

                <div class="mt-5">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">{{ __('Описание') }}</h3>
                    <p class="crud-card-description">{!! nl2br(e(__($task->description ?: __('Описание пока не заполнено.')))) !!}</p>
                </div>

                <div class="crud-actions mt-6">
                    <a href="{{ route('tasks.edit', $task) }}" class="crud-btn">{{ __('Редактировать') }}</a>
                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('{{ __('Удалить задание?') }}');" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="crud-btn-danger">{{ __('Удалить') }}</button>
                    </form>
                </div>
            </article>
        </div>
    </div>
</x-app-layout>
