@php
    $currentLocale = app()->getLocale();
    // $locales = ['en', 'ur', 'fa'];
    $locales = ['en', 'fa'];
    $planLabel = $currentPlan ?? __('school.subscription.plan');
@endphp

<header class="app-header app-header--dashboard">
    <div class="dash-header__group dash-header__group--left">
        @if (empty($hideSidebar))
            <button type="button" class="sidebar-toggle dash-header__toggle d-lg-none" id="sidebarToggle" aria-label="{{ __('common.buttons.menu') }}">
                <i class="fa-solid fa-bars"></i>
            </button>
        @endif

        <a href="{{ route('school.dashboard') }}" class="dash-header__brand">
            eSchool
        </a>

        <span class="dash-header__plan">
            <i class="fa-solid fa-crown" aria-hidden="true"></i>
            {{ $planLabel }}
        </span>

        @if (!empty($branch))
            <span class="dash-header__plan dash-header__plan--branch">{{ $branch->name }}</span>
        @endif

        <div class="dropdown">
            <button class="dash-header__year dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa-regular fa-calendar"></i>
                <span>{{ $currentAcademicYear ?? __('school.header.academic_year') }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                @forelse ($academicYears as $year)
                    <li>
                        <span class="dropdown-item {{ ($currentAcademicYear ?? null) === $year ? 'active' : '' }}">
                            {{ $year }}
                        </span>
                    </li>
                @empty
                    <li><span class="dropdown-item-text text-muted">{{ __('school.sessions.no_sessions') }}</span></li>
                @endforelse
            </ul>
        </div>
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
        <a href="{{ route('school.chat.index') }}" class="dash-header__ai">
            <i class="fa-solid fa-wand-magic-sparkles"></i>
            <span>{{ __('common.header.ai_chat') }}</span>
        </a>

        <button type="button" class="dash-header__icon" title="{{ __('common.header.country') }}">
            <span class="dash-header__flag" aria-hidden="true"></span>
        </button>

        <a href="{{ route('school.chat.index') }}" class="dash-header__icon" title="{{ __('school.menu.chat') }}">
            <i class="fa-regular fa-comment"></i>
        </a>

        <div class="dropdown">
            <button class="dash-header__icon" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="{{ __('common.header.notifications') }}">
                <i class="fa-regular fa-bell"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end notification-dropdown">
                <li class="dropdown-header">{{ __('common.header.notifications') }}</li>
                <li><hr class="dropdown-divider"></li>
                <li><span class="dropdown-item-text text-muted">{{ __('common.header.no_notifications') }}</span></li>
            </ul>
        </div>

        <div class="dropdown">
            <button class="dash-header__icon" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="{{ __('common.header.profile') }}">
                <i class="fa-regular fa-user"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                @schoolOwner
                    <li>
                        <a class="dropdown-item" href="{{ route('school.settings.index') }}">
                            <i class="fa-solid fa-user me-2"></i>{{ __('common.header.profile') }}
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('school.settings.index') }}">
                            <i class="fa-solid fa-gear me-2"></i>{{ __('common.header.settings') }}
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                @endschoolOwner
                <li>
                    <form action="{{ route('school.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fa-solid fa-right-from-bracket me-2"></i>{{ __('common.buttons.logout') }}
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
