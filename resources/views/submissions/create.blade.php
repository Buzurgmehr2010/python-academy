<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">✨ {{ __('Новое решение') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('submissions.index') }}" class="crud-btn">← {{ __('Назад') }}</a>

            <article class="crud-panel mt-6">
                <h1 class="crud-title text-2xl">{{ __('Новое решение') }}</h1>
                <p class="crud-subtitle">{{ __('Свяжите пользователя и задание, затем добавьте код решения.') }}</p>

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

                @if($users->isEmpty() || $tasks->isEmpty())
                    <div class="crud-alert-warn mt-5">
                        {{ __('Для создания решения нужны пользователи и задания.') }}
                        @if($users->isEmpty())
                            <a href="{{ route('users.create') }}" class="font-semibold underline">{{ __('Создать пользователя') }}</a>
                        @endif
                        @if($tasks->isEmpty())
                            <a href="{{ route('tasks.create') }}" class="font-semibold underline">{{ __('Создать задание') }}</a>
                        @endif
                    </div>
                @endif

                <form method="POST" action="{{ route('submissions.store') }}" class="crud-form mt-5">
                    @csrf

                    <div class="crud-field">
                        <label for="user_id" class="crud-label">{{ __('Пользователь') }}</label>
                        <select id="user_id" name="user_id" class="crud-select" required @disabled($users->isEmpty() || $tasks->isEmpty())>
                            <option value="">{{ __('Выберите пользователя') }}</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crud-field">
                        <label for="task_id" class="crud-label">{{ __('Задание') }}</label>
                        <select id="task_id" name="task_id" class="crud-select" required @disabled($users->isEmpty() || $tasks->isEmpty())>
                            <option value="">{{ __('Выберите задание') }}</option>
                            @foreach($tasks as $task)
                                <option value="{{ $task->id }}" @selected(old('task_id') == $task->id)>{{ \App\Support\LocalizedCrudValue::taskTitle($task->title) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crud-field">
                        <label for="code" class="crud-label">{{ __('Код решения') }}</label>
                        <textarea id="code" name="code" rows="10" class="crud-textarea" required>{{ old('code') }}</textarea>
                    </div>

                    <div class="crud-field">
                        <label for="status" class="crud-label">{{ __('Статус') }}</label>
                        <select id="status" name="status" class="crud-select" required>
                            <option value="pending" @selected(old('status', 'pending') === 'pending')>{{ __('Ожидает') }}</option>
                            <option value="accepted" @selected(old('status') === 'accepted')>{{ __('Принято') }}</option>
                            <option value="error" @selected(old('status') === 'error')>{{ __('Ошибка') }}</option>
                        </select>
                    </div>

                    <div class="crud-actions pt-1">
                        <button type="submit" class="crud-btn-primary" @disabled($users->isEmpty() || $tasks->isEmpty())>{{ __('Сохранить решение') }}</button>
                        <a href="{{ route('submissions.index') }}" class="crud-btn">{{ __('Отмена') }}</a>
                    </div>
                </form>
            </article>
        </div>
    </div>
</x-app-layout>
