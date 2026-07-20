@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page admin-module-page students-page">
        @php
            $statCards = [
                ['label' => __('teacher.students.active_students'), 'value' => $stats['active_students'], 'icon' => 'fa-user-graduate', 'tone' => 'blue'],
                ['label' => __('teacher.students.active_families'), 'value' => $stats['active_families'], 'icon' => 'fa-people-roof', 'tone' => 'orange'],
                ['label' => __('teacher.students.new_admissions'), 'value' => $stats['new_admissions'], 'icon' => 'fa-file-circle-plus', 'tone' => 'purple'],
                ['label' => __('teacher.students.terminated_students'), 'value' => $stats['terminated'], 'icon' => 'fa-user-xmark', 'tone' => 'amber'],
            ];
        @endphp

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'class' => 'admin-reveal'])

        <div class="students-panel card card--flat admin-reveal" data-delay="80">
            <nav class="teacher-subnav px-4 pt-3">
                <a href="#" class="teacher-subnav__link is-active">{{ __('teacher.students.my_students') }}</a>
                <a href="#" class="teacher-subnav__link">{{ __('teacher.students.families') }}</a>
            </nav>

            <div class="students-toolbar">
                <div class="students-toolbar__filter">
                    <select class="form-select students-toolbar__select">
                        <option>{{ __('teacher.students.filter_class') }}</option>
                    </select>
                </div>
                <div class="students-toolbar__search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" id="teacherStudentsSearch" placeholder="{{ __('teacher.students.search') }}">
                </div>
                <button type="button" class="students-toolbar__btn"><i class="fa-solid fa-sliders"></i></button>
            </div>

            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 admin-table" id="teacherStudentsTable">
                        <thead>
                            <tr>
                                <th>{{ __('teacher.students.table.name') }}</th>
                                <th>{{ __('teacher.students.table.roll_no') }}</th>
                                <th>{{ __('teacher.students.table.father') }}</th>
                                <th>{{ __('teacher.students.table.cnic') }}</th>
                                <th>{{ __('teacher.students.table.class') }}</th>
                                <th>{{ __('teacher.students.table.section') }}</th>
                                <th>{{ __('teacher.students.table.dob') }}</th>
                                <th>{{ __('teacher.students.table.religion') }}</th>
                                <th>{{ __('teacher.students.table.admission') }}</th>
                                <th>{{ __('teacher.students.table.status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $student)
                                <tr class="admin-table__row" style="--row-index: {{ $loop->index }};">
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="students-table__avatar">{{ $student['initial'] }}</span>
                                            {{ $student['name'] }}
                                        </div>
                                    </td>
                                    <td>{{ $student['roll'] }}</td>
                                    <td>{{ $student['father'] }}</td>
                                    <td>{{ $student['cnic'] }}</td>
                                    <td>{{ $student['class'] }}</td>
                                    <td>{{ $student['section'] }}</td>
                                    <td>{{ $student['dob'] }}</td>
                                    <td>{{ $student['religion'] }}</td>
                                    <td>{{ $student['admission'] }}</td>
                                    <td><span class="badge rounded-pill text-bg-success">{{ __('teacher.students.status_active') }}</span></td>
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
