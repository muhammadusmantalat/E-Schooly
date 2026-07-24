@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('title', $pageTitle)

@section('content')
    <div class="teacher-module-page school-module-page students-page">
        @php
            $start = $activeSession?->start_date;
            $end = $activeSession?->end_date;
            $totalDays = ($start && $end) ? $start->diffInDays($end) + 1 : 0;
            $workingDays = $totalDays > 0 ? (int) round($totalDays * 0.6) : 0;
            $holidays = max(0, $totalDays - $workingDays);
            $statCards = [
                ['label' => __('teacher.academic_year.total_days'), 'value' => $totalDays, 'icon' => 'fa-calendar-days', 'tone' => 'blue'],
                ['label' => __('teacher.academic_year.working_days'), 'value' => $workingDays, 'icon' => 'fa-briefcase', 'tone' => 'green'],
                ['label' => __('teacher.academic_year.holidays'), 'value' => $holidays, 'icon' => 'fa-umbrella-beach', 'tone' => 'amber'],
            ];
        @endphp

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'columns' => 3, 'class' => 'school-reveal'])

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="students-panel card card--flat school-reveal" data-delay="80">
                    <div class="students-panel__head">
                        <div>
                            <h3 class="students-panel__title">{{ __('teacher.academic_year.subtitle') }}</h3>
                        </div>
                    </div>
                    <div class="card__body">
                        @if ($activeSession)
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="teacher-detail-box">
                                        <div class="teacher-detail-box__label">{{ __('teacher.academic_year.session_name') }}</div>
                                        <div class="teacher-detail-box__value">{{ $activeSession->title }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="teacher-detail-box">
                                        <div class="teacher-detail-box__label">{{ __('teacher.academic_year.status') }}</div>
                                        <div class="teacher-detail-box__value">
                                            @include('web.components.badge', [
                                                'type' => $activeSession->is_active ? 'success' : 'secondary',
                                                'text' => $activeSession->is_active ? __('teacher.academic_year.status_active') : __('teacher.academic_year.status_inactive') ?? 'Inactive',
                                            ])
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="teacher-detail-box">
                                        <div class="teacher-detail-box__label">{{ __('teacher.academic_year.start_date') }}</div>
                                        <div class="teacher-detail-box__value">{{ $activeSession->start_date?->format('d M Y') ?? '—' }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="teacher-detail-box">
                                        <div class="teacher-detail-box__label">{{ __('teacher.academic_year.end_date') }}</div>
                                        <div class="teacher-detail-box__value">{{ $activeSession->end_date?->format('d M Y') ?? '—' }}</div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <p class="text-muted mb-0">{{ __('teacher.academic_year.no_session') ?? 'No academic session found for your school.' }}</p>
                        @endif
                    </div>
                </div>

                @if ($sessions->count() > 1)
                    <div class="students-panel card card--flat school-reveal mt-4" data-delay="100">
                        <div class="students-panel__head">
                            <h3 class="students-panel__title">{{ __('teacher.academic_year.all_sessions') ?? 'All sessions' }}</h3>
                        </div>
                        <div class="card__body p-0">
                            <div class="table-wrapper border-0">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>{{ __('teacher.academic_year.session_name') }}</th>
                                            <th>{{ __('teacher.academic_year.start_date') }}</th>
                                            <th>{{ __('teacher.academic_year.end_date') }}</th>
                                            <th>{{ __('teacher.academic_year.status') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($sessions as $session)
                                            <tr>
                                                <td>{{ $session->title }}</td>
                                                <td>{{ $session->start_date?->format('d M Y') ?? '—' }}</td>
                                                <td>{{ $session->end_date?->format('d M Y') ?? '—' }}</td>
                                                <td>
                                                    <span class="badge text-bg-{{ $session->is_active ? 'success' : 'secondary' }}">
                                                        {{ $session->is_active ? __('teacher.academic_year.status_active') : 'Inactive' }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="students-panel card card--flat school-reveal" data-delay="120">
                    <div class="students-panel__head">
                        <h3 class="students-panel__title">{{ __('teacher.academic_year.current_session') }}</h3>
                    </div>
                    <div class="card__body text-center py-4">
                        <div class="students-stat students-stat--blue d-inline-flex flex-column align-items-center mb-3" style="width:auto;padding:1.25rem 1.5rem;border-radius:1rem;">
                            <span class="students-stat__icon mb-2"><i class="fa-solid fa-calendar-days"></i></span>
                        </div>
                        <h4 class="mb-1">{{ $activeSession?->title ?? '—' }}</h4>
                        <p class="text-muted small mb-0">{{ __('teacher.academic_year.subtitle') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
