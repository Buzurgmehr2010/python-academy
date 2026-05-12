<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">{{ __('Редактировать прогресс') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('progress.show', $progress) }}" class="crud-btn">{{ __('Назад к записи') }}</a>

            <article class="crud-panel mt-4">
                <h1 class="crud-title text-2xl">{{ __('Прогресс') }} #{{ $progress->id }}</h1>
                <p class="crud-subtitle">{{ __('Обновите пользователя, урок и статус.') }}</p>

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

                <form method="POST" action="{{ route('progress.update', $progress) }}" class="crud-form mt-5">
                    @csrf
                    @method('PUT')

                    <div class="crud-field">
                        <label for="user_id" class="crud-label">{{ __('Пользователь') }}</label>
                        <select id="user_id" name="user_id" class="crud-select" required>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" @selected(old('user_id', $progress->user_id) == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crud-field">
                        <label for="lesson_id" class="crud-label">{{ __('Урок') }}</label>
                        <select id="lesson_id" name="lesson_id" class="crud-select" required>
                            @foreach($lessons as $lesson)
                                <option value="{{ $lesson->id }}" @selected(old('lesson_id', $progress->lesson_id) == $lesson->id)>{{ \App\Support\LocalizedCrudValue::lessonTitle($lesson->title) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crud-field">
                        <label for="completed" class="crud-label">{{ __('Статус') }}</label>
                        <select id="completed" name="completed" class="crud-select" required>
                            <option value="0" @selected((string) old('completed', (int) $progress->completed) === '0')>{{ __('Не завершено') }}</option>
                            <option value="1" @selected((string) old('completed', (int) $progress->completed) === '1')>{{ __('Завершено') }}</option>
                        </select>
                    </div>

                    <div class="crud-actions pt-1">
                        <button type="submit" class="crud-btn-primary">{{ __('Сохранить изменения') }}</button>
                        <a href="{{ route('progress.show', $progress) }}" class="crud-btn">{{ __('Отмена') }}</a>
                    </div>
                </form>
            </article>
        </div>
    </div>
</x-app-layout>
