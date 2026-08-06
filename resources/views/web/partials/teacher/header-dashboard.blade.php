@php
    $currentLocale = app()->getLocale();
    // $locales = ['en', 'ur', 'fa'];
    $locales = ['en', 'fa'];
@endphp

<header class="app-header app-header--dashboard">
    <div class="dash-header__group dash-header__group--left">
        <button type="button" class="sidebar-toggle dash-header__toggle d-lg-none" id="sidebarToggle" aria-label="{{ __('common.buttons.menu') }}">
            <i class="fa-solid fa-bars"></i>
        </button>

        <a href="{{ route('teacher.dashboard') }}" class="dash-header__brand">eSchool</a>

        <div class="dropdown">
            <button class="dash-header__year dropdown-toggle" type="button" data-bs-toggle="dropdown" data-bs-auto-close="true" aria-expanded="false">
                <i class="fa-regular fa-calendar"></i>
                <span>{{ $currentAcademicYear ?? __('teacher.menu.academic_year') }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                @foreach ($academicYears ?? [] as $year)
                    <li>
                        <span class="dropdown-item {{ ($currentAcademicYear ?? null) === $year ? 'active' : '' }}">{{ $year }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="dash-header__group dash-header__group--center">
        <div class="lang-toggle lang-toggle--dashboard">
            @foreach ($locales as $locale)
                <a href="{{ route('locale.switch', $locale) }}"
                   class="lang-toggle__btn {{ $currentLocale === $locale ? 'active' : '' }}">
                    {{ __('common.header.languages.' . $locale) }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="dash-header__group dash-header__group--right">
        <a href="{{ route('teacher.chat.ai') }}" class="dash-header__ai">
            <i class="fa-solid fa-wand-magic-sparkles"></i>
            <span>{{ __('common.header.ai_chat') }}</span>
        </a>

        <button type="button" class="dash-header__icon" title="{{ __('common.header.country') }}">
            <span class="dash-header__flag" aria-hidden="true"></span>
        </button>

        <div class="dropdown">
            <button class="dash-header__icon" type="button" data-bs-toggle="dropdown" data-bs-auto-close="true" aria-expanded="false" title="{{ __('common.header.notifications') }}">
                <i class="fa-regular fa-bell"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end notification-dropdown">
                <li class="dropdown-header">{{ __('common.header.notifications') }}</li>
                <li><hr class="dropdown-divider"></li>
                <li><span class="dropdown-item-text text-muted">{{ __('common.header.no_notifications') }}</span></li>
            </ul>
        </div>

        <div class="dropdown">
            <button class="dash-header__icon" type="button" data-bs-toggle="dropdown" data-bs-auto-close="true" aria-expanded="false" title="{{ __('common.header.profile') }}">
                <i class="fa-regular fa-user"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <span class="dropdown-item-text fw-semibold px-3 py-2">{{ $teacherUser->name ?? __('teacher.panel.teacher') }}</span>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="{{ route('teacher.id-card.index') }}">
                        <i class="fa-solid fa-user me-2"></i>{{ __('common.header.profile') }}
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('teacher.timetable.index') }}">
                        <i class="fa-solid fa-calendar-days me-2"></i>{{ __('teacher.menu.timetable') }}
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('teacher.logout') }}" method="POST">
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
