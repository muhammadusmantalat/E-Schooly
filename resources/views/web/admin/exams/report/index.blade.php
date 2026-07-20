@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-module-page admin-module-page students-page">
        <div class="exams-module-page__top admin-reveal">
            <button type="button" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-print me-1"></i>{{ __('admin.exams.report.print') }}</button>
        </div>

        <div class="exams-filter-bar admin-reveal mb-3">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">{{ __('admin.exams.report.select_student') }}</label>
                    <select class="form-select"><option>Ayan Khan — Class 8A</option><option>Zara Ali — Class 9B</option></select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('admin.exams.common.exam_name') }}</label>
                    <select class="form-select"><option>Mid Term Examination 2024</option></select>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-navy w-100">{{ __('admin.exams.common.filter') }}</button>
                </div>
            </div>
        </div>

        <div class="exams-report-summary admin-reveal mb-4">
            <div class="exams-report-summary__item">
                <div class="exams-report-summary__value">{{ $summary['percentage'] }}</div>
                <div class="exams-report-summary__label">{{ __('admin.exams.common.percentage') }}</div>
            </div>
            <div class="exams-report-summary__item">
                <div class="exams-report-summary__value">{{ $summary['grade'] }}</div>
                <div class="exams-report-summary__label">{{ __('admin.exams.common.grade') }}</div>
            </div>
            <div class="exams-report-summary__item">
                <div class="exams-report-summary__value text-success">{{ $summary['result'] }}</div>
                <div class="exams-report-summary__label">{{ __('admin.exams.report.overall') }}</div>
            </div>
        </div>

        <div class="students-panel card card--flat admin-reveal" data-delay="60">
            <div class="card__header px-4 py-3 border-bottom">
                <h6 class="mb-0 fw-semibold">{{ __('admin.exams.report.subject_wise') }}</h6>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>{{ __('admin.exams.common.subject') }}</th>
                                <th>{{ __('admin.exams.common.obtained') }}</th>
                                <th>{{ __('admin.exams.common.total') }}</th>
                                <th>{{ __('admin.exams.common.percentage') }}</th>
                                <th>{{ __('admin.exams.common.grade') }}</th>
                                <th>{{ __('admin.exams.common.status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($subjects as $row)
                                <tr>
                                    <td class="fw-semibold">{{ $row['subject'] }}</td>
                                    <td>{{ $row['obtained'] }}</td>
                                    <td>{{ $row['total'] }}</td>
                                    <td>{{ $row['percentage'] }}</td>
                                    <td>{{ $row['grade'] }}</td>
                                    <td><span class="exams-status-badge exams-status-badge--pass">{{ __('admin.exams.status.pass') }}</span></td>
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
    <script src="{{ asset('web/js/admin-exams.js') }}?v={{ @filemtime(public_path('web/js/admin-exams.js')) ?: time() }}"></script>
@endpush
