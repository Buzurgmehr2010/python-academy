<section class="profile-section">
    <header>
        <p class="profile-section-kicker">{{ __('Безопасность') }}</p>
        <h2 class="profile-section-title">
            {{ __('Обновление пароля') }}
        </h2>

        <p class="profile-section-copy">
            {{ __('Используйте длинный и сложный пароль, чтобы защитить доступ к платформе.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="profile-form">
        @csrf
        @method('put')

        <div class="profile-field">
            <x-input-label for="update_password_current_password" :value="__('Current Password')" class="profile-label" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="crud-input mt-2 block w-full" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="profile-error mt-2" />
        </div>

        <div class="profile-field">
            <x-input-label for="update_password_password" :value="__('New Password')" class="profile-label" />
            <x-text-input id="update_password_password" name="password" type="password" class="crud-input mt-2 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="profile-error mt-2" />
        </div>

        <div class="profile-field">
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" class="profile-label" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="crud-input mt-2 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="profile-error mt-2" />
        </div>

        <div class="profile-actions">
            <button type="submit" class="crud-btn-primary">{{ __('Обновить пароль') }}</button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="profile-success"
                >{{ __('Пароль обновлён.') }}</p>
            @endif
        </div>
    </form>
</section>
