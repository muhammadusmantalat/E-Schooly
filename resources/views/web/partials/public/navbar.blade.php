<nav class="landing-navbar navbar navbar-expand-lg sticky-top" id="landingNavbar">
    <div class="container">
        <a class="landing-brand navbar-brand" href="{{ route('home') }}">
            <span class="landing-brand__icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </span>
            <span class="landing-brand__text">{{ __('common.app_name') }}</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landingNavbarCollapse" aria-controls="landingNavbarCollapse" aria-expanded="false">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="landingNavbarCollapse">
            <ul class="navbar-nav mx-auto landing-nav">
                <li class="nav-item">
                    <a class="nav-link landing-nav__link {{ Route::is('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="fa-solid fa-house"></i>
                        {{ __('public.nav.home') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link landing-nav__link" href="{{ route('home') }}#features">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                        {{ __('public.nav.features') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link landing-nav__link {{ Route::is('pricing') ? 'active' : '' }}" href="{{ route('pricing') }}">
                        <i class="fa-solid fa-dollar-sign"></i>
                        {{ __('public.nav.pricing') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link landing-nav__link {{ Route::is('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                        <i class="fa-solid fa-envelope"></i>
                        {{ __('public.nav.contact') }}
                    </a>
                </li>
            </ul>

            <div class="landing-nav__actions">
                <a href="{{ route('school.login') }}" class="btn btn-landing-outline">{{ __('public.nav.login') }}</a>
                <a href="{{ route('register.step-one') }}" class="btn btn-landing-primary">{{ __('public.hero.cta_primary') }}</a>
            </div>
        </div>
    </div>
</nav>
