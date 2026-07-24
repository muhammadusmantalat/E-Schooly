@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-classes.css') }}?v={{ @filemtime(public_path('web/css/admin-classes.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $existingSections = old('sections', $schoolClass?->sections?->pluck('name')->all() ?? []);
    @endphp

    <div class="student-form-page">
        <form action="{{ $formAction }}" method="POST" class="student-form school-module-page" id="addClassForm" novalidate>
            @csrf
            @if (($formMethod ?? 'POST') !== 'POST')
                @method($formMethod)
            @endif

            <div class="student-form__card school-reveal">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                    <h3 class="student-form__card-title mb-0">{{ __('school.classes.class_details') }}</h3>
                    <div class="d-flex gap-2">
                        <a href="{{ route('school.classes.index') }}" class="btn btn-outline-secondary">{{ __('common.buttons.cancel') }}</a>
                        <button type="submit" class="btn btn-navy" id="createClassBtn">{{ $submitLabel }}</button>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="classNameInput">{{ __('school.classes.class_name') }}</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="classNameInput" name="name"
                               value="{{ old('name', $schoolClass->name ?? '') }}"
                               placeholder="{{ __('school.classes.class_name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="classFeeInput">{{ __('school.classes.class_fee') }}</label>
                        <input type="number" class="form-control @error('monthly_fee') is-invalid @enderror" id="classFeeInput" name="monthly_fee"
                               min="0" step="0.01"
                               value="{{ old('monthly_fee', $schoolClass->monthly_fee ?? '') }}"
                               placeholder="{{ __('school.classes.class_fee') }}">
                        @error('monthly_fee')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="student-form__card school-reveal" data-delay="80">
                <h3 class="student-form__card-title mb-4">{{ __('school.classes.sections') }}</h3>
                <div class="row g-3 align-items-end mb-3">
                    <div class="col-md-8">
                        <label class="form-label" for="sectionNameInput">{{ __('school.classes.section_name') }}</label>
                        <input type="text" class="form-control" id="sectionNameInput" placeholder="{{ __('school.classes.section_name') }}">
                    </div>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-outline-secondary w-100" id="addSectionBtn">{{ __('school.classes.add_section') }}</button>
                    </div>
                </div>
                <div id="sectionsList" class="class-sections-list"
                     data-empty="{{ __('school.classes.no_sections') }}">
                    @forelse ($existingSections as $sectionName)
                        <div class="class-section-item">
                            <strong>Section {{ $sectionName }}</strong>
                            <input type="hidden" name="sections[]" value="{{ $sectionName }}">
                            <button type="button" class="btn btn-sm btn-outline-danger" data-remove-section>
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    @empty
                        <p class="text-muted mb-0" id="noSectionsMsg">{{ __('school.classes.no_sections') }}</p>
                    @endforelse
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-classes-form.js') }}?v={{ @filemtime(public_path('web/js/admin-classes-form.js')) ?: time() }}"></script>
@endpush
