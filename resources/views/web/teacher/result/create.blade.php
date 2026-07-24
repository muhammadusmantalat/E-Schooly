@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page school-module-page">
        <div class="d-flex flex-wrap justify-content-end gap-2 school-reveal mb-3">
            <button type="button" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-download me-1"></i>{{ __('teacher.result.export') }}</button>
            @include('web.components.button', ['href' => route('teacher.result.create'), 'text' => __('teacher.result.add_result'), 'icon' => 'fa-plus', 'variant' => 'navy'])
        </div>

        <div class="teacher-form-card school-reveal">
            <h5 class="mb-4">{{ __('teacher.result.add_result') }}</h5>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('teacher.result.select_class') }} <span class="text-danger">*</span></label>
                    <select class="form-select">
                        <option value="">{{ __('teacher.result.select_class_ph') }}</option>
                        <option>Class 8</option>
                        <option>Class 9</option>
                        <option>Class 10</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('teacher.result.select_subject') }} <span class="text-danger">*</span></label>
                    <select class="form-select">
                        <option value="">{{ __('teacher.result.select_subject_ph') }}</option>
                        <option>Mathematics</option>
                        <option>Science</option>
                        <option>English</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('teacher.result.select_exam') }} <span class="text-danger">*</span></label>
                    <select class="form-select">
                        <option value="">{{ __('teacher.result.select_exam_ph') }}</option>
                        <option>Mid Term</option>
                        <option>Final Term</option>
                        <option>Monthly Test</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('teacher.result.select_student') }} <span class="text-danger">*</span></label>
                    <select class="form-select">
                        <option value="">{{ __('teacher.result.select_student_ph') }}</option>
                        <option>John Smith</option>
                        <option>Emma Johnson</option>
                        <option>Michael Brown</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('teacher.result.marks_obtained') }}</label>
                    <input type="number" class="form-control" placeholder="{{ __('teacher.result.marks_obtained_ph') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('teacher.result.total_marks') }}</label>
                    <input type="number" class="form-control" placeholder="{{ __('teacher.result.total_marks_ph') }}" value="100">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">{{ __('teacher.result.grade') }}</label>
                <div class="teacher-grade-options">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="gradeMode" id="gradeAuto" checked>
                        <label class="form-check-label" for="gradeAuto">{{ __('teacher.result.grade_auto') }}</label>
                        <select class="form-select form-select-sm teacher-grade-select ms-2" disabled>
                            <option>{{ __('teacher.result.select_grade_ph') }}</option>
                            <option>A</option>
                            <option>B+</option>
                        </select>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gradeMode" id="gradeManual">
                        <label class="form-check-label" for="gradeManual">{{ __('teacher.result.grade_manual') }}</label>
                        <select class="form-select form-select-sm teacher-grade-select ms-2" id="gradeManualSelect" disabled>
                            <option value="">{{ __('teacher.result.select_grade_ph') }}</option>
                            <option>A+</option>
                            <option>A</option>
                            <option>B+</option>
                            <option>B</option>
                            <option>C</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">{{ __('teacher.result.remarks') }}</label>
                <textarea class="form-control" rows="4" placeholder="{{ __('teacher.result.remarks_ph') }}"></textarea>
            </div>

            <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-dark px-4" data-teacher-save>{{ __('teacher.result.save_result') }}</button>
            </div>
        </div>
    </div>
    <div class="toast-container" id="teacherToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/teacher-modules.js') }}?v={{ @filemtime(public_path('web/js/teacher-modules.js')) ?: time() }}"></script>
@endpush
