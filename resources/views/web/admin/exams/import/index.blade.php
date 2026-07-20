@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-form-page admin-module-page">
        <div class="exams-form-card admin-reveal">
            <p class="text-muted mb-4">{{ __('admin.exams.import.instructions') }}</p>
            @include('web.admin.exams.partials.file-upload')
            <div class="d-flex flex-wrap gap-2 mt-4">
                <button type="button" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-download me-1"></i>{{ __('admin.exams.import.sample_file') }}</button>
                <button type="button" class="btn btn-navy" data-exams-import><i class="fa-solid fa-file-import me-1"></i>{{ __('admin.exams.import.import_btn') }}</button>
            </div>
        </div>
    </div>
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="examsToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.examsMessages = { saved: @json(__('admin.exams.saved_preview')), imported: @json(__('admin.exams.imported_preview')) };</script>
    <script src="{{ asset('web/js/admin-exams.js') }}?v={{ @filemtime(public_path('web/js/admin-exams.js')) ?: time() }}"></script>
@endpush
