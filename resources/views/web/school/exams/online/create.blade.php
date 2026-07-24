@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-form-page">
        <form class="school-module-page" method="POST" action="{{ route('school.exams.online.store') }}" novalidate>
            @csrf
            <div class="exams-form-card school-reveal">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="title">{{ __('school.exams.common.exam_name') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" required placeholder="{{ __('school.exams.common.exam_name') }}">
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
                        <label class="form-label" for="subject_id">{{ __('school.exams.common.subject') }}</label>
                        <select class="form-select @error('subject_id') is-invalid @enderror" id="subject_id" name="subject_id">
                            <option value="">{{ __('school.exams.common.select_subject') }}</option>
                            @foreach (($subjectModels ?? collect()) as $subject)
                                <option value="{{ $subject->id }}" @selected((string) old('subject_id') === (string) $subject->id)>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                        @error('subject_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="date">{{ __('school.exams.common.date') }} <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date') }}" required>
                        @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="start_time">{{ __('school.exams.common.start_time') }}</label>
                        <input type="time" class="form-control" id="start_time" name="start_time" value="{{ old('start_time', '09:00') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="end_time">{{ __('school.exams.common.end_time') }}</label>
                        <input type="time" class="form-control" id="end_time" name="end_time" value="{{ old('end_time', '11:00') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="duration_minutes">{{ __('school.exams.online.duration') }}</label>
                        <input type="number" class="form-control" id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes', 120) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="total_marks">{{ __('school.exams.common.total_marks') }}</label>
                        <input type="number" class="form-control" id="total_marks" name="total_marks" value="{{ old('total_marks', 100) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="passing_marks">{{ __('school.exams.common.passing_marks') }}</label>
                        <input type="number" class="form-control" id="passing_marks" name="passing_marks" value="{{ old('passing_marks', 40) }}">
                    </div>
                </div>
                @include('web.school.exams.partials.form-actions', [
                    'cancelUrl' => route('school.exams.online.index'),
                    'saveLabel' => __('school.exams.online.save_btn'),
                    'saveIcon' => 'fa-floppy-disk',
                ])
            </div>
        </form>
    </div>
@endsection
