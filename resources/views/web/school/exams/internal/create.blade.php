@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $sectionMap = collect($sectionsByClassId ?? [])->mapWithKeys(function ($sections, $classId) {
            return [(string) $classId => collect($sections)->pluck('name')->values()->all()];
        });
    @endphp
    <div class="exams-form-page">
        <form class="school-module-page" method="POST" action="{{ route('school.exams.internal.store') }}" novalidate>
            @csrf
            <div class="exams-form-card school-reveal">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="title">{{ __('school.exams.common.exam_name') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="exam_subtype">{{ __('school.exams.internal.exam_type') }}</label>
                        <select class="form-select" id="exam_subtype" name="exam_subtype">
                            <option value="Annual" @selected(old('exam_subtype') === 'Annual')>Annual</option>
                            <option value="Monthly" @selected(old('exam_subtype') === 'Monthly')>Monthly</option>
                            <option value="Class Test" @selected(old('exam_subtype', 'Class Test') === 'Class Test')>Class Test</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="date">{{ __('school.exams.common.date') }} <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date') }}" required>
                        @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="school_class_id">{{ __('school.exams.common.class') }} <span class="text-danger">*</span></label>
                        <select class="form-select @error('school_class_id') is-invalid @enderror" id="school_class_id" name="school_class_id" data-cascade-class data-sections-map='@json($sectionMap)' required>
                            <option value="">{{ __('school.exams.common.select_class') }}</option>
                            @foreach (($schoolClasses ?? collect()) as $classOption)
                                <option value="{{ $classOption->id }}" @selected((string) old('school_class_id') === (string) $classOption->id)>{{ $classOption->name }}</option>
                            @endforeach
                        </select>
                        @error('school_class_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="section">{{ __('school.exams.common.section') }}</label>
                        <select class="form-select" id="section" name="section" data-cascade-section data-selected="{{ old('section') }}">
                            <option value="">{{ __('school.exams.common.select_section') }}</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="subject_id">{{ __('school.exams.common.subject') }}</label>
                        <select class="form-select" id="subject_id" name="subject_id">
                            <option value="">{{ __('school.exams.common.select_subject') }}</option>
                            @foreach (($subjectModels ?? collect()) as $subject)
                                <option value="{{ $subject->id }}" @selected((string) old('subject_id') === (string) $subject->id)>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @include('web.school.exams.partials.form-actions', [
                    'cancelUrl' => route('school.exams.internal.index'),
                    'saveLabel' => __('school.exams.internal.save_btn'),
                    'saveIcon' => 'fa-floppy-disk',
                ])
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/school-cascade-selects.js') }}?v={{ @filemtime(public_path('web/js/school-cascade-selects.js')) ?: time() }}"></script>
@endpush
