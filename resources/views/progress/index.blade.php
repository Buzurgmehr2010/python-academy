<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">📊 {{ __('Мой прогресс') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container">
            <div class="crud-topbar">
                <div>
                    <h1 class="crud-title">📈 {{ __('История прогресса') }}</h1>
                    <p class="crud-subtitle">{{ __('Отслеживание завершения уроков пользователями.') }}</p>
                </div>
                <a href="{{ route('progress.create') }}" class="crud-btn-primary">{{ __('Создать запись') }}</a>
            </div>

            @if($progress->isEmpty())
                <div class="crud-empty">{{ __('Пока нет записей прогресса.') }}</div>
            @else
                <section class="crud-section">
                    <div class="crud-panel">
                        <div class="crud-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>{{ __('Запись') }}</th>
                                        <th>{{ __('Пользователь') }}</th>
                                        <th>{{ __('Урок') }}</th>
                                        <th>{{ __('Статус') }}</th>
                                        <th>{{ __('Действия') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($progress as $item)
                                        <tr>
                                            <td>
                                                <a href="{{ route('progress.show', $item) }}" class="crud-card-title hover:text-sky-700">
                                                    {{ __('Прогресс') }} #{{ $item->id }}
                                                </a>
                                            </td>
                                            <td>
                                                <span class="crud-cell-copy">{{ $item->user?->name ?? (__('ID').' '.$item->user_id) }}</span>
                                            </td>
                                            <td>
                                                <span class="crud-cell-copy">{{ $item->lesson ? \App\Support\LocalizedCrudValue::lessonTitle($item->lesson->title) : (__('ID').' '.$item->lesson_id) }}</span>
                                            </td>
                                            <td>
                                                <span class="crud-chip {{ $item->completed ? 'crud-chip-success' : 'crud-chip-muted' }}">
                                                    {{ $item->completed ? __('Завершено') : __('Не завершено') }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="crud-actions crud-actions-compact">
                                                    <a href="{{ route('progress.show', $item) }}" class="crud-btn">{{ __('Просмотр') }}</a>
                                                    <a href="{{ route('progress.edit', $item) }}" class="crud-btn">{{ __('Редактировать') }}</a>
                                                    <form method="POST" action="{{ route('progress.destroy', $item) }}" onsubmit="return confirm('{{ __('Удалить запись прогресса?') }}');" class="inline">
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
                    {{ $progress->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
