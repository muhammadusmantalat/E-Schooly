<div class="register-sidebar__inner register-sidebar__inner--checkout">
    <div class="register-checkout-brand register-reveal" data-animate="fade-up" data-delay="0">
        <div class="register-sidebar__logo">
            <span class="register-sidebar__logo-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </span>
            <span class="register-sidebar__logo-text">{{ __('common.app_name') }}</span>
        </div>

        <h1 class="register-sidebar__title">{{ __('auth.sidebar_payment.title') }}</h1>
        <p class="register-sidebar__tagline">{{ __('auth.sidebar_payment.tagline') }}</p>
    </div>

    <div class="register-checkout-shield register-reveal" data-animate="fade-up" data-delay="200">
        <div class="register-checkout-shield__icon">
            <i class="fa-solid fa-shield-halved"></i>
            <span class="register-checkout-shield__check"><i class="fa-solid fa-check"></i></span>
        </div>
        <strong>{{ __('auth.sidebar_payment.shield_title') }}</strong>
        <p>{{ __('auth.sidebar_payment.shield_desc') }}</p>
    </div>
</div>
