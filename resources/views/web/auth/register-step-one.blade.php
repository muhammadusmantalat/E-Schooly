@extends('web.layouts.auth')

@section('body_class', 'register-page')
@section('title', __('auth.register.title') . ' — ' . __('common.app_name'))

@section('auth-sidebar')
    @include('web.partials.auth.register-sidebar')
@endsection

@section('content')
    @include('web.partials.auth.register-stepper', ['currentStep' => 1])

    <div class="register-form-card register-form-enter">
        <h2 class="register-form-card__title">{{ __('auth.register.create_account_title') }}</h2>
        <p class="register-form-card__subtitle">{{ __('auth.register.create_account_subtitle') }}</p>

        @if ($errors->any())
            <div class="register-alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.step-one.store') }}" id="register-step-one-form" class="register-form">
            @csrf
            <input type="hidden" name="password_confirmation" id="password_confirmation_mirror" value="{{ old('password_confirmation') }}">

            <div class="register-field">
                <label for="name" class="register-field__label">{{ __('auth.register.full_name') }}</label>
                <div class="register-field__input-wrap">
                    <i class="fa-solid fa-user register-field__icon"></i>
                    <input type="text"
                           name="name"
                           id="name"
                           class="register-field__input @error('name') is-invalid @enderror"
                           placeholder="{{ __('auth.register.full_name_placeholder') }}"
                           value="{{ old('name') }}"
                           required>
                </div>
                @error('name')
                    <span class="register-field__error">{{ $message }}</span>
                @enderror
            </div>

            <div class="register-field">
                <label for="email" class="register-field__label">{{ __('auth.register.email') }}</label>
                <div class="register-field__input-wrap">
                    <i class="fa-solid fa-envelope register-field__icon"></i>
                    <input type="email"
                           name="email"
                           id="email"
                           class="register-field__input @error('email') is-invalid @enderror"
                           placeholder="{{ __('auth.register.email_placeholder') }}"
                           value="{{ old('email') }}"
                           required>
                </div>
                @error('email')
                    <span class="register-field__error">{{ $message }}</span>
                @enderror
            </div>

            <div class="register-field">
                <label for="password" class="register-field__label">{{ __('auth.register.password') }}</label>
                <div class="register-field__input-wrap">
                    <i class="fa-solid fa-lock register-field__icon"></i>
                    <input type="password"
                           name="password"
                           id="password"
                           class="register-field__input @error('password') is-invalid @enderror"
                           placeholder="••••••••"
                           required>
                    <button type="button" class="register-field__toggle" data-password-toggle aria-label="{{ __('auth.login.show_password') }}">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                @error('password')
                    <span class="register-field__error">{{ $message }}</span>
                @enderror
            </div>

            <div class="register-field">
                <label class="register-field__label">{{ __('auth.register.assigned_role') }}</label>
                <div class="register-role-field">
                    <div class="register-role-field__left">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>{{ __('auth.register.assigned_role') }}</span>
                    </div>
                    <span class="register-role-badge">
                        <i class="fa-solid fa-crown"></i>
                        {{ __('auth.register.school_owner') }}
                    </span>
                </div>
            </div>

            <button type="submit" class="btn btn-register-primary w-100 btn-magnetic">
                <span class="btn-shimmer"></span>
                {{ __('auth.register.continue') }}
                <i class="fa-solid fa-arrow-right ms-2 btn-arrow-slide"></i>
            </button>
        </form>

        <p class="register-form-card__footer">
            {{ __('auth.register.already_have_account') }}
            <a href="{{ route('admin.login') }}">{{ __('auth.register.login_link') }}</a>
        </p>
    </div>
@endsection

@section('auth_footer')
    <div class="register-security register-reveal" data-animate="fade-up" data-delay="600">
        <i class="fa-solid fa-lock"></i>
        <span>{{ __('auth.register.security_note') }}</span>
    </div>
@endsection

@push('scripts')
<script>
    (function ($) {
        $('#register-step-one-form').on('submit', function () {
            $('#password_confirmation_mirror').val($('#password').val());
        });
    })(jQuery);
</script>
@endpush
