<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">{{ __('Пользователь') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('users.index') }}" class="crud-btn">{{ __('Назад к пользователям') }}</a>

            <article class="crud-panel mt-4">
                <h1 class="crud-title text-2xl">{{ $user->name }}</h1>
                <p class="crud-meta mt-2">{{ $user->email }}</p>

                <div class="crud-actions mt-6">
                    <a href="{{ route('users.edit', $user) }}" class="crud-btn">{{ __('Редактировать') }}</a>
                    <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('{{ __('Удалить пользователя?') }}');" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="crud-btn-danger">{{ __('Удалить') }}</button>
                    </form>
                </div>
            </article>
        </div>
    </div>
</x-app-layout>
