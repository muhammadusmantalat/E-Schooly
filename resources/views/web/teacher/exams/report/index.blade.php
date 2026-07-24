@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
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

    <div class="exams-module-page school-module-page students-page teacher-module-page">
        <div class="exams-module-page__top school-reveal">
            <a href="{{ route('teacher.exams.report.print', $printQuery) }}" class="btn btn-outline-secondary btn-sm" target="_blank" rel="noopener" id="examReportPrintBtn" data-skip-preview>
                <i class="fa-solid fa-print me-1"></i>{{ __('teacher.exams.report.print') }}
            </a>
        </div>

        <form method="GET" action="{{ route('teacher.exams.report.index') }}" class="exams-filter-bar school-reveal mb-3" id="examReportFilterForm">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label" for="examReportStudent">{{ __('teacher.exams.report.select_student') }}</label>
                    <select class="form-select" name="student_id" id="examReportStudent">
                        <option value="">{{ __('teacher.exams.report.all_students') }}</option>
                        @foreach (($students ?? []) as $student)
                            <option value="{{ $student['id'] }}" @selected((int) ($filters['student_id'] ?? 0) === (int) $student['id'])>{{ $student['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="examReportExam">{{ __('teacher.exams.common.exam_name') }}</label>
                    <select class="form-select" name="exam_id" id="examReportExam">
                        <option value="">{{ __('teacher.exams.common.exam_name') }}</option>
                        @foreach (($exams ?? []) as $exam)
                            <option value="{{ $exam['id'] }}" @selected((int) ($filters['exam_id'] ?? 0) === (int) $exam['id'])>{{ $exam['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-navy w-100">{{ __('teacher.exams.common.filter') }}</button>
                </div>
            </div>
        </form>

        <div class="exams-report-summary school-reveal mb-4">
            <div class="exams-report-summary__item">
                <div class="exams-report-summary__value">{{ $summary['percentage'] }}</div>
                <div class="exams-report-summary__label">{{ __('teacher.exams.common.percentage') }}</div>
            </div>
            <div class="exams-report-summary__item">
                <div class="exams-report-summary__value">{{ $summary['grade'] }}</div>
                <div class="exams-report-summary__label">{{ __('teacher.exams.common.grade') }}</div>
            </div>
            <div class="exams-report-summary__item">
                <div class="exams-report-summary__value {{ ($summary['is_pass'] ?? false) ? 'text-success' : '' }}">{{ $summary['result'] }}</div>
                <div class="exams-report-summary__label">{{ __('teacher.exams.report.overall') }}</div>
            </div>
        </div>

        <div class="students-panel card card--flat school-reveal" data-delay="60">
            <div class="card__header px-4 py-3 border-bottom">
                <h6 class="mb-0 fw-semibold">{{ __('teacher.exams.report.subject_wise') }}</h6>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table">
                        <thead>
                            <tr>
                                <th>{{ __('teacher.exams.common.subject') }}</th>
                                <th>{{ __('teacher.exams.common.obtained') }}</th>
                                <th>{{ __('teacher.exams.common.total') }}</th>
                                <th>{{ __('teacher.exams.common.percentage') }}</th>
                                <th>{{ __('teacher.exams.common.grade') }}</th>
                                <th>{{ __('teacher.exams.common.status') }}</th>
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
                                            {{ $status === 'fail' ? (__('teacher.exams.report.fail') ?? 'Fail') : (__('teacher.exams.status.pass') ?? 'Pass') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">{{ __('teacher.exams.report.no_results') ?? 'No exam results found.' }}</td></tr>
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
