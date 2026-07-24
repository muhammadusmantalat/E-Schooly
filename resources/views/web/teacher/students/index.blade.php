@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $activeTab = $activeTab ?? 'students';
        $filters = $filters ?? ['search' => '', 'class' => ''];
        $statCards = [
            ['label' => __('teacher.students.active_students'), 'value' => $stats['active_students'], 'icon' => 'fa-user-graduate', 'tone' => 'blue'],
            ['label' => __('teacher.students.active_families'), 'value' => $stats['active_families'], 'icon' => 'fa-people-roof', 'tone' => 'orange'],
            ['label' => __('teacher.students.new_admissions'), 'value' => $stats['new_admissions'], 'icon' => 'fa-file-circle-plus', 'tone' => 'purple'],
            ['label' => __('teacher.students.terminated_students'), 'value' => $stats['terminated'], 'icon' => 'fa-user-xmark', 'tone' => 'amber'],
        ];
    @endphp

    <div class="teacher-module-page school-module-page students-page">
        @include('web.components.students-stat-cards', ['cards' => $statCards, 'class' => 'school-reveal'])

        <div class="students-panel card card--flat school-reveal" data-delay="80">
            <nav class="teacher-subnav px-4 pt-3">
                <a href="{{ route('teacher.students.index', ['tab' => 'students']) }}" class="teacher-subnav__link {{ $activeTab === 'families' ? '' : 'is-active' }}" data-teacher-tab="students">{{ __('teacher.students.my_students') }}</a>
                <a href="{{ route('teacher.students.index', ['tab' => 'families']) }}" class="teacher-subnav__link {{ $activeTab === 'families' ? 'is-active' : '' }}" data-teacher-tab="families">{{ __('teacher.students.families') }}</a>
            </nav>

            <form method="get" action="{{ route('teacher.students.index') }}" class="students-toolbar">
                <input type="hidden" name="tab" value="{{ $activeTab }}">
                <div class="students-toolbar__filter">
                    <select class="form-select students-toolbar__select" name="class" onchange="this.form.submit()">
                        <option value="">{{ __('teacher.students.filter_class') }}</option>
                        @foreach (($classes ?? []) as $class)
                            <option value="{{ $class }}" @selected(($filters['class'] ?? '') === $class)>{{ $class }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="students-toolbar__search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" name="search" id="teacherStudentsSearch" value="{{ $filters['search'] ?? '' }}" placeholder="{{ __('teacher.students.search') }}">
                </div>
                <button type="submit" class="btn btn-outline-secondary btn-sm">{{ __('common.buttons.filter') }}</button>
                <a href="{{ route('teacher.students.index', array_filter(['export' => 1, 'search' => $filters['search'] ?? null, 'class' => $filters['class'] ?? null])) }}" class="students-toolbar__btn" title="Export" data-skip-preview><i class="fa-solid fa-download"></i></a>
            </form>

            <div class="card__body p-0" data-teacher-panel="students" @class(['d-none' => $activeTab === 'families'])>
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table" id="teacherStudentsTable">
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
                            @forelse ($students as $student)
                                <tr class="school-table__row" style="--row-index: {{ $loop->index }};" data-class="{{ $student['class'] }}">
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
                            @empty
                                <tr><td colspan="10" class="text-center text-muted py-4">{{ __('teacher.students.no_students') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card__body p-0" data-teacher-panel="families" @class(['d-none' => $activeTab !== 'families'])>
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table" id="teacherFamiliesTable">
                        <thead>
                            <tr>
                                <th>Family ID</th>
                                <th>{{ __('teacher.students.table.father') }}</th>
                                <th>Phone</th>
                                <th>{{ __('teacher.students.table.cnic') }}</th>
                                <th>{{ __('teacher.students.table.class') }}</th>
                                <th>Students</th>
                                <th>{{ __('teacher.students.my_students') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($families as $family)
                                <tr class="school-table__row" style="--row-index: {{ $loop->index }};">
                                    <td class="fw-semibold">{{ $family['family_code'] }}</td>
                                    <td>{{ $family['guardian'] }}</td>
                                    <td>{{ $family['phone'] }}</td>
                                    <td>{{ $family['cnic'] }}</td>
                                    <td>{{ $family['class'] }}</td>
                                    <td>{{ $family['students_count'] }}</td>
                                    <td>{{ $family['students'] }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-4">No families found.</td></tr>
                            @endforelse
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
