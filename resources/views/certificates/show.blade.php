<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">{{ __('Сертификат') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container max-w-4xl">
            <a href="{{ route('certificates.index') }}" class="crud-btn">{{ __('Назад к сертификатам') }}</a>

            <article class="crud-panel mt-4">
                <h1 class="crud-title text-2xl">{{ __('Сертификат') }} #{{ $certificate->id }}</h1>
                <p class="crud-meta mt-2">{{ __('Код') }}: {{ $certificate->unique_id }}</p>
                <p class="crud-meta">{{ __('Пользователь') }}: {{ $certificate->user?->name ?? (__('ID').' '.$certificate->user_id) }}</p>
                <p class="crud-meta">{{ __('Курс') }}: {{ $certificate->course ? \App\Support\LocalizedCrudValue::text($certificate->course->title) : (__('ID').' '.$certificate->course_id) }}</p>

                <div class="crud-actions mt-6">
                    <a href="{{ route('certificates.edit', $certificate) }}" class="crud-btn">{{ __('Редактировать') }}</a>
                    <form method="POST" action="{{ route('certificates.destroy', $certificate) }}" onsubmit="return confirm('{{ __('Удалить сертификат?') }}');" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="crud-btn-danger">{{ __('Удалить') }}</button>
                    </form>
                </div>
            </article>
        </div>
    </div>
</x-app-layout>
