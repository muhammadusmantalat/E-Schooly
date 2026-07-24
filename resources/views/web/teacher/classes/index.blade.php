@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page school-module-page students-page school-reveal">
        <div class="students-panel card card--flat">
            <div class="card-header bg-transparent border-0 px-4 pt-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <h5 class="mb-0">{{ __('teacher.classes.title') }}</h5>
                <div class="students-toolbar__search" style="max-width:280px">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" id="teacherClassesSearch" placeholder="{{ __('teacher.classes.search') }}">
                </div>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table" id="teacherClassesTable">
                        <thead>
                            <tr>
                                <th>{{ __('teacher.classes.class') }}</th>
                                <th>{{ __('teacher.classes.sections') }}</th>
                                <th>{{ __('teacher.classes.students') }}</th>
                                <th>{{ __('teacher.classes.class_time') }}</th>
                                <th>{{ __('teacher.classes.created_by') }}</th>
                                <th>{{ __('teacher.classes.subject') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($classes as $class)
                                <tr class="school-table__row" style="--row-index: {{ $loop->index }};">
                                    <td class="fw-semibold">{{ $class['class'] }}</td>
                                    <td>{{ $class['section'] }}</td>
                                    <td>{{ $class['students'] }}</td>
                                    <td>{{ $class['time'] }}</td>
                                    <td>{{ $class['created_by'] }}</td>
                                    <td>{{ $class['subject'] }}</td>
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
