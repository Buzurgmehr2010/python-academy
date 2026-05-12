<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">{{ __('Запись прогресса') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('progress.index') }}" class="crud-btn">{{ __('Назад к прогрессу') }}</a>

            <article class="crud-panel mt-4">
                <h1 class="crud-title text-2xl">{{ __('Прогресс') }} #{{ $progress->id }}</h1>
                <p class="crud-meta mt-2">{{ __('Пользователь') }}: {{ $progress->user?->name ?? (__('ID').' '.$progress->user_id) }}</p>
                <p class="crud-meta">{{ __('Урок') }}: {{ $progress->lesson ? \App\Support\LocalizedCrudValue::lessonTitle($progress->lesson->title) : (__('ID').' '.$progress->lesson_id) }}</p>
                <div class="mt-3">
                    <span class="crud-chip {{ $progress->completed ? 'crud-chip-success' : 'crud-chip-muted' }}">
                        {{ $progress->completed ? __('Завершено') : __('Не завершено') }}
                    </span>
                </div>

                <div class="crud-actions mt-6">
                    <a href="{{ route('progress.edit', $progress) }}" class="crud-btn">{{ __('Редактировать') }}</a>
                    <form method="POST" action="{{ route('progress.destroy', $progress) }}" onsubmit="return confirm('{{ __('Удалить запись прогресса?') }}');" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="crud-btn-danger">{{ __('Удалить') }}</button>
                    </form>
                </div>
            </article>
        </div>
    </div>
</x-app-layout>
