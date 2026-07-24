@extends('web.layouts.admin')

@section('content')
    <div class="students-page school-module-page">
        <div class="students-page__top school-reveal">
            <div class="students-page__top-actions">
                @include('web.components.button', [
                    'href' => route('admin.branches.index', ['school_id' => $school->id]),
                    'text' => __('admin.schools.view_branches'),
                    'variant' => 'outline',
                ])
                @include('web.components.button', [
                    'href' => route('admin.schools.edit', $school),
                    'text' => __('common.buttons.edit'),
                    'icon' => 'fa-pen',
                    'variant' => 'navy',
                ])
            </div>
        </div>

        <div class="row g-3 mb-4">
            @foreach ([
                ['label' => __('admin.schools.branches_count'), 'value' => $school->branches_count, 'tone' => 'blue'],
                ['label' => __('admin.schools.admins_count'), 'value' => $school->admins_count, 'tone' => 'green'],
                ['label' => __('admin.schools.students_count'), 'value' => $school->students_count, 'tone' => 'amber'],
                ['label' => __('admin.schools.teachers_count'), 'value' => $school->teachers_count, 'tone' => 'purple'],
            ] as $stat)
                <div class="col-6 col-lg-3">
                    <div class="students-stat students-stat--{{ $stat['tone'] }} school-reveal">
                        <div class="students-stat__value">{{ $stat['value'] }}</div>
                        <div class="students-stat__label">{{ $stat['label'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="students-panel card card--flat school-reveal">
                    <div class="students-panel__head">
                        <h3 class="students-panel__title">{{ __('admin.schools.details') }}</h3>
                    </div>
                    <div class="card__body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4 text-muted">{{ __('admin.table.email') }}</dt>
                            <dd class="col-sm-8">{{ $school->email ?? '—' }}</dd>
                            <dt class="col-sm-4 text-muted">{{ __('admin.table.phone') }}</dt>
                            <dd class="col-sm-8">{{ $school->phone ?? '—' }}</dd>
                            <dt class="col-sm-4 text-muted">{{ __('admin.table.country') }}</dt>
                            <dd class="col-sm-8">{{ $school->country }} / {{ $school->currency }}</dd>
                            <dt class="col-sm-4 text-muted">{{ __('admin.schools.plan') }}</dt>
                            <dd class="col-sm-8">{{ $school->subscription?->plan?->name ?? '—' }} ({{ $school->subscription?->status ?? '—' }})</dd>
                            <dt class="col-sm-4 text-muted">Address</dt>
                            <dd class="col-sm-8">{{ $school->address ?? '—' }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="students-panel card card--flat school-reveal" data-delay="80">
                    <div class="students-panel__head">
                        <h3 class="students-panel__title">{{ __('admin.menu.branches') }}</h3>
                    </div>
                    <div class="card__body p-0">
                        <div class="table-wrapper border-0">
                            <table class="table students-table mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('admin.table.name') }}</th>
                                        <th>{{ __('admin.branches.city') }}</th>
                                        <th>{{ __('admin.branches.status') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($school->branches as $branch)
                                        <tr>
                                            <td><strong>{{ $branch->name }}</strong></td>
                                            <td>{{ $branch->city }}</td>
                                            <td><span class="badge bg-{{ $branch->status === 'active' ? 'success' : 'secondary' }}">{{ $branch->status }}</span></td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-muted text-center py-3">{{ __('admin.branches.no_results') }}</td></tr>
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
