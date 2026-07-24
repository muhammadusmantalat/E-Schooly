@php
    $adminUser = $adminUser ?? auth('school')->user();

    $menuItems = [
        ['route' => 'school.dashboard', 'label' => __('school.menu.dashboard'), 'icon' => 'fa-gauge-high', 'pattern' => 'school.dashboard*', 'module' => 'dashboard'],
        ['route' => 'school.students.index', 'label' => __('school.menu.students'), 'icon' => 'fa-user-graduate', 'pattern' => 'school.students.*', 'module' => 'students'],
        ['route' => 'school.staff.index', 'label' => __('school.menu.staff'), 'icon' => 'fa-users', 'pattern' => 'school.staff.*', 'module' => 'staff'],
        ['route' => 'school.classes.index', 'label' => __('school.menu.classes'), 'icon' => 'fa-chalkboard', 'pattern' => 'school.classes.*', 'module' => 'classes'],
        ['route' => 'school.ledger.index', 'label' => __('school.menu.ledger'), 'icon' => 'fa-book', 'pattern' => 'school.ledger.*', 'module' => 'ledger'],
        ['route' => 'school.finance.index', 'label' => __('school.menu.finance'), 'icon' => 'fa-chart-line', 'pattern' => 'school.finance.*', 'module' => 'fees'],
        ['route' => 'school.fees.index', 'label' => __('school.menu.fees'), 'icon' => 'fa-wallet', 'pattern' => 'school.fees.*', 'module' => 'fees'],
        ['route' => 'school.reports.index', 'label' => __('school.menu.reports'), 'icon' => 'fa-file-lines', 'pattern' => 'school.reports.*', 'module' => 'reports'],
    ];

    $examsOpen = Route::is('school.exams.*');
    $examItems = [
        ['route' => 'school.exams.questions.index', 'label' => __('school.exams.menu.questions'), 'pattern' => 'school.exams.questions.*'],
        ['route' => 'school.exams.question-bank.index', 'label' => __('school.exams.menu.question_bank'), 'pattern' => 'school.exams.question-bank.*'],
        ['route' => 'school.exams.import.index', 'label' => __('school.exams.menu.import'), 'pattern' => 'school.exams.import.*'],
        ['route' => 'school.exams.generator.index', 'label' => __('school.exams.menu.generator'), 'pattern' => 'school.exams.generator.*'],
        ['route' => 'school.exams.online.index', 'label' => __('school.exams.menu.online'), 'pattern' => 'school.exams.online.*'],
        ['route' => 'school.exams.internal.index', 'label' => __('school.exams.menu.internal'), 'pattern' => 'school.exams.internal.*'],
        ['route' => 'school.exams.results.index', 'label' => __('school.exams.menu.results'), 'pattern' => 'school.exams.results.*'],
        ['route' => 'school.exams.report.index', 'label' => __('school.exams.menu.report'), 'pattern' => 'school.exams.report.*'],
        ['route' => 'school.exams.grading.index', 'label' => __('school.exams.menu.grading'), 'pattern' => 'school.exams.grading.*'],
    ];

    $timetableOpen = Route::is('school.timetable.*');
    $timetableItems = [
        ['route' => 'school.timetable.manage.index', 'label' => __('school.timetable.menu.manage'), 'routes' => ['school.timetable.manage.index', 'school.timetable.edit']],
        ['route' => 'school.timetable.create', 'label' => __('school.timetable.menu.create'), 'routes' => ['school.timetable.create']],
        ['route' => 'school.timetable.daily.index', 'label' => __('school.timetable.menu.daily'), 'routes' => ['school.timetable.daily.index']],
        ['route' => 'school.timetable.weekly.index', 'label' => __('school.timetable.menu.weekly'), 'routes' => ['school.timetable.weekly.index']],
        ['route' => 'school.timetable.monthly.index', 'label' => __('school.timetable.menu.monthly'), 'routes' => ['school.timetable.monthly.index']],
        ['route' => 'school.timetable.lesson-plans.index', 'label' => __('school.timetable.menu.lesson_plans'), 'routes' => ['school.timetable.lesson-plans.*']],
    ];

    $transportOpen = Route::is('school.transport.*');
    $transportItems = [
        ['route' => 'school.transport.vehicles.index', 'label' => __('school.transport.menu.vehicles'), 'pattern' => 'school.transport.vehicles.*'],
        ['route' => 'school.transport.drivers.index', 'label' => __('school.transport.menu.drivers'), 'pattern' => 'school.transport.drivers.*'],
        ['route' => 'school.transport.routes.index', 'label' => __('school.transport.menu.routes'), 'pattern' => 'school.transport.routes.*'],
        ['route' => 'school.transport.destinations.index', 'label' => __('school.transport.menu.destinations'), 'pattern' => 'school.transport.destinations.*'],
        ['route' => 'school.transport.allocations.index', 'label' => __('school.transport.menu.allocations'), 'pattern' => 'school.transport.allocations.*'],
        ['route' => 'school.transport.settings.index', 'label' => __('school.transport.menu.settings'), 'pattern' => 'school.transport.settings.*'],
        ['route' => 'school.transport.tracking.index', 'label' => __('school.transport.menu.tracking'), 'pattern' => 'school.transport.tracking.*'],
    ];

    $menuItemsAfter = [
        ['route' => 'school.chat.index', 'label' => __('school.menu.chat'), 'icon' => 'fa-comments', 'pattern' => 'school.chat.*', 'module' => 'chat'],
        ['route' => 'school.announcements.index', 'label' => __('school.menu.announcements'), 'icon' => 'fa-bullhorn', 'pattern' => 'school.announcements.*', 'module' => 'announcements'],
        ['route' => 'school.todos.index', 'label' => __('school.menu.todos'), 'icon' => 'fa-list-check', 'pattern' => 'school.todos.*', 'module' => 'todos'],
        ['route' => 'school.student-ids.index', 'label' => __('school.menu.students_id'), 'icon' => 'fa-id-card', 'pattern' => 'school.student-ids.*', 'module' => 'students'],
        ['route' => 'school.staff-ids.index', 'label' => __('school.menu.staff_id'), 'icon' => 'fa-id-badge', 'pattern' => 'school.staff-ids.*', 'module' => 'staff'],
        ['route' => 'school.syllabus.index', 'label' => __('school.menu.syllabus'), 'icon' => 'fa-book-open', 'pattern' => 'school.syllabus.*', 'module' => 'syllabus'],
        ['route' => 'school.digital-library.index', 'label' => __('school.menu.digital_library'), 'icon' => 'fa-book-atlas', 'pattern' => 'school.digital-library.*', 'module' => 'digital_library'],
        ['route' => 'school.settings.index', 'label' => __('school.menu.settings'), 'icon' => 'fa-gear', 'pattern' => 'school.settings.*', 'module' => 'settings'],
    ];

    $can = fn (string $module) => ! $adminUser || $adminUser->canAccessModule($module);
