<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">{{ __('Редактировать курс') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('courses.show', $course) }}" class="crud-btn">{{ __('Назад к курсу') }}</a>

            <article class="crud-panel mt-4">
                <h1 class="crud-title text-2xl">{{ \App\Support\LocalizedCrudValue::text($course->title) }}</h1>
                <p class="crud-subtitle">{{ __('Обновите параметры курса.') }}</p>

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

                <form method="POST" action="{{ route('courses.update', $course) }}" class="crud-form mt-5">
                    @csrf
                    @method('PUT')

                    <div class="crud-field">
                        <label for="title" class="crud-label">{{ __('Название курса') }}</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $course->title) }}" class="crud-input" required>
                    </div>

                    <div class="crud-field">
                        <label for="description" class="crud-label">{{ __('Описание') }}</label>
                        <textarea id="description" name="description" rows="7" class="crud-textarea">{{ old('description', $course->description) }}</textarea>
                    </div>

                    <div class="crud-actions pt-1">
                        <button type="submit" class="crud-btn-primary">{{ __('Сохранить изменения') }}</button>
                        <a href="{{ route('courses.show', $course) }}" class="crud-btn">{{ __('Отмена') }}</a>
                    </div>
                </form>
            </article>
        </div>
    </div>
</x-app-layout>
