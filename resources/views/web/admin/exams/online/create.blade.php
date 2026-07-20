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
                        <input type="text" class="form-control" placeholder="{{ __('admin.exams.common.exam_name') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('admin.exams.common.class') }} <span class="text-danger">*</span></label>
                        <select class="form-select"><option>Class 8</option></select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('admin.exams.common.subject') }} <span class="text-danger">*</span></label>
                        <select class="form-select"><option>Mathematics</option></select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('admin.exams.common.date') }} <span class="text-danger">*</span></label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('admin.exams.common.start_time') }}</label>
                        <input type="time" class="form-control" value="09:00">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('admin.exams.common.end_time') }}</label>
                        <input type="time" class="form-control" value="11:00">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('admin.exams.online.duration') }}</label>
                        <input type="number" class="form-control" value="120">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.exams.common.total_marks') }}</label>
                        <input type="number" class="form-control" value="100">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.exams.common.passing_marks') }}</label>
                        <input type="number" class="form-control" value="40">
                    </div>
                    <div class="col-12">
                        <label class="form-label">{{ __('admin.exams.online.instructions') }}</label>
                        <textarea class="form-control" rows="4" placeholder="{{ __('admin.exams.online.instructions') }}"></textarea>
                    </div>
                </div>
                @include('web.admin.exams.partials.form-actions', [
                    'cancelUrl' => route('admin.exams.online.index'),
                    'saveLabel' => __('admin.exams.online.save_btn'),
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
