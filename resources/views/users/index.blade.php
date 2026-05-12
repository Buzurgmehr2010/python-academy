<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">👥 {{ __('Пользователи') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container">
            <div class="crud-topbar">
                <div>
                    <h1 class="crud-title">👤 {{ __('Управление пользователями') }}</h1>
                    <p class="crud-subtitle">{{ __('Управление учетными записями на платформе.') }}</p>
                </div>
                <a href="{{ route('users.create') }}" class="crud-btn-primary">{{ __('Создать пользователя') }}</a>
            </div>

            @if($users->isEmpty())
                <div class="crud-empty">{{ __('Пока нет пользователей.') }}</div>
            @else
                <section class="crud-section">
                    <div class="crud-panel">
                        <div class="crud-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>{{ __('Пользователь') }}</th>
                                        <th>{{ __('Email') }}</th>
                                        <th>{{ __('Действия') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                        <tr>
                                            <td>
                                                <a href="{{ route('users.show', $user) }}" class="crud-card-title hover:text-sky-700">
                                                    {{ $user->name }}
                                                </a>
                                            </td>
                                            <td>
                                                <span class="crud-cell-copy">{{ $user->email }}</span>
                                            </td>
                                            <td>
                                                <div class="crud-actions crud-actions-compact">
                                                    <a href="{{ route('users.show', $user) }}" class="crud-btn">{{ __('Просмотр') }}</a>
                                                    <a href="{{ route('users.edit', $user) }}" class="crud-btn">{{ __('Редактировать') }}</a>
                                                    <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('{{ __('Удалить пользователя?') }}');" class="inline">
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
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
