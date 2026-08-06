@php
    $currentLocale = app()->getLocale();
    $locales = ['en', 'fa'];
    // $locales = ['en', 'ur', 'fa'];
    $adminUser = auth('admin')->user();
    $adminName = $adminUser?->name ?? 'Admin';
    $adminEmail = $adminUser?->email ?? '';
    $nameParts = preg_split('/\s+/', trim($adminName)) ?: [];
    $adminInitials = strtoupper(
        mb_substr($nameParts[0] ?? 'A', 0, 1).
        mb_substr($nameParts[1] ?? ($nameParts[0] ?? 'A'), 0, 1)
    );
@endphp

<header class="app-header app-header--dashboard">
    <div class="dash-header__group dash-header__group--left">
        <button type="button" class="sidebar-toggle dash-header__toggle d-lg-none" id="sidebarToggle" aria-label="{{ __('common.buttons.menu') }}">
            <i class="fa-solid fa-bars"></i>
        </button>

        <a href="{{ route('admin.dashboard') }}" class="dash-header__brand">
            eSchool Admin
        </a>

        <span class="dash-header__plan">
            <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
            {{ __('admin.panel.subtitle') }}
        </span>
    </div>

    <div class="dash-header__group dash-header__group--center">
        <div class="lang-toggle lang-toggle--dashboard">
            @foreach ($locales as $locale)
                <a href="{{ route('locale.switch', $locale) }}"
                   class="lang-toggle__btn {{ $currentLocale === $locale ? 'active' : '' }}"
                   data-locale="{{ $locale }}">
                    {{ __('common.header.languages.' . $locale) }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="dash-header__group dash-header__group--right">
        <a href="{{ route('home') }}" class="dash-header__ai" target="_blank" rel="noopener">
            <i class="fa-solid fa-globe"></i>
            <span>Website</span>
        </a>

        <div class="dropdown admin-profile-dropdown">
            <button class="admin-profile-trigger"
                    type="button"
                    data-bs-toggle="dropdown"
                    data-bs-auto-close="outside"
                    aria-expanded="false"
                    title="{{ __('common.header.profile') }}">
                <span class="admin-profile-trigger__avatar" aria-hidden="true">{{ $adminInitials }}</span>
                <span class="admin-profile-trigger__meta d-none d-md-flex">
                    <span class="admin-profile-trigger__name">{{ $adminName }}</span>
                    <span class="admin-profile-trigger__role">{{ __('admin.panel.subtitle') }}</span>
                </span>
                <i class="fa-solid fa-chevron-down admin-profile-trigger__chevron d-none d-md-inline"></i>
            </button>

            <div class="dropdown-menu dropdown-menu-end admin-profile-menu">
                <div class="admin-profile-menu__head">
                    <span class="admin-profile-menu__avatar">{{ $adminInitials }}</span>
                    <div class="admin-profile-menu__info">
                        <strong class="admin-profile-menu__name">{{ $adminName }}</strong>
                        <span class="admin-profile-menu__email">{{ $adminEmail }}</span>
                        <span class="admin-profile-menu__badge">
                            <i class="fa-solid fa-shield-halved"></i>
                            {{ __('admin.panel.subtitle') }}
                        </span>
                    </div>
                </div>

                <div class="admin-profile-menu__body">
                    <a href="{{ route('admin.dashboard') }}" class="admin-profile-menu__link">
                        <i class="fa-solid fa-gauge-high"></i>
                        <span>{{ __('admin.menu.dashboard') }}</span>
                    </a>
                    <a href="{{ route('home') }}" class="admin-profile-menu__link" target="_blank" rel="noopener">
                        <i class="fa-solid fa-globe"></i>
                        <span>View Website</span>
                    </a>
                </div>

                <div class="admin-profile-menu__foot">
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="admin-profile-menu__logout">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>{{ __('common.buttons.logout') }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
