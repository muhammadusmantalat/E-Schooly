@extends('web.layouts.admin')

@section('content')
    <div class="students-page school-module-page">
        <div class="row g-3 mb-4">
            @foreach ([
                ['key' => 'schools', 'icon' => 'fa-school', 'tone' => 'blue', 'route' => 'admin.schools.index'],
                ['key' => 'earnings', 'icon' => 'fa-coins', 'tone' => 'green', 'route' => 'admin.schools.index', 'format' => 'money'],
                ['key' => 'plans', 'icon' => 'fa-crown', 'tone' => 'amber', 'route' => 'admin.plans.index'],
            ] as $card)
                @php
                    $value = $stats[$card['key']] ?? 0;
                    $display = ($card['format'] ?? null) === 'money'
                        ? number_format((float) $value, 0)
                        : $value;
                @endphp
                <div class="col-12 col-md-4">
                    <a href="{{ route($card['route']) }}" class="text-decoration-none">
                        <div class="students-stat students-stat--{{ $card['tone'] }} school-reveal">
                            <div class="students-stat__icon"><i class="fa-solid {{ $card['icon'] }}"></i></div>
                            <div class="students-stat__value">{{ $display }}</div>
                            <div class="students-stat__label">{{ __('admin.dashboard.stats.' . $card['key']) }}</div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="students-panel card card--flat school-reveal">
                    <div class="students-panel__head">
                        <h3 class="students-panel__title">{{ __('admin.dashboard.recent_schools') }}</h3>
                        <a href="{{ route('admin.schools.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('admin.dashboard.view_all') }}</a>
                    </div>
                    <div class="card__body p-0">
                        <div class="table-wrapper border-0">
                            <table class="table students-table mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('admin.table.name') }}</th>
                                        <th>{{ __('admin.table.plan') }}</th>
                                        <th>{{ __('admin.table.country') }}</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recentSchools as $school)
                                        <tr>
                                            <td><strong>{{ $school->name }}</strong></td>
                                            <td>{{ $school->subscription?->plan?->name ?? '—' }}</td>
                                            <td>{{ $school->country }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('admin.schools.show', $school) }}" class="students-table__action"><i class="fa-solid fa-eye"></i></a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-muted text-center py-4">{{ __('admin.dashboard.no_schools') }}</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="students-panel card card--flat school-reveal" data-delay="80">
                    <div class="students-panel__head">
                        <h3 class="students-panel__title">{{ __('admin.dashboard.recent_contacts') }}</h3>
                        <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('admin.dashboard.view_all') }}</a>
                    </div>
                    <div class="card__body p-0">
                        <div class="table-wrapper border-0">
                            <table class="table students-table mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('admin.contacts.from') }}</th>
                                        <th>{{ __('admin.contacts.status') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recentContacts as $msg)
                                        <tr>
                                            <td>
                                                <a href="{{ route('admin.contacts.show', $msg) }}" class="text-decoration-none">
                                                    <strong>{{ $msg->name }}</strong>
                                                    <div class="small text-muted">{{ $msg->email }}</div>
                                                </a>
                                            </td>
                                            <td><span class="badge bg-secondary">{{ $msg->status }}</span></td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="2" class="text-muted text-center py-4">{{ __('admin.dashboard.no_contacts') }}</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
