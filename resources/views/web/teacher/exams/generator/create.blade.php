@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ @filemtime(public_path('web/css/admin-student-form.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-exams.css') }}?v={{ @filemtime(public_path('web/css/admin-exams.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="exams-form-page teacher-module-page">
        <form class="school-module-page" method="POST" action="{{ route('teacher.exams.generator.store') }}" novalidate>
            @csrf
            <div class="exams-form-card school-reveal">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="title">{{ __('teacher.exams.generator.paper_title') }} <span class="text-danger">*</span></label>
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
                        <select class="form-select" id="subject_id" name="subject_id" required>
                            <option value="">Select</option>
                            @foreach ($subjectModels as $subject)
                                <option value="{{ $subject->id }}" @selected((string) old('subject_id') === (string) $subject->id)>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="num_questions">{{ __('teacher.exams.generator.num_questions') }}</label>
                        <input type="number" class="form-control" id="num_questions" name="num_questions" value="{{ old('num_questions', 15) }}" min="1">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="total_marks">{{ __('teacher.exams.common.total_marks') }}</label>
                        <input type="number" class="form-control" id="total_marks" name="total_marks" value="{{ old('total_marks', 100) }}" min="1">
                    </div>
                </div>
                @include('web.school.exams.partials.form-actions', [
                    'cancelUrl' => route('teacher.exams.generator.index'),
                    'saveLabel' => __('teacher.exams.generator.save_btn'),
                    'saveIcon' => 'fa-wand-magic-sparkles',
                ])
            </div>
        </form>
    </div>
@endsection
