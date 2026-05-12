<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-slate-800">🏆 {{ __('Сертификаты') }}</h2>
    </x-slot>

    <div class="crud-page">
        <div class="crud-container">
            <div class="crud-topbar">
                <div>
                    <h1 class="crud-title">🥇 {{ __('Управление сертификатами') }}</h1>
                    <p class="crud-subtitle">{{ __('Сертификаты прохождения курсов для пользователей.') }}</p>
                </div>
                <a href="{{ route('certificates.create') }}" class="crud-btn-primary">{{ __('Создать сертификат') }}</a>
            </div>

            @if($certificates->isEmpty())
                <div class="crud-empty">{{ __('Пока нет сертификатов.') }}</div>
            @else
                <section class="crud-section">
                    <div class="crud-panel">
                        <div class="crud-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>{{ __('Сертификат') }}</th>
                                        <th>{{ __('Код') }}</th>
                                        <th>{{ __('Пользователь') }}</th>
                                        <th>{{ __('Курс') }}</th>
                                        <th>{{ __('Действия') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($certificates as $certificate)
                                        <tr>
                                            <td>
                                                <a href="{{ route('certificates.show', $certificate) }}" class="crud-card-title hover:text-sky-700">
                                                    {{ __('Сертификат') }} #{{ $certificate->id }}
                                                </a>
                                            </td>
                                            <td><span class="crud-cell-copy">{{ $certificate->unique_id }}</span></td>
                                            <td><span class="crud-cell-copy">{{ $certificate->user?->name ?? (__('ID').' '.$certificate->user_id) }}</span></td>
                                            <td><span class="crud-cell-copy">{{ $certificate->course ? \App\Support\LocalizedCrudValue::text($certificate->course->title) : (__('ID').' '.$certificate->course_id) }}</span></td>
                                            <td>
                                                <div class="crud-actions crud-actions-compact">
                                                    <a href="{{ route('certificates.show', $certificate) }}" class="crud-btn">{{ __('Просмотр') }}</a>
                                                    <a href="{{ route('certificates.edit', $certificate) }}" class="crud-btn">{{ __('Редактировать') }}</a>
                                                    <form method="POST" action="{{ route('certificates.destroy', $certificate) }}" onsubmit="return confirm('{{ __('Удалить сертификат?') }}');" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="crud-btn-danger">{{ __('Удалить') }}</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <div class="mt-5">
                    {{ $certificates->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
