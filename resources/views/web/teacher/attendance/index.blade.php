@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page school-module-page students-page">
        @if (session('success'))
            <div class="alert alert-success school-reveal">{{ session('success') }}</div>
        @endif

        @php
            $statCards = [
                ['label' => __('teacher.attendance.total_students'), 'value' => $stats['total'], 'icon' => 'fa-users', 'tone' => 'blue'],
                ['label' => __('teacher.attendance.present'), 'value' => $stats['present'], 'icon' => 'fa-check', 'tone' => 'green'],
                ['label' => __('teacher.attendance.absent'), 'value' => $stats['absent'], 'icon' => 'fa-xmark', 'tone' => 'red'],
                ['label' => __('teacher.attendance.leave'), 'value' => $stats['leave'], 'icon' => 'fa-file', 'tone' => 'amber'],
            ];
            $dateLabel = \Illuminate\Support\Carbon::parse($attendanceDate)->format('M d, Y');
        @endphp

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'class' => 'school-reveal'])

        <div class="teacher-rate-bar school-reveal">
            <div class="teacher-rate-bar__head">
                <span>{{ __('teacher.attendance.overall_rate') }}</span>
                <strong>{{ $stats['rate'] }}%</strong>
            </div>
            <div class="teacher-rate-bar__track">
                <div class="teacher-rate-bar__fill" style="width:{{ $stats['rate'] }}%"></div>
            </div>
        </div>

        <div class="students-panel card card--flat school-reveal" data-delay="80">
            <div class="card-header bg-transparent border-0 px-4 pt-4">
                <h5 class="mb-0">{{ __('teacher.attendance.reports') }}</h5>
            </div>

            <form method="get" action="{{ route('teacher.attendance.index') }}" class="students-toolbar teacher-attendance-toolbar border-top-0 pt-0 px-4">
                <div class="teacher-attendance-toolbar__field">
                    <input type="date" name="date" class="form-control" value="{{ $attendanceDate }}">
                </div>
                <div class="teacher-attendance-toolbar__field teacher-attendance-toolbar__field--search students-toolbar__search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="{{ __('teacher.attendance.search_placeholder') }}">
                </div>
                <div class="teacher-attendance-toolbar__field">
                    <button type="submit" class="btn btn-outline-secondary btn-sm">{{ __('common.buttons.filter') }}</button>
                </div>
            </form>

            <form method="post" action="{{ route('teacher.attendance.store') }}" id="teacherAttendanceForm">
                @csrf
                <input type="hidden" name="date" value="{{ $attendanceDate }}">

                <div class="px-4 pb-3">
                    <button type="button" class="btn btn-success btn-sm" id="markAllPresent">{{ __('teacher.attendance.mark_all_present', ['count' => $stats['total']]) }}</button>
                    <button type="submit" class="btn btn-navy btn-sm ms-2">{{ __('teacher.attendance.save') }}</button>
                    <p class="text-muted small mt-2 mb-0">{{ __('teacher.attendance.mark_all_hint', ['date' => $dateLabel]) }}</p>
                </div>

                <div class="card__body p-0">
                    <div class="table-wrapper border-0">
                        <table class="table table-hover mb-0 school-table" id="teacherAttendanceTable">
                            <thead>
                                <tr>
                                    <th>{{ __('teacher.attendance.student_name') }}</th>
                                    <th>{{ __('teacher.attendance.family') }}</th>
                                    <th>{{ __('teacher.attendance.class') }}</th>
                                    <th>{{ __('teacher.attendance.section') }}</th>
                                    <th>{{ __('teacher.attendance.status') }}</th>
                                    <th>{{ __('teacher.attendance.remarks') }}</th>
                                    <th class="text-end">{{ __('teacher.students.table.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rows as $row)
                                    <tr class="school-table__row" style="--row-index: {{ $loop->index }};" data-student-id="{{ $row['student_id'] }}">
                                        <td>
                                            <div class="fw-semibold">{{ $row['name'] }}</div>
                                            <div class="text-muted small">ID: {{ $row['id'] }} | Roll: {{ $row['roll'] }}</div>
                                        </td>
                                        <td>
                                            <div>{{ $row['father'] }}</div>
                                            <div class="text-muted small">{{ $row['father_id'] }} · {{ $row['phone'] }}</div>
                                        </td>
                                        <td>{{ $row['class'] }}</td>
                                        <td>{{ $row['section'] }}</td>
                                        <td>
                                            <span class="teacher-att-status text-muted small fw-semibold" data-att-status-label>
                                                {{ $row['status'] === 'not_marked' ? __('teacher.attendance.not_marked') : ucfirst($row['status']) }}
                                            </span>
                                            <input type="hidden" name="attendance[{{ $row['student_id'] }}]" value="{{ $row['status'] === 'not_marked' ? 'present' : $row['status'] }}" data-att-input>
                                        </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm" name="remarks[{{ $row['student_id'] }}]" value="{{ $row['remarks'] }}" placeholder="—" maxlength="255" style="min-width:120px">
                                    </td>
                                    <td class="text-end">
                                        <div class="teacher-attendance-actions justify-content-end">
                                            <button type="button" class="teacher-att-btn teacher-att-btn--present {{ $row['status'] === 'present' ? 'is-active' : '' }}" data-att-status="present" title="{{ __('teacher.attendance.present') }}"><i class="fa-solid fa-check"></i></button>
                                            <button type="button" class="teacher-att-btn teacher-att-btn--absent {{ $row['status'] === 'absent' ? 'is-active' : '' }}" data-att-status="absent" title="{{ __('teacher.attendance.absent') }}"><i class="fa-solid fa-xmark"></i></button>
                                            <button type="button" class="teacher-att-btn teacher-att-btn--leave {{ $row['status'] === 'leave' ? 'is-active' : '' }}" data-att-status="leave" title="{{ __('teacher.attendance.leave') }}"><i class="fa-solid fa-file"></i></button>
                                        </div>
                                    </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">{{ __('teacher.attendance.no_students') ?? 'No students found for your classes.' }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="toast-container" id="teacherToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>
        window.teacherMessages = {
            saved: @json(__('teacher.attendance.saved', ['count' => ''])),
            markedAll: @json(__('teacher.attendance.marked_all') ?? 'Marked all present'),
        };
    </script>
    <script src="{{ asset('web/js/teacher-modules.js') }}?v={{ @filemtime(public_path('web/js/teacher-modules.js')) ?: time() }}"></script>
@endpush
