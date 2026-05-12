<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">{{ __('Редактировать решение') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('submissions.show', $submission) }}" class="crud-btn">{{ __('Назад к решению') }}</a>

            <article class="crud-panel mt-4">
                <h1 class="crud-title text-2xl">{{ __('Решение') }} #{{ $submission->id }}</h1>
                <p class="crud-subtitle">{{ __('Обновите пользователя, задание, код и статус.') }}</p>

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

                <form method="POST" action="{{ route('submissions.update', $submission) }}" class="crud-form mt-5">
                    @csrf
                    @method('PUT')

                    <div class="crud-field">
                        <label for="user_id" class="crud-label">{{ __('Пользователь') }}</label>
                        <select id="user_id" name="user_id" class="crud-select" required>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" @selected(old('user_id', $submission->user_id) == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crud-field">
                        <label for="task_id" class="crud-label">{{ __('Задание') }}</label>
                        <select id="task_id" name="task_id" class="crud-select" required>
                            @foreach($tasks as $task)
                                <option value="{{ $task->id }}" @selected(old('task_id', $submission->task_id) == $task->id)>{{ \App\Support\LocalizedCrudValue::taskTitle($task->title) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crud-field">
                        <label for="code" class="crud-label">{{ __('Код решения') }}</label>
                        <textarea id="code" name="code" rows="10" class="crud-textarea" required>{{ old('code', $submission->code) }}</textarea>
                    </div>

                    <div class="crud-field">
                        <label for="status" class="crud-label">{{ __('Статус') }}</label>
                        <select id="status" name="status" class="crud-select" required>
                            <option value="pending" @selected(old('status', $submission->status) === 'pending')>{{ __('Ожидает') }}</option>
                            <option value="accepted" @selected(old('status', $submission->status) === 'accepted')>{{ __('Принято') }}</option>
                            <option value="error" @selected(old('status', $submission->status) === 'error')>{{ __('Ошибка') }}</option>
                        </select>
                    </div>

                    <div class="crud-actions pt-1">
                        <button type="submit" class="crud-btn-primary">{{ __('Сохранить изменения') }}</button>
                        <a href="{{ route('submissions.show', $submission) }}" class="crud-btn">{{ __('Отмена') }}</a>
                    </div>
                </form>
            </article>
        </div>
    </div>
</x-app-layout>
