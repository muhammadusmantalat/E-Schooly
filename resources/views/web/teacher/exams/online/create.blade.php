@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ @filemtime(public_path('web/css/admin-student-form.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-form-page teacher-module-page">
        <form class="admin-module-page" novalidate>
            <div class="exams-form-card admin-reveal">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('teacher.exams.common.exam_name') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('teacher.exams.common.class') }}</label>
                        <select class="form-select"><option>Class 8A</option></select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('teacher.exams.common.subject') }}</label>
                        <select class="form-select"><option>Mathematics</option></select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('teacher.exams.common.date') }}</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('teacher.exams.online.duration') }}</label>
                        <input type="number" class="form-control" value="90">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('teacher.exams.common.total_marks') }}</label>
                        <input type="number" class="form-control" value="50">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('teacher.exams.common.passing_marks') }}</label>
                        <input type="number" class="form-control" value="20">
                    </div>
                    <div class="col-12">
                        <label class="form-label">{{ __('teacher.exams.online.instructions') }}</label>
                        <textarea class="form-control" rows="3"></textarea>
                    </div>
                </div>
                @include('web.admin.exams.partials.form-actions', [
                    'cancelUrl' => route('teacher.exams.online.index'),
                    'saveLabel' => __('teacher.exams.online.save_btn'),
                    'saveIcon' => 'fa-floppy-disk',
                ])
            </div>
        </form>
    </div>
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="examsToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.examsMessages = { saved: @json(__('teacher.exams.saved_preview')) };</script>
    <script src="{{ asset('web/js/admin-exams.js') }}?v={{ @filemtime(public_path('web/js/admin-exams.js')) ?: time() }}"></script>
@endpush
