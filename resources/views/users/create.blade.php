<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">✨ {{ __('Создать пользователя') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('users.index') }}" class="crud-btn">← {{ __('Назад') }}</a>

            <article class="crud-panel mt-6">
                <h1 class="crud-title text-2xl">{{ __('Новый пользователь') }}</h1>
                <p class="crud-subtitle">{{ __('Укажите имя, email и пароль.') }}</p>

                @if ($errors->any())
                    <div class="crud-alert-error mt-5">
                        <p class="font-semibold">{{ __('Проверьте поля формы:') }}</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('users.store') }}" method="POST" class="crud-form mt-5">
                    @csrf

                    <div class="crud-field">
                        <label for="name" class="crud-label">{{ __('Имя') }}</label>
                        <input id="name" name="name" value="{{ old('name') }}" class="crud-input" required>
                    </div>

                    <div class="crud-field">
                        <label for="email" class="crud-label">{{ __('Email') }}</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" class="crud-input" required>
                    </div>

                    <div class="crud-field">
                        <label for="password" class="crud-label">{{ __('Пароль') }}</label>
                        <input id="password" type="password" name="password" class="crud-input" required>
                    </div>

                    <div class="crud-actions pt-1">
                        <button type="submit" class="crud-btn-primary">{{ __('Сохранить пользователя') }}</button>
                        <a href="{{ route('users.index') }}" class="crud-btn">{{ __('Отмена') }}</a>
                    </div>
                </form>
            </article>
        </div>
    </div>
</x-app-layout>
