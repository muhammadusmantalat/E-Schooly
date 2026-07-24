@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-finance-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-finance-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    @php $filters = $filters ?? ['q' => '', 'class' => '', 'section' => '', 'period' => 'all_time', 'status' => 'all']; @endphp
    <div class="finance-module-page school-module-page">
        <div class="report-summary-banner school-reveal">
            <div class="report-summary-banner__value">{{ number_format($total['amount'], 0) }} {{ ($schoolCurrency ?? 'AFN') }}</div>
            <div class="report-summary-banner__label">{{ __('school.reports.total_student_remaining', ['count' => $total['count']]) }}</div>
        </div>

        <form class="report-filters school-reveal" data-delay="60" method="GET" action="{{ route('school.reports.students') }}" id="studentReportFilterForm">
            <div class="report-filters__search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" class="form-control" name="q" id="reportStudentSearch" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('school.reports.search_student') }}">
            </div>
            <select class="form-select" name="class" id="reportClassFilter" style="max-width:140px">
                <option value="">{{ __('school.reports.class') }}</option>
                @foreach ($classes as $class)
                    <option value="{{ $class }}" @selected(($filters['class'] ?? '') === $class)>{{ $class }}</option>
                @endforeach
            </select>
            <select class="form-select" name="section" id="reportSectionFilter" style="max-width:120px">
                <option value="">{{ __('school.reports.section') }}</option>
                @foreach ($sections as $section)
                    <option value="{{ $section }}" @selected(($filters['section'] ?? '') === $section)>{{ $section }}</option>
                @endforeach
            </select>
            <select class="form-select" name="period" id="reportPeriodFilter" style="max-width:140px">
                <option value="all_time" @selected(($filters['period'] ?? 'all_time') === 'all_time')>{{ __('school.reports.all_time') }}</option>
                <option value="this_month" @selected(($filters['period'] ?? '') === 'this_month')>{{ __('school.reports.this_month') }}</option>
                <option value="this_year" @selected(($filters['period'] ?? '') === 'this_year')>{{ __('school.reports.this_year') }}</option>
            </select>
            <select class="form-select" name="status" id="reportStatusFilter" style="max-width:120px">
                <option value="all" @selected(($filters['status'] ?? 'all') === 'all')>{{ __('school.reports.all') }}</option>
                <option value="unpaid" @selected(($filters['status'] ?? '') === 'unpaid')>{{ __('school.fees.unpaid') }}</option>
                <option value="high" @selected(($filters['status'] ?? '') === 'high')>{{ __('school.reports.high_remaining') }}</option>
            </select>
            <button type="submit" class="btn btn-outline-secondary">{{ __('school.exams.common.filter') }}</button>
            <a href="{{ route('school.reports.students.download', request()->query()) }}" class="btn btn-navy ms-auto" id="downloadStudentPdf">
                <i class="fa-solid fa-download me-2"></i>{{ __('school.reports.download_pdf') }}
            </a>
        </form>

        <div class="students-panel card card--flat school-reveal" data-delay="100">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0" id="reportStudentsTable">
                        <thead>
                            <tr>
                                <th>{{ __('school.reports.student_no') }}</th>
                                <th>{{ __('school.reports.family_no') }}</th>
                                <th>{{ __('school.reports.student_name') }}</th>
                                <th>{{ __('school.reports.family_name') }}</th>
                                <th>{{ __('school.reports.phone') }}</th>
                                <th>{{ __('school.reports.class_section') }}</th>
                                <th class="text-end">{{ __('school.reports.remaining_col') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rows as $row)
                                <tr data-search="{{ strtolower($row['student_name'].' '.$row['student_no'].' '.$row['family_no'].' '.$row['family_name']) }}" data-class="{{ $row['class'] ?? (explode('-', $row['class_section'])[0] ?? '') }}" data-section="{{ $row['section'] ?? '' }}">
                                    <td>{{ $row['student_no'] }}</td>
                                    <td>{{ $row['family_no'] }}</td>
                                    <td class="fw-semibold">{{ $row['student_name'] }}</td>
                                    <td>{{ $row['family_name'] }}</td>
                                    <td>{{ $row['phone'] }}</td>
                                    <td>{{ $row['class_section'] }}</td>
                                    <td class="text-end report-remaining">{{ number_format($row['remaining'], 0) }} {{ ($schoolCurrency ?? 'AFN') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">{{ __('common.table.no_results') }}</td>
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
