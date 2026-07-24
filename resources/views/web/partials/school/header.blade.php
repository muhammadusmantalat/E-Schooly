@php
    $breadcrumb = $breadcrumb ?? [];
    $pageTitle = $pageTitle ?? '';
    $currentLocale = app()->getLocale();
    $locales = ['en', 'ur', 'fa'];
@endphp

<header class="app-header">
    <div class="app-header__left">
        <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="{{ __('common.buttons.menu') }}">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="app-header__meta">
            @include('web.components.breadcrumb', ['items' => $breadcrumb])

            @if ($pageTitle)
                <h1 class="page-header__title mb-0">{{ $pageTitle }}</h1>
            @endif
        </div>
    </div>

    <div class="app-header__right">
        <span class="header-badge header-badge--plan">
            <i class="fa-solid fa-crown"></i>
            {{ $currentPlan }}
        </span>

        <div class="dropdown">
            <button class="header-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa-solid fa-calendar-days"></i>
                <span>{{ $currentAcademicYear ?? __('school.settings.academic_sessions') }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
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

        <div class="lang-toggle">
            @foreach ($locales as $locale)
                <a href="{{ route('locale.switch', $locale) }}"
                   class="lang-toggle__btn {{ $currentLocale === $locale ? 'active' : '' }}"
                   data-locale="{{ $locale }}">
                    {{ __('common.header.languages.' . $locale) }}
                </a>
            @endforeach
        </div>

        <a href="{{ route('school.chat.index') }}" class="header-btn header-btn--ai">
            <i class="fa-solid fa-wand-magic-sparkles"></i>
            <span class="d-none d-xl-inline">{{ __('common.header.ai_chat') }}</span>
        </a>

        <button type="button" class="header-btn" title="{{ __('common.header.country') }}">
            <i class="fa-solid fa-flag"></i>
        </button>

        <a href="{{ route('school.chat.index') }}" class="header-btn" title="{{ __('school.menu.chat') }}">
            <i class="fa-solid fa-envelope"></i>
        </a>

        <div class="dropdown">
            <button class="header-btn position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="{{ __('common.header.notifications') }}">
                <i class="fa-solid fa-bell"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark notification-dropdown">
                <li class="dropdown-header">{{ __('common.header.notifications') }}</li>
                <li><hr class="dropdown-divider"></li>
                <li><span class="dropdown-item-text text-muted">{{ __('common.header.no_notifications') }}</span></li>
            </ul>
        </div>

        <div class="dropdown">
            <button class="header-avatar-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="header-avatar header-avatar--placeholder">
                    <i class="fa-solid fa-user"></i>
                </span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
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
