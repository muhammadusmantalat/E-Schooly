@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page school-module-page students-page school-reveal">
        <div class="students-panel card card--flat">
            <div class="card-header bg-transparent border-0 px-4 pt-4 d-flex justify-content-between">
                <div>
                    <h5 class="mb-1">{{ __('teacher.exams.title') }}</h5>
                    <p class="text-muted small mb-0">{{ __('teacher.exams.subtitle') }}</p>
                </div>
                @include('web.components.button', ['href' => '#', 'text' => __('teacher.exams.create_exam'), 'icon' => 'fa-plus', 'variant' => 'navy'])
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('teacher.exams.exam_name') }}</th>
                                <th>{{ __('teacher.exams.subject') }}</th>
                                <th>{{ __('teacher.exams.class') }}</th>
                                <th>{{ __('teacher.exams.date') }}</th>
                                <th>{{ __('school.table.status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ __('teacher.exams.sample_exam_1') }}</td>
                                <td>Mathematics</td>
                                <td>8A</td>
                                <td>20 Mar 2026</td>
                                <td><span class="badge rounded-pill text-bg-warning">{{ __('teacher.exams.upcoming') }}</span></td>
                            </tr>
                            <tr>
                                <td>{{ __('teacher.exams.sample_exam_2') }}</td>
                                <td>Algebra</td>
                                <td>9B</td>
                                <td>25 Mar 2026</td>
                                <td><span class="badge rounded-pill text-bg-success">{{ __('teacher.exams.completed') }}</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
