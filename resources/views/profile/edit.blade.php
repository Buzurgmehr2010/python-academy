@php
    $user = auth()->user();
    $emailVerified = ! ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail) || $user->hasVerifiedEmail();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="dashboard-header-bar">
            <div>
                <p class="dashboard-header-label">{{ __('Account Center') }}</p>
                <h2 class="text-2xl font-semibold leading-tight">
                    {{ __('Profile') }}
                </h2>
            </div>
            <p class="dashboard-header-meta">
                {{ __('Управляйте личными данными, паролем и безопасностью аккаунта в одном аккуратном пространстве.') }}
            </p>
        </div>
    </x-slot>

    <div class="profile-page">
        <div class="profile-top-grid">
            <section class="profile-hero">
                <p class="profile-kicker">{{ __('Personal Settings') }}</p>
                <h1 class="profile-title">{{ __('Ваш профиль и безопасность') }}</h1>
                <p class="profile-description">
                    {{ __('Здесь можно обновить имя и почту, поменять пароль и при необходимости полностью удалить аккаунт. Все важные действия собраны в одном месте и оформлены в том же стиле, что и остальная платформа.') }}
                </p>
                <div class="profile-badges">
                    <span class="profile-badge">👤 {{ $user?->name }}</span>
                    <span class="profile-badge">📧 {{ $user?->email }}</span>
                    <span class="profile-badge">{{ __('Контроль доступа и данных') }}</span>
                </div>
            </section>

            <aside class="profile-overview-card">
                <p class="profile-overview-kicker">{{ __('Account Snapshot') }}</p>
                <h2 class="profile-overview-title">{{ __('Всё важное видно сразу') }}</h2>

                <div class="profile-overview-list">
                    <article class="profile-overview-item">
                        <span>{{ __('Статус') }}</span>
                        <strong>{{ __('Аккаунт активен') }}</strong>
                    </article>

                    <article class="profile-overview-item">
                        <span>{{ __('Email') }}</span>
                        <strong>{{ $emailVerified ? __('Подтверждён') : __('Ожидает подтверждения') }}</strong>
                    </article>

                    <article class="profile-overview-item">
                        <span>{{ __('Безопасность') }}</span>
                        <strong>{{ __('Пароль и доступ под контролем') }}</strong>
                    </article>
                </div>

                <div class="profile-overview-actions">
                    <a href="{{ route('dashboard') }}" class="crud-btn">{{ __('Вернуться в dashboard') }}</a>
                    <a href="{{ route('site.layouts.guide') }}" class="crud-btn-secondary">{{ __('Открыть guide') }}</a>
                </div>
            </aside>
        </div>

        <div class="profile-grid">
            <section class="profile-card">
                <div class="profile-card-inner">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </section>

            <section class="profile-card">
                <div class="profile-card-inner">
                    @include('profile.partials.update-password-form')
                </div>
            </section>

            <section class="profile-card profile-card-danger">
                <div class="profile-card-inner">
                    @include('profile.partials.delete-user-form')
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
