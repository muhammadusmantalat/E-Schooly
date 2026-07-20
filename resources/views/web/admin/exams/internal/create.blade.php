@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-form-page">
        <form class="admin-module-page" novalidate>
            <div class="exams-form-card admin-reveal">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('admin.exams.common.exam_name') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('admin.exams.internal.exam_type') }}</label>
                        <select class="form-select"><option>Annual</option><option>Monthly</option><option>Class Test</option></select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('admin.exams.common.date') }} <span class="text-danger">*</span></label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.exams.common.class') }} <span class="text-danger">*</span></label>
                        <select class="form-select"><option>Class 10</option></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.exams.common.section') }}</label>
                        <select class="form-select"><option>A</option></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.exams.common.subject') }}</label>
                        <select class="form-select"><option>All Subjects</option><option>Mathematics</option></select>
                    </div>
                </div>
                @include('web.admin.exams.partials.form-actions', [
                    'cancelUrl' => route('admin.exams.internal.index'),
                    'saveLabel' => __('admin.exams.internal.save_btn'),
                    'saveIcon' => 'fa-floppy-disk',
                ])
            </div>
        </form>
    </div>
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="examsToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.examsMessages = { saved: @json(__('admin.exams.saved_preview')) };</script>
    <script src="{{ asset('web/js/admin-exams.js') }}?v={{ @filemtime(public_path('web/js/admin-exams.js')) ?: time() }}"></script>
@endpush
