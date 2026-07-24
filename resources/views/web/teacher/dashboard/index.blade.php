@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page school-module-page students-page">
        <div class="teacher-welcome school-reveal">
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

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'class' => 'school-reveal'])

        <div class="students-panel card card--flat school-reveal" data-delay="80">
            <div class="students-panel__head">
                <div>
                    <h3 class="students-panel__title">{{ __('teacher.dashboard.class_students') }}</h3>
                    <p class="text-muted small mb-0">{{ __('teacher.dashboard.showing_students', ['count' => $studentsShown ?? $students->count(), 'total' => $studentsTotal ?? $stats['total_students']]) }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('teacher.students.index') }}" class="students-toolbar__btn" title="{{ __('teacher.dashboard.filter') }}" data-skip-preview><i class="fa-solid fa-filter"></i></a>
                    <a href="{{ route('teacher.students.index', ['export' => 1]) }}" class="students-toolbar__btn" title="{{ __('teacher.dashboard.export') }}" data-skip-preview><i class="fa-solid fa-download"></i></a>
                </div>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table">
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
                                <tr class="school-table__row" style="--row-index: {{ $loop->index }};">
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
                                        <div class="dropdown d-inline-block">
                                            <button type="button" class="btn btn-sm btn-light" data-bs-toggle="dropdown" aria-expanded="false" title="{{ __('teacher.students.table.actions') }}">
                                                <i class="fa-solid fa-ellipsis-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('teacher.students.index', ['q' => $student['name']]) }}">
                                                        <i class="fa-solid fa-user me-2"></i>{{ __('common.buttons.view') }}
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('teacher.attendance.index', ['search' => $student['name']]) }}">
                                                        <i class="fa-solid fa-clipboard-user me-2"></i>{{ __('teacher.menu.attendance') }}
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('teacher.exams.report.index', ['student_id' => $student['id']]) }}">
                                                        <i class="fa-solid fa-chart-simple me-2"></i>{{ __('teacher.exams.report.title') }}
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('teacher.diary.index', ['student_id' => $student['id']]) }}">
                                                        <i class="fa-solid fa-book me-2"></i>{{ __('teacher.menu.diary') }}
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/teacher-modules.js') }}?v={{ @filemtime(public_path('web/js/teacher-modules.js')) ?: time() }}"></script>
@endpush
