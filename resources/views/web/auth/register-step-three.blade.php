@extends('web.layouts.auth')

@section('body_class', 'register-page register-page--payment')
@section('title', __('auth.register.step_payment') . ' — ' . __('common.app_name'))

@section('auth-sidebar')
    @include('web.partials.auth.register-sidebar-payment')
@endsection

@section('content')
    @php
        $paymentSuccess = session('payment_success', false);
        $selectedPlan = $plans->firstWhere('is_recommended', true) ?? $plans->first();
        $planPrice = 0;
        $cardholderName = session('register.name', 'Ayesha Khan');

        if ($selectedPlan) {
            $planPrice = $currency === 'PKR'
                ? ($selectedPlan->price_pkr ?? $selectedPlan->price_afn)
                : $selectedPlan->price_afn;
        }

        $periodMonths = $selectedPlan ? (int) max(1, round($selectedPlan->duration_days / 30)) : 0;
        $periodLabel = $selectedPlan
            ? ($selectedPlan->duration_days <= 31
                ? __('auth.register.plan_period_days', ['days' => $selectedPlan->duration_days])
                : __('auth.register.plan_period_months', ['months' => $periodMonths]))
            : '';

        $planFeatures = [
            'starter' => [
                __('public.pricing.features.students_100'),
                __('public.pricing.features.branches_3'),
                __('public.pricing.features.basic_reporting'),
            ],
            'professional' => [
                __('public.pricing.features.students_1000'),
                __('public.pricing.features.branches_10'),
                __('public.pricing.features.ai_assistant'),
                __('public.pricing.features.advanced_analytics'),
            ],
            'enterprise' => [
                __('public.pricing.features.students_unlimited'),
                __('public.pricing.features.branches_unlimited'),
                __('public.pricing.features.ai_assistant'),
                __('public.pricing.features.advanced_analytics'),
            ],
        ];

        $features = $selectedPlan ? ($planFeatures[$selectedPlan->slug] ?? []) : [];
    @endphp

    @include('web.partials.auth.register-stepper', [
        'currentStep' => 3,
        'allCompleted' => true,
    ])

    <div class="register-checkout">
        <div class="register-checkout__head register-reveal" data-animate="fade-up" data-delay="80">
            <h2>{{ __('auth.register.payment_title') }}</h2>
            <p>{{ __('auth.register.payment_subtitle_checkout') }}</p>
        </div>

        @if ($selectedPlan)
            <div class="register-selected-plan register-reveal" data-animate="fade-up" data-delay="140">
                <div class="register-selected-plan__label">{{ __('auth.register.selected_plan') }}</div>
                <div class="register-selected-plan__row">
                    <div class="register-selected-plan__name">
                        {{ $selectedPlan->name }} — {{ $periodLabel }}
                    </div>
                    <div class="register-selected-plan__price">
                        <strong>{{ $currency }} {{ number_format($planPrice) }}</strong>
                        <span>{{ __('auth.register.billed_once') }}</span>
                    </div>
                </div>
                <ul class="register-selected-plan__features">
                    @foreach ($features as $feature)
                        <li><i class="fa-solid fa-check"></i><span>{{ $feature }}</span></li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (! $paymentSuccess)
            <form method="POST" action="{{ route('register.complete') }}" class="register-stripe-card register-reveal" data-animate="fade-up" data-delay="200">
                @csrf

                <div class="register-stripe-card__head">
                    <div class="register-stripe-card__title">
                        <i class="fa-solid fa-credit-card"></i>
                        <span>{{ __('auth.register.stripe_secure_title') }}</span>
                    </div>
                    <span class="register-stripe-card__badge">
                        <i class="fa-brands fa-stripe"></i>
                        Stripe
                    </span>
                </div>

                <div class="register-stripe-field">
                    <label for="card_number">{{ __('auth.register.card_number') }}</label>
                    <div class="register-stripe-field__wrap">
                        <i class="fa-regular fa-credit-card register-stripe-field__icon"></i>
                        <input type="text"
                               id="card_number"
                               class="register-stripe-field__input"
                               value="4242 4242 4242 4242"
                               placeholder="4242 4242 4242 4242"
                               disabled>
                        <span class="register-stripe-field__brands">
                            <i class="fa-brands fa-cc-visa"></i>
                            <i class="fa-brands fa-cc-mastercard"></i>
                        </span>
                    </div>
                </div>

                <div class="register-stripe-field-row">
                    <div class="register-stripe-field">
                        <label for="card_expiry">{{ __('auth.register.card_expiry_label') }}</label>
                        <input type="text"
                               id="card_expiry"
                               class="register-stripe-field__input register-stripe-field__input--plain"
                               value="12 / 27"
                               placeholder="MM / YY"
                               disabled>
                    </div>
                    <div class="register-stripe-field">
                        <label for="card_cvc">{{ __('auth.register.card_cvc') }}</label>
                        <input type="text"
                               id="card_cvc"
                               class="register-stripe-field__input register-stripe-field__input--plain"
                               value="•••"
                               placeholder="CVC"
                               disabled>
                    </div>
                </div>

                <div class="register-stripe-field">
                    <label for="cardholder_name">{{ __('auth.register.cardholder_name') }}</label>
                    <input type="text"
                           id="cardholder_name"
                           class="register-stripe-field__input register-stripe-field__input--plain"
                           value="{{ $cardholderName }}"
                           disabled>
                </div>

                <div class="register-stripe-card__secure">
                    <i class="fa-solid fa-lock"></i>
                    <span>{{ __('auth.register.stripe_secured_note') }}</span>
                </div>

                <button type="submit" class="btn register-stripe-pay btn-magnetic">
                    <span class="btn-shimmer"></span>
                    <i class="fa-solid fa-lock"></i>
                    {{ __('auth.register.pay_securely_stripe') }}
                    <i class="fa-solid fa-lock"></i>
                </button>
            </form>
        @endif

        <div class="register-success-card register-reveal {{ $paymentSuccess ? 'is-visible register-success-card--highlight' : '' }}" data-animate="fade-up" data-delay="280">
            <div class="register-success-card__icon">
                <i class="fa-solid fa-check"></i>
            </div>
            <div class="register-success-card__content">
                <strong>{{ __('auth.register.payment_success_title') }}</strong>
                <p>{{ __('auth.register.payment_success_desc') }}</p>
            </div>
            <a href="{{ route('admin.login') }}" class="btn register-success-card__btn">
                {{ __('auth.register.go_to_dashboard') }}
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
@endsection
