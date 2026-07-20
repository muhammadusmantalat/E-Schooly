@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page admin-module-page students-page">
        <div class="d-flex flex-wrap justify-content-end gap-2 admin-reveal">
            @include('web.components.button', [
                'text' => __('teacher.attendance.export'),
                'icon' => 'fa-download',
                'variant' => 'outline',
            ])
            @include('web.components.button', [
                'href' => '#',
                'text' => __('teacher.attendance.generate_sheet'),
                'icon' => 'fa-file-lines',
                'variant' => 'navy',
            ])
        </div>

        <nav class="teacher-subnav admin-reveal">
            <a href="#" class="teacher-subnav__link is-active">{{ __('teacher.attendance.student_attendance') }}</a>
            <a href="#" class="teacher-subnav__link">{{ __('teacher.attendance.my_attendance') }}</a>
        </nav>

        @php
            $statCards = [
                ['label' => __('teacher.attendance.total_students'), 'value' => $stats['total'], 'icon' => 'fa-users', 'tone' => 'blue'],
                ['label' => __('teacher.attendance.present'), 'value' => $stats['present'], 'icon' => 'fa-check', 'tone' => 'green'],
                ['label' => __('teacher.attendance.absent'), 'value' => $stats['absent'], 'icon' => 'fa-xmark', 'tone' => 'red'],
                ['label' => __('teacher.attendance.leave'), 'value' => $stats['leave'], 'icon' => 'fa-file', 'tone' => 'amber'],
            ];
        @endphp

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'class' => 'admin-reveal'])

        <div class="teacher-rate-bar admin-reveal">
            <div class="teacher-rate-bar__head">
                <span>{{ __('teacher.attendance.overall_rate') }}</span>
                <strong>{{ $stats['rate'] }}%</strong>
            </div>
            <div class="teacher-rate-bar__track">
                <div class="teacher-rate-bar__fill" style="width:{{ $stats['rate'] }}%"></div>
            </div>
        </div>

        <div class="students-panel card card--flat admin-reveal" data-delay="80">
            <div class="card-header bg-transparent border-0 px-4 pt-4">
                <h5 class="mb-0">{{ __('teacher.attendance.reports') }}</h5>
            </div>
            <div class="students-toolbar teacher-attendance-toolbar border-top-0 pt-0 px-4">
                <div class="teacher-attendance-toolbar__field">
                    <input type="date" class="form-control" value="2026-03-18">
                </div>
                <div class="teacher-attendance-toolbar__field">
                    <input type="date" class="form-control" value="2026-03-18">
                </div>
                <div class="teacher-attendance-toolbar__field">
                    <select class="form-select students-toolbar__select"><option>{{ __('teacher.attendance.all_classes') }}</option></select>
                </div>
                <div class="teacher-attendance-toolbar__field">
                    <select class="form-select students-toolbar__select"><option>{{ __('teacher.attendance.all_status') }}</option></select>
                </div>
                <div class="teacher-attendance-toolbar__field teacher-attendance-toolbar__field--search students-toolbar__search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" placeholder="{{ __('teacher.attendance.search_placeholder') }}">
                </div>
            </div>

            <div class="px-4 pb-3">
                <button type="button" class="btn btn-success btn-sm" id="markAllPresent">{{ __('teacher.attendance.mark_all_present', ['count' => 20]) }}</button>
                <p class="text-muted small mt-2 mb-0">{{ __('teacher.attendance.mark_all_hint', ['date' => 'Mar 18, 2026']) }}</p>
            </div>

            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 admin-table">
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
                            @foreach ($rows as $row)
                                <tr class="admin-table__row" style="--row-index: {{ $loop->index }};">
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
                                    <td><span class="text-muted small fw-semibold">{{ __('teacher.attendance.not_marked') }}</span></td>
                                    <td>—</td>
                                    <td class="text-end">
                                        <div class="teacher-attendance-actions justify-content-end">
                                            <button type="button" class="teacher-att-btn teacher-att-btn--present" title="{{ __('teacher.attendance.present') }}"><i class="fa-solid fa-check"></i></button>
                                            <button type="button" class="teacher-att-btn teacher-att-btn--absent" title="{{ __('teacher.attendance.absent') }}"><i class="fa-solid fa-xmark"></i></button>
                                            <button type="button" class="teacher-att-btn teacher-att-btn--leave" title="{{ __('teacher.attendance.leave') }}"><i class="fa-solid fa-file"></i></button>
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
    <div class="toast-container" id="teacherToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>
        window.teacherMessages = {
            saved: @json(__('teacher.attendance.saved_preview')),
            markedAll: @json(__('teacher.attendance.marked_all_preview')),
        };
    </script>
    <script src="{{ asset('web/js/teacher-modules.js') }}?v={{ @filemtime(public_path('web/js/teacher-modules.js')) ?: time() }}"></script>
@endpush
