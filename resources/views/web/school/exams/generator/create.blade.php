@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-form-page">
        <form class="school-module-page" method="POST" action="{{ route('school.exams.generator.store') }}" novalidate>
            @csrf
            <div class="exams-form-card school-reveal">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="title">{{ __('school.exams.generator.paper_title') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" required placeholder="{{ __('school.exams.generator.paper_title') }}">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="school_class_id">{{ __('school.exams.common.class') }} <span class="text-danger">*</span></label>
                        <select class="form-select @error('school_class_id') is-invalid @enderror" id="school_class_id" name="school_class_id" required>
                            <option value="">{{ __('school.exams.common.select_class') }}</option>
                            @foreach (($schoolClasses ?? collect()) as $classOption)
                                <option value="{{ $classOption->id }}" @selected((string) old('school_class_id') === (string) $classOption->id)>{{ $classOption->name }}</option>
                            @endforeach
                        </select>
                        @error('school_class_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="subject_id">{{ __('school.exams.common.subject') }} <span class="text-danger">*</span></label>
                        <select class="form-select @error('subject_id') is-invalid @enderror" id="subject_id" name="subject_id" required>
                            <option value="">{{ __('school.exams.common.select_subject') }}</option>
                            @foreach (($subjectModels ?? collect()) as $subject)
                                <option value="{{ $subject->id }}" @selected((string) old('subject_id') === (string) $subject->id)>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                        @error('subject_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="num_questions">{{ __('school.exams.generator.num_questions') }} <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('num_questions') is-invalid @enderror" id="num_questions" name="num_questions" min="1" value="{{ old('num_questions', 20) }}" required>
                        @error('num_questions')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="total_marks">{{ __('school.exams.common.total_marks') }}</label>
                        <input type="number" class="form-control @error('total_marks') is-invalid @enderror" id="total_marks" name="total_marks" value="{{ old('total_marks', 100) }}">
                        @error('total_marks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                @include('web.school.exams.partials.form-actions', [
                    'cancelUrl' => route('school.exams.generator.index'),
                    'saveLabel' => __('school.exams.generator.save_btn'),
                    'saveIcon' => 'fa-wand-magic-sparkles',
                ])
            </div>
        </form>
    </div>
@endsection
