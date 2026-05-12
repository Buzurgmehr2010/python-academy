<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">✨ {{ __('Создать сертификат') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('certificates.index') }}" class="crud-btn">← {{ __('Назад') }}</a>

            <article class="crud-panel mt-6">
                <h1 class="crud-title text-2xl">{{ __('Новый сертификат') }}</h1>
                <p class="crud-subtitle">{{ __('Укажите пользователя и курс. Уникальный код создаётся автоматически.') }}</p>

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

                @if($users->isEmpty() || $courses->isEmpty())
                    <div class="crud-alert-warn mt-5">
                        {{ __('Для выдачи сертификата нужны пользователи и курсы.') }}
                        @if($users->isEmpty())
                            <a href="{{ route('users.create') }}" class="font-semibold underline">{{ __('Создать пользователя') }}</a>
                        @endif
                        @if($courses->isEmpty())
                            <a href="{{ route('courses.create') }}" class="font-semibold underline">{{ __('Создать курс') }}</a>
                        @endif
                    </div>
                @endif

                <form method="POST" action="{{ route('certificates.store') }}" class="crud-form mt-5">
                    @csrf

                    <div class="crud-field">
                        <label for="user_id" class="crud-label">{{ __('Пользователь') }}</label>
                        <select id="user_id" name="user_id" class="crud-select" required @disabled($users->isEmpty() || $courses->isEmpty())>
                            <option value="">{{ __('Выберите пользователя') }}</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crud-field">
                        <label for="course_id" class="crud-label">{{ __('Курс') }}</label>
                        <select id="course_id" name="course_id" class="crud-select" required @disabled($users->isEmpty() || $courses->isEmpty())>
                            <option value="">{{ __('Выберите курс') }}</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>{{ \App\Support\LocalizedCrudValue::text($course->title) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crud-actions pt-1">
                        <button type="submit" class="crud-btn-primary" @disabled($users->isEmpty() || $courses->isEmpty())>{{ __('Сохранить сертификат') }}</button>
                        <a href="{{ route('certificates.index') }}" class="crud-btn">{{ __('Отмена') }}</a>
                    </div>
                </form>
            </article>
        </div>
    </div>
</x-app-layout>
