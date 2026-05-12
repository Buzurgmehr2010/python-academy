<section class="profile-section">
    <header>
        <p class="profile-section-kicker">{{ __('Основные данные') }}</p>
        <h2 class="profile-section-title">
            {{ __('Информация профиля') }}
        </h2>

        <p class="profile-section-copy">
            {{ __('Обновите имя и email, чтобы данные аккаунта всегда оставались актуальными.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="profile-form">
        @csrf
        @method('patch')

        <div class="profile-field">
            <x-input-label for="name" :value="__('Name')" class="profile-label" />
            <x-text-input id="name" name="name" type="text" class="crud-input mt-2 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="profile-error mt-2" :messages="$errors->get('name')" />
        </div>

        <div class="profile-field">
            <x-input-label for="email" :value="__('Email')" class="profile-label" />
            <x-text-input id="email" name="email" type="email" class="crud-input mt-2 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="profile-error mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="profile-verification">
                    <p class="profile-note">
                        {{ __('Ваш email ещё не подтверждён.') }}

                        <button form="send-verification" class="profile-link-button">
                            {{ __('Отправить письмо с подтверждением ещё раз.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="profile-success mt-2">
                            {{ __('Новая ссылка для подтверждения уже отправлена на ваш email.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="profile-actions">
            <button type="submit" class="crud-btn-primary">{{ __('Сохранить изменения') }}</button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="profile-success"
                >{{ __('Изменения сохранены.') }}</p>
            @endif
        </div>
    </form>
</section>