@endphp

<aside class="sidebar" id="adminSidebar">
    <div class="sidebar__brand">
        <span class="sidebar__logo d-inline-flex align-items-center justify-content-center">
            <i class="fa-solid fa-graduation-cap"></i>
        </span>
        <div>
            <div class="sidebar__brand-text">{{ __('common.app_name') }}</div>
            <div class="sidebar__brand-sub">{{ __('school.panel.subtitle') }}</div>
        </div>
    </div>

    <nav class="sidebar__nav">
        @foreach ($menuItems as $item)
            @continue(! $can($item['module']))
            <a href="{{ route($item['route']) }}"
               class="sidebar__link {{ Route::is($item['pattern']) ? 'active' : '' }}">
                <i class="fa-solid {{ $item['icon'] }} sidebar__icon"></i>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach

        @if ($can('exams'))
            <div class="sidebar__group {{ $examsOpen ? 'is-open' : '' }}">
                <button type="button" class="sidebar__link sidebar__group-toggle {{ $examsOpen ? 'active' : '' }}" id="examsMenuToggle" aria-expanded="{{ $examsOpen ? 'true' : 'false' }}">
                    <i class="fa-solid fa-file-pen sidebar__icon"></i>
                    <span>{{ __('school.exams.menu_title') }}</span>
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
        @endif

        @if ($can('timetable'))
            <div class="sidebar__group {{ $timetableOpen ? 'is-open' : '' }}">
                <button type="button" class="sidebar__link sidebar__group-toggle {{ $timetableOpen ? 'active' : '' }}" id="timetableMenuToggle" aria-expanded="{{ $timetableOpen ? 'true' : 'false' }}">
                    <i class="fa-solid fa-calendar-days sidebar__icon"></i>
                    <span>{{ __('school.timetable.menu_title') }}</span>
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
        @endif

        @if ($can('transport'))
            <div class="sidebar__group {{ $transportOpen ? 'is-open' : '' }}">
                <button type="button" class="sidebar__link sidebar__group-toggle {{ $transportOpen ? 'active' : '' }}" id="transportMenuToggle" aria-expanded="{{ $transportOpen ? 'true' : 'false' }}">
                    <i class="fa-solid fa-bus sidebar__icon"></i>
                    <span>{{ __('school.menu.transport') }}</span>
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
        @endif

        @foreach ($menuItemsAfter as $item)
            @continue(! $can($item['module']))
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
                <div class="sidebar__user-name">{{ $adminUser->name ?? __('school.panel.admin') }}</div>
                <div class="sidebar__user-role">
                    {{ $adminUser?->isSubAdmin() ? __('school.settings_pages.sub_admin_role') : __('school.panel.role') }}
                </div>
            </div>
        </div>
    </div>
</aside>
