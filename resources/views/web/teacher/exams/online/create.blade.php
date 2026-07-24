@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ @filemtime(public_path('web/css/admin-student-form.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-form-page teacher-module-page">
        <form class="school-module-page" method="POST" action="{{ route('teacher.exams.online.store') }}" novalidate>
            @csrf
            <div class="exams-form-card school-reveal">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="title">{{ __('teacher.exams.common.exam_name') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="school_class_id">{{ __('teacher.exams.common.class') }}</label>
                        <select class="form-select" id="school_class_id" name="school_class_id" required>
                            <option value="">Select</option>
                            @foreach ($schoolClasses as $class)
                                <option value="{{ $class->id }}" @selected((string) old('school_class_id') === (string) $class->id)>{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="subject_id">{{ __('teacher.exams.common.subject') }}</label>
                        <select class="form-select" id="subject_id" name="subject_id">
                            <option value="">Select</option>
                            @foreach ($subjectModels as $subject)
                                <option value="{{ $subject->id }}" @selected((string) old('subject_id') === (string) $subject->id)>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="date">{{ __('teacher.exams.common.date') }}</label>
                        <input type="date" class="form-control" id="date" name="date" value="{{ old('date', now()->toDateString()) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="start_time">{{ __('teacher.exams.online.start_time') ?? 'Start time' }}</label>
                        <input type="time" class="form-control" id="start_time" name="start_time" value="{{ old('start_time', '09:00') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="duration_minutes">{{ __('teacher.exams.online.duration') }}</label>
                        <input type="number" class="form-control" id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes', 90) }}" min="15">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="total_marks">{{ __('teacher.exams.common.total_marks') }}</label>
                        <input type="number" class="form-control" id="total_marks" name="total_marks" value="{{ old('total_marks', 50) }}" min="1">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="passing_marks">{{ __('teacher.exams.common.passing_marks') }}</label>
                        <input type="number" class="form-control" id="passing_marks" name="passing_marks" value="{{ old('passing_marks', 20) }}" min="1">
                    </div>
                </div>
                @include('web.school.exams.partials.form-actions', [
                    'cancelUrl' => route('teacher.exams.online.index'),
                    'saveLabel' => __('teacher.exams.online.save_btn'),
                    'saveIcon' => 'fa-floppy-disk',
                ])
            </div>
        </form>
    </div>
@endsection
