@php
    $currentStep = $currentStep ?? 1;
@endphp

<div class="recovery-stepper stepper" data-current-step="{{ $currentStep }}">
    <div class="stepper__step {{ $currentStep > 1 ? 'is-completed' : ($currentStep === 1 ? 'is-active' : '') }}">
        <div class="stepper__circle">
            <i class="fa-solid fa-check"></i>
        </div>
        <div class="stepper__label">{{ __('auth.forgot_password.step_enter_email') }}</div>
    </div>
    <div class="stepper__connector {{ $currentStep > 1 ? 'is-completed' : '' }}"></div>
    <div class="stepper__step {{ $currentStep > 2 ? 'is-completed' : ($currentStep === 2 ? 'is-active' : '') }}">
        <div class="stepper__circle">
            @if ($currentStep > 2)
                <i class="fa-solid fa-check"></i>
            @else
                2
            @endif
        </div>
        <div class="stepper__label">{{ __('auth.forgot_password.step_check_email') }}</div>
    </div>
    <div class="stepper__connector {{ $currentStep > 2 ? 'is-completed' : '' }}"></div>
    <div class="stepper__step {{ $currentStep === 3 ? 'is-active' : '' }}">
        <div class="stepper__circle">
            @if ($currentStep > 3)
                <i class="fa-solid fa-check"></i>
            @else
                3
            @endif
        </div>
        <div class="stepper__label">{{ __('auth.forgot_password.step_reset_password') }}</div>
    </div>
</div>
