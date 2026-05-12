<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">{{ __('Редактировать модуль') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('modules.show', $module) }}" class="crud-btn">{{ __('Назад к модулю') }}</a>

            <article class="crud-panel mt-4">
                <h1 class="crud-title text-2xl">{{ __($module->title) }}</h1>
                <p class="crud-subtitle">{{ __('Обновите курс и название модуля.') }}</p>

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

                <form method="POST" action="{{ route('modules.update', $module) }}" class="crud-form mt-5">
                    @csrf
                    @method('PUT')

                    <div class="crud-field">
                        <label for="course_id" class="crud-label">{{ __('Курс') }}</label>
                        <select id="course_id" name="course_id" class="crud-select" required>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" @selected(old('course_id', $module->course_id) == $course->id)>{{ __($course->title) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crud-field">
                        <label for="title" class="crud-label">{{ __('Название модуля') }}</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $module->title) }}" class="crud-input" required>
                    </div>

                    <div class="crud-actions pt-1">
                        <button type="submit" class="crud-btn-primary">{{ __('Сохранить изменения') }}</button>
                        <a href="{{ route('modules.show', $module) }}" class="crud-btn">{{ __('Отмена') }}</a>
                    </div>
                </form>
            </article>
        </div>
    </div>
</x-app-layout>
