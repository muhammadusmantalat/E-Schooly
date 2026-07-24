@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-module-page school-module-page students-page">
        <div class="exams-module-page__top school-reveal">
            @include('web.components.button', [
                'href' => route('school.exams.grading.create'),
                'text' => __('school.exams.grading.add_btn'),
                'icon' => 'fa-plus',
                'variant' => 'navy',
            ])
        </div>

        <form class="exams-filter-bar school-reveal mb-3" method="GET" action="{{ route('school.exams.grading.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label" for="filter_subject">{{ __('school.exams.common.subject') }}</label>
                    <select class="form-select" id="filter_subject" name="subject">
                        <option value="">{{ __('school.exams.common.select_subject') }}</option>
                        @foreach (($subjectModels ?? collect()) as $subject)
                            <option value="{{ $subject->id }}" @selected((string) ($filters['subject'] ?? '') === (string) $subject->id)>{{ $subject->name }}</option>
                        @endforeach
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
                                <th>{{ __('school.exams.common.subject') }}</th>
                                <th>{{ __('school.exams.common.grade') }}</th>
                                <th>{{ __('school.exams.grading.min_marks') }}</th>
                                <th>{{ __('school.exams.grading.max_marks') }}</th>
                                <th class="text-end">{{ __('school.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($grades as $row)
                                <tr>
                                    <td>{{ $row['subject'] }}</td>
                                    <td class="fw-semibold">{{ $row['grade'] }}</td>
                                    <td>{{ $row['min'] }}</td>
                                    <td>{{ $row['max'] }}</td>
                                    <td class="text-end">
                                        @include('web.school.exams.partials.table-actions', [
                                            'deleteUrl' => route('school.exams.grading.destroy', $row['id']),
                                        ])
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">{{ __('school.dashboard.no_data') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @include('web.school.exams.partials.pagination', ['total' => count($grades)])
            </div>
        </div>
    </div>
@endsection
