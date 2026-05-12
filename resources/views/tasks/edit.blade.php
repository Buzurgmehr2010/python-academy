<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">{{ __('Редактировать задание') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('tasks.show', $task) }}" class="crud-btn">{{ __('Назад к заданию') }}</a>

            <article class="crud-panel mt-4">
                <h1 class="crud-title text-2xl">{{ \App\Support\LocalizedCrudValue::taskTitle($task->title) }}</h1>
                <p class="crud-subtitle">{{ __('Обновите урок, уровень сложности и текст задания.') }}</p>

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

                <form method="POST" action="{{ route('tasks.update', $task) }}" class="crud-form mt-5">
                    @csrf
                    @method('PUT')

                    <div class="crud-field">
                        <label for="lesson_id" class="crud-label">{{ __('Урок') }}</label>
                        <select id="lesson_id" name="lesson_id" class="crud-select" required>
                            @foreach($lessons as $lesson)
                                <option value="{{ $lesson->id }}" @selected(old('lesson_id', $task->lesson_id) == $lesson->id)>{{ \App\Support\LocalizedCrudValue::lessonTitle($lesson->title) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crud-field">
                        <label for="title" class="crud-label">{{ __('Название задания') }}</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $task->title) }}" class="crud-input" required>
                    </div>

                    <div class="crud-field">
                        <label for="description" class="crud-label">{{ __('Описание') }}</label>
                        <textarea id="description" name="description" rows="8" class="crud-textarea">{{ old('description', $task->description) }}</textarea>
                    </div>

                    <div class="crud-field">
                        <label for="difficulty" class="crud-label">{{ __('Сложность') }}</label>
                        <select id="difficulty" name="difficulty" class="crud-select" required>
                            <option value="easy" @selected(old('difficulty', $task->difficulty) === 'easy')>{{ __('Лёгкий') }}</option>
                            <option value="medium" @selected(old('difficulty', $task->difficulty) === 'medium')>{{ __('Средний') }}</option>
                            <option value="hard" @selected(old('difficulty', $task->difficulty) === 'hard')>{{ __('Сложный') }}</option>
                        </select>
                    </div>

                    <div class="crud-actions pt-1">
                        <button type="submit" class="crud-btn-primary">{{ __('Сохранить изменения') }}</button>
                        <a href="{{ route('tasks.show', $task) }}" class="crud-btn">{{ __('Отмена') }}</a>
                    </div>
                </form>
            </article>
        </div>
    </div>
</x-app-layout>
