@php
    $menuItemsBefore = [
        ['route' => 'teacher.dashboard', 'label' => __('teacher.menu.dashboard'), 'icon' => 'fa-gauge-high', 'pattern' => 'teacher.dashboard'],
        ['route' => 'teacher.students.index', 'label' => __('teacher.menu.students'), 'icon' => 'fa-user-graduate', 'pattern' => 'teacher.students.*'],
        ['route' => 'teacher.attendance.index', 'label' => __('teacher.menu.attendance'), 'icon' => 'fa-clipboard-check', 'pattern' => 'teacher.attendance.*'],
        ['route' => 'teacher.lesson-plan.index', 'label' => __('teacher.menu.lesson_plan'), 'icon' => 'fa-book-open-reader', 'pattern' => 'teacher.lesson-plan.*'],
        ['route' => 'teacher.classes.index', 'label' => __('teacher.menu.my_classes'), 'icon' => 'fa-chalkboard-user', 'pattern' => 'teacher.classes.*'],
        ['route' => 'teacher.online-classes.index', 'label' => __('teacher.menu.online_classes'), 'icon' => 'fa-video', 'pattern' => 'teacher.online-classes.*'],
    ];

    $examsOpen = Route::is('teacher.exams.*');
    $examItems = [
        ['route' => 'teacher.exams.questions.index', 'label' => __('teacher.exams.menu.questions'), 'pattern' => 'teacher.exams.questions.*'],
        ['route' => 'teacher.exams.question-bank.index', 'label' => __('teacher.exams.menu.question_bank'), 'pattern' => 'teacher.exams.question-bank.*'],
        ['route' => 'teacher.exams.generator.index', 'label' => __('teacher.exams.menu.generator'), 'pattern' => 'teacher.exams.generator.*'],
        ['route' => 'teacher.exams.online.index', 'label' => __('teacher.exams.menu.online'), 'pattern' => 'teacher.exams.online.*'],
        ['route' => 'teacher.exams.internal.index', 'label' => __('teacher.exams.menu.internal'), 'pattern' => 'teacher.exams.internal.*'],
        ['route' => 'teacher.exams.results.index', 'label' => __('teacher.exams.menu.results'), 'pattern' => 'teacher.exams.results.*'],
        ['route' => 'teacher.exams.report.index', 'label' => __('teacher.exams.menu.report'), 'pattern' => 'teacher.exams.report.*'],
    ];

    $menuItemsAfter = [
        ['route' => 'teacher.id-card.index', 'label' => __('teacher.menu.my_id'), 'icon' => 'fa-id-card', 'pattern' => 'teacher.id-card.*'],
        ['route' => 'teacher.timetable.index', 'label' => __('teacher.menu.timetable'), 'icon' => 'fa-calendar-days', 'pattern' => 'teacher.timetable.*'],
        ['route' => 'teacher.syllabus.index', 'label' => __('teacher.menu.syllabus'), 'icon' => 'fa-book-open', 'pattern' => 'teacher.syllabus.*'],
        ['route' => 'teacher.digital-library.index', 'label' => __('teacher.menu.digital_library'), 'icon' => 'fa-book-atlas', 'pattern' => 'teacher.digital-library.*'],
        ['route' => 'teacher.diary.index', 'label' => __('teacher.menu.diary'), 'icon' => 'fa-book', 'pattern' => 'teacher.diary.*'],
        ['route' => 'teacher.chat.index', 'label' => __('teacher.menu.chat'), 'icon' => 'fa-comments', 'pattern' => 'teacher.chat.*'],
    ];
@endphp

<aside class="sidebar" id="adminSidebar">
    <div class="sidebar__brand">
        <span class="sidebar__logo d-inline-flex align-items-center justify-content-center">
            <i class="fa-solid fa-graduation-cap"></i>
        </span>
        <div>
            <div class="sidebar__brand-text">{{ __('common.app_name') }}</div>
            <div class="sidebar__brand-sub">{{ __('teacher.panel.subtitle') }}</div>
        </div>
    </div>

    <nav class="sidebar__nav">
        @foreach ($menuItemsBefore as $item)
            <a href="{{ route($item['route']) }}"
               class="sidebar__link {{ Route::is($item['pattern']) ? 'active' : '' }}">
                <i class="fa-solid {{ $item['icon'] }} sidebar__icon"></i>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach

        <div class="sidebar__group {{ $examsOpen ? 'is-open' : '' }}">
            <button type="button" class="sidebar__link sidebar__group-toggle {{ $examsOpen ? 'active' : '' }}" id="examsMenuToggle" aria-expanded="{{ $examsOpen ? 'true' : 'false' }}">
                <i class="fa-solid fa-file-pen sidebar__icon"></i>
                <span>{{ __('teacher.exams.menu_title') }}</span>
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
                <div class="sidebar__user-name">{{ $teacherUser->name ?? __('teacher.panel.teacher') }}</div>
                <div class="sidebar__user-role">{{ __('teacher.panel.role') }}</div>
            </div>
        </div>
    </div>
</aside>
