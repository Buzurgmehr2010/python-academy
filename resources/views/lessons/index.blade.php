<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">📖 {{ __('Уроки') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container">
            <div class="crud-topbar">
                <div>
                    <h1 class="crud-title">🎓 {{ __('Управление уроками') }}</h1>
                    <p class="crud-subtitle">{{ __('Уроки сгруппированы по модулям и содержат учебный контент.') }}</p>
                </div>
                <a href="{{ route('lessons.create') }}" class="crud-btn-primary">{{ __('Создать урок') }}</a>
            </div>

            @if($lessons->isEmpty())
                <div class="crud-empty">{{ __('Пока нет уроков. Создайте первый урок.') }}</div>
            @else
                <section class="crud-section">
                    <div class="crud-panel">
                        <div class="crud-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>{{ __('Урок') }}</th>
                                        <th>{{ __('Модуль') }}</th>
                                        <th>{{ __('Содержание') }}</th>
                                        <th>{{ __('Действия') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lessons as $lesson)
                                        <tr>
                                            <td>
                                                <a href="{{ route('lessons.show', $lesson) }}" class="crud-card-title hover:text-sky-700">
                                                    {{ \App\Support\LocalizedCrudValue::lessonTitle($lesson->title) }}
                                                </a>
                                            </td>
                                            <td>
                                                <span class="crud-cell-copy">{{ $lesson->module ? __($lesson->module->title) : __('Не указан') }}</span>
                                            </td>
                                            <td>
                                                <p class="crud-cell-copy">{{ \Illuminate\Support\Str::limit(__($lesson->content ?: __('Содержание пока не добавлено.')), 150) }}</p>
                                            </td>
                                            <td>
                                                <div class="crud-actions crud-actions-compact">
                                                    <a href="{{ route('lessons.show', $lesson) }}" class="crud-btn">{{ __('Просмотр') }}</a>
                                                    <a href="{{ route('lessons.edit', $lesson) }}" class="crud-btn">{{ __('Редактировать') }}</a>
                                                    <form method="POST" action="{{ route('lessons.destroy', $lesson) }}" onsubmit="return confirm('{{ __('Удалить урок?') }}');" class="inline">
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
                    {{ $lessons->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
