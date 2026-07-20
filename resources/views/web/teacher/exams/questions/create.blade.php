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
                    <div class="col-md-4">
                        <label class="form-label">{{ __('teacher.exams.common.select_type') }} <span class="text-danger">*</span></label>
                        <select class="form-select"><option>MCQ</option><option>Short Question</option></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('teacher.exams.common.class') }} <span class="text-danger">*</span></label>
                        <select class="form-select"><option>Class 8A</option></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('teacher.exams.common.marks') }} <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" value="2">
                    </div>
                    <div class="col-12">
                        <label class="form-label">{{ __('teacher.exams.common.question') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" rows="3"></textarea>
                    </div>
                </div>
                @include('web.admin.exams.partials.form-actions', [
                    'cancelUrl' => route('teacher.exams.questions.index'),
                    'saveLabel' => __('teacher.exams.questions.save_btn'),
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
