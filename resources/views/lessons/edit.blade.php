<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">{{ __('Редактировать урок') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('lessons.show', $lesson) }}" class="crud-btn">{{ __('Назад к уроку') }}</a>

            <article class="crud-panel mt-4">
                <h1 class="crud-title text-2xl">{{ \App\Support\LocalizedCrudValue::lessonTitle($lesson->title) }}</h1>
                <p class="crud-subtitle">{{ __('Обновите модуль, заголовок и содержание урока.') }}</p>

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

                <form method="POST" action="{{ route('lessons.update', $lesson) }}" class="crud-form mt-5">
                    @csrf
                    @method('PUT')

                    <div class="crud-field">
                        <label for="module_id" class="crud-label">{{ __('Модуль') }}</label>
                        <select id="module_id" name="module_id" class="crud-select" required>
                            @foreach($modules as $module)
                                <option value="{{ $module->id }}" @selected(old('module_id', $lesson->module_id) == $module->id)>{{ __($module->title) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crud-field">
                        <label for="title" class="crud-label">{{ __('Название урока') }}</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $lesson->title) }}" class="crud-input" required>
                    </div>

                    <div class="crud-field">
                        <label for="content" class="crud-label">{{ __('Содержание') }}</label>
                        <textarea id="content" name="content" rows="8" class="crud-textarea">{{ old('content', $lesson->content) }}</textarea>
                    </div>

                    <div class="crud-actions pt-1">
                        <button type="submit" class="crud-btn-primary">{{ __('Сохранить изменения') }}</button>
                        <a href="{{ route('lessons.show', $lesson) }}" class="crud-btn">{{ __('Отмена') }}</a>
                    </div>
                </form>
            </article>
        </div>
    </div>
</x-app-layout>
