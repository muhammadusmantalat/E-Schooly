@php
    use App\Helpers\DateHelper;

    $branch = $branch ?? null;
    $currency = $schoolCurrency
        ?? $adminSchool?->displayCurrency()
        ?? ($adminSchool?->currency ?? 'AFN');

    $announcementsLarge = [
        ['title' => 'New Syllabus Instructions Available Online', 'date' => '2026-01-15', 'days' => 20, 'icon' => 'fa-book', 'color' => 'blue'],
        ['title' => 'Parent-Teacher Meeting Schedule Updated', 'date' => '2026-01-20', 'days' => 15, 'icon' => 'fa-users', 'color' => 'green'],
        ['title' => 'Annual Sports Day Registration Open', 'date' => '2026-01-25', 'days' => 10, 'icon' => 'fa-futbol', 'color' => 'purple'],
        ['title' => 'Library Hours Extended for Exam Season', 'date' => '2026-02-01', 'days' => 5, 'icon' => 'fa-book-open', 'color' => 'orange'],
    ];

    $announcementsSmall = [
        ['title' => __('school.dashboard.fee_submission'), 'time' => now()->subDays(2)],
        ['title' => __('school.dashboard.parent_meeting'), 'time' => now()->subDays(5)],
    ];

    $events = [
        ['title' => 'Annual Science Fair', 'date' => now()->addDays(3), 'color' => 'purple'],
        ['title' => 'Sports Day', 'date' => now()->addDays(10), 'color' => 'green'],
        ['title' => __('school.dashboard.fee_submission'), 'date' => now()->addDays(14), 'color' => 'blue'],
    ];

    $quickLinks = [
                ['label' => 'Calendar', 'icon' => 'fa-calendar-days', 'color' => 'blue', 'href' => route('school.timetable.manage.index')],
        ['label' => 'Events', 'icon' => 'fa-star', 'color' => 'purple', 'href' => '#'],
        ['label' => 'Attendance', 'icon' => 'fa-user-check', 'color' => 'green', 'href' => route('school.reports.index')],
        ['label' => 'Exams', 'icon' => 'fa-file-pen', 'color' => 'orange', 'href' => route('school.exams.index')],
        ['label' => 'Fees', 'icon' => 'fa-wallet', 'color' => 'cyan', 'href' => route('school.fees.index')],
        ['label' => 'Reports', 'icon' => 'fa-chart-pie', 'color' => 'pink', 'href' => route('school.reports.index')],
    ];

    $quickActions = [
        ['label' => 'View Attendance', 'icon' => 'fa-clipboard-check', 'tone' => 'amber', 'href' => route('school.reports.index')],
        ['label' => 'New Events', 'icon' => 'fa-calendar-plus', 'tone' => 'green', 'href' => '#'],
        ['label' => 'Membership Plans', 'icon' => 'fa-id-card', 'tone' => 'rose', 'href' => route('pricing')],
        ['label' => 'Finance & Accounts', 'icon' => 'fa-coins', 'tone' => 'cyan', 'href' => route('school.finance.index')],
    ];

    $activities = [
        ['title' => "1st place in 'Chess'", 'desc' => 'This event took place in Our School', 'img' => 'https://i.pravatar.cc/80?img=12'],
        ['title' => 'Participated in "Carrom"', 'desc' => 'This event took place in Our School', 'img' => 'https://i.pravatar.cc/80?img=32'],
        ['title' => 'Participated in "English Essay"', 'desc' => 'This event took place in Our School', 'img' => 'https://i.pravatar.cc/80?img=45'],
    ];

    $todos = [
        ['title' => 'Send Reminder to Students', 'time' => '01:00 PM', 'status' => 'completed'],

        ['title' => 'Staff Meeting Schedule', 'time' => '02:30 PM', 'status' => 'progress'],
        ['title' => 'Prepare Exam Papers', 'time' => '04:00 PM', 'status' => 'pending'],
    ];

    $transactions = [
        ['date' => '2026-02-18', 'amount' => 12500, 'by' => 'Admin Office', 'method' => 'online', 'type' => 'incoming', 'purpose' => 'Tuition Fee'],
        ['date' => '2026-02-17', 'amount' => 4200, 'by' => 'Finance Dept', 'method' => 'cash', 'type' => 'outgoing', 'purpose' => 'Stationery Purchase'],
        ['date' => '2026-02-16', 'amount' => 8900, 'by' => 'Admin Office', 'method' => 'online', 'type' => 'incoming', 'purpose' => 'Admission Fee'],
        ['date' => '2026-02-15', 'amount' => 3100, 'by' => 'Principal Office', 'method' => 'cash', 'type' => 'outgoing', 'purpose' => 'Lab Equipment'],
        ['date' => '2026-02-14', 'amount' => 15600, 'by' => 'Admin Office', 'method' => 'online', 'type' => 'incoming', 'purpose' => 'Tuition Fee'],
        ['date' => '2026-02-13', 'amount' => 2800, 'by' => 'Finance Dept', 'method' => 'cash', 'type' => 'outgoing', 'purpose' => 'Maintenance'],
    ];
