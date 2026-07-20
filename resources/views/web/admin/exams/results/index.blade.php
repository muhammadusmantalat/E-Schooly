@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-module-page admin-module-page students-page">
        <div class="exams-module-page__top admin-reveal">
            <button type="button" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-download me-1"></i>{{ __('admin.exams.results.export') }}</button>
        </div>

        <div class="exams-filter-bar admin-reveal mb-3">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">{{ __('admin.exams.common.exam_name') }}</label>
                    <select class="form-select"><option>Mid Term Examination 2024</option><option>Science Final Exam 2024</option></select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('admin.exams.common.class') }}</label>
                    <select class="form-select"><option>Class 8</option></select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('admin.exams.common.section') }}</label>
                    <select class="form-select"><option>A</option></select>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-navy w-100">{{ __('admin.exams.common.filter') }}</button>
                </div>
            </div>
        </div>

        <div class="students-panel card card--flat admin-reveal" data-delay="60">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>{{ __('admin.exams.common.student') }}</th>
                                <th>{{ __('admin.exams.common.exam_name') }}</th>
                                <th>{{ __('admin.exams.common.class') }}</th>
                                <th>{{ __('admin.exams.common.section') }}</th>
                                <th>{{ __('admin.exams.common.status') }}</th>
                                <th>{{ __('admin.exams.common.result') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($results as $row)
                                <tr>
                                    <td class="fw-semibold">{{ $row['student'] }}</td>
                                    <td>{{ $row['exam'] }}</td>
                                    <td>{{ $row['class'] }}</td>
                                    <td>{{ $row['section'] }}</td>
                                    <td><span class="exams-status-badge exams-status-badge--{{ str_replace('_', '-', $row['status']) }}">{{ __('admin.exams.results.' . $row['status']) }}</span></td>
                                    <td class="fw-semibold">{{ $row['result'] }}</td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-primary" title="{{ __('admin.exams.results.view_result') }}"><i class="fa-solid fa-eye"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @include('web.admin.exams.partials.pagination', ['total' => count($results)])
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>window.examsMessages = { saved: @json(__('admin.exams.saved_preview')) };</script>
    <script src="{{ asset('web/js/admin-exams.js') }}?v={{ @filemtime(public_path('web/js/admin-exams.js')) ?: time() }}"></script>
@endpush
