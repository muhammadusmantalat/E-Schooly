@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-module-page school-module-page students-page">
        <div class="exams-module-page__top school-reveal">
            <button type="button" class="btn btn-navy btn-sm" data-bs-toggle="modal" data-bs-target="#recordResultModal">
                <i class="fa-solid fa-plus me-1"></i>{{ __('school.exams.results.record') }}
            </button>
            <a href="{{ route('school.exams.results.export', request()->query()) }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-download me-1"></i>{{ __('school.exams.results.export') }}
            </a>
        </div>

        <form class="exams-filter-bar school-reveal mb-3" method="GET" action="{{ route('school.exams.results.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label" for="filter_exam">{{ __('school.exams.common.exam_name') }}</label>
                    <select class="form-select" id="filter_exam" name="exam">
                        <option value="">{{ __('school.exams.common.exam_name') }}</option>
                        @foreach (($exams ?? collect()) as $exam)
                            <option value="{{ $exam['id'] }}" @selected((string) ($filters['exam'] ?? '') === (string) $exam['id'])>{{ $exam['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="filter_class">{{ __('school.exams.common.class') }}</label>
                    <select class="form-select" id="filter_class" name="class" data-cascade-class data-sections-map='@json(($sectionsByClass ?? collect())->toArray())'>
                        <option value="">{{ __('school.exams.common.select_class') }}</option>
                        @foreach (($classes ?? collect()) as $classOption)
                            <option value="{{ $classOption }}" @selected(($filters['class'] ?? '') === $classOption)>{{ $classOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="filter_section">{{ __('school.exams.common.section') }}</label>
                    <select class="form-select" id="filter_section" name="section" data-cascade-section data-selected="{{ $filters['section'] ?? '' }}">
                        <option value="">{{ __('school.exams.common.select_section') }}</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-navy w-100">{{ __('school.exams.common.filter') }}</button>
                </div>
            </div>
        </form>

        <div class="students-panel card card--flat school-reveal" data-delay="60">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table">
                        <thead>
                            <tr>
                                <th>{{ __('school.exams.common.student') }}</th>
                                <th>{{ __('school.exams.common.exam_name') }}</th>
                                <th>{{ __('school.exams.common.class') }}</th>
                                <th>{{ __('school.exams.common.section') }}</th>
                                <th>{{ __('school.exams.common.status') }}</th>
                                <th>{{ __('school.exams.common.result') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($results as $row)
                                <tr>
                                    <td class="fw-semibold">{{ $row['student'] }}</td>
                                    <td>{{ $row['exam'] }}</td>
                                    <td>{{ $row['class'] }}</td>
                                    <td>{{ $row['section'] }}</td>
                                    <td><span class="exams-status-badge exams-status-badge--{{ str_replace('_', '-', $row['status']) }}">{{ __('school.exams.results.' . $row['status']) }}</span></td>
                                    <td class="fw-semibold">{{ $row['result'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">{{ __('school.dashboard.no_data') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @include('web.school.exams.partials.pagination', ['total' => count($results)])
            </div>
        </div>
    </div>

    @include('web.components.modal', [
        'id' => 'recordResultModal',
        'title' => __('school.exams.results.record'),
        'body' => view('web.school.exams.results._record-form', [
            'exams' => $exams ?? [],
            'students' => $students ?? [],
        ])->render(),
        'footer' => '<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button><button type="submit" class="btn btn-navy" form="recordResultForm">' . e(__('common.buttons.save')) . '</button>',
    ])
@endsection

@push('scripts')
    <script src="{{ asset('web/js/school-cascade-selects.js') }}?v={{ @filemtime(public_path('web/js/school-cascade-selects.js')) ?: time() }}"></script>
@endpush
