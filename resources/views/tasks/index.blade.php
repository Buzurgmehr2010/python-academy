<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">✅ {{ __('Задания') }}</h2>
    </x-slot>

    @php
        $difficultyMap = [
            'easy' => [__('Лёгкий'), 'crud-chip-success'],
            'medium' => [__('Средний'), 'crud-chip-warning'],
            'hard' => [__('Сложный'), 'crud-chip-danger'],
        ];
    @endphp

    <div class="crud-page">
        <div class="crud-container">
            <div class="crud-topbar">
                <div>
                    <h1 class="crud-title">📋 {{ __('Управление заданиями') }}</h1>
                    <p class="crud-subtitle">{{ __('Контрольные задания с уровнями сложности для каждого урока.') }}</p>
                </div>
                <a href="{{ route('tasks.create') }}" class="crud-btn-primary">➕ {{ __('Создать задание') }}</a>
            </div>

            @if($tasks->isEmpty())
                <div class="crud-empty">
                    <p class="text-lg font-semibold mb-2">📋 {{ __('Заданий ещё не создано') }}</p>
                    <p>{{ __('Нажмите кнопку выше, чтобы создать первое задание.') }}</p>
                </div>
            @else
                <section class="crud-section">
                    <div class="crud-panel">
                        <div class="crud-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>{{ __('Задание') }}</th>
                                        <th>{{ __('Урок') }}</th>
                                        <th>{{ __('Сложность') }}</th>
                                        <th>{{ __('Описание') }}</th>
                                        <th>{{ __('Действия') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tasks as $task)
                                        @php([$label, $chipClass] = $difficultyMap[$task->difficulty] ?? [__('Неизвестно'), 'crud-chip-muted'])
                                        <tr>
                                            <td>
                                                <a href="{{ route('tasks.show', $task) }}" class="crud-card-title hover:text-sky-700">
                                                    {{ \App\Support\LocalizedCrudValue::taskTitle($task->title) }}
                                                </a>
                                            </td>
                                            <td>
                                                <span class="crud-cell-copy">{{ $task->lesson ? \App\Support\LocalizedCrudValue::lessonTitle($task->lesson->title) : __('Не указан') }}</span>
                                            </td>
                                            <td>
                                                <span class="crud-chip {{ $chipClass }}">{{ $label }}</span>
                                            </td>
                                            <td>
                                                <p class="crud-cell-copy">{{ \Illuminate\Support\Str::limit(__($task->description ?: __('Описание пока не добавлено.')), 160) }}</p>
                                            </td>
                                            <td>
                                                <div class="crud-actions crud-actions-compact">
                                                    <a href="{{ route('tasks.show', $task) }}" class="crud-btn">{{ __('Просмотр') }}</a>
                                                    <a href="{{ route('tasks.edit', $task) }}" class="crud-btn">{{ __('Редактировать') }}</a>
                                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('{{ __('Удалить задание?') }}');" class="inline">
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
                    {{ $tasks->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
