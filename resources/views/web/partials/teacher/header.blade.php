@php
    $breadcrumb = $breadcrumb ?? [];
    $pageTitle = $pageTitle ?? '';
    $currentPlan = $currentPlan ?? __('school.subscription.plan');
    $academicYears = $academicYears ?? [];
    $currentAcademicYear = $currentAcademicYear ?? null;
    $currentLocale = app()->getLocale();
    $locales = ['en', 'ur', 'fa'];
@endphp

<header class="admin-header border-bottom border-secondary-subtle px-3 px-lg-4 py-3">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="header-left flex-grow-1 min-w-0">
            @include('web.components.breadcrumb', ['items' => $breadcrumb])

            @if ($pageTitle)
                <h1 class="page-title h5 mb-0 mt-2 text-white">{{ $pageTitle }}</h1>
            @endif
        </div>

        <div class="header-right d-flex flex-wrap align-items-center gap-2 gap-lg-3">
            <span class="badge plan-badge bg-primary-subtle text-primary-emphasis rounded-pill px-3 py-2">
                <i class="fa-solid fa-crown me-1"></i>{{ $currentPlan }}
            </span>

            <div class="dropdown">
                <button class="btn btn-dark-subtle btn-sm dropdown-toggle d-flex align-items-center gap-2"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span>{{ $currentAcademicYear ?? __('teacher.menu.academic_year') }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    @forelse ($academicYears as $year)
                        <li>
                            <a class="dropdown-item {{ ($currentAcademicYear ?? null) === $year ? 'active' : '' }}" href="#">
                                {{ $year }}
                            </a>
                        </li>
                    @empty
                        <li>
                            <span class="dropdown-item-text text-muted">{{ __('teacher.academic_year.current_session') }}</span>
                        </li>
                    @endforelse
                </ul>
            </div>

            <div class="dropdown">
                <button class="btn btn-dark-subtle btn-sm dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        title="{{ __('common.header.language') }}">
                    {{ __('common.header.languages.' . $currentLocale) }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    @foreach ($locales as $locale)
                        <li>
                            <a class="dropdown-item {{ $currentLocale === $locale ? 'active' : '' }}"
                               href="{{ route('locale.switch', $locale) }}">
                                {{ __('common.header.languages.' . $locale) }}
                                <span class="text-muted ms-1">— {{ __('common.header.language_names.' . $locale) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <button type="button" class="btn btn-dark-subtle btn-sm" title="{{ __('public.pricing.ai_assistant') }}">
                <i class="fa-solid fa-robot me-1"></i>
                <span class="d-none d-xl-inline">{{ __('public.pricing.ai_assistant') }}</span>
            </button>

            <button type="button" class="btn btn-dark-subtle btn-sm" title="{{ __('common.header.language') }}">
                <i class="fa-solid fa-flag"></i>
            </button>

            <button type="button" class="btn btn-dark-subtle btn-sm position-relative" title="{{ __('school.menu.chat') }}">
                <i class="fa-solid fa-envelope"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">0</span>
            </button>

            <div class="dropdown">
                <button class="btn btn-dark-subtle btn-sm position-relative"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        title="{{ __('common.header.notifications') }}">
                    <i class="fa-solid fa-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">0</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end notification-dropdown">
                    <li class="dropdown-header">{{ __('common.header.notifications') }}</li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <span class="dropdown-item-text text-muted">{{ __('common.header.no_notifications') }}</span>
                    </li>
                </ul>
            </div>

            <div class="dropdown">
                <button class="btn btn-link text-white p-0 border-0 dropdown-toggle-no-caret"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <img src="{{ $userAvatar ?? asset('web/images/avatar-default.png') }}"
                         alt="{{ __('common.header.profile') }}"
                         class="header-avatar rounded-circle"
                         width="36"
                         height="36">
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <span class="dropdown-item-text fw-semibold">{{ __('common.header.profile') }}</span>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('teacher.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fa-solid fa-right-from-bracket me-2"></i>{{ __('teacher.menu.logout') }}
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>
