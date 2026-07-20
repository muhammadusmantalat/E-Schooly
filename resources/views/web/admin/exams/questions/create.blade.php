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
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.exams.common.select_type') }} <span class="text-danger">*</span></label>
                        <select class="form-select"><option value="">MCQ</option><option>Short Question</option><option>True/False</option><option>Fill in the Blanks</option></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.exams.common.class') }} <span class="text-danger">*</span></label>
                        <select class="form-select"><option value="">{{ __('admin.exams.common.select_class') }}</option><option>Class 8</option></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.exams.common.section') }} <span class="text-danger">*</span></label>
                        <select class="form-select"><option value="">{{ __('admin.exams.common.select_section') }}</option><option>A</option><option>B</option></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.exams.common.subject') }} <span class="text-danger">*</span></label>
                        <select class="form-select"><option value="">{{ __('admin.exams.common.select_subject') }}</option><option>Mathematics</option></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.exams.common.chapter') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="{{ __('admin.exams.common.chapter') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.exams.common.marks') }} <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" min="1" value="2">
                    </div>
                    <div class="col-12">
                        <label class="form-label">{{ __('admin.exams.common.question') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" rows="3" placeholder="{{ __('admin.exams.common.question') }}"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('admin.exams.questions.options') }}</label>
                        <input type="text" class="form-control mb-2" placeholder="Option A">
                        <input type="text" class="form-control mb-2" placeholder="Option B">
                        <input type="text" class="form-control mb-2" placeholder="Option C">
                        <input type="text" class="form-control" placeholder="Option D">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('admin.exams.questions.correct_answer') }}</label>
                        <input type="text" class="form-control mb-3" placeholder="{{ __('admin.exams.questions.correct_answer') }}">
                        <label class="form-label">{{ __('admin.exams.questions.explanation') }}</label>
                        <textarea class="form-control" rows="4" placeholder="{{ __('admin.exams.questions.explanation') }}"></textarea>
                    </div>
                </div>
                @include('web.admin.exams.partials.form-actions', [
                    'cancelUrl' => route('admin.exams.questions.index'),
                    'saveLabel' => __('admin.exams.questions.save_btn'),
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
