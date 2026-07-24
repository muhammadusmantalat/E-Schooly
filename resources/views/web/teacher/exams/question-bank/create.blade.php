@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ @filemtime(public_path('web/css/admin-student-form.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-form-page teacher-module-page">
        <form class="school-module-page" method="POST" action="{{ route('teacher.exams.question-bank.store') }}" novalidate>
            @csrf
            <div class="exams-form-card school-reveal">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="title">{{ __('teacher.exams.question_bank.bank_name') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="school_class_id">{{ __('teacher.exams.common.class') }} <span class="text-danger">*</span></label>
                        <select class="form-select" id="school_class_id" name="school_class_id" required>
                            <option value="">{{ __('teacher.exams.common.select_class') ?? 'Select class' }}</option>
                            @foreach ($schoolClasses as $class)
                                <option value="{{ $class->id }}" @selected((string) old('school_class_id') === (string) $class->id)>{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="subject_id">{{ __('teacher.exams.common.subject') }} <span class="text-danger">*</span></label>
                        <select class="form-select" id="subject_id" name="subject_id" required>
                            <option value="">{{ __('teacher.exams.common.select_subject') ?? 'Select subject' }}</option>
                            @foreach ($subjectModels as $subject)
                                <option value="{{ $subject->id }}" @selected((string) old('subject_id') === (string) $subject->id)>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="description">{{ __('teacher.exams.question_bank.description') ?? 'Description' }}</label>
                        <textarea class="form-control" id="description" name="description" rows="2">{{ old('description') }}</textarea>
                    </div>
                </div>
                @include('web.school.exams.partials.form-actions', [
                    'cancelUrl' => route('teacher.exams.question-bank.index'),
                    'saveLabel' => __('teacher.exams.question_bank.save_btn'),
                    'saveIcon' => 'fa-floppy-disk',
                ])
            </div>
        </form>
    </div>
@endsection
