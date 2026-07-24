@php
    use App\Helpers\DateHelper;

    $school = $school ?? $adminSchool ?? null;
    $subscription = $subscription ?? $adminSubscription ?? null;
    $branches = $branches ?? collect();
    $sessions = $sessions ?? collect();
    $stats = $stats ?? [
        'students' => 0,
        'teachers' => 0,
        'branches' => $branches->count(),
        'monthly_revenue' => 0,
    ];
    $daysUsed = (int) ($subscriptionDaysUsed ?? 0);
    $daysTotal = max(1, (int) ($subscriptionDaysTotal ?? 180));
    $daysRemaining = (int) ($subscriptionDaysRemaining ?? 0);
    $subscriptionProgress = min(100, round(($daysUsed / $daysTotal) * 100));
    $currency = $schoolCurrency
        ?? ($school?->displayCurrency() ?? 'AFN');
    $planMonths = $subscription?->plan?->duration_days
        ? max(1, (int) round($subscription->plan->duration_days / 30))
        : 6;
    $subStatus = $subscription?->status ?? 'expired';
    $subBadgeType = $subStatus === 'active' ? 'success' : ($subStatus === 'cancelled' ? 'danger' : 'warning');
    $logoUrl = $school?->logo ? asset('storage/'.$school->logo) : null;
@endphp

