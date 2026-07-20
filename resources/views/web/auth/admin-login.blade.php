@extends('web.layouts.auth')

@section('body_class', 'login-page')
@section('title', __('auth.login.admin_title') . ' — ' . __('common.app_name'))

@section('auth-sidebar')
    @include('web.partials.auth.login-sidebar')
@endsection

@section('content')
    <div class="login-panel login-reveal" data-animate="fade-up" data-delay="120">
        <div class="login-panel__icon">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>

        <h2 class="login-panel__title">{{ __('auth.login.title') }}</h2>
        <p class="login-panel__subtitle">{{ __('auth.login.subtitle_panel') }}</p>

        @if (session('status'))
            <div class="login-alert login-alert--success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="login-alert login-alert--error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="login-form">
            @csrf

            <div class="login-role">
                <span class="login-role__label">{{ __('auth.login.signing_in_as') }}</span>
                <div class="login-role__toggle">
                    <a href="{{ route('admin.login') }}" class="login-role__btn is-active">
                        <i class="fa-solid fa-shield-halved"></i>
                        {{ __('auth.login.school_admin') }}
                    </a>
                    <a href="{{ route('teacher.login') }}" class="login-role__btn">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        {{ __('auth.login.teacher') }}
                    </a>
                </div>
            </div>

            <div class="login-field">
                <label for="email">{{ __('auth.login.email') }}</label>
                <div class="login-field__wrap">
                    <i class="fa-solid fa-envelope login-field__icon"></i>
                    <input type="email"
                           name="email"
                           id="email"
                           class="login-field__input @error('email') is-invalid @enderror"
                           placeholder="{{ __('auth.login.email_placeholder_admin') }}"
                           value="{{ old('email') }}"
                           required>
                </div>
                @error('email')
                    <span class="login-field__error">{{ $message }}</span>
                @enderror
            </div>

            <div class="login-field">
                <div class="login-field__label-row">
                    <label for="password">{{ __('auth.login.password') }}</label>
                    <a href="{{ route('password.request', 'admin') }}" class="login-field__link">
                        {{ __('auth.login.forgot_password') }}
                    </a>
                </div>
                <div class="login-field__wrap">
                    <i class="fa-solid fa-lock login-field__icon"></i>
                    <input type="password"
                           name="password"
                           id="password"
                           class="login-field__input @error('password') is-invalid @enderror"
                           placeholder="••••••••"
                           required>
                    <button type="button" class="login-field__toggle" data-password-toggle aria-label="{{ __('auth.login.show_password') }}">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                @error('password')
                    <span class="login-field__error">{{ $message }}</span>
                @enderror
            </div>

            <div class="login-form__meta">
                <label class="login-check">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>{{ __('auth.login.remember_me') }}</span>
                </label>
                <span class="login-secure">
                    <i class="fa-solid fa-shield-halved"></i>
                    {{ __('auth.login.secure_ssl') }}
                </span>
            </div>

            <button type="submit" class="btn login-submit btn-magnetic">
                <span class="btn-shimmer"></span>
                <i class="fa-solid fa-right-to-bracket"></i>
                {{ __('auth.login.sign_in_dashboard') }}
            </button>

            <div class="login-divider"><span>{{ __('auth.login.or') }}</span></div>

            <button type="button" class="btn login-google">
                <i class="fa-brands fa-google"></i>
                {{ __('auth.login.continue_google') }}
            </button>
        </form>

        <div class="login-support">
            <p>{{ __('auth.login.support_text') }}</p>
            <span><i class="fa-regular fa-clock"></i>{{ __('auth.login.support_contact') }}</span>
        </div>
    </div>
@endsection
