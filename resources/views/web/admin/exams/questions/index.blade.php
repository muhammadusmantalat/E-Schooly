@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-module-page admin-module-page students-page">
        <div class="exams-module-page__top admin-reveal">
            @include('web.components.button', [
                'href' => route('admin.exams.questions.create'),
                'text' => __('admin.exams.questions.add_btn'),
                'icon' => 'fa-plus',
                'variant' => 'navy',
            ])
        </div>

        <div class="exams-filter-bar admin-reveal mb-3">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">{{ __('admin.exams.common.select_class') }}</label>
                    <select class="form-select"><option value="">{{ __('admin.exams.common.select_class') }}</option><option>Class 7</option><option>Class 8</option><option>Class 9</option></select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('admin.exams.common.select_subject') }}</label>
                    <select class="form-select"><option value="">{{ __('admin.exams.common.select_subject') }}</option><option>Mathematics</option><option>Science</option></select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('admin.exams.common.select_type') }}</label>
                    <select class="form-select"><option value="">{{ __('admin.exams.common.select_type') }}</option><option>MCQ</option><option>Short Question</option></select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('admin.exams.common.search') }}</label>
                    <input type="search" class="form-control" placeholder="{{ __('admin.exams.common.search') }}">
                </div>
            </div>
        </div>

        <div class="students-panel card card--flat admin-reveal" data-delay="60">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>{{ __('admin.exams.common.type') }}</th>
                                <th>{{ __('admin.exams.common.question') }}</th>
                                <th>{{ __('admin.exams.common.class') }}</th>
                                <th>{{ __('admin.exams.common.section') }}</th>
                                <th>{{ __('admin.exams.common.chapter') }}</th>
                                <th>{{ __('admin.exams.common.marks') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($questions as $row)
                                <tr>
                                    <td><span class="badge bg-light text-dark border">{{ $row['type'] }}</span></td>
                                    <td class="fw-semibold exams-question-text" title="{{ $row['question'] }}">{{ $row['question'] }}</td>
                                    <td>{{ $row['class'] }}</td>
                                    <td>{{ $row['section'] }}</td>
                                    <td>{{ $row['chapter'] }}</td>
                                    <td>{{ $row['marks'] }}</td>
                                    <td class="text-end">@include('web.admin.exams.partials.table-actions')</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @include('web.admin.exams.partials.pagination', ['total' => count($questions)])
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>window.examsMessages = { saved: @json(__('admin.exams.saved_preview')), confirm_delete: @json(__('common.messages.confirm_delete')) };</script>
    <script src="{{ asset('web/js/admin-exams.js') }}?v={{ @filemtime(public_path('web/js/admin-exams.js')) ?: time() }}"></script>
@endpush
