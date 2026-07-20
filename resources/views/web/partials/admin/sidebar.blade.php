@php
    $menuItems = [
        ['route' => 'admin.dashboard', 'label' => __('admin.menu.dashboard'), 'icon' => 'fa-gauge-high', 'pattern' => 'admin.dashboard*'],
        ['route' => 'admin.students.index', 'label' => __('admin.menu.students'), 'icon' => 'fa-user-graduate', 'pattern' => 'admin.students.*'],
        ['route' => 'admin.staff.index', 'label' => __('admin.menu.staff'), 'icon' => 'fa-users', 'pattern' => 'admin.staff.*'],
        ['route' => 'admin.classes.index', 'label' => __('admin.menu.classes'), 'icon' => 'fa-chalkboard', 'pattern' => 'admin.classes.*'],
        ['route' => 'admin.ledger.index', 'label' => __('admin.menu.ledger'), 'icon' => 'fa-book', 'pattern' => 'admin.ledger.*'],
        ['route' => 'admin.finance.index', 'label' => __('admin.menu.finance'), 'icon' => 'fa-chart-line', 'pattern' => 'admin.finance.*'],
        ['route' => 'admin.fees.index', 'label' => __('admin.menu.fees'), 'icon' => 'fa-wallet', 'pattern' => 'admin.fees.*'],
        ['route' => 'admin.reports.index', 'label' => __('admin.menu.reports'), 'icon' => 'fa-file-lines', 'pattern' => 'admin.reports.*'],
    ];

    $examsOpen = Route::is('admin.exams.*');
    $examItems = [
        ['route' => 'admin.exams.questions.index', 'label' => __('admin.exams.menu.questions'), 'pattern' => 'admin.exams.questions.*'],
        ['route' => 'admin.exams.question-bank.index', 'label' => __('admin.exams.menu.question_bank'), 'pattern' => 'admin.exams.question-bank.*'],
        ['route' => 'admin.exams.import.index', 'label' => __('admin.exams.menu.import'), 'pattern' => 'admin.exams.import.*'],
        ['route' => 'admin.exams.generator.index', 'label' => __('admin.exams.menu.generator'), 'pattern' => 'admin.exams.generator.*'],
        ['route' => 'admin.exams.online.index', 'label' => __('admin.exams.menu.online'), 'pattern' => 'admin.exams.online.*'],
        ['route' => 'admin.exams.internal.index', 'label' => __('admin.exams.menu.internal'), 'pattern' => 'admin.exams.internal.*'],
        ['route' => 'admin.exams.results.index', 'label' => __('admin.exams.menu.results'), 'pattern' => 'admin.exams.results.*'],
        ['route' => 'admin.exams.report.index', 'label' => __('admin.exams.menu.report'), 'pattern' => 'admin.exams.report.*'],
        ['route' => 'admin.exams.grading.index', 'label' => __('admin.exams.menu.grading'), 'pattern' => 'admin.exams.grading.*'],
    ];

    $timetableOpen = Route::is('admin.timetable.*');
    $timetableItems = [
        ['route' => 'admin.timetable.manage.index', 'label' => __('admin.timetable.menu.manage'), 'routes' => ['admin.timetable.manage.index', 'admin.timetable.edit']],
        ['route' => 'admin.timetable.create', 'label' => __('admin.timetable.menu.create'), 'routes' => ['admin.timetable.create']],
        ['route' => 'admin.timetable.daily.index', 'label' => __('admin.timetable.menu.daily'), 'routes' => ['admin.timetable.daily.index']],
        ['route' => 'admin.timetable.weekly.index', 'label' => __('admin.timetable.menu.weekly'), 'routes' => ['admin.timetable.weekly.index']],
        ['route' => 'admin.timetable.monthly.index', 'label' => __('admin.timetable.menu.monthly'), 'routes' => ['admin.timetable.monthly.index']],
        ['route' => 'admin.timetable.lesson-plans.index', 'label' => __('admin.timetable.menu.lesson_plans'), 'routes' => ['admin.timetable.lesson-plans.*']],
    ];

    $transportOpen = Route::is('admin.transport.*');
    $transportItems = [
        ['route' => 'admin.transport.vehicles.index', 'label' => __('admin.transport.menu.vehicles'), 'pattern' => 'admin.transport.vehicles.*'],
        ['route' => 'admin.transport.drivers.index', 'label' => __('admin.transport.menu.drivers'), 'pattern' => 'admin.transport.drivers.*'],
        ['route' => 'admin.transport.routes.index', 'label' => __('admin.transport.menu.routes'), 'pattern' => 'admin.transport.routes.*'],
        ['route' => 'admin.transport.destinations.index', 'label' => __('admin.transport.menu.destinations'), 'pattern' => 'admin.transport.destinations.*'],
        ['route' => 'admin.transport.allocations.index', 'label' => __('admin.transport.menu.allocations'), 'pattern' => 'admin.transport.allocations.*'],
        ['route' => 'admin.transport.settings.index', 'label' => __('admin.transport.menu.settings'), 'pattern' => 'admin.transport.settings.*'],
        ['route' => 'admin.transport.tracking.index', 'label' => __('admin.transport.menu.tracking'), 'pattern' => 'admin.transport.tracking.*'],
    ];

    $menuItemsAfter = [
        ['route' => 'admin.chat.index', 'label' => __('admin.menu.chat'), 'icon' => 'fa-comments', 'pattern' => 'admin.chat.*'],
        ['route' => 'admin.announcements.index', 'label' => __('admin.menu.announcements'), 'icon' => 'fa-bullhorn', 'pattern' => 'admin.announcements.*'],
        ['route' => 'admin.todos.index', 'label' => __('admin.menu.todos'), 'icon' => 'fa-list-check', 'pattern' => 'admin.todos.*'],
        ['route' => 'admin.student-ids.index', 'label' => __('admin.menu.students_id'), 'icon' => 'fa-id-card', 'pattern' => 'admin.student-ids.*'],
        ['route' => 'admin.staff-ids.index', 'label' => __('admin.menu.staff_id'), 'icon' => 'fa-id-badge', 'pattern' => 'admin.staff-ids.*'],
        ['route' => 'admin.syllabus.index', 'label' => __('admin.menu.syllabus'), 'icon' => 'fa-book-open', 'pattern' => 'admin.syllabus.*'],
        ['route' => 'admin.digital-library.index', 'label' => __('admin.menu.digital_library'), 'icon' => 'fa-book-atlas', 'pattern' => 'admin.digital-library.*'],
        ['route' => 'admin.settings.index', 'label' => __('admin.menu.settings'), 'icon' => 'fa-gear', 'pattern' => 'admin.settings.*'],
    ];
