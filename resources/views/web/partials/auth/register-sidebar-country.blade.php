<div class="register-sidebar__inner">
    <div class="auth-split__brand register-sidebar__brand">
        <div class="register-sidebar__logo">
            <span class="register-sidebar__logo-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </span>
            <span class="register-sidebar__logo-text">{{ __('common.app_name') }}</span>
        </div>

        <h1 class="register-sidebar__title register-reveal" data-animate="fade-up" data-delay="0">
            {{ __('auth.sidebar_country.title') }}
        </h1>
        <p class="register-sidebar__tagline register-reveal" data-animate="fade-up" data-delay="100">
            {{ __('auth.sidebar_country.tagline') }}
        </p>
    </div>

    <div class="auth-split__features register-sidebar__features">
        <div class="register-sidebar__feature register-reveal" data-animate="fade-up" data-delay="200">
            <span class="register-sidebar__feature-icon">
                <i class="fa-solid fa-tags"></i>
            </span>
            <div>
                <div class="register-sidebar__feature-title">{{ __('auth.sidebar_country.feature_one_title') }}</div>
                <div class="register-sidebar__feature-desc">{{ __('auth.sidebar_country.feature_one_desc') }}</div>
            </div>
        </div>

        <div class="register-sidebar__feature register-reveal" data-animate="fade-up" data-delay="280">
            <span class="register-sidebar__feature-icon">
                <i class="fa-solid fa-headset"></i>
            </span>
            <div>
                <div class="register-sidebar__feature-title">{{ __('auth.sidebar_country.feature_two_title') }}</div>
                <div class="register-sidebar__feature-desc">{{ __('auth.sidebar_country.feature_two_desc') }}</div>
            </div>
        </div>

        <div class="register-sidebar__feature register-reveal" data-animate="fade-up" data-delay="360">
            <span class="register-sidebar__feature-icon">
                <i class="fa-solid fa-shield-halved"></i>
            </span>
            <div>
                <div class="register-sidebar__feature-title">{{ __('auth.sidebar_country.feature_three_title') }}</div>
                <div class="register-sidebar__feature-desc">{{ __('auth.sidebar_country.feature_three_desc') }}</div>
            </div>
        </div>
    </div>

    <div class="register-sidebar__social register-reveal" data-animate="fade-up" data-delay="480">
        <div class="register-sidebar__avatars">
            <span>AK</span>
            <span>MS</span>
            <span>RF</span>
        </div>
        <p>{{ __('auth.sidebar_register.trusted_by') }}</p>
    </div>
</div>
