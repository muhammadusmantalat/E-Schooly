@extends('web.layouts.auth')

@section('body_class', 'login-page')
@section('title', __('admin.login.title') . ' — ' . __('common.app_name'))

@section('auth-sidebar')
    @include('web.partials.auth.login-sidebar')
@endsection

@section('content')
    <div class="login-panel login-reveal" data-animate="fade-up" data-delay="120">
        <div class="login-panel__icon">
            <i class="fa-solid fa-shield-halved"></i>
        </div>

        <h2 class="login-panel__title">{{ __('admin.login.title') }}</h2>
        <p class="login-panel__subtitle">{{ __('admin.login.subtitle') }}</p>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="login-form">
            @csrf

            <div class="login-field">
                <label for="email">{{ __('auth.login.email') }}</label>
                <div class="login-field__wrap">
                    <i class="fa-solid fa-envelope login-field__icon"></i>
                    <input type="email"
                           name="email"
                           id="email"
                           class="login-field__input @error('email') is-invalid @enderror"
                           placeholder="{{ __('admin.login.email_placeholder') }}"
                           value="{{ old('email') }}"
                           required
                           autofocus>
                </div>
            </div>

            <div class="login-field">
                <label for="password">{{ __('auth.login.password') }}</label>
                <div class="login-field__wrap">
                    <i class="fa-solid fa-lock login-field__icon"></i>
                    <input type="password"
                           name="password"
                           id="password"
                           class="login-field__input @error('password') is-invalid @enderror"
                           placeholder="••••••••"
                           required>
                </div>
            </div>

            <div class="login-form__meta d-flex justify-content-between align-items-center mb-4">
                <label class="login-remember">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>{{ __('auth.login.remember_me') }}</span>
                </label>
                <a href="{{ route('password.request', 'admin') }}" class="login-forgot">{{ __('auth.login.forgot_password') }}</a>
            </div>

            <button type="submit" class="btn btn-navy w-100 login-submit">
                {{ __('auth.login.submit') }}
            </button>
        </form>
    </div>
@endsection