@endphp

<aside class="sidebar" id="adminSidebar">
    <div class="sidebar__brand">
        <span class="sidebar__logo d-inline-flex align-items-center justify-content-center">
            <i class="fa-solid fa-graduation-cap"></i>
        </span>
        <div>
            <div class="sidebar__brand-text">{{ __('common.app_name') }}</div>
            <div class="sidebar__brand-sub">{{ __('admin.panel.subtitle') }}</div>
        </div>
    </div>

    <nav class="sidebar__nav">
        @foreach ($menuItems as $item)
            <a href="{{ route($item['route']) }}"
               class="sidebar__link {{ Route::is($item['pattern']) ? 'active' : '' }}">
                <i class="fa-solid {{ $item['icon'] }} sidebar__icon"></i>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach

        <div class="sidebar__group {{ $examsOpen ? 'is-open' : '' }}">
            <button type="button" class="sidebar__link sidebar__group-toggle {{ $examsOpen ? 'active' : '' }}" id="examsMenuToggle" aria-expanded="{{ $examsOpen ? 'true' : 'false' }}">
                <i class="fa-solid fa-file-pen sidebar__icon"></i>
                <span>{{ __('admin.exams.menu_title') }}</span>
                <i class="fa-solid fa-chevron-down sidebar__group-chevron"></i>
            </button>
            <div class="sidebar__subnav" id="examsSubnav">
                @foreach ($examItems as $sub)
                    <a href="{{ route($sub['route']) }}"
                       class="sidebar__sublink {{ Route::is($sub['pattern']) ? 'active' : '' }}">
                        {{ $sub['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="sidebar__group {{ $timetableOpen ? 'is-open' : '' }}">
            <button type="button" class="sidebar__link sidebar__group-toggle {{ $timetableOpen ? 'active' : '' }}" id="timetableMenuToggle" aria-expanded="{{ $timetableOpen ? 'true' : 'false' }}">
                <i class="fa-solid fa-calendar-days sidebar__icon"></i>
                <span>{{ __('admin.timetable.menu_title') }}</span>
                <i class="fa-solid fa-chevron-down sidebar__group-chevron"></i>
            </button>
            <div class="sidebar__subnav" id="timetableSubnav">
                @foreach ($timetableItems as $sub)
                    <a href="{{ route($sub['route']) }}"
                       class="sidebar__sublink {{ request()->routeIs($sub['routes']) ? 'active' : '' }}">
                        {{ $sub['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="sidebar__group {{ $transportOpen ? 'is-open' : '' }}">
            <button type="button" class="sidebar__link sidebar__group-toggle {{ $transportOpen ? 'active' : '' }}" id="transportMenuToggle" aria-expanded="{{ $transportOpen ? 'true' : 'false' }}">
                <i class="fa-solid fa-bus sidebar__icon"></i>
                <span>{{ __('admin.menu.transport') }}</span>
                <i class="fa-solid fa-chevron-down sidebar__group-chevron"></i>
            </button>
            <div class="sidebar__subnav" id="transportSubnav">
                @foreach ($transportItems as $sub)
                    <a href="{{ route($sub['route']) }}"
                       class="sidebar__sublink {{ Route::is($sub['pattern']) ? 'active' : '' }}">
                        {{ $sub['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

        @foreach ($menuItemsAfter as $item)
            <a href="{{ route($item['route']) }}"
               class="sidebar__link {{ Route::is($item['pattern']) ? 'active' : '' }}">
                <i class="fa-solid {{ $item['icon'] }} sidebar__icon"></i>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="sidebar__footer">
        <div class="sidebar__user">
            <div class="sidebar__avatar sidebar__avatar--placeholder">
                <i class="fa-solid fa-user"></i>
            </div>
            <div class="sidebar__user-info">
                <div class="sidebar__user-name">{{ $adminUser->name ?? __('admin.panel.admin') }}</div>
                <div class="sidebar__user-role">{{ __('admin.panel.role') }}</div>
            </div>
        </div>
    </div>
</aside>
