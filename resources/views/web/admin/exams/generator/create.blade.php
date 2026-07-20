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
                        <label class="form-label">{{ __('admin.exams.generator.paper_title') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="{{ __('admin.exams.generator.paper_title') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('admin.exams.common.class') }} <span class="text-danger">*</span></label>
                        <select class="form-select"><option>Class 8</option></select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('admin.exams.common.subject') }} <span class="text-danger">*</span></label>
                        <select class="form-select"><option>Science</option></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.exams.generator.num_questions') }} <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" min="1" value="20">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.exams.generator.difficulty') }}</label>
                        <select class="form-select"><option>Easy</option><option selected>Medium</option><option>Hard</option></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.exams.common.total_marks') }}</label>
                        <input type="number" class="form-control" value="100">
                    </div>
                </div>
                @include('web.admin.exams.partials.form-actions', [
                    'cancelUrl' => route('admin.exams.generator.index'),
                    'saveLabel' => __('admin.exams.generator.save_btn'),
                    'saveIcon' => 'fa-wand-magic-sparkles',
                ])
            </div>
        </form>
    </div>
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="examsToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.examsMessages = { saved: @json(__('admin.exams.saved_preview')), generated: @json(__('admin.exams.generated_preview')) };</script>
    <script src="{{ asset('web/js/admin-exams.js') }}?v={{ @filemtime(public_path('web/js/admin-exams.js')) ?: time() }}"></script>
@endpush
