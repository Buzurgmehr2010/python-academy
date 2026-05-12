<section class="profile-section">
    <header>
        <p class="profile-section-kicker profile-section-kicker-danger">{{ __('Danger Zone') }}</p>
        <h2 class="profile-section-title profile-section-title-danger">
            {{ __('Удаление аккаунта') }}
        </h2>

        <p class="profile-section-copy">
            {{ __('Это необратимое действие: после удаления будут потеряны данные аккаунта, история и связанный прогресс.') }}
        </p>
    </header>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="crud-btn-danger"
    >{{ __('Удалить аккаунт') }}</button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="profile-modal-form">
            @csrf
            @method('delete')

            <h2 class="profile-modal-title">
                {{ __('Вы действительно хотите удалить аккаунт?') }}
            </h2>

            <p class="profile-modal-copy">
                {{ __('После подтверждения аккаунт и связанные данные будут удалены навсегда. Введите пароль, чтобы завершить действие.') }}
            </p>

            <div class="profile-field mt-6">
                <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="crud-input mt-1 block w-full"
                    placeholder="{{ __('Password') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="profile-error mt-2" />
            </div>

            <div class="profile-modal-actions">
                <button type="button" x-on:click="$dispatch('close')" class="crud-btn">
                    {{ __('Отмена') }}
                </button>

                <button type="submit" class="crud-btn-danger">
                    {{ __('Удалить аккаунт') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
