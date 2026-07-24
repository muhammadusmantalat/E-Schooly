@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-form-page">
        <form class="school-module-page" method="POST" action="{{ route('school.exams.grading.store') }}" novalidate>
            @csrf
            <div class="exams-form-card school-reveal">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="subject_id">{{ __('school.exams.common.subject') }} <span class="text-danger">*</span></label>
                        <select class="form-select @error('subject_id') is-invalid @enderror" id="subject_id" name="subject_id" required>
                            <option value="">{{ __('school.exams.common.select_subject') }}</option>
                            @foreach (($subjectModels ?? collect()) as $subject)
                                <option value="{{ $subject->id }}" @selected((string) old('subject_id') === (string) $subject->id)>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                        @error('subject_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="grade">{{ __('school.exams.common.grade') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('grade') is-invalid @enderror" id="grade" name="grade" value="{{ old('grade') }}" required placeholder="A+">
                        @error('grade')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="min_marks">{{ __('school.exams.grading.min_marks') }} <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control @error('min_marks') is-invalid @enderror" id="min_marks" name="min_marks" value="{{ old('min_marks') }}" required>
                        @error('min_marks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="max_marks">{{ __('school.exams.grading.max_marks') }} <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control @error('max_marks') is-invalid @enderror" id="max_marks" name="max_marks" value="{{ old('max_marks') }}" required>
                        @error('max_marks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="remarks">{{ __('school.exams.questions.explanation') }}</label>
                        <input type="text" class="form-control @error('remarks') is-invalid @enderror" id="remarks" name="remarks" value="{{ old('remarks') }}">
                        @error('remarks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                @include('web.school.exams.partials.form-actions', [
                    'cancelUrl' => route('school.exams.grading.index'),
                    'saveLabel' => __('school.exams.grading.save_btn'),
                    'saveIcon' => 'fa-floppy-disk',
                ])
            </div>
        </form>
    </div>
@endsection
