@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-classes.css') }}?v={{ @filemtime(public_path('web/css/admin-classes.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="student-form-page">
        <form action="#" class="student-form admin-module-page" id="addClassForm" novalidate>
            <div class="student-form__card admin-reveal">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                    <h3 class="student-form__card-title mb-0">{{ __('admin.classes.class_details') }}</h3>
                    <button type="button" class="btn btn-navy" id="createClassBtn">{{ __('admin.classes.create_class') }}</button>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="classNameInput">{{ __('admin.classes.class_name') }}</label>
                        <input type="text" class="form-control" id="classNameInput" placeholder="{{ __('admin.classes.class_name') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="classFeeInput">{{ __('admin.classes.class_fee') }}</label>
                        <input type="number" class="form-control" id="classFeeInput" min="0" placeholder="{{ __('admin.classes.class_fee') }}">
                    </div>
                </div>
            </div>

            <div class="student-form__card admin-reveal" data-delay="80">
                <h3 class="student-form__card-title mb-4">{{ __('admin.classes.sections') }}</h3>
                <div class="row g-3 align-items-end mb-3">
                    <div class="col-md-8">
                        <label class="form-label" for="sectionNameInput">{{ __('admin.classes.section_name') }}</label>
                        <input type="text" class="form-control" id="sectionNameInput" placeholder="{{ __('admin.classes.section_name') }}">
                    </div>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-outline-secondary w-100" id="addSectionBtn">{{ __('admin.classes.add_section') }}</button>
                    </div>
                </div>
                <div id="sectionsList" class="class-sections-list">
                    <p class="text-muted mb-0" id="noSectionsMsg">{{ __('admin.classes.no_sections') }}</p>
                </div>
            </div>
        </form>
    </div>
    <div class="toast-container" id="classFormToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.classFormMessages = { saved: @json(__('admin.classes.saved_preview')) };</script>
    <script src="{{ asset('web/js/admin-classes-form.js') }}?v={{ @filemtime(public_path('web/js/admin-classes-form.js')) ?: time() }}"></script>
@endpush
