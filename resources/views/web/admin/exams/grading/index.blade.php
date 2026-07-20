@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-module-page admin-module-page students-page">
        <div class="exams-module-page__top admin-reveal">
            @include('web.components.button', [
                'href' => '#',
                'text' => __('admin.exams.grading.add_btn'),
                'icon' => 'fa-plus',
                'variant' => 'navy',
            ])
        </div>

        <div class="exams-filter-bar admin-reveal mb-3">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">{{ __('admin.exams.common.subject') }}</label>
                    <select class="form-select"><option>Mathematics</option><option>Science</option></select>
                </div>
            </div>
        </div>

        <div class="students-panel card card--flat admin-reveal" data-delay="60">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>{{ __('admin.exams.common.subject') }}</th>
                                <th>{{ __('admin.exams.common.grade') }}</th>
                                <th>{{ __('admin.exams.grading.min_marks') }}</th>
                                <th>{{ __('admin.exams.grading.max_marks') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($grades as $row)
                                <tr>
                                    <td>{{ $row['subject'] }}</td>
                                    <td class="fw-semibold">{{ $row['grade'] }}</td>
                                    <td>{{ $row['min'] }}</td>
                                    <td>{{ $row['max'] }}</td>
                                    <td class="text-end">@include('web.admin.exams.partials.table-actions')</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @include('web.admin.exams.partials.pagination', ['total' => count($grades)])
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>window.examsMessages = { saved: @json(__('admin.exams.saved_preview')), confirm_delete: @json(__('common.messages.confirm_delete')) };</script>
    <script src="{{ asset('web/js/admin-exams.js') }}?v={{ @filemtime(public_path('web/js/admin-exams.js')) ?: time() }}"></script>
@endpush
