<x-guest-layout>
    <style>
        .auth-form { display: flex; flex-direction: column; gap: 1.5rem; }
        .form-group { display: flex; flex-direction: column; gap: 0.5rem; }
        .form-label { font-size: 0.95rem; font-weight: 700; color: var(--pa-text); }
        .form-input {
            padding: 0.9rem 1.1rem; border: 1px solid var(--pa-border); border-radius: 12px;
            background: var(--pa-surface); color: var(--pa-text); font-size: 0.95rem; font-family: inherit;
            transition: all 0.2s ease; width: 100%;
        }
        .form-input:focus { 
            outline: none; border-color: var(--pa-primary); 
            background: var(--pa-surface); 
            box-shadow: 0 0 0 3px rgba(81, 109, 199, 0.1);
        }
        body.theme-dark .form-input { background: rgba(255, 255, 255, 0.06); border-color: var(--pa-border); }
        .form-input::placeholder { color: var(--pa-muted); opacity: 0.7; }
        .form-error { font-size: 0.85rem; color: #ef4444; margin-top: 0.25rem; }
        .form-hint { font-size: 0.85rem; color: var(--pa-muted); margin-top: 0.25rem; }
        .form-actions { display: flex; flex-direction: column; gap: 1rem; margin-top: 2rem; }
        .btn { padding: 0.85rem 1.5rem; border-radius: 999px; border: none; font-weight: 700; font-size: 0.95rem; cursor: pointer; transition: all 0.2s ease; }
        .btn-primary { background: linear-gradient(135deg, var(--pa-primary) 0%, #7f96d9 100%); color: white; box-shadow: 0 10px 24px rgba(81, 109, 199, 0.2); width: 100%; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 16px 32px rgba(81, 109, 199, 0.28); }
        .btn-link { background: transparent; color: var(--pa-primary); padding: 0; text-align: center; font-size: 0.95rem; }
        .btn-link:hover { text-decoration: underline; }
        .form-footer { text-align: center; font-size: 0.9rem; color: var(--pa-muted); margin-top: 1rem; }
        .form-footer a { color: var(--pa-primary); font-weight: 600; text-decoration: none; }
        .form-footer a:hover { text-decoration: underline; }
    </style>

    <div style="text-align: center; margin-bottom: 2rem;">
        <h1 style="font-size: 1.875rem; margin-bottom: 0.5rem;">{{ __('Создать аккаунт') }}</h1>
        <p style="color: var(--pa-muted); font-size: 0.95rem;">{{ __('Зарегистрируйтесь, чтобы получить доступ к курсам и отслеживать прогресс.') }}</p>
    </div>

    @if ($errors->any())
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 0.75rem; padding: 1rem; margin-bottom: 1rem; color: #dc2626; font-size: 0.9rem;">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="auth-form">
        @csrf

        <div class="form-group">
            <label for="name" class="form-label">{{ __('Имя') }}</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-input" required autofocus>
            @error('name')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="email" class="form-label">{{ __('Email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-input" required>
            @error('email')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">{{ __('Пароль') }}</label>
            <input id="password" type="password" name="password" class="form-input" required>
            <div class="form-hint">{{ __('Минимум 8 символов, лучше использовать буквы и цифры.') }}</div>
            @error('password')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="form-label">{{ __('Подтвердите пароль') }}</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-input" required>
            @error('password_confirmation')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ __('Создать аккаунт') }}</button>
            <div class="form-footer">
                {{ __('Уже есть аккаунт?') }} <a href="{{ route('login') }}">{{ __('Войти') }}</a>
            </div>
        </div>
    </form>
</x-guest-layout>
