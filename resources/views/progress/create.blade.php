<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">✨ {{ __('Новая запись о прогрессе') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('progress.index') }}" class="crud-btn">← {{ __('Назад') }}</a>

            <article class="crud-panel mt-6">
                <h1 class="crud-title text-2xl">{{ __('Новая запись прогресса') }}</h1>
                <p class="crud-subtitle">{{ __('Выберите пользователя, урок и статус выполнения.') }}</p>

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

                @if($users->isEmpty() || $lessons->isEmpty())
                    <div class="crud-alert-warn mt-5">
                        {{ __('Для создания прогресса нужны пользователи и уроки.') }}
                        @if($users->isEmpty())
                            <a href="{{ route('users.create') }}" class="font-semibold underline">{{ __('Создать пользователя') }}</a>
                        @endif
                        @if($lessons->isEmpty())
                            <a href="{{ route('lessons.create') }}" class="font-semibold underline">{{ __('Создать урок') }}</a>
                        @endif
                    </div>
                @endif

                <form method="POST" action="{{ route('progress.store') }}" class="crud-form mt-5">
                    @csrf

                    <div class="crud-field">
                        <label for="user_id" class="crud-label">{{ __('Пользователь') }}</label>
                        <select id="user_id" name="user_id" class="crud-select" required @disabled($users->isEmpty() || $lessons->isEmpty())>
                            <option value="">{{ __('Выберите пользователя') }}</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crud-field">
                        <label for="lesson_id" class="crud-label">{{ __('Урок') }}</label>
                        <select id="lesson_id" name="lesson_id" class="crud-select" required @disabled($users->isEmpty() || $lessons->isEmpty())>
                            <option value="">{{ __('Выберите урок') }}</option>
                            @foreach($lessons as $lesson)
                                <option value="{{ $lesson->id }}" @selected(old('lesson_id') == $lesson->id)>{{ \App\Support\LocalizedCrudValue::lessonTitle($lesson->title) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crud-field">
                        <label for="completed" class="crud-label">{{ __('Статус') }}</label>
                        <select id="completed" name="completed" class="crud-select" required>
                            <option value="0" @selected(old('completed', '0') === '0')>{{ __('Не завершено') }}</option>
                            <option value="1" @selected(old('completed') === '1')>{{ __('Завершено') }}</option>
                        </select>
                    </div>

                    <div class="crud-actions pt-1">
                        <button type="submit" class="crud-btn-primary" @disabled($users->isEmpty() || $lessons->isEmpty())>{{ __('Сохранить запись') }}</button>
                        <a href="{{ route('progress.index') }}" class="crud-btn">{{ __('Отмена') }}</a>
                    </div>
                </form>
            </article>
        </div>
    </div>
</x-app-layout>
