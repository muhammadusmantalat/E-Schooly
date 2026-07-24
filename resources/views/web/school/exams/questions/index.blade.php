@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-module-page school-module-page students-page">
        <div class="exams-module-page__top school-reveal">
            @include('web.components.button', [
                'href' => route('school.exams.questions.create'),
                'text' => __('school.exams.questions.add_btn'),
                'icon' => 'fa-plus',
                'variant' => 'navy',
            ])
        </div>

        <form class="exams-filter-bar school-reveal mb-3" method="GET" action="{{ route('school.exams.questions.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label" for="filter_class">{{ __('school.exams.common.select_class') }}</label>
                    <select class="form-select" id="filter_class" name="class">
                        <option value="">{{ __('school.exams.common.select_class') }}</option>
                        @foreach (($schoolClasses ?? collect()) as $classOption)
                            <option value="{{ $classOption->id }}" @selected((string) ($filters['class'] ?? '') === (string) $classOption->id)>{{ $classOption->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="filter_subject">{{ __('school.exams.common.select_subject') }}</label>
                    <select class="form-select" id="filter_subject" name="subject">
                        <option value="">{{ __('school.exams.common.select_subject') }}</option>
                        @foreach (($subjectModels ?? collect()) as $subject)
                            <option value="{{ $subject->id }}" @selected((string) ($filters['subject'] ?? '') === (string) $subject->id)>{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="filter_type">{{ __('school.exams.common.select_type') }}</label>
                    <select class="form-select" id="filter_type" name="type">
                        <option value="">{{ __('school.exams.common.select_type') }}</option>
                        @foreach (['mcq' => 'MCQ', 'short' => 'Short Question', 'true_false' => 'True/False', 'fill_blank' => 'Fill in the Blanks', 'long' => 'Long Question'] as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['type'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="filter_q">{{ __('school.exams.common.search') }}</label>
                    <div class="input-group">
                        <input type="search" class="form-control" id="filter_q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('school.exams.common.search') }}">
                        <button type="submit" class="btn btn-navy">{{ __('school.exams.common.filter') }}</button>
                    </div>
                </div>
            </div>
        </form>

        <div class="students-panel card card--flat school-reveal" data-delay="60">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table">
                        <thead>
                            <tr>
                                <th>{{ __('school.exams.common.type') }}</th>
                                <th>{{ __('school.exams.common.question') }}</th>
                                <th>{{ __('school.exams.common.class') }}</th>
                                <th>{{ __('school.exams.common.section') }}</th>
                                <th>{{ __('school.exams.common.chapter') }}</th>
                                <th>{{ __('school.exams.common.marks') }}</th>
                                <th class="text-end">{{ __('school.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($questions as $row)
                                <tr>
                                    <td><span class="badge bg-light text-dark border">{{ $row['type'] }}</span></td>
                                    <td class="fw-semibold exams-question-text" title="{{ $row['question'] }}">{{ $row['question'] }}</td>
                                    <td>{{ $row['class'] }}</td>
                                    <td>{{ $row['section'] }}</td>
                                    <td>{{ $row['chapter'] }}</td>
                                    <td>{{ $row['marks'] }}</td>
                                    <td class="text-end">
                                        @include('web.school.exams.partials.table-actions', [
                                            'editUrl' => route('school.exams.questions.edit', $row['id']),
                                            'deleteUrl' => route('school.exams.questions.destroy', $row['id']),
                                        ])
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">{{ __('school.dashboard.no_data') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @include('web.school.exams.partials.pagination', ['total' => count($questions)])
            </div>
        </div>
    </div>
@endsection
