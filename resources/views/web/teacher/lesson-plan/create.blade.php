@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-timetable.css') }}?v={{ @filemtime(public_path('web/css/admin-timetable.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page admin-module-page">
        <div class="teacher-form-card admin-reveal">
            <h4 class="text-center mb-1">{{ isset($plan) ? __('teacher.lesson_plan.edit_title') : __('teacher.lesson_plan.create_title') }}</h4>
            @if ($slot)
                <p class="text-center text-muted small mb-4">{{ __('teacher.lesson_plan.linked_lecture') }}: Class {{ $slot['class'] }} · {{ $slot['subject'] }} · {{ $slot['day'] }} · {{ $slot['time'] }}</p>
            @endif

            @if (isset($plan) && !($editable ?? true))
                <div class="timetable-readonly-banner">{{ __('teacher.lesson_plan.readonly_notice') }}</div>
            @endif

            @if (!empty($plan['admin_comment']))
                <div class="timetable-readonly-banner mb-4"><strong>{{ __('teacher.lesson_plan.admin_feedback') }}:</strong> {{ $plan['admin_comment'] }}</div>
            @endif

            <form id="lessonPlanForm" novalidate
                  @if ($slot && ($slot['id'] ?? 0) === 101) data-slot-blocked="1" data-blocked-message="{{ __('teacher.lesson_plan.validation.already_exists') }}" @endif>
                @include('web.admin.timetable.partials.validation-box', ['validationTitle' => __('teacher.lesson_plan.validation.title')])

                <fieldset @disabled(isset($plan) && !($editable ?? true))>
                    <div class="teacher-form-row">
                        <label>{{ __('teacher.lesson_plan.chapter') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="lessonChapter" value="{{ $plan['chapter'] ?? '' }}" placeholder="{{ __('teacher.lesson_plan.chapter') }}">
                    </div>
                    <div class="teacher-form-row">
                        <label>{{ __('teacher.lesson_plan.topic') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="lessonTopic" value="{{ $plan['topic'] ?? '' }}" placeholder="{{ __('teacher.lesson_plan.topic') }}">
                    </div>
                    <div class="teacher-form-row">
                        <label>{{ __('teacher.lesson_plan.objectives') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="lessonObjectives" rows="3" placeholder="{{ __('teacher.lesson_plan.objectives') }}">{{ $plan['objectives'] ?? '' }}</textarea>
                    </div>
                    <div class="teacher-form-row">
                        <label>{{ __('teacher.lesson_plan.teaching_method') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="lessonMethod" rows="2" placeholder="{{ __('teacher.lesson_plan.teaching_method') }}">{{ $plan['method'] ?? '' }}</textarea>
                    </div>
                    <div class="teacher-form-row">
                        <label>{{ __('teacher.lesson_plan.classroom_activities') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="lessonActivities" rows="3" placeholder="{{ __('teacher.lesson_plan.classroom_activities') }}">{{ $plan['activities'] ?? '' }}</textarea>
                    </div>
                    <div class="teacher-form-row">
                        <label>{{ __('teacher.lesson_plan.homework') }} <span class="text-muted">({{ __('teacher.lesson_plan.optional') }})</span></label>
                        <textarea class="form-control" rows="2">{{ $plan['homework'] ?? '' }}</textarea>
                    </div>
                    <div class="teacher-form-row">
                        <label>{{ __('teacher.lesson_plan.notes') }} <span class="text-muted">({{ __('teacher.lesson_plan.optional') }})</span></label>
                        <textarea class="form-control" rows="2">{{ $plan['notes'] ?? '' }}</textarea>
                    </div>
                    <div class="teacher-form-row">
                        <label>{{ __('teacher.lesson_plan.attachments') }} <span class="text-muted">({{ __('teacher.lesson_plan.optional') }})</span></label>
                        <div class="teacher-upload-zone">
                            <div class="teacher-upload-zone__icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                            <strong>{{ __('teacher.lesson_plan.upload_hint') }}</strong>
                            <p class="mb-0 small">{{ __('teacher.lesson_plan.upload_desc') }}</p>
                        </div>
                    </div>
                </fieldset>

                @if (!isset($plan) || ($editable ?? true))
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('teacher.timetable.index') }}" class="btn btn-outline-secondary">{{ __('teacher.lesson_plan.cancel') }}</a>
                        <button type="button" class="btn btn-outline-dark" data-lesson-draft><i class="fa-solid fa-floppy-disk me-1"></i>{{ __('teacher.lesson_plan.save_draft') }}</button>
                        <button type="button" class="btn btn-navy" data-lesson-submit><i class="fa-solid fa-paper-plane me-1"></i>{{ __('teacher.lesson_plan.submit_approval') }}</button>
                    </div>
                @else
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('teacher.lesson-plan.show', $plan['id']) }}" class="btn btn-outline-secondary">{{ __('teacher.lesson_plan.view') }}</a>
                    </div>
                @endif
            </form>
        </div>
    </div>
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="timetableToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.timetableMessages = {
        saved: @json(__('teacher.lesson_plan.saved_preview')),
        draft_saved: @json(__('teacher.lesson_plan.draft_saved')),
        submitted: @json(__('teacher.lesson_plan.submitted_preview')),
        validation: {
            title: @json(__('teacher.lesson_plan.validation.title')),
            required: @json(__('teacher.lesson_plan.validation.required')),
            already_exists: @json(__('teacher.lesson_plan.validation.already_exists')),
            blocked: @json(__('teacher.lesson_plan.validation.blocked')),
        }
    };</script>
    <script src="{{ asset('web/js/admin-timetable.js') }}?v={{ @filemtime(public_path('web/js/admin-timetable.js')) ?: time() }}"></script>
@endpush
