<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">✔️ {{ __('Решения') }}</h2>
    </x-slot>

    @php
        $statusMap = [
            'pending' => [__('Ожидает'), 'crud-chip-warning'],
            'accepted' => [__('Принято'), 'crud-chip-success'],
            'error' => [__('Ошибка'), 'crud-chip-danger'],
        ];
    @endphp

    <div class="crud-page">
        <div class="crud-container">
            <div class="crud-topbar">
                <div>
                    <h1 class="crud-title">🔍 {{ __('Управление решениями') }}</h1>
                    <p class="crud-subtitle">{{ __('Работы пользователей по заданиям с текущим статусом проверки.') }}</p>
                </div>
                <a href="{{ route('submissions.create') }}" class="crud-btn-primary">➕ {{ __('Создать решение') }}</a>
            </div>

            @if($submissions->isEmpty())
                <div class="crud-empty">
                    <p class="text-lg font-semibold mb-2">📭 {{ __('Решений ещё нет') }}</p>
                    <p>{{ __('Нажмите кнопку выше, чтобы создать первое решение.') }}</p>
                </div>
            @else
                <section class="crud-section">
                    <div class="crud-panel">
                        <div class="crud-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>{{ __('Решение') }}</th>
                                        <th>{{ __('Статус') }}</th>
                                        <th>{{ __('Задание') }}</th>
                                        <th>{{ __('Пользователь') }}</th>
                                        <th>{{ __('Действия') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($submissions as $submission)
                                        @php([$label, $chipClass] = $statusMap[$submission->status] ?? [__('Неизвестно'), 'crud-chip-muted'])
                                        <tr>
                                            <td>
                                                <a href="{{ route('submissions.show', $submission) }}" class="crud-card-title hover:text-sky-700">
                                                    {{ __('Решение') }} #{{ $submission->id }}
                                                </a>
                                            </td>
                                            <td>
                                                <span class="crud-chip {{ $chipClass }}">{{ $label }}</span>
                                            </td>
                                            <td>
                                                <span class="crud-cell-copy">{{ $submission->task ? \App\Support\LocalizedCrudValue::taskTitle($submission->task->title) : (__('ID').' '.$submission->task_id) }}</span>
                                            </td>
                                            <td>
                                                <span class="crud-cell-copy">{{ $submission->user?->name ?? (__('ID').' '.$submission->user_id) }}</span>
                                            </td>
                                            <td>
                                                <div class="crud-actions crud-actions-compact">
                                                    <a href="{{ route('submissions.show', $submission) }}" class="crud-btn">{{ __('Просмотр') }}</a>
                                                    <a href="{{ route('submissions.edit', $submission) }}" class="crud-btn">{{ __('Редактировать') }}</a>
                                                    <form method="POST" action="{{ route('submissions.destroy', $submission) }}" onsubmit="return confirm('{{ __('Удалить решение?') }}');" class="inline">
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
                    {{ $submissions->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
