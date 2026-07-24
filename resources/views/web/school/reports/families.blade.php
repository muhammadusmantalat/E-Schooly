@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-finance-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-finance-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    @php $filters = $filters ?? ['q' => '', 'period' => 'all_time']; @endphp
    <div class="finance-module-page school-module-page">
        <div class="report-summary-banner school-reveal">
            <div class="report-summary-banner__value">{{ number_format($total['amount'], 0) }} {{ ($schoolCurrency ?? 'AFN') }}</div>
            <div class="report-summary-banner__label">{{ __('school.reports.total_family_remaining', ['count' => $total['count']]) }}</div>
        </div>

        <form class="report-filters school-reveal" data-delay="60" method="GET" action="{{ route('school.reports.families') }}" id="familyReportFilterForm">
            <div class="report-filters__search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" class="form-control" name="q" id="reportFamilySearch" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('school.reports.search_family') }}">
            </div>
            <select class="form-select" name="period" id="reportFamilyPeriodFilter" style="max-width:160px">
                <option value="all_time" @selected(($filters['period'] ?? 'all_time') === 'all_time')>{{ __('school.reports.all_time') }}</option>
                <option value="this_month" @selected(($filters['period'] ?? '') === 'this_month')>{{ __('school.reports.this_month') }}</option>
                <option value="this_year" @selected(($filters['period'] ?? '') === 'this_year')>{{ __('school.reports.this_year') }}</option>
            </select>
            <button type="submit" class="btn btn-outline-secondary">{{ __('school.exams.common.filter') }}</button>
            <a href="{{ route('school.reports.families.download', request()->query()) }}" class="btn btn-navy ms-auto" id="downloadFamilyPdf">
                <i class="fa-solid fa-download me-2"></i>{{ __('school.reports.download_pdf') }}
            </a>
        </form>

        <div class="students-panel card card--flat school-reveal" data-delay="100">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0" id="reportFamiliesTable">
                        <thead>
                            <tr>
                                <th>{{ __('school.reports.family_id') }}</th>
                                <th>{{ __('school.reports.family_name') }}</th>
                                <th>{{ __('school.reports.phone') }}</th>
                                <th class="text-end">{{ __('school.reports.remaining_col') }}</th>
                                <th>{{ __('school.reports.students_col') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rows as $row)
                                <tr data-search="{{ strtolower($row['family_id'].' '.$row['family_name'].' '.$row['phone']) }}">
                                    <td>{{ $row['family_id'] }}</td>
                                    <td class="fw-semibold">{{ $row['family_name'] }}</td>
                                    <td>{{ $row['phone'] }}</td>
                                    <td class="text-end report-remaining">{{ number_format($row['remaining'], 0) }} {{ ($schoolCurrency ?? 'AFN') }}</td>
                                    <td>{{ $row['students'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">{{ __('common.table.no_results') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-reports.js') }}?v={{ @filemtime(public_path('web/js/admin-reports.js')) ?: time() }}"></script>
@endpush
