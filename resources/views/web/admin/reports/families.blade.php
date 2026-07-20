@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-finance-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-finance-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="finance-module-page admin-module-page">
        <div class="report-summary-banner admin-reveal">
            <div class="report-summary-banner__value">{{ number_format($total['amount'], 0) }} {{ __('admin.dashboard.currency') }}</div>
            <div class="report-summary-banner__label">{{ __('admin.reports.total_family_remaining', ['count' => $total['count']]) }}</div>
        </div>

        <div class="report-filters admin-reveal" data-delay="60">
            <div class="report-filters__search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" class="form-control" id="reportFamilySearch" placeholder="{{ __('admin.reports.search_family') }}">
            </div>
            <select class="form-select" style="max-width:160px">
                <option>{{ __('admin.reports.period') }}</option>
                <option selected>{{ __('admin.reports.all_time') }}</option>
            </select>
            <button type="button" class="btn btn-navy ms-auto" id="downloadFamilyPdf"><i class="fa-solid fa-download me-2"></i>{{ __('admin.reports.download_pdf') }}</button>
        </div>

        <div class="students-panel card card--flat admin-reveal" data-delay="100">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0" id="reportFamiliesTable">
                        <thead>
                            <tr>
                                <th>{{ __('admin.reports.family_id') }}</th>
                                <th>{{ __('admin.reports.family_name') }}</th>
                                <th>{{ __('admin.reports.phone') }}</th>
                                <th class="text-end">{{ __('admin.reports.remaining_col') }}</th>
                                <th>{{ __('admin.reports.students_col') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                <tr data-search="{{ strtolower($row['family_id'].' '.$row['family_name'].' '.$row['phone']) }}">
                                    <td>{{ $row['family_id'] }}</td>
                                    <td class="fw-semibold">{{ $row['family_name'] }}</td>
                                    <td>{{ $row['phone'] }}</td>
                                    <td class="text-end report-remaining">{{ number_format($row['remaining'], 0) }} {{ __('admin.dashboard.currency') }}</td>
                                    <td>{{ $row['students'] }}</td>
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
