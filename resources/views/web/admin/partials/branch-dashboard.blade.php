@php
    use App\Helpers\DateHelper;

    $branch = $branch ?? null;
    $currency = $adminSchool?->currency ?? __('admin.dashboard.currency');

    $announcementsLarge = [
        ['title' => 'New Syllabus Instructions Available Online', 'date' => '2026-01-15', 'days' => 20, 'icon' => 'fa-book', 'color' => 'blue'],
        ['title' => 'Parent-Teacher Meeting Schedule Updated', 'date' => '2026-01-20', 'days' => 15, 'icon' => 'fa-users', 'color' => 'green'],
        ['title' => 'Annual Sports Day Registration Open', 'date' => '2026-01-25', 'days' => 10, 'icon' => 'fa-futbol', 'color' => 'purple'],
        ['title' => 'Library Hours Extended for Exam Season', 'date' => '2026-02-01', 'days' => 5, 'icon' => 'fa-book-open', 'color' => 'orange'],
    ];

    $announcementsSmall = [
        ['title' => __('admin.dashboard.fee_submission'), 'time' => now()->subDays(2)],
        ['title' => __('admin.dashboard.parent_meeting'), 'time' => now()->subDays(5)],
    ];

    $events = [
        ['title' => 'Annual Science Fair', 'date' => now()->addDays(3), 'color' => 'purple'],
        ['title' => 'Sports Day', 'date' => now()->addDays(10), 'color' => 'green'],
        ['title' => __('admin.dashboard.fee_submission'), 'date' => now()->addDays(14), 'color' => 'blue'],
    ];

    $quickLinks = [
                ['label' => 'Calendar', 'icon' => 'fa-calendar-days', 'color' => 'blue', 'href' => route('admin.timetable.manage.index')],
        ['label' => 'Events', 'icon' => 'fa-star', 'color' => 'purple', 'href' => '#'],
        ['label' => 'Attendance', 'icon' => 'fa-user-check', 'color' => 'green', 'href' => route('admin.reports.index')],
        ['label' => 'Exams', 'icon' => 'fa-file-pen', 'color' => 'orange', 'href' => route('admin.exams.index')],
        ['label' => 'Fees', 'icon' => 'fa-wallet', 'color' => 'cyan', 'href' => route('admin.fees.index')],
        ['label' => 'Reports', 'icon' => 'fa-chart-pie', 'color' => 'pink', 'href' => route('admin.reports.index')],
    ];

    $quickActions = [
        ['label' => 'View Attendance', 'icon' => 'fa-clipboard-check', 'tone' => 'amber', 'href' => route('admin.reports.index')],
        ['label' => 'New Events', 'icon' => 'fa-calendar-plus', 'tone' => 'green', 'href' => '#'],
        ['label' => 'Membership Plans', 'icon' => 'fa-id-card', 'tone' => 'rose', 'href' => route('pricing')],
        ['label' => 'Finance & Accounts', 'icon' => 'fa-coins', 'tone' => 'cyan', 'href' => route('admin.finance.index')],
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
        <section class="branch-dash__hero admin-reveal">
            <div class="branch-dash__hero-glow"></div>
            <div class="branch-dash__hero-shimmer"></div>

            <nav class="branch-dash__crumb" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}">{{ __('admin.dashboard.overall') }}</a>
                <span class="branch-dash__crumb-sep" aria-hidden="true">/</span>
                <span>{{ $branch?->name }}</span>
                <span class="branch-dash__crumb-sep" aria-hidden="true">/</span>
                <span class="branch-dash__crumb-current">{{ __('admin.dashboard.admin_title') }}</span>
            </nav>

            <div class="branch-dash__hero-body">
                <div class="branch-dash__hero-main">
                    <div class="branch-dash__hero-badges">
                        <span class="branch-dash__live">
                            <span class="branch-dash__live-dot"></span>
                            {{ __('admin.dashboard.branch_live') }}
                        </span>
                        @if($currentPlan ?? null)
                            <span class="branch-dash__tag">
                                <i class="fa-solid fa-crown" aria-hidden="true"></i>
                                {{ $currentPlan }}
                            </span>
                        @endif
                    </div>

                    <h1 class="branch-dash__hero-title">{{ $branch?->name ?? __('admin.dashboard.admin_title') }}</h1>
                    <p class="branch-dash__hero-desc">
                        {{ __('admin.dashboard.branch_insights') }}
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
                            <i class="fa-solid fa-user-graduate"></i>3,842 {{ __('admin.dashboard.stats.total_students') }}
                        </span>
                        <span class="branch-dash__chip branch-dash__chip--gold">
                            <i class="fa-solid fa-chart-line"></i>94.2% {{ __('admin.dashboard.stats.attendance_today') }}
                        </span>
                    </div>
                </div>

                <div class="branch-dash__hero-actions">
                    <a href="{{ route('admin.dashboard') }}" class="branch-dash__btn branch-dash__btn--ghost">
                        <i class="fa-solid fa-arrow-left"></i>
                        {{ __('admin.dashboard.back_overall') }}
                    </a>
                    <a href="{{ route('admin.fees.index') }}" class="branch-dash__btn branch-dash__btn--gold">
                        <i class="fa-solid fa-receipt"></i>
                        {{ __('admin.dashboard.fees_details') }}
                    </a>
                </div>
            </div>

            <div class="branch-dash__hero-strip">
                <div class="branch-dash__hero-metric admin-reveal" data-delay="60">
                    <span class="branch-dash__hero-metric-icon branch-dash__hero-metric-icon--green"><i class="fa-solid fa-arrow-trend-up"></i></span>
                    <div>
                        <small>{{ __('admin.dashboard.total_income') }}</small>
                        <strong><span data-counter="84250" data-counter-prefix="{{ $currency }} ">0</span></strong>
                    </div>
                </div>
                <div class="branch-dash__hero-metric admin-reveal" data-delay="120">
                    <span class="branch-dash__hero-metric-icon branch-dash__hero-metric-icon--blue"><i class="fa-solid fa-user-graduate"></i></span>
                    <div>
                        <small>{{ __('admin.dashboard.stats.total_students') }}</small>
                        <strong><span data-counter="3842">0</span></strong>
                    </div>
                </div>
                <div class="branch-dash__hero-metric admin-reveal" data-delay="180">
                    <span class="branch-dash__hero-metric-icon branch-dash__hero-metric-icon--purple"><i class="fa-solid fa-users"></i></span>
                    <div>
                        <small>{{ __('admin.dashboard.stats.total_staff') }}</small>
                        <strong><span data-counter="248">0</span></strong>
                    </div>
                </div>
                <div class="branch-dash__hero-metric admin-reveal" data-delay="240">
                    <span class="branch-dash__hero-metric-icon branch-dash__hero-metric-icon--amber"><i class="fa-solid fa-wallet"></i></span>
                    <div>
                        <small>{{ __('admin.dashboard.stats.fee_pending') }}</small>
                        <strong><span data-counter="18200" data-counter-prefix="{{ $currency }} ">0</span></strong>
                    </div>
                </div>
            </div>
        </section>

    <div class="school-dash__stats stats-grid">
        <div class="school-dash__stat stat-card admin-reveal" data-delay="0">
            <span class="school-dash__stat-blob school-dash__stat-blob--green"></span>
            <div class="stat-card__icon stat-card__icon--green"><i class="fa-solid fa-arrow-trend-up"></i></div>
            <div class="stat-card__content">
                <div class="stat-card__label">{{ __('admin.dashboard.total_income') }}</div>
                <div class="stat-card__value"><span data-counter="84250" data-counter-prefix="{{ $currency }} ">0</span></div>
                <div class="stat-card__change stat-card__change--up">{{ __('admin.dashboard.compared_last_month') }}</div>
            </div>
        </div>
        <div class="school-dash__stat stat-card admin-reveal" data-delay="80">
            <span class="school-dash__stat-blob school-dash__stat-blob--red"></span>
            <div class="stat-card__icon stat-card__icon--red"><i class="fa-solid fa-arrow-trend-down"></i></div>
            <div class="stat-card__content">
                <div class="stat-card__label">{{ __('admin.dashboard.total_outcome') }}</div>
                <div class="stat-card__value"><span data-counter="31480" data-counter-prefix="{{ $currency }} ">0</span></div>
                <div class="stat-card__change stat-card__change--down">{{ __('admin.dashboard.compared_last_month') }}</div>
            </div>
        </div>
        <div class="school-dash__stat stat-card admin-reveal" data-delay="160">
            <span class="school-dash__stat-blob school-dash__stat-blob--blue"></span>
            <div class="stat-card__icon stat-card__icon--blue"><i class="fa-solid fa-user-graduate"></i></div>
            <div class="stat-card__content">
                <div class="stat-card__label">{{ __('admin.dashboard.stats.total_students') }}</div>
                <div class="stat-card__value"><span data-counter="3842">0</span></div>
                <div class="stat-card__change stat-card__change--up">{{ __('admin.dashboard.compared_last_month') }}</div>
            </div>
        </div>
        <div class="school-dash__stat stat-card admin-reveal" data-delay="240">
            <span class="school-dash__stat-blob school-dash__stat-blob--purple"></span>
            <div class="stat-card__icon stat-card__icon--purple"><i class="fa-solid fa-users"></i></div>
            <div class="stat-card__content">
                <div class="stat-card__label">{{ __('admin.dashboard.stats.total_staff') }}</div>
                <div class="stat-card__value"><span data-counter="248">0</span></div>
                <div class="stat-card__change stat-card__change--up">{{ __('admin.dashboard.compared_last_month') }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-8">
            <div class="card card--flat school-dash__card admin-reveal" data-delay="100">
                <div class="card__header">
                    <div>
                        <h3 class="card__title">{{ __('admin.dashboard.fee_overview') }}</h3>
                        <p class="card__subtitle mb-0">{{ __('admin.dashboard.fee_overview_subtitle') }}</p>
                    </div>
                    <span class="school-dash__pill">{{ __('admin.dashboard.this_year') }} <i class="fa-solid fa-chevron-down ms-1"></i></span>
                </div>
                <div class="card__body">
                    <div class="school-dash__fee-badges">
                        <span class="school-dash__fee-badge school-dash__fee-badge--green">{{ __('admin.dashboard.collected') }} ({{ $currency }} 62,400)</span>
                        <span class="school-dash__fee-badge school-dash__fee-badge--amber">{{ __('admin.dashboard.pending') }} ({{ $currency }} 18,200)</span>
                        <span class="school-dash__fee-badge school-dash__fee-badge--orange">{{ __('admin.dashboard.revenue') }} ({{ $currency }} 84,250)</span>
                    </div>
                    <div class="school-dash__area-chart">
                        <svg class="school-dash__area-svg" viewBox="0 0 600 180" preserveAspectRatio="none" aria-hidden="true">
                            <defs>
                                <linearGradient id="feeAreaBlue" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="rgba(37,99,235,0.35)"/>
                                    <stop offset="100%" stop-color="rgba(37,99,235,0.02)"/>
                                </linearGradient>
                                <linearGradient id="feeAreaGreen" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="rgba(34,197,94,0.28)"/>
                                    <stop offset="100%" stop-color="rgba(34,197,94,0.02)"/>
                                </linearGradient>
                            </defs>
                            <path class="school-dash__area-fill school-dash__area-fill--blue" d="M0,120 L100,95 L200,110 L300,70 L400,85 L500,45 L600,60 L600,180 L0,180 Z" fill="url(#feeAreaBlue)"/>
                            <path class="school-dash__area-fill school-dash__area-fill--green" d="M0,140 L100,125 L200,130 L300,100 L400,115 L500,80 L600,95 L600,180 L0,180 Z" fill="url(#feeAreaGreen)"/>
                            <path class="school-dash__area-line school-dash__area-line--blue" d="M0,120 L100,95 L200,110 L300,70 L400,85 L500,45 L600,60"/>
                            <path class="school-dash__area-line school-dash__area-line--green" d="M0,140 L100,125 L200,130 L300,100 L400,115 L500,80 L600,95"/>
                        </svg>
                        <div class="school-dash__area-labels">
                            @foreach (['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'] as $month)
                                <span>{{ $month }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card card--flat school-dash__card admin-reveal" data-delay="180">
                <div class="card__header">
                    <div>
                        <h3 class="card__title">{{ __('admin.dashboard.student_attendance') }}</h3>
                        <p class="card__subtitle mb-0">{{ __('admin.dashboard.attendance_subtitle') }}</p>
                    </div>
                    @include('web.components.button', ['href' => route('admin.reports.index'), 'text' => __('admin.dashboard.view_details'), 'variant' => 'outline'])
                </div>
                <div class="card__body">
                    <div class="school-dash__donut-wrap">
                        <div class="school-dash__donut">
                            <div class="school-dash__donut-center"><span data-counter="3842">0</span></div>
                        </div>
                    </div>
                    <div class="school-dash__legend">
                        <div><span class="dot dot--blue"></span>{{ __('admin.dashboard.attendance.present') }} <strong data-counter="2680">0</strong></div>
                        <div><span class="dot dot--amber"></span>{{ __('admin.dashboard.attendance.late') }} <strong data-counter="380">0</strong></div>
                        <div><span class="dot dot--red"></span>{{ __('admin.dashboard.attendance.absent') }} <strong data-counter="420">0</strong></div>
                        <div><span class="dot dot--cyan"></span>{{ __('admin.dashboard.attendance.leave') }} <strong data-counter="362">0</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-4">
            <div class="card card--flat school-dash__card h-100 admin-reveal" data-delay="120">
                <div class="card__header">
                    <h3 class="card__title mb-0">{{ __('admin.dashboard.upcoming_events') }}</h3>
                    @include('web.components.button', ['href' => '#', 'text' => __('common.buttons.add'), 'icon' => 'fa-plus', 'variant' => 'outline'])
                </div>
                <div class="card__body school-dash__list">
                    @foreach ($events as $event)
                        <div class="school-dash__event admin-reveal" data-delay="{{ $loop->index * 60 }}">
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
            <div class="card card--flat school-dash__card h-100 admin-reveal" data-delay="160">
                <div class="card__header">
                    <h3 class="card__title mb-0">{{ __('admin.dashboard.announcements') }}</h3>
                    @include('web.components.button', ['href' => route('admin.announcements.index'), 'text' => __('common.buttons.view_all'), 'variant' => 'outline'])
                </div>
                <div class="card__body school-dash__list">
                    @foreach ($announcementsSmall as $item)
                        <div class="school-dash__announce admin-reveal" data-delay="{{ $loop->index * 60 }}">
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
            <div class="card card--flat school-dash__card h-100 admin-reveal" data-delay="200">
                <div class="card__header"><h3 class="card__title mb-0">{{ __('admin.dashboard.quick_links') }}</h3></div>
                <div class="card__body">
                    <div class="school-dash__quick-grid">
                        @foreach ($quickLinks as $link)
                            <a href="{{ $link['href'] }}" class="school-dash__quick-link school-dash__quick-link--{{ $link['color'] }} admin-reveal" data-delay="{{ $loop->index * 50 }}">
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
            <div class="card card--flat school-dash__card admin-reveal" data-delay="100">
                <div class="card__header">
                    <div>
                        <h3 class="card__title mb-0">{{ __('admin.dashboard.total_profit') }}</h3>
                        <p class="card__subtitle mb-0">{{ __('admin.dashboard.total_profit_sub') }}</p>
                    </div>
                    <span class="school-dash__pill">01 - 18 Feb 2026</span>
                </div>
                <div class="card__body">
                    <div class="school-dash__rings">
                        @foreach ([['label' => 'Income', 'percent' => 70, 'color' => '#2563EB'], ['label' => 'Profit', 'percent' => 90, 'color' => '#22C55E'], ['label' => 'Expenses', 'percent' => 60, 'color' => '#EF4444']] as $ring)
                            <div class="school-dash__ring-item admin-reveal" data-delay="{{ $loop->index * 80 }}">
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
            <div class="card card--flat school-dash__card admin-reveal" data-delay="160">
                <div class="card__header">
                    <h3 class="card__title mb-0">{{ __('admin.dashboard.announcements') }}</h3>
                    <a href="{{ route('admin.announcements.index') }}" class="school-dash__link">{{ __('common.buttons.view_all') }}</a>
                </div>
                <div class="card__body school-dash__list">
                    @foreach ($announcementsLarge as $item)
                        <div class="school-dash__announce-row admin-reveal" data-delay="{{ $loop->index * 70 }}">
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
                <div class="card card--flat school-dash__card admin-reveal" data-delay="{{ $loop->index * 100 }}">
                    <div class="card__header">
                        <div>
                            <h3 class="card__title mb-0">{{ __('admin.dashboard.yearly_analytics') }}</h3>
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
                            <svg viewBox="0 0 300 60" preserveAspectRatio="none" class="school-dash__sparkline-svg">
                                <path class="school-dash__sparkline-area" d="M0,45 L30,38 L60,42 L90,28 L120,32 L150,18 L180,24 L210,15 L240,20 L270,10 L300,14 L300,60 L0,60 Z"/>
                                <path class="school-dash__sparkline-line" d="M0,45 L30,38 L60,42 L90,28 L120,32 L150,18 L180,24 L210,15 L240,20 L270,10 L300,14"/>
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
                <a href="{{ $action['href'] }}" class="school-dash__action-card school-dash__action-card--{{ $action['tone'] }} admin-reveal" data-delay="{{ $loop->index * 60 }}">
                    <span class="school-dash__action-icon"><i class="fa-solid {{ $action['icon'] }}"></i></span>
                    <span class="school-dash__action-label">{{ $action['label'] }}</span>
                    <i class="fa-solid fa-chevron-right school-dash__action-arrow"></i>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="school-dash__hero school-dash__hero--green admin-reveal" data-delay="80">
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
            <div class="school-dash__hero school-dash__hero--navy admin-reveal" data-delay="140">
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
            <div class="card card--flat school-dash__card admin-reveal" data-delay="100">
                <div class="card__header">
                    <h3 class="card__title mb-0">{{ __('admin.dashboard.student_activity') }}</h3>
                    <div class="d-flex gap-2">
                        @include('web.components.button', ['href' => '#', 'text' => __('common.buttons.add'), 'icon' => 'fa-plus', 'variant' => 'primary'])
                        <a href="#" class="school-dash__link">{{ __('common.buttons.view_all') }}</a>
                    </div>
                </div>
                <div class="card__body school-dash__list">
                    @foreach ($activities as $activity)
                        <div class="school-dash__activity admin-reveal" data-delay="{{ $loop->index * 70 }}">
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
            <div class="card card--flat school-dash__card admin-reveal" data-delay="160">
                <div class="card__header">
                    <h3 class="card__title mb-0">{{ __('admin.dashboard.todo') }}</h3>
                    <div class="d-flex gap-2">
                        @include('web.components.button', ['href' => route('admin.todos.index'), 'text' => __('common.buttons.add'), 'icon' => 'fa-plus', 'variant' => 'primary'])
                        <a href="{{ route('admin.todos.index') }}" class="school-dash__link">{{ __('common.buttons.view_all') }}</a>
                    </div>
                </div>
                <div class="card__body school-dash__list">
                    @foreach ($todos as $todo)
                        <div class="school-dash__todo admin-reveal" data-delay="{{ $loop->index * 70 }}">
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

    <div class="card card--flat school-dash__card school-dash__finance admin-reveal" data-delay="80">
        <div class="card__header flex-wrap gap-3">
            <div>
                <h3 class="card__title mb-0">{{ __('admin.dashboard.finance_transactions') }}</h3>
                <p class="card__subtitle mb-0">{{ __('admin.dashboard.finance_subtitle') }}</p>
            </div>
            <div class="d-flex flex-wrap gap-2 ms-auto">
                <div class="school-dash__search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" placeholder="{{ __('common.buttons.search') }}...">
                </div>
                @include('web.components.button', ['type' => 'button', 'text' => __('admin.dashboard.export'), 'icon' => 'fa-download', 'variant' => 'primary'])
            </div>
        </div>
        <div class="card__body pt-0">
            <div class="school-dash__filters">
                <button type="button" class="school-dash__filter is-active" data-filter="all">All <span>125</span></button>
                <button type="button" class="school-dash__filter" data-filter="outgoing">Outgoing <span>42</span></button>
                <button type="button" class="school-dash__filter" data-filter="incoming">Incoming <span>83</span></button>
            </div>
            <div class="table-wrapper border-0">
                <table class="table table-hover mb-0 admin-table">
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
                            <tr class="admin-table__row" data-type="{{ $tx['type'] }}" style="--row-index: {{ $loop->index }};">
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
