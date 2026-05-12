<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">{{ __('Решение') }}</h2>
    </x-slot>

    @php
        $statusMap = [
            'pending' => [__('Ожидает'), 'crud-chip-warning'],
            'accepted' => [__('Принято'), 'crud-chip-success'],
            'error' => [__('Ошибка'), 'crud-chip-danger'],
        ];
        [$label, $chipClass] = $statusMap[$submission->status] ?? [__('Неизвестно'), 'crud-chip-muted'];
    @endphp

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('submissions.index') }}" class="crud-btn">{{ __('Назад к решениям') }}</a>

            <article class="crud-panel mt-4">
                <div class="crud-card-head">
                    <div>
                        <h1 class="crud-title text-2xl">{{ __('Решение') }} #{{ $submission->id }}</h1>
                        <p class="crud-meta mt-2">{{ __('Пользователь') }}: {{ $submission->user?->name ?? (__('ID').' '.$submission->user_id) }}</p>
                        <p class="crud-meta">{{ __('Задание') }}: {{ $submission->task ? \App\Support\LocalizedCrudValue::taskTitle($submission->task->title) : (__('ID').' '.$submission->task_id) }}</p>
                    </div>
                    <span class="crud-chip {{ $chipClass }}">{{ $label }}</span>
                </div>

                <div class="mt-5">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">{{ __('Код решения') }}</h3>
                    <pre class="crud-codeblock">{{ $submission->code }}</pre>
                </div>

                <div class="crud-actions mt-6">
                    <a href="{{ route('submissions.edit', $submission) }}" class="crud-btn">{{ __('Редактировать') }}</a>
                    <form method="POST" action="{{ route('submissions.destroy', $submission) }}" onsubmit="return confirm('{{ __('Удалить решение?') }}');" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="crud-btn-danger">{{ __('Удалить') }}</button>
                    </form>
                </div>
            </article>
        </div>
    </div>
</x-app-layout>
