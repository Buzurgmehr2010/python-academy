<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">✨ {{ __('Создать модуль') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ !empty($selectedCourseId) ? route('courses.show', $selectedCourseId) : route('modules.index') }}" class="crud-btn">← {{ __('Назад') }}</a>

            <article class="crud-panel mt-6">
                <h1 class="crud-title text-2xl">✏️ {{ __('Новый модуль') }}</h1>
                <p class="crud-subtitle">{{ __('Выберите курс и задайте название модуля.') }}</p>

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

                @if($courses->isEmpty())
                    <div class="crud-alert-warn mt-5">
                        {{ __('Сначала создайте хотя бы один курс.') }}
                        <a href="{{ route('courses.create') }}" class="font-semibold underline">{{ __('Создать курс') }}</a>
                    </div>
                @endif

                <form method="POST" action="{{ route('modules.store') }}" class="crud-form mt-5">
                    @csrf
                    @if(!empty($selectedCourseId))
                        <input type="hidden" name="redirect_course_id" value="{{ $selectedCourseId }}">
                    @endif

                    <div class="crud-field">
                        <label for="course_id" class="crud-label">{{ __('Курс') }}</label>
                        <select id="course_id" name="course_id" class="crud-select" required @disabled($courses->isEmpty())>
                            <option value="">{{ __('Выберите курс') }}</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" @selected((int) old('course_id', $selectedCourseId ?? 0) === $course->id)>{{ __($course->title) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crud-field">
                        <label for="title" class="crud-label">{{ __('Название модуля') }}</label>
                        <input id="title" type="text" name="title" value="{{ old('title') }}" class="crud-input" required>
                    </div>

                    <div class="crud-actions pt-1">
                        <button type="submit" class="crud-btn-primary" @disabled($courses->isEmpty())>{{ __('Сохранить модуль') }}</button>
                        <a href="{{ route('modules.index') }}" class="crud-btn">{{ __('Отмена') }}</a>
                    </div>
                </form>
            </article>
        </div>
    </div>
</x-app-layout>
