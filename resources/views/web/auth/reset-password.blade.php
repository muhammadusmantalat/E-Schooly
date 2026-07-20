@extends('web.layouts.auth')

@section('body_class', 'login-page recovery-page reset-password-page')
@section('title', __('auth.reset_password.form_title') . ' — ' . __('common.app_name'))

@section('auth-sidebar')
    @include('web.partials.auth.reset-password-sidebar')
@endsection

@section('content')
    @php
        $accountEmail = old('email', $email);
        $roleLabel = $guard === 'teacher' ? __('auth.login.teacher') : __('auth.login.school_admin');
    @endphp

    <div class="recovery-panel reset-panel login-reveal" data-animate="fade-up" data-delay="80">
        @include('web.partials.auth.recovery-stepper', ['currentStep' => 3])

        <div class="login-panel__icon login-panel__icon--verified">
            <i class="fa-solid fa-shield-halved"></i>
        </div>

        <h2 class="login-panel__title">{{ __('auth.reset_password.form_title') }}</h2>
        <p class="login-panel__subtitle">{{ __('auth.reset_password.verified_subtitle') }}</p>

        <div class="reset-verified">
            <span class="reset-verified__avatar">
                <i class="fa-solid fa-user"></i>
            </span>
            <div class="reset-verified__info">
                <span class="reset-verified__label">{{ __('auth.reset_password.verified_account') }}</span>
                <strong>{{ $accountEmail }}</strong>
            </div>
            <span class="reset-verified__badge">{{ $roleLabel }}</span>
        </div>

        @if ($errors->any())
            <div class="login-alert login-alert--error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.update', $guard) }}" class="login-form recovery-form reset-form">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $accountEmail }}">

            <div class="login-field">
                <div class="login-field__label-row">
                    <label for="password">{{ __('auth.reset_password.password') }}</label>
                    <span class="reset-field-meta">{{ __('auth.reset_password.required') }}</span>
                </div>
                <div class="login-field__wrap">
                    <i class="fa-solid fa-lock login-field__icon"></i>
                    <input type="password"
                           name="password"
                           id="password"
                           class="login-field__input @error('password') is-invalid @enderror"
                           data-password-strength
                           placeholder="••••••••"
                           required>
                    <button type="button" class="login-field__toggle" data-password-toggle aria-label="{{ __('auth.login.show_password') }}">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                <div class="password-strength reset-strength">
                    <div class="reset-strength__row">
                        <div class="password-strength__bar">
                            <span class="password-strength__segment"></span>
                            <span class="password-strength__segment"></span>
                            <span class="password-strength__segment"></span>
                            <span class="password-strength__segment"></span>
                        </div>
                        <span class="password-strength__label reset-strength__label">{{ __('auth.reset_password.strength_empty') }}</span>
                    </div>
                </div>
                @error('password')
                    <span class="login-field__error">{{ $message }}</span>
                @enderror
            </div>

            <div class="login-field">
                <div class="login-field__label-row">
                    <label for="password_confirmation">{{ __('auth.reset_password.password_confirmation') }}</label>
                    <span class="reset-field-meta reset-field-meta--match" id="confirmMatchMeta">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ __('auth.reset_password.matches') }}
                    </span>
                </div>
                <div class="login-field__wrap">
                    <i class="fa-solid fa-lock login-field__icon"></i>
                    <input type="password"
                           name="password_confirmation"
                           id="password_confirmation"
                           class="login-field__input"
                           data-password-confirm
                           placeholder="••••••••"
                           required>
                    <span class="reset-field-match-icon" id="confirmMatchIcon" aria-hidden="true">
                        <i class="fa-solid fa-circle-check"></i>
                    </span>
                    <button type="button" class="login-field__toggle" data-password-toggle aria-label="{{ __('auth.login.show_password') }}">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="reset-validation">
                <ul class="reset-validation__grid">
                    <li class="reset-validation__item" data-check="length">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ __('auth.reset_password.check_length') }}
                    </li>
                    <li class="reset-validation__item" data-check="uppercase">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ __('auth.reset_password.check_uppercase') }}
                    </li>
                    <li class="reset-validation__item" data-check="number">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ __('auth.reset_password.check_number') }}
                    </li>
                    <li class="reset-validation__item" data-check="symbol">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ __('auth.reset_password.check_symbol') }}
                    </li>
                </ul>
            </div>

            <button type="submit" class="btn login-submit btn-magnetic">
                <span class="btn-shimmer"></span>
                <i class="fa-solid fa-rotate-right"></i>
                {{ __('auth.reset_password.submit') }}
            </button>
        </form>

        <p class="reset-redirect-note">
            <i class="fa-regular fa-clock"></i>
            {{ __('auth.reset_password.redirect_note') }}
        </p>
    </div>
@endsection

@push('scripts')
<script>
    (function ($) {
        var shortLabels = {
            weak: @json(__('auth.reset_password.strength_weak')),
            fair: @json(__('auth.reset_password.strength_fair')),
            good: @json(__('auth.reset_password.strength_good')),
            strong: @json(__('auth.reset_password.strength_strong'))
        };
        var emptyLabel = @json(__('auth.reset_password.strength_empty'));

        function runChecks(password) {
            return {
                length: password.length >= 8,
                uppercase: /[A-Z]/.test(password),
                number: /\d/.test(password),
                symbol: /[^a-zA-Z0-9]/.test(password)
            };
        }

        function updateValidation(password) {
            $.each(runChecks(password), function (key, passed) {
                var $item = $('.reset-validation__item[data-check="' + key + '"]');
                $item.toggleClass('is-pass', passed);
                $item.toggleClass('is-fail', !passed && password.length > 0);
            });
        }

        function updateStrengthLabel() {
            var $input = $('#password');
            var $label = $input.closest('.login-field').find('.password-strength__label');
            var password = $input.val();

            if (!password) {
                $label.text(emptyLabel);
                return;
            }

            var level = 'weak';
            if ($label.hasClass('is-fair')) level = 'fair';
            if ($label.hasClass('is-good')) level = 'good';
            if ($label.hasClass('is-strong')) level = 'strong';
            $label.text(shortLabels[level] || shortLabels.weak);
        }

        function updateConfirmMatch() {
            var password = $('#password').val();
            var confirm = $('#password_confirmation').val();
            var matched = confirm.length > 0 && password === confirm;
            $('#confirmMatchMeta, #confirmMatchIcon').toggleClass('is-visible', matched);
        }

        $(document).on('input', '#password', function () {
            updateValidation($(this).val());
            setTimeout(updateStrengthLabel, 10);
            updateConfirmMatch();
        });

        $(document).on('input', '#password_confirmation', updateConfirmMatch);
    })(jQuery);
</script>
@endpush
