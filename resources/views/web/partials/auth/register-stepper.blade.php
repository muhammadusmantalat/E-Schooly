@php
    $currentStep = $currentStep ?? 1;
    $allCompleted = $allCompleted ?? false;
@endphp

<div class="register-stepper register-stepper--checkout stepper" data-current-step="{{ $currentStep }}">
    <div class="stepper__step {{ $allCompleted || $currentStep > 1 ? 'is-completed' : ($currentStep === 1 ? 'is-active' : '') }}">
        <div class="stepper__circle">
            @if ($allCompleted || $currentStep > 1)
                <i class="fa-solid fa-check"></i>
            @else
                1
            @endif
        </div>
        <div class="stepper__label">{{ __('auth.register.step_account') }}</div>
    </div>
    <div class="stepper__connector {{ $allCompleted || $currentStep > 1 ? 'is-completed' : '' }}"></div>
    <div class="stepper__step {{ $allCompleted || $currentStep > 2 ? 'is-completed' : ($currentStep === 2 ? 'is-active' : '') }}">
        <div class="stepper__circle">
            @if ($allCompleted || $currentStep > 2)
                <i class="fa-solid fa-check"></i>
            @else
                2
            @endif
        </div>
        <div class="stepper__label">{{ __('auth.register.step_country') }}</div>
    </div>
    <div class="stepper__connector {{ $allCompleted || $currentStep > 2 ? 'is-completed' : '' }}"></div>
    <div class="stepper__step {{ $allCompleted ? 'is-completed' : ($currentStep === 3 ? 'is-active' : '') }}">
        <div class="stepper__circle">
            @if ($allCompleted)
                <i class="fa-solid fa-check"></i>
            @else
                3
            @endif
        </div>
        <div class="stepper__label">{{ __('auth.register.step_payment') }}</div>
    </div>
</div>
