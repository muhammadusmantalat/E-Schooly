@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-finance-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-finance-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="finance-module-page admin-module-page">
        <div class="report-summary-banner admin-reveal">
            <div class="report-summary-banner__value">{{ number_format($total['amount'], 0) }} {{ __('admin.dashboard.currency') }}</div>
            <div class="report-summary-banner__label">{{ __('admin.reports.total_student_remaining', ['count' => $total['count']]) }}</div>
        </div>

        <div class="report-filters admin-reveal" data-delay="60">
            <div class="report-filters__search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" class="form-control" id="reportStudentSearch" placeholder="{{ __('admin.reports.search_student') }}">
            </div>
            <select class="form-select" id="reportClassFilter" style="max-width:140px">
                <option value="">{{ __('admin.reports.class') }}</option>
                @foreach ($classes as $class)
                    <option value="{{ $class }}">{{ $class }}</option>
                @endforeach
            </select>
            <select class="form-select" style="max-width:120px">
                <option value="">{{ __('admin.reports.section') }}</option>
                @foreach ($sections as $section)
                    <option value="{{ $section }}">{{ $section }}</option>
                @endforeach
            </select>
            <select class="form-select" style="max-width:140px">
                <option>{{ __('admin.reports.all_time') }}</option>
            </select>
            <select class="form-select" style="max-width:120px">
                <option>{{ __('admin.reports.all') }}</option>
            </select>
            <button type="button" class="btn btn-navy ms-auto" id="downloadStudentPdf"><i class="fa-solid fa-download me-2"></i>{{ __('admin.reports.download_pdf') }}</button>
        </div>

        <div class="students-panel card card--flat admin-reveal" data-delay="100">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0" id="reportStudentsTable">
                        <thead>
                            <tr>
                                <th>{{ __('admin.reports.student_no') }}</th>
                                <th>{{ __('admin.reports.family_no') }}</th>
                                <th>{{ __('admin.reports.student_name') }}</th>
                                <th>{{ __('admin.reports.family_name') }}</th>
                                <th>{{ __('admin.reports.phone') }}</th>
                                <th>{{ __('admin.reports.class_section') }}</th>
                                <th class="text-end">{{ __('admin.reports.remaining_col') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                <tr data-search="{{ strtolower($row['student_name'].' '.$row['student_no'].' '.$row['family_no']) }}" data-class="{{ explode('-', $row['class_section'])[0] ?? '' }}">
                                    <td>{{ $row['student_no'] }}</td>
                                    <td>{{ $row['family_no'] }}</td>
                                    <td class="fw-semibold">{{ $row['student_name'] }}</td>
                                    <td>{{ $row['family_name'] }}</td>
                                    <td>{{ $row['phone'] }}</td>
                                    <td>{{ $row['class_section'] }}</td>
                                    <td class="text-end report-remaining">{{ number_format($row['remaining'], 0) }} {{ __('admin.dashboard.currency') }}</td>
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
    <script>window.reportMessages = { downloaded: @json(__('admin.reports.downloaded_preview')) };</script>
    <script src="{{ asset('web/js/admin-reports.js') }}?v={{ @filemtime(public_path('web/js/admin-reports.js')) ?: time() }}"></script>
@endpush
