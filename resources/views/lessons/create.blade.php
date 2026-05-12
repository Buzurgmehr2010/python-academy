<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">✨ {{ __('Создать урок') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('lessons.index') }}" class="crud-btn">← {{ __('Назад') }}</a>

            <article class="crud-panel mt-6">
                <h1 class="crud-title text-2xl">{{ __('Новый урок') }}</h1>
                <p class="crud-subtitle">{{ __('Привяжите урок к модулю и добавьте содержание.') }}</p>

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

                @if($modules->isEmpty())
                    <div class="crud-alert-warn mt-5">
                        {{ __('Сначала создайте хотя бы один модуль.') }}
                        <a href="{{ route('modules.create') }}" class="font-semibold underline">{{ __('Создать модуль') }}</a>
                    </div>
                @endif

                <form method="POST" action="{{ route('lessons.store') }}" class="crud-form mt-5">
                    @csrf

                    <div class="crud-field">
                        <label for="module_id" class="crud-label">{{ __('Модуль') }}</label>
                        <select id="module_id" name="module_id" class="crud-select" required @disabled($modules->isEmpty())>
                            <option value="">{{ __('Выберите модуль') }}</option>
                            @foreach($modules as $module)
                                <option value="{{ $module->id }}" @selected(old('module_id') == $module->id)>{{ __($module->title) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crud-field">
                        <label for="title" class="crud-label">{{ __('Название урока') }}</label>
                        <input id="title" type="text" name="title" value="{{ old('title') }}" class="crud-input" required>
                    </div>

                    <div class="crud-field">
                        <label for="content" class="crud-label">{{ __('Содержание') }}</label>
                        <textarea id="content" name="content" rows="8" class="crud-textarea">{{ old('content') }}</textarea>
                    </div>

                    <div class="crud-actions pt-1">
                        <button type="submit" class="crud-btn-primary" @disabled($modules->isEmpty())>{{ __('Сохранить урок') }}</button>
                        <a href="{{ route('lessons.index') }}" class="crud-btn">{{ __('Отмена') }}</a>
                    </div>
                </form>
            </article>
        </div>
    </div>
</x-app-layout>
