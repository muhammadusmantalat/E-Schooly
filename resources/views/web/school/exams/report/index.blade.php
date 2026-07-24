@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $filters = $filters ?? ['student_id' => null, 'exam_id' => null];
        $printQuery = array_filter([
            'student_id' => $filters['student_id'] ?? null,
            'exam_id' => $filters['exam_id'] ?? null,
        ]);
    @endphp

    <div class="exams-module-page school-module-page students-page">
        <div class="exams-module-page__top school-reveal">
            <a
                href="{{ route('school.exams.report.print', $printQuery) }}"
                class="btn btn-outline-secondary btn-sm"
                target="_blank"
                rel="noopener"
                id="examReportPrintBtn"
            >
                <i class="fa-solid fa-print me-1"></i>{{ __('school.exams.report.print') }}
            </a>
        </div>

        <form method="GET" action="{{ route('school.exams.report.index') }}" class="exams-filter-bar school-reveal mb-3" id="examReportFilterForm">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label" for="examReportStudent">{{ __('school.exams.report.select_student') }}</label>
                    <select class="form-select" name="student_id" id="examReportStudent">
                        <option value="">{{ __('school.exams.report.select_student') }}</option>
                        @foreach (($students ?? []) as $student)
                            @php $sid = (int) ($student['id'] ?? 0); @endphp
                            <option value="{{ $sid }}" @selected((int) ($filters['student_id'] ?? 0) === $sid)>
                                {{ $student['label'] ?? $student['name'] ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="examReportExam">{{ __('school.exams.common.exam_name') }}</label>
                    <select class="form-select" name="exam_id" id="examReportExam">
                        <option value="">{{ __('school.exams.common.exam_name') }}</option>
                        @foreach (($exams ?? []) as $exam)
                            @php $eid = (int) ($exam['id'] ?? 0); @endphp
                            <option value="{{ $eid }}" @selected((int) ($filters['exam_id'] ?? 0) === $eid)>
                                {{ $exam['name'] ?? $exam['title'] ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-navy w-100">{{ __('school.exams.common.filter') }}</button>
                </div>
                @if (($filters['student_id'] ?? null) || ($filters['exam_id'] ?? null))
                    <div class="col-md-2">
                        <a href="{{ route('school.exams.report.index') }}" class="btn btn-outline-secondary w-100">{{ __('school.exams.report.clear') }}</a>
                    </div>
                @endif
            </div>
        </form>

        <div class="exams-report-summary school-reveal mb-4">
            <div class="exams-report-summary__item">
                <div class="exams-report-summary__value">{{ $summary['percentage'] ?? '—' }}</div>
                <div class="exams-report-summary__label">{{ __('school.exams.common.percentage') }}</div>
            </div>
            <div class="exams-report-summary__item">
                <div class="exams-report-summary__value">{{ $summary['grade'] ?? '—' }}</div>
                <div class="exams-report-summary__label">{{ __('school.exams.common.grade') }}</div>
            </div>
            <div class="exams-report-summary__item">
                <div class="exams-report-summary__value {{ ($summary['is_pass'] ?? false) ? 'text-success' : ((($summary['result'] ?? '—') === '—') ? '' : 'text-danger') }}">
                    {{ $summary['result'] ?? '—' }}
                </div>
                <div class="exams-report-summary__label">{{ __('school.exams.report.overall') }}</div>
            </div>
        </div>

        <div class="students-panel card card--flat school-reveal" data-delay="60">
            <div class="card__header px-4 py-3 border-bottom">
                <h6 class="mb-0 fw-semibold">{{ __('school.exams.report.subject_wise') }}</h6>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table" id="examReportTable">
                        <thead>
                            <tr>
                                <th>{{ __('school.exams.common.subject') }}</th>
                                <th>{{ __('school.exams.common.obtained') }}</th>
                                <th>{{ __('school.exams.common.total') }}</th>
                                <th>{{ __('school.exams.common.percentage') }}</th>
                                <th>{{ __('school.exams.common.grade') }}</th>
                                <th>{{ __('school.exams.common.status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($subjects as $row)
                                @php $status = $row['status'] ?? 'pass'; @endphp
                                <tr>
                                    <td class="fw-semibold">{{ $row['subject'] }}</td>
                                    <td>{{ $row['obtained'] }}</td>
                                    <td>{{ $row['total'] }}</td>
                                    <td>{{ $row['percentage'] }}</td>
                                    <td>{{ $row['grade'] }}</td>
                                    <td>
                                        <span class="exams-status-badge exams-status-badge--{{ $status }}">
                                            {{ $status === 'fail' ? __('school.exams.report.fail') : __('school.exams.status.pass') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">{{ __('school.exams.report.no_results') }}</td>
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
    <script src="{{ asset('web/js/admin-exams.js') }}?v={{ @filemtime(public_path('web/js/admin-exams.js')) ?: time() }}"></script>
@endpush