<div class="school-dashboard students-page school-module-page">
    <div class="school-dashboard__ambient" aria-hidden="true">
        <span class="school-dashboard__orb school-dashboard__orb--1"></span>
        <span class="school-dashboard__orb school-dashboard__orb--2"></span>
        <span class="school-dashboard__orb school-dashboard__orb--3"></span>
    </div>

    <div class="school-dashboard__content">
        @php
            $dashboardStats = [
                ['label' => __('school.dashboard.stats.total_students'), 'value' => $stats['students'], 'icon' => 'fa-user-graduate', 'tone' => 'blue'],
                ['label' => __('school.settings.total_teachers'), 'value' => $stats['teachers'], 'icon' => 'fa-chalkboard-user', 'tone' => 'green'],
                ['label' => __('school.dashboard.stats.total_branches'), 'value' => $stats['branches'], 'icon' => 'fa-building', 'tone' => 'orange'],
                ['label' => __('school.dashboard.stats.monthly_revenue'), 'value' => $stats['monthly_revenue'], 'icon' => 'fa-sack-dollar', 'tone' => 'purple'],
            ];
        @endphp

        @include('web.components.students-stat-cards', ['cards' => $dashboardStats, 'class' => 'school-reveal'])

        <div class="row g-4 mb-4">
            <div class="col-lg-7">
                <div class="card card--flat h-100 students-panel school-reveal" data-delay="120">
                    <div class="card__header">
                        <div>
                            <h3 class="card__title mb-0">{{ __('school.settings.school_profile') }}</h3>
                            <p class="card__subtitle mb-0">{{ __('school.settings.profile_subtitle') }}</p>
                        </div>
                    </div>
                    <div class="card__body">
                        @schoolOwner
                            <form action="{{ route('school.settings.profile.update') }}" method="POST" enctype="multipart/form-data" id="schoolProfileForm">
                                @csrf
                                @method('PUT')

                                <div class="mb-4">
                                    <label class="form-label">{{ __('school.settings.logo') }}</label>
                                    <div class="d-flex align-items-center gap-3">
                                        <label for="dashboard-logo" class="profile-logo-upload mb-0" style="{{ $logoUrl ? 'background-image:url('.$logoUrl.');background-size:cover;background-position:center;' : '' }}">
                                            @unless ($logoUrl)
                                                <i class="fa-solid fa-camera"></i>
                                            @endunless
                                        </label>
                                        <div class="flex-grow-1">
                                            <input type="file" name="logo" id="dashboard-logo" class="form-control" accept="image/*">
                                            <small class="text-muted">{{ __('school.settings.upload_logo') }}</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        @include('web.components.input', [
                                            'name' => 'name',
                                            'label' => __('school.settings.school_name'),
                                            'icon' => 'fa-school',
                                            'value' => old('name', $school?->name),
                                            'required' => true,
                                        ])
                                    </div>
                                    <div class="col-md-6">
                                        @include('web.components.input', [
                                            'name' => 'email',
                                            'type' => 'email',
                                            'label' => __('school.settings.email'),
                                            'icon' => 'fa-envelope',
                                            'value' => old('email', $school?->email),
                                        ])
                                    </div>
                                    <div class="col-md-6">
                                        @include('web.components.input', [
                                            'name' => 'phone',
                                            'label' => __('school.settings.phone'),
                                            'icon' => 'fa-phone',
                                            'value' => old('phone', $school?->phone),
                                        ])
                                    </div>
                                    <div class="col-md-6">
                                        @include('web.components.input', [
                                            'name' => 'address',
                                            'label' => __('school.settings.address'),
                                            'icon' => 'fa-location-dot',
                                            'value' => old('address', $school?->address),
                                        ])
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="reset" class="btn btn-outline-secondary" id="profileResetBtn">
                                        {{ __('school.settings.cancel_changes') }}
                                    </button>
                                    @include('web.components.button', [
                                        'type' => 'submit',
                                        'text' => __('school.settings.save_profile'),
                                        'icon' => 'fa-floppy-disk',
                                        'variant' => 'navy',
                                    ])
                                </div>
                            </form>
                        @else
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="text-muted small">{{ __('school.settings.school_name') }}</div>
                                    <div class="fw-semibold">{{ $school?->name ?? '—' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small">{{ __('school.settings.email') }}</div>
                                    <div class="fw-semibold">{{ $school?->email ?? '—' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small">{{ __('school.settings.phone') }}</div>
                                    <div class="fw-semibold">{{ $school?->phone ?? '—' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small">{{ __('school.settings.address') }}</div>
                                    <div class="fw-semibold">{{ $school?->address ?? '—' }}</div>
                                </div>
                            </div>
                        @endschoolOwner
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card card--flat h-100 students-panel school-reveal" data-delay="200">
                    <div class="card__header">
                        <div>
                            <h3 class="card__title mb-0">{{ __('school.dashboard.subscription_status') }}</h3>
                        </div>
                        @php
                            $subLabel = match ($subStatus) {
                                'active' => __('school.subscription.active'),
                                'cancelled' => __('school.subscription.cancelled'),
                                'expired' => __('school.subscription.expired'),
                                default => ucfirst($subStatus),
                            };
                        @endphp
                        @include('web.components.badge', [
                            'type' => $subBadgeType,
                            'text' => $subLabel,
                        ])
                    </div>
                    <div class="card__body">
                        @if ($subscription)
                            <div class="subscription-plan-box">
                                <div class="text-muted small text-uppercase mb-1">{{ __('school.subscription.plan') }}</div>
                                <div class="d-flex justify-content-between align-items-start gap-3">
                                    <div>
                                        <h4 class="mb-1">
                                            {{ $subscription->plan?->name }}
                                            — {{ $planMonths }} {{ __('school.settings.months') }}
                                        </h4>
                                        <div class="text-muted small">
                                            {{ __('school.subscription.expires_on') }}:
                                            <strong>{{ DateHelper::formatLong($subscription->expires_at) }}</strong>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-bold">{{ $currency }} {{ number_format($subscription->amount_paid) }}</div>
                                        <div class="text-muted small">{{ __('school.subscription.billed_once') }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small">
                                    {{ __('school.subscription.days_remaining', ['days' => $daysRemaining]) }}
                                </span>
                                <span class="small fw-medium">
                                    {{ $daysRemaining }} / {{ $daysTotal }}
                                </span>
                            </div>

                            <div class="progress school-progress mb-4" style="height: 8px;">
                                <div class="progress-bar bg-primary school-progress__bar"
                                     role="progressbar"
                                     data-progress="{{ $subscriptionProgress }}"
                                     style="width: 0;"></div>
                            </div>
                        @else
                            <p class="text-muted">{{ __('school.subscription.no_subscription') }}</p>
                        @endif

                        @include('web.components.button', [
                            'href' => route('pricing'),
                            'text' => __('school.subscription.upgrade'),
                            'icon' => 'fa-bolt',
                            'variant' => 'navy',
                            'class' => 'w-100',
                        ])
                    </div>
                </div>
            </div>
        </div>

        <div class="card card--flat mb-4 students-panel school-reveal" data-delay="160">
            <div class="card__header">
                <div>
                    <h3 class="card__title mb-0">{{ __('school.settings.branch_creation') }}</h3>
                    <p class="card__subtitle mb-0">{{ __('school.settings.branch_subtitle') }}</p>
                </div>
                @schoolOwner
                    @include('web.components.button', [
                        'href' => '#addBranchModal',
                        'text' => __('school.settings.add_branch'),
                        'icon' => 'fa-plus',
                        'variant' => 'navy',
                    ])
                @endschoolOwner
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table">
                        <thead>
                            <tr>
                                <th>{{ __('school.branches.name') }}</th>
                                <th>{{ __('school.branches.city') }}</th>
                                <th>{{ __('school.branches.principal') }}</th>
                                <th>{{ __('school.branches.status') }}</th>
                                @schoolOwner
                                    <th class="text-end">{{ __('school.branches.actions') }}</th>
                                @endschoolOwner
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($branches as $branch)
                                <tr class="school-table__row" style="--row-index: {{ $loop->index }};">
                                    <td class="fw-semibold">
                                        <a href="{{ route('school.dashboard.branch', $branch) }}" class="branch-table__link">
                                            {{ $branch->name }}
                                            <i class="fa-solid fa-arrow-up-right-from-square branch-table__link-icon"></i>
                                        </a>
                                    </td>
                                    <td>{{ $branch->city }}</td>
                                    <td>{{ $branch->principal_name }}</td>
                                    <td>
                                        @include('web.components.badge', [
                                            'type' => $branch->status === 'active' ? 'success' : 'info',
                                            'text' => $branch->status === 'active' ? __('school.branches.active') : __('school.branches.inactive'),
                                        ])
                                    </td>
                                    @schoolOwner
                                    <td>
                                        <div class="table-actions">
                                            <button type="button"
                                                    class="table-action table-action--edit js-edit-branch"
                                                    title="{{ __('common.buttons.edit') }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editBranchModal"
                                                    data-id="{{ $branch->id }}"
                                                    data-name="{{ $branch->name }}"
                                                    data-city="{{ $branch->city }}"
                                                    data-principal="{{ $branch->principal_name }}"
                                                    data-status="{{ $branch->status }}"
                                                    data-action="{{ route('school.settings.branches.update', $branch) }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <button type="button"
                                                    class="table-action table-action--delete"
                                                    title="{{ __('common.buttons.delete') }}"
                                                    data-delete-confirm
                                                    data-delete-url="{{ route('school.settings.branches.destroy', $branch) }}"
                                                    data-delete-message="{{ __('common.messages.confirm_delete') }}">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </div>
                                    </td>
                                    @endschoolOwner
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">{{ __('school.branches.no_branches') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card card--flat students-panel school-reveal" data-delay="240">
            <div class="card__header">
                <div>
                    <h3 class="card__title mb-0">{{ __('school.settings.academic_session_setup') }}</h3>
                    <p class="card__subtitle mb-0">{{ __('school.settings.session_subtitle') }}</p>
                </div>
                @schoolOwner
                    @include('web.components.button', [
                        'href' => '#addSessionModal',
                        'text' => __('school.settings.add_session'),
                        'icon' => 'fa-plus',
                        'variant' => 'navy',
                    ])
                @endschoolOwner
            </div>
            <div class="card__body">
                @forelse ($sessions as $session)
                    <div class="session-card {{ $session->is_active ? 'is-active' : '' }} school-reveal" data-delay="{{ $loop->index * 80 }}">
                        <div class="d-flex align-items-start justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="session-card__icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </div>
                                <div>
                                    <h4 class="mb-1">
                                        @if ($session->is_active)
                                            {{ __('school.sessions.current_session', ['title' => $session->title]) }}
                                        @else
                                            {{ $session->title }}
                                        @endif
                                    </h4>
                                    <p class="text-muted small mb-0">
                                        {{ $session->is_active ? __('school.sessions.active_year') : __('school.sessions.inactive_year') }}
                                    </p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                @include('web.components.badge', [
                                    'type' => $session->is_active ? 'success' : 'info',
                                    'text' => $session->is_active ? __('school.sessions.active') : __('school.sessions.inactive'),
                                ])
                                @schoolOwner
                                    @unless ($session->is_active)
                                        <form action="{{ route('school.settings.sessions.activate', $session) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-navy">
                                                {{ __('school.settings.activate_session') }}
                                            </button>
                                        </form>
                                    @endunless
                                @endschoolOwner
                            </div>
                        </div>

                        <div class="session-card__dates">
                            <div class="date-field">
                                <div class="date-field__label">{{ __('school.sessions.start_date') }}</div>
                                <div class="date-field__value">
                                    <i class="fa-regular fa-calendar me-2 text-muted"></i>
                                    {{ DateHelper::formatLong($session->start_date) }}
                                </div>
                            </div>
                            <div class="date-field">
                                <div class="date-field__label">{{ __('school.sessions.end_date') }}</div>
                                <div class="date-field__value">
                                    <i class="fa-regular fa-calendar me-2 text-muted"></i>
                                    {{ DateHelper::formatLong($session->end_date) }}
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0">{{ __('school.sessions.no_sessions') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
