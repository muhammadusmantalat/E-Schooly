@extends('web.layouts.auth')

@section('body_class', 'login-page recovery-page')
@section('title', __('auth.forgot_password.title') . ' — ' . __('common.app_name'))

@section('auth-sidebar')
    @include('web.partials.auth.forgot-password-sidebar')
@endsection

@section('content')
    @php
        $emailSent = session('status');
        $currentStep = $emailSent ? 2 : 1;
    @endphp

    <div class="recovery-panel login-reveal" data-animate="fade-up" data-delay="80">
        <div class="recovery-topbar">
            <a href="{{ route("{$guard}.login") }}" class="recovery-topbar__back">
                <i class="fa-solid fa-arrow-left"></i>
                {{ __('auth.forgot_password.back_to_login') }}
            </a>
            <span class="recovery-topbar__step">
                {{ __('auth.forgot_password.step_of', ['current' => $currentStep, 'total' => 3]) }}
            </span>
        </div>

        <div class="login-panel__icon login-panel__icon--key">
            <i class="fa-solid fa-key"></i>
        </div>

        <h2 class="login-panel__title">{{ __('auth.forgot_password.form_title') }}</h2>
        <p class="login-panel__subtitle">{{ __('auth.forgot_password.form_subtitle') }}</p>

        @include('web.partials.auth.recovery-stepper', ['currentStep' => $currentStep])

        @if ($emailSent)
            <div class="recovery-alert recovery-alert--success">
                <i class="fa-solid fa-circle-check"></i>
                <div>
                    <strong>{{ __('auth.forgot_password.email_sent_title') }}</strong>
                    <p>{{ session('status') }}</p>
                </div>
            </div>

            <p class="recovery-check-email">{{ __('auth.forgot_password.check_inbox') }}</p>
        @else
            @if ($errors->any())
                <div class="login-alert login-alert--error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST"
                  action="{{ route('password.email', $guard) }}"
                  class="login-form recovery-form"
                  id="recoveryForm">
                @csrf

                <div class="login-field">
                    <label for="email">{{ __('auth.forgot_password.email') }}</label>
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
                    <span class="recovery-hint">
                        <i class="fa-solid fa-circle-info"></i>
                        {{ __('auth.forgot_password.email_hint') }}
                    </span>
                    @error('email')
                        <span class="login-field__error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="login-field">
                    <label for="role">{{ __('auth.forgot_password.i_am_a') }}</label>
                    <div class="login-field__wrap recovery-select-wrap">
                        <i class="fa-solid fa-user login-field__icon"></i>
                        <select name="role"
                                id="role"
                                class="login-field__input recovery-select @error('role') is-invalid @enderror"
                                required>
                            <option value="admin" {{ old('role', $guard) === 'admin' ? 'selected' : '' }}>
                                {{ __('auth.login.school_admin') }}
                            </option>
                            <option value="teacher" {{ old('role', $guard) === 'teacher' ? 'selected' : '' }}>
                                {{ __('auth.login.teacher') }}
                            </option>
                        </select>
                        <i class="fa-solid fa-chevron-down recovery-select__chevron"></i>
                    </div>
                    @error('role')
                        <span class="login-field__error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn login-submit btn-magnetic">
                    <span class="btn-shimmer"></span>
                    <i class="fa-solid fa-paper-plane"></i>
                    {{ __('auth.forgot_password.submit') }}
                </button>
            </form>
        @endif

        <div class="recovery-resend" @if(!$emailSent) style="display:none" @endif id="recoveryResend">
            <p>
                {{ __('auth.forgot_password.didnt_receive') }}
                <span id="resendTimer">{{ __('auth.forgot_password.resend_in', ['time' => '00:45']) }}</span>
            </p>
            <button type="button" class="recovery-resend__btn" id="resendBtn" disabled>
                {{ __('auth.forgot_password.resend_link') }}
            </button>
        </div>

        <div class="recovery-divider"></div>

        <p class="recovery-signin">
            {{ __('auth.forgot_password.remember_password') }}
            <a href="{{ route("{$guard}.login") }}">{{ __('auth.login.title') }}</a>
        </p>

        <div class="recovery-trust">
            <span><i class="fa-solid fa-shield-halved"></i>{{ __('auth.forgot_password.ssl_secured') }}</span>
            <span><i class="fa-solid fa-lock"></i>{{ __('auth.forgot_password.encryption') }}</span>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function ($) {
        var $form = $('#recoveryForm');
        var $role = $('#role');

        if ($role.length && $form.length) {
            $role.on('change', function () {
                var role = $(this).val();
                $form.attr('action', '/' + role + '/forgot-password');
            });
        }

        @if ($emailSent)
        var seconds = 45;
        var $timer = $('#resendTimer');
        var $btn = $('#resendBtn');
        var $resend = $('#recoveryResend');

        $resend.show();

        var interval = setInterval(function () {
            seconds--;
            var mm = String(Math.floor(seconds / 60)).padStart(2, '0');
            var ss = String(seconds % 60).padStart(2, '0');
            $timer.text('{{ __('auth.forgot_password.resend_in_prefix') }} ' + mm + ':' + ss);

            if (seconds <= 0) {
                clearInterval(interval);
                $timer.text('');
                $btn.prop('disabled', false);
            }
        }, 1000);

        $btn.on('click', function () {
            window.location.href = '{{ route('password.request', $guard) }}';
        });
        @endif
    })(jQuery);
</script>
@endpush
