<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">✨ {{ __('Создать задание') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('tasks.index') }}" class="crud-btn">← {{ __('Назад') }}</a>

            <article class="crud-panel mt-6">
                <h1 class="crud-title text-2xl">{{ __('Новое задание') }}</h1>
                <p class="crud-subtitle">{{ __('Выберите урок, укажите сложность и описание.') }}</p>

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

                @if($lessons->isEmpty())
                    <div class="crud-alert-warn mt-5">
                        {{ __('Сначала создайте хотя бы один урок.') }}
                        <a href="{{ route('lessons.create') }}" class="font-semibold underline">{{ __('Создать урок') }}</a>
                    </div>
                @endif

                <form method="POST" action="{{ route('tasks.store') }}" class="crud-form mt-5">
                    @csrf

                    <div class="crud-field">
                        <label for="lesson_id" class="crud-label">{{ __('Урок') }}</label>
                        <select id="lesson_id" name="lesson_id" class="crud-select" required @disabled($lessons->isEmpty())>
                            <option value="">{{ __('Выберите урок') }}</option>
                            @foreach($lessons as $lesson)
                                <option value="{{ $lesson->id }}" @selected(old('lesson_id') == $lesson->id)>{{ \App\Support\LocalizedCrudValue::lessonTitle($lesson->title) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crud-field">
                        <label for="title" class="crud-label">{{ __('Название задания') }}</label>
                        <input id="title" type="text" name="title" value="{{ old('title') }}" class="crud-input" required>
                    </div>

                    <div class="crud-field">
                        <label for="description" class="crud-label">{{ __('Описание') }}</label>
                        <textarea id="description" name="description" rows="8" class="crud-textarea">{{ old('description') }}</textarea>
                    </div>

                    <div class="crud-field">
                        <label for="difficulty" class="crud-label">{{ __('Сложность') }}</label>
                        <select id="difficulty" name="difficulty" class="crud-select" required>
                            <option value="easy" @selected(old('difficulty', 'easy') === 'easy')>{{ __('Лёгкий') }}</option>
                            <option value="medium" @selected(old('difficulty') === 'medium')>{{ __('Средний') }}</option>
                            <option value="hard" @selected(old('difficulty') === 'hard')>{{ __('Сложный') }}</option>
                        </select>
                    </div>

                    <div class="crud-actions pt-1">
                        <button type="submit" class="crud-btn-primary" @disabled($lessons->isEmpty())>{{ __('Сохранить задание') }}</button>
                        <a href="{{ route('tasks.index') }}" class="crud-btn">{{ __('Отмена') }}</a>
                    </div>
                </form>
            </article>
        </div>
    </div>
</x-app-layout>
