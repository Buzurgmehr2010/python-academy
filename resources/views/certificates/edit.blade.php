<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">{{ __('Редактировать сертификат') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('certificates.show', $certificate) }}" class="crud-btn">{{ __('Назад к сертификату') }}</a>

            <article class="crud-panel mt-4">
                <h1 class="crud-title text-2xl">{{ __('Сертификат') }} #{{ $certificate->id }}</h1>
                <p class="crud-subtitle">{{ __('Обновите привязку к пользователю и курсу.') }}</p>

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

                <form method="POST" action="{{ route('certificates.update', $certificate) }}" class="crud-form mt-5">
                    @csrf
                    @method('PUT')

                    <div class="crud-field">
                        <label for="user_id" class="crud-label">{{ __('Пользователь') }}</label>
                        <select id="user_id" name="user_id" class="crud-select" required>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" @selected(old('user_id', $certificate->user_id) == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crud-field">
                        <label for="course_id" class="crud-label">{{ __('Курс') }}</label>
                        <select id="course_id" name="course_id" class="crud-select" required>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" @selected(old('course_id', $certificate->course_id) == $course->id)>{{ \App\Support\LocalizedCrudValue::text($course->title) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crud-field">
                        <label class="crud-label">{{ __('Уникальный код') }}</label>
                        <input type="text" value="{{ $certificate->unique_id }}" class="crud-input bg-slate-50" readonly>
                    </div>

                    <div class="crud-actions pt-1">
                        <button type="submit" class="crud-btn-primary">{{ __('Сохранить изменения') }}</button>
                        <a href="{{ route('certificates.show', $certificate) }}" class="crud-btn">{{ __('Отмена') }}</a>
                    </div>
                </form>
            </article>
        </div>
    </div>
</x-app-layout>
