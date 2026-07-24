<div class="login-sidebar__inner">
    <div class="login-sidebar__top">
        <div class="login-sidebar__brand login-reveal" data-animate="fade-up" data-delay="0">
            <span class="login-sidebar__brand-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </span>
            <div>
                <strong>{{ __('common.app_name') }}</strong>
                <small>{{ __('auth.sidebar_login.tagline_brand') }}</small>
            </div>
        </div>

        <span class="login-sidebar__badge login-reveal" data-animate="fade-up" data-delay="80">
            <i class="fa-solid fa-lock"></i>
            {{ __('auth.sidebar_recovery.badge') }}
        </span>

        <h1 class="login-sidebar__title login-reveal" data-animate="fade-up" data-delay="140">
            {{ __('auth.sidebar_recovery.title') }}
        </h1>
        <p class="login-sidebar__desc login-reveal" data-animate="fade-up" data-delay="200">
            {{ __('auth.sidebar_recovery.description') }}
        </p>
    </div>

    <div class="login-sidebar__features">
        <div class="login-sidebar__feature login-reveal" data-animate="fade-up" data-delay="260">
            <span class="login-sidebar__feature-icon"><i class="fa-solid fa-shield-halved"></i></span>
            <div>
                <strong>{{ __('auth.sidebar_recovery.feature_one_title') }}</strong>
                <span>{{ __('auth.sidebar_recovery.feature_one_desc') }}</span>
            </div>
        </div>
        <div class="login-sidebar__feature login-reveal" data-animate="fade-up" data-delay="320">
            <span class="login-sidebar__feature-icon"><i class="fa-solid fa-envelope"></i></span>
            <div>
                <strong>{{ __('auth.sidebar_recovery.feature_two_title') }}</strong>
                <span>{{ __('auth.sidebar_recovery.feature_two_desc') }}</span>
            </div>
        </div>
        <div class="login-sidebar__feature login-reveal" data-animate="fade-up" data-delay="380">
            <span class="login-sidebar__feature-icon"><i class="fa-solid fa-clock"></i></span>
            <div>
                <strong>{{ __('auth.sidebar_recovery.feature_three_title') }}</strong>
                <span>{{ __('auth.sidebar_recovery.feature_three_desc') }}</span>
            </div>
        </div>
    </div>

    <div class="login-sidebar__footer login-reveal" data-animate="fade-up" data-delay="440">
        <span>{{ __('auth.sidebar_login.copyright') }}</span>
        <div class="login-sidebar__footer-links">
            <a href="{{ route('privacy') }}">{{ __('auth.sidebar_login.privacy') }}</a>
            <a href="{{ route('terms') }}">{{ __('auth.sidebar_login.terms') }}</a>
        </div>
    </div>
</div>