@endphp

<div class="branch-dashboard school-dashboard">
    <div class="branch-dash__ambient" aria-hidden="true">
        <span class="branch-dash__orb branch-dash__orb--1"></span>
        <span class="branch-dash__orb branch-dash__orb--2"></span>
        <span class="branch-dash__orb branch-dash__orb--3"></span>
        <span class="branch-dash__grid"></span>
    </div>

    <div class="branch-dash__inner">
        <section class="branch-dash__hero school-reveal">
            <div class="branch-dash__hero-glow"></div>
            <div class="branch-dash__hero-shimmer"></div>

            <nav class="branch-dash__crumb" aria-label="Breadcrumb">
                <a href="{{ route('school.dashboard') }}">{{ __('school.dashboard.overall') }}</a>
                <span class="branch-dash__crumb-sep" aria-hidden="true">/</span>
                <span>{{ $branch?->name }}</span>
                <span class="branch-dash__crumb-sep" aria-hidden="true">/</span>
                <span class="branch-dash__crumb-current">{{ __('school.dashboard.admin_title') }}</span>
            </nav>

            <div class="branch-dash__hero-body">
                <div class="branch-dash__hero-main">
                    <div class="branch-dash__hero-badges">
                        <span class="branch-dash__live">
                            <span class="branch-dash__live-dot"></span>
                            {{ __('school.dashboard.branch_live') }}
                        </span>
                        @if($currentPlan ?? null)
                            <span class="branch-dash__tag">
                                <i class="fa-solid fa-crown" aria-hidden="true"></i>
                                {{ $currentPlan }}
                            </span>
                        @endif
                    </div>

                    <h1 class="branch-dash__hero-title">{{ $branch?->name ?? __('school.dashboard.admin_title') }}</h1>
                    <p class="branch-dash__hero-desc">
                        {{ __('school.dashboard.branch_insights') }}
                        @if($branch?->city)<span class="branch-dash__hero-dot">·</span>{{ $branch->city }}@endif
                        @if($branch?->principal_name)<span class="branch-dash__hero-dot">·</span>{{ $branch->principal_name }}@endif
                    </p>

                    <div class="branch-dash__chips">
                        @if($currentAcademicYear ?? null)
                            <span class="branch-dash__chip">
                                <i class="fa-regular fa-calendar"></i>{{ $currentAcademicYear }}
                            </span>
                        @endif
                        <span class="branch-dash__chip">
                            <i class="fa-solid fa-user-graduate"></i>3,842 {{ __('school.dashboard.stats.total_students') }}
                        </span>
                        <span class="branch-dash__chip branch-dash__chip--gold">
                            <i class="fa-solid fa-chart-line"></i>94.2% {{ __('school.dashboard.stats.attendance_today') }}
                        </span>
                    </div>
                </div>

                <div class="branch-dash__hero-actions">
                    <a href="{{ route('school.dashboard') }}" class="branch-dash__btn branch-dash__btn--ghost">
                        <i class="fa-solid fa-arrow-left"></i>
                        {{ __('school.dashboard.back_overall') }}
                    </a>
                    <a href="{{ route('school.fees.index') }}" class="branch-dash__btn branch-dash__btn--gold">
                        <i class="fa-solid fa-receipt"></i>
                        {{ __('school.dashboard.fees_details') }}
                    </a>
                </div>
            </div>

            <div class="branch-dash__hero-strip">
                <div class="branch-dash__hero-metric school-reveal" data-delay="60">
                    <span class="branch-dash__hero-metric-icon branch-dash__hero-metric-icon--green"><i class="fa-solid fa-arrow-trend-up"></i></span>
                    <div>
                        <small>{{ __('school.dashboard.total_income') }}</small>
                        <strong><span data-counter="84250" data-counter-prefix="{{ $currency }} ">0</span></strong>
                    </div>
                </div>
                <div class="branch-dash__hero-metric school-reveal" data-delay="120">
                    <span class="branch-dash__hero-metric-icon branch-dash__hero-metric-icon--blue"><i class="fa-solid fa-user-graduate"></i></span>
                    <div>
                        <small>{{ __('school.dashboard.stats.total_students') }}</small>
                        <strong><span data-counter="3842">0</span></strong>
                    </div>
                </div>
                <div class="branch-dash__hero-metric school-reveal" data-delay="180">
                    <span class="branch-dash__hero-metric-icon branch-dash__hero-metric-icon--purple"><i class="fa-solid fa-users"></i></span>
                    <div>
                        <small>{{ __('school.dashboard.stats.total_staff') }}</small>
                        <strong><span data-counter="248">0</span></strong>
                    </div>
                </div>
                <div class="branch-dash__hero-metric school-reveal" data-delay="240">
                    <span class="branch-dash__hero-metric-icon branch-dash__hero-metric-icon--amber"><i class="fa-solid fa-wallet"></i></span>
                    <div>
                        <small>{{ __('school.dashboard.stats.fee_pending') }}</small>
                        <strong><span data-counter="18200" data-counter-prefix="{{ $currency }} ">0</span></strong>
                    </div>
                </div>
            </div>
        </section>

    @php
        $branchStatCards = [
            ['label' => __('school.dashboard.total_income'), 'value' => 84250, 'icon' => 'fa-arrow-trend-up', 'tone' => 'green', 'sub' => __('school.dashboard.compared_last_month')],
            ['label' => __('school.dashboard.total_outcome'), 'value' => 31480, 'icon' => 'fa-arrow-trend-down', 'tone' => 'red', 'sub' => __('school.dashboard.compared_last_month')],
            ['label' => __('school.dashboard.stats.total_students'), 'value' => 3842, 'icon' => 'fa-user-graduate', 'tone' => 'blue', 'sub' => __('school.dashboard.compared_last_month')],
            ['label' => __('school.dashboard.stats.total_staff'), 'value' => 248, 'icon' => 'fa-users', 'tone' => 'purple', 'sub' => __('school.dashboard.compared_last_month')],
        ];
    @endphp

    @include('web.components.students-stat-cards', ['cards' => $branchStatCards, 'class' => 'school-reveal mb-4'])

    <div class="row g-4 mb-4">
        <div class="col-xl-8">
            <div class="card card--flat school-dash__card school-reveal" data-delay="100">
                <div class="card__header">
                    <div>
                        <h3 class="card__title">{{ __('school.dashboard.fee_overview') }}</h3>
                        <p class="card__subtitle mb-0">{{ __('school.dashboard.fee_overview_subtitle') }}</p>
                    </div>
                    <span class="school-dash__pill">{{ __('school.dashboard.this_year') }} <i class="fa-solid fa-chevron-down ms-1"></i></span>
                </div>
                <div class="card__body">
                    <div class="school-dash__fee-badges">
                        <span class="school-dash__fee-badge school-dash__fee-badge--green">{{ __('school.dashboard.collected') }} ({{ $currency }} 62,400)</span>
                        <span class="school-dash__fee-badge school-dash__fee-badge--amber">{{ __('school.dashboard.pending') }} ({{ $currency }} 18,200)</span>
                        <span class="school-dash__fee-badge school-dash__fee-badge--orange">{{ __('school.dashboard.revenue') }} ({{ $currency }} 84,250)</span>
                    </div>
                    <div class="school-dash__dot-chart" data-fee-chart>
                        <div class="school-dash__dot-chart-y">
                            <span>2M</span>
                            <span>1.5M</span>
                            <span>1M</span>
                            <span>500k</span>
                            <span>0</span>
                        </div>
                        <div class="school-dash__dot-chart-main">
                            @php
                                // Revenue points (x,y) across Jan–Jun — dotted line chart style
                                $feePoints = [
                                    [40, 118], [140, 98], [240, 108], [340, 72], [440, 58], [540, 42],
                                ];
                                $feeLine = collect($feePoints)->map(fn ($p) => $p[0].','.$p[1])->implode(' ');
                            @endphp
                            <svg class="school-dash__dot-svg" viewBox="0 0 580 160" preserveAspectRatio="none" aria-hidden="true">
                                <g class="school-dash__dot-grid" stroke="#E2E8F0" stroke-width="1">
                                    <line x1="0" y1="20" x2="580" y2="20"/>
                                    <line x1="0" y1="50" x2="580" y2="50"/>
                                    <line x1="0" y1="80" x2="580" y2="80"/>
                                    <line x1="0" y1="110" x2="580" y2="110"/>
                                    <line x1="0" y1="140" x2="580" y2="140"/>
                                </g>
                                <polyline
                                    class="school-dash__dot-line school-dash__dot-line--blue"
                                    fill="none"
                                    points="{{ $feeLine }}"
                                />
                                @foreach ($feePoints as $point)
                                    <circle
                                        class="school-dash__dot-point school-dash__dot-point--blue"
                                        cx="{{ $point[0] }}"
                                        cy="{{ $point[1] }}"
                                        r="5"
                                    />
                                @endforeach
                            </svg>
                            <div class="school-dash__dot-labels">
                                @foreach (['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'] as $month)
                                    <span>{{ $month }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card card--flat school-dash__card school-reveal" data-delay="180">
                <div class="card__header">
                    <div>
                        <h3 class="card__title">{{ __('school.dashboard.student_attendance') }}</h3>
                        <p class="card__subtitle mb-0">{{ __('school.dashboard.attendance_subtitle') }}</p>
                    </div>
                    @include('web.components.button', ['href' => route('school.reports.index'), 'text' => __('school.dashboard.view_details'), 'variant' => 'outline'])
                </div>
                <div class="card__body">
                    <div class="school-dash__donut-wrap">
                        <div class="school-dash__donut">
                            <div class="school-dash__donut-center"><span data-counter="3842">0</span></div>
                        </div>
                    </div>
                    <div class="school-dash__legend">
                        <div><span class="dot dot--blue"></span>{{ __('school.dashboard.attendance.present') }} <strong data-counter="2680">0</strong></div>
                        <div><span class="dot dot--amber"></span>{{ __('school.dashboard.attendance.late') }} <strong data-counter="380">0</strong></div>
                        <div><span class="dot dot--red"></span>{{ __('school.dashboard.attendance.absent') }} <strong data-counter="420">0</strong></div>
                        <div><span class="dot dot--cyan"></span>{{ __('school.dashboard.attendance.leave') }} <strong data-counter="362">0</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-4">
            <div class="card card--flat school-dash__card h-100 school-reveal" data-delay="120">
                <div class="card__header">
                    <h3 class="card__title mb-0">{{ __('school.dashboard.upcoming_events') }}</h3>
                    @include('web.components.button', ['href' => '#', 'text' => __('common.buttons.add'), 'icon' => 'fa-plus', 'variant' => 'outline'])
                </div>
                <div class="card__body school-dash__list">
                    @foreach ($events as $event)
                        <div class="school-dash__event school-reveal" data-delay="{{ $loop->index * 60 }}">
                            <span class="school-dash__event-date school-dash__event-date--{{ $event['color'] }}">
                                <strong>{{ $event['date']->format('d') }}</strong>
                                <small>{{ $event['date']->format('M') }}</small>
                            </span>
                            <div>
                                <div class="fw-semibold">{{ $event['title'] }}</div>
                                <div class="text-muted small">{{ DateHelper::formatLong($event['date']) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card--flat school-dash__card h-100 school-reveal" data-delay="160">
                <div class="card__header">
                    <h3 class="card__title mb-0">{{ __('school.dashboard.announcements') }}</h3>
                    @include('web.components.button', ['href' => route('school.announcements.index'), 'text' => __('common.buttons.view_all'), 'variant' => 'outline'])
                </div>
                <div class="card__body school-dash__list">
                    @foreach ($announcementsSmall as $item)
                        <div class="school-dash__announce school-reveal" data-delay="{{ $loop->index * 60 }}">
                            <span class="school-dash__announce-icon"><i class="fa-solid fa-bullhorn"></i></span>
                            <div>
                                <div class="fw-semibold">{{ $item['title'] }}</div>
                                <div class="text-muted small">{{ DateHelper::relative($item['time']) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card--flat school-dash__card h-100 school-reveal" data-delay="200">
                <div class="card__header"><h3 class="card__title mb-0">{{ __('school.dashboard.quick_links') }}</h3></div>
                <div class="card__body">
                    <div class="school-dash__quick-grid">
                        @foreach ($quickLinks as $link)
                            <a href="{{ $link['href'] }}" class="school-dash__quick-link school-dash__quick-link--{{ $link['color'] }} school-reveal" data-delay="{{ $loop->index * 50 }}">
                                <i class="fa-solid {{ $link['icon'] }}"></i>
                                <span>{{ $link['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-5">
            <div class="card card--flat school-dash__card school-reveal" data-delay="100">
                <div class="card__header">
                    <div>
                        <h3 class="card__title mb-0">{{ __('school.dashboard.total_profit') }}</h3>
                        <p class="card__subtitle mb-0">{{ __('school.dashboard.total_profit_sub') }}</p>
                    </div>
                    <span class="school-dash__pill">01 - 18 Feb 2026</span>
                </div>
                <div class="card__body">
                    <div class="school-dash__rings">
                        @foreach ([['label' => 'Income', 'percent' => 70, 'color' => '#2563EB'], ['label' => 'Profit', 'percent' => 90, 'color' => '#22C55E'], ['label' => 'Expenses', 'percent' => 60, 'color' => '#EF4444']] as $ring)
                            <div class="school-dash__ring-item school-reveal" data-delay="{{ $loop->index * 80 }}">
                                <div class="school-dash__ring" data-ring="{{ $ring['percent'] }}" data-color="{{ $ring['color'] }}">
                                    <svg viewBox="0 0 42 42">
                                        <circle class="school-dash__ring-track" cx="21" cy="21" r="15.9155"/>
                                        <circle class="school-dash__ring-fill" cx="21" cy="21" r="15.9155" stroke="{{ $ring['color'] }}"/>
                                    </svg>
                                    <span class="school-dash__ring-value">{{ $ring['percent'] }}%</span>
                                </div>
                                <span class="school-dash__ring-label">{{ $ring['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-7">
            <div class="card card--flat school-dash__card school-reveal" data-delay="160">
                <div class="card__header">
                    <h3 class="card__title mb-0">{{ __('school.dashboard.announcements') }}</h3>
                    <a href="{{ route('school.announcements.index') }}" class="school-dash__link">{{ __('common.buttons.view_all') }}</a>
                </div>
                <div class="card__body school-dash__list">
                    @foreach ($announcementsLarge as $item)
                        <div class="school-dash__announce-row school-reveal" data-delay="{{ $loop->index * 70 }}">
                            <span class="school-dash__announce-row-icon school-dash__announce-row-icon--{{ $item['color'] }}">
                                <i class="fa-solid {{ $item['icon'] }}"></i>
                            </span>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $item['title'] }}</div>
                                <div class="text-muted small">Added on: {{ DateHelper::formatLong($item['date']) }}</div>
                            </div>
                            <span class="school-dash__days-badge"><i class="fa-regular fa-clock me-1"></i>{{ $item['days'] }} Days</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        @foreach ([['title' => 'Earnings', 'amount' => '6452224', 'tone' => 'blue'], ['title' => 'Expenses', 'amount' => '3218400', 'tone' => 'rose']] as $analytics)
            <div class="col-lg-6">
                <div class="card card--flat school-dash__card school-reveal" data-delay="{{ $loop->index * 100 }}">
                    <div class="card__header">
                        <div>
                            <h3 class="card__title mb-0">{{ __('school.dashboard.yearly_analytics') }}</h3>
                            <p class="card__subtitle mb-0">{{ $analytics['title'] }}</p>
                        </div>
                        <span class="school-dash__pill">01 - 18 Feb 2026</span>
                    </div>
                    <div class="card__body">
                        <div class="school-dash__analytics-top">
                            <div class="school-dash__analytics-amount">
                                <span data-counter="{{ $analytics['amount'] }}" data-counter-prefix="{{ $currency }} ">0</span>
                            </div>
                            <span class="school-dash__analytics-icon school-dash__analytics-icon--{{ $analytics['tone'] }}"><i class="fa-solid fa-user"></i></span>
                        </div>
                        <div class="school-dash__sparkline school-dash__sparkline--{{ $analytics['tone'] }}">
                            @php
                                $sparkPts = [
                                    [0, 45], [30, 38], [60, 42], [90, 28], [120, 32],
                                    [150, 18], [180, 24], [210, 15], [240, 20], [270, 10], [300, 14],
                                ];
                                $sparkLine = collect($sparkPts)->map(fn ($p) => $p[0].','.$p[1])->implode(' ');
                            @endphp
                            <svg viewBox="0 0 300 60" preserveAspectRatio="none" class="school-dash__sparkline-svg" aria-hidden="true">
                                <polyline class="school-dash__sparkline-line" fill="none" points="{{ $sparkLine }}"/>
                                @foreach ($sparkPts as $pt)
                                    <circle class="school-dash__sparkline-dot" cx="{{ $pt[0] }}" cy="{{ $pt[1] }}" r="2.5"/>
                                @endforeach
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mb-4">
        @foreach ($quickActions as $action)
            <div class="col-md-6 col-xl-3">
                <a href="{{ $action['href'] }}" class="school-dash__action-card school-dash__action-card--{{ $action['tone'] }} school-reveal" data-delay="{{ $loop->index * 60 }}">
                    <span class="school-dash__action-icon"><i class="fa-solid {{ $action['icon'] }}"></i></span>
                    <span class="school-dash__action-label">{{ $action['label'] }}</span>
                    <i class="fa-solid fa-chevron-right school-dash__action-arrow"></i>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="school-dash__hero school-dash__hero--green school-reveal" data-delay="80">
                <div class="school-dash__hero-content">
                    <span class="school-dash__hero-badge">Best Performer</span>
                    <div class="school-dash__hero-profile">
                        <div class="school-dash__hero-avatar-wrap">
                            <img src="https://i.pravatar.cc/160?img=11" alt="Ahmed Hassan" class="school-dash__hero-avatar" loading="lazy" width="62" height="62">
                            <span class="school-dash__hero-avatar-badge" aria-hidden="true"><i class="fa-solid fa-trophy"></i></span>
                        </div>
                        <div class="school-dash__hero-info">
                            <h3 class="school-dash__hero-name">Ahmed Hassan</h3>
                            <p class="school-dash__hero-meta">Grade 10 — Section A</p>
                        </div>
                    </div>
                    <div class="school-dash__hero-stats">
                        <div><small>Score</small><strong>98.4%</strong></div>
                        <div><small>Rank</small><strong>#1</strong></div>
                        <div><small>Attendance</small><strong>99%</strong></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="school-dash__hero school-dash__hero--navy school-reveal" data-delay="140">
                <div class="school-dash__hero-content">
                    <span class="school-dash__hero-badge">Star Student</span>
                    <div class="school-dash__hero-profile">
                        <div class="school-dash__hero-avatar-wrap">
                            <img src="https://i.pravatar.cc/160?img=33" alt="Muhammad Ali" class="school-dash__hero-avatar" loading="lazy" width="62" height="62">
                            <span class="school-dash__hero-avatar-badge school-dash__hero-avatar-badge--star" aria-hidden="true"><i class="fa-solid fa-star"></i></span>
                        </div>
                        <div class="school-dash__hero-info">
                            <h3 class="school-dash__hero-name">Muhammad Ali</h3>
                            <p class="school-dash__hero-meta">Grade 10 — Section A</p>
                        </div>
                    </div>
                    <div class="school-dash__hero-stats school-dash__hero-stats--two">
                        <div><small>Grade</small><strong>9</strong></div>
                        <div><small>Position</small><strong>#1</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card card--flat school-dash__card school-reveal" data-delay="100">
                <div class="card__header">
                    <h3 class="card__title mb-0">{{ __('school.dashboard.student_activity') }}</h3>
                    <div class="d-flex gap-2">
                        @include('web.components.button', ['href' => '#', 'text' => __('common.buttons.add'), 'icon' => 'fa-plus', 'variant' => 'primary'])
                        <a href="#" class="school-dash__link">{{ __('common.buttons.view_all') }}</a>
                    </div>
                </div>
                <div class="card__body school-dash__list">
                    @foreach ($activities as $activity)
                        <div class="school-dash__activity school-reveal" data-delay="{{ $loop->index * 70 }}">
                            <img src="{{ $activity['img'] }}" alt="" class="school-dash__activity-img">
                            <div>
                                <div class="fw-semibold">{{ $activity['title'] }}</div>
                                <div class="text-muted small">{{ $activity['desc'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card card--flat school-dash__card school-reveal" data-delay="160">
                <div class="card__header">
                    <h3 class="card__title mb-0">{{ __('school.dashboard.todo') }}</h3>
                    <div class="d-flex gap-2">
                        @include('web.components.button', ['href' => route('school.todos.index'), 'text' => __('common.buttons.add'), 'icon' => 'fa-plus', 'variant' => 'primary'])
                        <a href="{{ route('school.todos.index') }}" class="school-dash__link">{{ __('common.buttons.view_all') }}</a>
                    </div>
                </div>
                <div class="card__body school-dash__list">
                    @foreach ($todos as $todo)
                        <div class="school-dash__todo school-reveal" data-delay="{{ $loop->index * 70 }}">
                            <input type="checkbox" class="form-check-input" @checked($todo['status'] === 'completed')>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $todo['title'] }}</div>
                                <div class="text-muted small">{{ $todo['time'] }}</div>
                            </div>
                            @include('web.components.badge', [
                                'type' => $todo['status'] === 'completed' ? 'success' : ($todo['status'] === 'progress' ? 'info' : 'warning'),
                                'text' => $todo['status'] === 'completed' ? 'Completed' : ($todo['status'] === 'progress' ? 'Inprogress' : 'Not to Start'),
                            ])
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="card card--flat school-dash__card school-dash__finance school-reveal" data-delay="80">
        <div class="card__header flex-wrap gap-3">
            <div>
                <h3 class="card__title mb-0">{{ __('school.dashboard.finance_transactions') }}</h3>
                <p class="card__subtitle mb-0">{{ __('school.dashboard.finance_subtitle') }}</p>
            </div>
            <div class="d-flex flex-wrap gap-2 ms-auto">
                <div class="school-dash__search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" placeholder="{{ __('common.buttons.search') }}...">
                </div>
                @include('web.components.button', ['type' => 'button', 'text' => __('school.dashboard.export'), 'icon' => 'fa-download', 'variant' => 'primary'])
            </div>
        </div>
        <div class="card__body pt-0">
            <div class="school-dash__filters">
                <button type="button" class="school-dash__filter is-active" data-filter="all">All <span>125</span></button>
                <button type="button" class="school-dash__filter" data-filter="outgoing">Outgoing <span>42</span></button>
                <button type="button" class="school-dash__filter" data-filter="incoming">Incoming <span>83</span></button>
            </div>
            <div class="table-wrapper border-0">
                <table class="table table-hover mb-0 school-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Action By</th>
                            <th>Method</th>
                            <th>Type</th>
                            <th>Purpose</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $tx)
                            <tr class="school-table__row" data-type="{{ $tx['type'] }}" style="--row-index: {{ $loop->index }};">
                                <td>{{ DateHelper::formatLong($tx['date']) }}</td>
                                <td class="fw-semibold">{{ $currency }} {{ number_format($tx['amount']) }}</td>
                                <td>{{ $tx['by'] }}</td>
                                <td><span class="school-dash__pill-badge school-dash__pill-badge--{{ $tx['method'] }}">{{ ucfirst($tx['method']) }}</span></td>
                                <td><span class="school-dash__pill-badge school-dash__pill-badge--{{ $tx['type'] }}">{{ ucfirst($tx['type']) }}</span></td>
                                <td class="fw-semibold">{{ $tx['purpose'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>
</div>
