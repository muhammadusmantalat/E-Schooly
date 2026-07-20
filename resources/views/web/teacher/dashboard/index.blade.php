@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page admin-module-page students-page">
        <div class="teacher-welcome admin-reveal">
            <div>
                <h2 class="teacher-welcome__title">{{ __('teacher.dashboard.welcome', ['name' => $teacher['name']]) }}</h2>
                <p class="teacher-welcome__subtitle">{{ $teacher['class_label'] }}</p>
                @include('web.components.button', [
                    'href' => route('teacher.attendance.index'),
                    'text' => __('teacher.dashboard.mark_attendance'),
                    'icon' => 'fa-check',
                    'variant' => 'navy',
                ])
            </div>
        </div>

        @php
            $statCards = [
                ['label' => __('teacher.dashboard.stats.total_students'), 'value' => $stats['total_students'], 'icon' => 'fa-user-graduate', 'tone' => 'blue'],
                ['label' => __('teacher.dashboard.stats.today_classes'), 'value' => $stats['today_classes'], 'icon' => 'fa-chalkboard', 'tone' => 'orange'],
                ['label' => __('teacher.dashboard.stats.attendance_rate'), 'value' => $stats['attendance_rate'] . '%', 'icon' => 'fa-chart-line', 'tone' => 'purple', 'counter' => false],
                ['label' => __('teacher.dashboard.stats.pending_tasks'), 'value' => $stats['pending_tasks'], 'icon' => 'fa-list-check', 'tone' => 'amber'],
            ];
        @endphp

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'class' => 'admin-reveal'])

        <div class="students-panel card card--flat admin-reveal" data-delay="80">
            <div class="students-panel__head">
                <div>
                    <h3 class="students-panel__title">{{ __('teacher.dashboard.class_students') }}</h3>
                    <p class="text-muted small mb-0">{{ __('teacher.dashboard.showing_students', ['count' => 5, 'total' => 248]) }}</p>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="students-toolbar__btn" title="{{ __('teacher.dashboard.filter') }}"><i class="fa-solid fa-filter"></i></button>
                    <button type="button" class="students-toolbar__btn" title="{{ __('teacher.dashboard.export') }}"><i class="fa-solid fa-download"></i></button>
                </div>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>{{ __('teacher.students.table.name') }}</th>
                                <th>{{ __('teacher.dashboard.grade') }}</th>
                                <th>{{ __('teacher.dashboard.performance') }}</th>
                                <th>{{ __('teacher.students.table.status') }}</th>
                                <th class="text-end">{{ __('teacher.students.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $student)
                                <tr class="admin-table__row" style="--row-index: {{ $loop->index }};">
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="students-table__avatar">{{ strtoupper(substr($student['name'], 0, 1)) }}</span>
                                            <div>
                                                <div class="fw-semibold">{{ $student['name'] }}</div>
                                                <div class="text-muted small">{{ $student['email'] }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $student['grade'] }}</td>
                                    <td>
                                        <div class="teacher-performance">
                                            <div class="teacher-performance__bar">
                                                <div class="teacher-performance__fill teacher-performance__fill--{{ $student['status'] === 'at_risk' ? 'red' : ($student['performance'] >= 80 ? 'green' : 'teal') }}"
                                                     style="width:{{ $student['performance'] }}%"></div>
                                            </div>
                                            <span class="small fw-semibold">{{ $student['performance'] }}%</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="teacher-status-pill teacher-status-pill--{{ $student['status'] }}">
                                            {{ __('teacher.dashboard.' . $student['status']) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-light"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center px-4 py-3 border-top">
                    <span class="text-muted small">{{ __('teacher.dashboard.page_of', ['current' => 1, 'total' => 50]) }}</span>
                    <div class="d-flex gap-2">
                        @include('web.components.button', [
                            'text' => __('teacher.dashboard.prev'),
                            'variant' => 'outline',
                            'class' => 'btn-sm',
                        ])
                        @include('web.components.button', [
                            'text' => __('teacher.dashboard.next'),
                            'variant' => 'outline',
                            'class' => 'btn-sm',
                        ])
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/teacher-modules.js') }}?v={{ @filemtime(public_path('web/js/teacher-modules.js')) ?: time() }}"></script>
@endpush
