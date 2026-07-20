@php
    use App\Helpers\DateHelper;

    $school = $school ?? $adminSchool ?? null;
    $subscription = $subscription ?? $adminSubscription ?? null;
    $branches = $branches ?? collect();
    $sessions = $sessions ?? collect();
    $daysUsed = (int) ($subscriptionDaysUsed ?? 0);
    $daysTotal = max(1, (int) ($subscriptionDaysTotal ?? 180));
    $daysRemaining = (int) ($subscriptionDaysRemaining ?? 0);
    $subscriptionProgress = min(100, round(($daysUsed / $daysTotal) * 100));
    $currency = $school?->currency ?? __('admin.dashboard.currency');
    $planMonths = $subscription?->plan?->duration_days
        ? max(1, (int) round($subscription->plan->duration_days / 30))
        : 6;
@endphp

<div class="admin-dashboard students-page admin-module-page">
    <div class="admin-dashboard__ambient" aria-hidden="true">
        <span class="admin-dashboard__orb admin-dashboard__orb--1"></span>
        <span class="admin-dashboard__orb admin-dashboard__orb--2"></span>
        <span class="admin-dashboard__orb admin-dashboard__orb--3"></span>
    </div>

    <div class="admin-dashboard__content">
        @php
            $dashboardStats = [
                ['label' => __('admin.dashboard.stats.total_students'), 'value' => 1240, 'icon' => 'fa-user-graduate', 'tone' => 'blue'],
                ['label' => __('admin.settings.total_teachers'), 'value' => 86, 'icon' => 'fa-chalkboard-user', 'tone' => 'green'],
                ['label' => __('admin.dashboard.stats.total_branches'), 'value' => max($branches->count(), 4), 'icon' => 'fa-building', 'tone' => 'orange'],
                ['label' => __('admin.dashboard.stats.monthly_revenue'), 'value' => 249999, 'icon' => 'fa-sack-dollar', 'tone' => 'purple'],
            ];
        @endphp

        @include('web.components.students-stat-cards', ['cards' => $dashboardStats, 'class' => 'admin-reveal'])

        <div class="row g-4 mb-4">
            <div class="col-lg-7">
                <div class="card card--flat h-100 students-panel admin-reveal" data-delay="120">
                    <div class="card__header">
                        <div>
                            <h3 class="card__title mb-0">{{ __('admin.settings.school_profile') }}</h3>
                            <p class="card__subtitle mb-0">{{ __('admin.settings.profile_subtitle') }}</p>
                        </div>
                    </div>
                    <div class="card__body">
                        <form action="{{ route('admin.settings.profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label class="form-label">{{ __('admin.settings.logo') }}</label>
                                <div class="d-flex align-items-center gap-3">
                                    <label for="dashboard-logo" class="profile-logo-upload mb-0">
                                        <i class="fa-solid fa-camera"></i>
                                    </label>
                                    <div class="flex-grow-1">
                                        <input type="file" name="logo" id="dashboard-logo" class="form-control" accept="image/*">
                                        <small class="text-muted">{{ __('admin.settings.upload_logo') }}</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    @include('web.components.input', [
                                        'name' => 'name',
                                        'label' => __('admin.settings.school_name'),
                                        'icon' => 'fa-school',
                                        'value' => old('name', $school?->name),
                                        'required' => true,
                                    ])
                                </div>
                                <div class="col-md-6">
                                    @include('web.components.input', [
                                        'name' => 'email',
                                        'type' => 'email',
                                        'label' => __('admin.settings.email'),
                                        'icon' => 'fa-envelope',
                                        'value' => old('email', $school?->email),
                                    ])
                                </div>
                                <div class="col-md-6">
                                    @include('web.components.input', [
                                        'name' => 'phone',
                                        'label' => __('admin.settings.phone'),
                                        'icon' => 'fa-phone',
                                        'value' => old('phone', $school?->phone),
                                    ])
                                </div>
                                <div class="col-md-6">
                                    @include('web.components.input', [
                                        'name' => 'address',
                                        'label' => __('admin.settings.address'),
                                        'icon' => 'fa-location-dot',
                                        'value' => old('address', $school?->address),
                                    ])
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                @include('web.components.button', [
                                    'type' => 'button',
                                    'text' => __('common.buttons.cancel'),
                                    'variant' => 'outline',
                                ])
                                @include('web.components.button', [
                                    'type' => 'submit',
                                    'text' => __('admin.settings.save_profile'),
                                    'icon' => 'fa-floppy-disk',
                                    'variant' => 'navy',
                                ])
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card card--flat h-100 students-panel admin-reveal" data-delay="200">
                    <div class="card__header">
                        <div>
                            <h3 class="card__title mb-0">{{ __('admin.dashboard.subscription_status') }}</h3>
                        </div>
                        @include('web.components.badge', [
                            'type' => 'success',
                            'text' => __('admin.subscription.active'),
                        ])
                    </div>
                    <div class="card__body">
                        @if ($subscription)
                            <div class="subscription-plan-box">
                                <div class="text-muted small text-uppercase mb-1">{{ __('admin.subscription.plan') }}</div>
                                <div class="d-flex justify-content-between align-items-start gap-3">
                                    <div>
                                        <h4 class="mb-1">
                                            {{ $subscription->plan?->name }}
                                            — {{ $planMonths }} {{ __('admin.settings.months') }}
                                        </h4>
                                        <div class="text-muted small">
                                            {{ __('admin.subscription.expires_on') }}:
                                            <strong>{{ DateHelper::formatLong($subscription->expires_at) }}</strong>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-bold">{{ $currency }} {{ number_format($subscription->amount_paid) }}</div>
                                        <div class="text-muted small">{{ __('admin.subscription.billed_once') }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small">
                                    {{ __('admin.subscription.days_remaining', ['days' => $daysRemaining]) }}
                                </span>
                                <span class="small fw-medium">
                                    {{ $daysRemaining }} / {{ $daysTotal }}
                                </span>
                            </div>

                            <div class="progress admin-progress mb-4" style="height: 8px;">
                                <div class="progress-bar bg-primary admin-progress__bar"
                                     role="progressbar"
                                     data-progress="{{ $subscriptionProgress }}"
                                     style="width: 0;"></div>
                            </div>
                        @else
                            <p class="text-muted">{{ __('admin.subscription.no_subscription') }}</p>
                        @endif

                        @include('web.components.button', [
                            'href' => route('pricing'),
                            'text' => __('admin.subscription.upgrade'),
                            'icon' => 'fa-bolt',
                            'variant' => 'navy',
                            'class' => 'w-100',
                        ])
                    </div>
                </div>
            </div>
        </div>

        <div class="card card--flat mb-4 students-panel admin-reveal" data-delay="160">
            <div class="card__header">
                <div>
                    <h3 class="card__title mb-0">{{ __('admin.settings.branch_creation') }}</h3>
                    <p class="card__subtitle mb-0">{{ __('admin.settings.branch_subtitle') }}</p>
                </div>
                @include('web.components.button', [
                    'href' => '#addBranchModal',
                    'text' => __('admin.settings.add_branch'),
                    'icon' => 'fa-plus',
                    'variant' => 'navy',
                ])
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>{{ __('admin.branches.name') }}</th>
                                <th>{{ __('admin.branches.city') }}</th>
                                <th>{{ __('admin.branches.principal') }}</th>
                                <th>{{ __('admin.branches.status') }}</th>
                                <th class="text-end">{{ __('admin.branches.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($branches as $branch)
                                <tr class="admin-table__row" style="--row-index: {{ $loop->index }};">
                                    <td class="fw-semibold">
                                        <a href="{{ route('admin.dashboard.branch', $branch) }}" class="branch-table__link">
                                            {{ $branch->name }}
                                            <i class="fa-solid fa-arrow-up-right-from-square branch-table__link-icon"></i>
                                        </a>
                                    </td>
                                    <td>{{ $branch->city }}</td>
                                    <td>{{ $branch->principal_name }}</td>
                                    <td>
                                        @include('web.components.badge', [
                                            'type' => $branch->status === 'active' ? 'success' : 'info',
                                            'text' => $branch->status === 'active' ? __('admin.branches.active') : __('admin.branches.inactive'),
                                        ])
                                    </td>
                                    <td>
                                        <div class="table__actions justify-content-end">
                                            <button type="button" class="btn btn-sm btn-dark-subtle" title="{{ __('common.buttons.edit') }}">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                            <form action="{{ route('admin.settings.branches.destroy', $branch) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger-subtle" title="{{ __('common.buttons.delete') }}" onclick="return confirm(@json(__('common.messages.confirm_delete')))">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">{{ __('admin.branches.no_branches') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card card--flat students-panel admin-reveal" data-delay="240">
            <div class="card__header">
                <div>
                    <h3 class="card__title mb-0">{{ __('admin.settings.academic_session_setup') }}</h3>
                    <p class="card__subtitle mb-0">{{ __('admin.settings.session_subtitle') }}</p>
                </div>
                @include('web.components.button', [
                    'href' => '#',
                    'text' => __('admin.settings.add_session'),
                    'icon' => 'fa-plus',
                    'variant' => 'outline',
                ])
            </div>
            <div class="card__body">
                @forelse ($sessions as $session)
                    <div class="session-card {{ $session->is_active ? 'is-active' : '' }} admin-reveal" data-delay="{{ $loop->index * 80 }}">
                        <div class="d-flex align-items-start justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="session-card__icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </div>
                                <div>
                                    <h4 class="mb-1">
                                        @if ($session->is_active)
                                            {{ __('admin.sessions.current_session', ['title' => $session->title]) }}
                                        @else
                                            {{ $session->title }}
                                        @endif
                                    </h4>
                                    <p class="text-muted small mb-0">
                                        {{ $session->is_active ? __('admin.sessions.active_year') : __('admin.sessions.inactive_year') }}
                                    </p>
                                </div>
                            </div>
                            @include('web.components.badge', [
                                'type' => $session->is_active ? 'success' : 'info',
                                'text' => $session->is_active ? __('admin.sessions.active') : __('admin.sessions.inactive'),
                            ])
                        </div>

                        <div class="session-card__dates">
                            <div class="date-field">
                                <div class="date-field__label">{{ __('admin.sessions.start_date') }}</div>
                                <div class="date-field__value">
                                    <i class="fa-regular fa-calendar me-2 text-muted"></i>
                                    {{ DateHelper::formatLong($session->start_date) }}
                                </div>
                            </div>
                            <div class="date-field">
                                <div class="date-field__label">{{ __('admin.sessions.end_date') }}</div>
                                <div class="date-field__value">
                                    <i class="fa-regular fa-calendar me-2 text-muted"></i>
                                    {{ DateHelper::formatLong($session->end_date) }}
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0">{{ __('admin.sessions.no_sessions') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
