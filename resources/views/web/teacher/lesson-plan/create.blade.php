@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-timetable.css') }}?v={{ @filemtime(public_path('web/css/admin-timetable.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page school-module-page">
        <div class="teacher-form-card school-reveal">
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

            <form id="lessonPlanForm" method="POST"
                  action="{{ isset($plan) ? route('teacher.lesson-plan.update', $plan['id']) : route('teacher.lesson-plan.store') }}"
                  novalidate
                  @if ($slot && ($slot['id'] ?? 0) === 101) data-slot-blocked="1" data-blocked-message="{{ __('teacher.lesson_plan.validation.already_exists') }}" @endif>
                @csrf
                @if (isset($plan))
                    @method('PUT')
                @endif
                @if ($slot)
                    <input type="hidden" name="timetable_entry_id" value="{{ $slot['id'] }}">
                    <input type="hidden" name="school_class_id" value="{{ $slot['school_class_id'] ?? '' }}">
                    <input type="hidden" name="section_id" value="{{ $slot['section_id'] ?? '' }}">
                    <input type="hidden" name="subject_id" value="{{ $slot['subject_id'] ?? '' }}">
                @elseif (isset($plan))
                    <input type="hidden" name="school_class_id" value="{{ $plan['school_class_id'] ?? '' }}">
                    <input type="hidden" name="section_id" value="{{ $plan['section_id'] ?? '' }}">
                    <input type="hidden" name="subject_id" value="{{ $plan['subject_id'] ?? '' }}">
                    @if (! empty($plan['timetable_entry_id']))
                        <input type="hidden" name="timetable_entry_id" value="{{ $plan['timetable_entry_id'] }}">
                    @endif
                @endif
                @include('web.school.timetable.partials.validation-box', ['validationTitle' => __('teacher.lesson_plan.validation.title')])

                <fieldset @disabled(isset($plan) && !($editable ?? true))>
                    <div class="teacher-form-row">
                        <label>{{ __('teacher.lesson_plan.chapter') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="lessonChapter" name="chapter" value="{{ $plan['chapter'] ?? '' }}" placeholder="{{ __('teacher.lesson_plan.chapter') }}">
                    </div>
                    <div class="teacher-form-row">
                        <label>{{ __('teacher.lesson_plan.topic') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="lessonTopic" name="topic" value="{{ $plan['topic'] ?? '' }}" placeholder="{{ __('teacher.lesson_plan.topic') }}">
                    </div>
                    <div class="teacher-form-row">
                        <label>{{ __('teacher.lesson_plan.objectives') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="lessonObjectives" name="objectives" rows="3" placeholder="{{ __('teacher.lesson_plan.objectives') }}">{{ $plan['objectives'] ?? '' }}</textarea>
                    </div>
                    <div class="teacher-form-row">
                        <label>{{ __('teacher.lesson_plan.teaching_method') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="lessonMethod" name="method" rows="2" placeholder="{{ __('teacher.lesson_plan.teaching_method') }}">{{ $plan['method'] ?? '' }}</textarea>
                    </div>
                    <div class="teacher-form-row">
                        <label>{{ __('teacher.lesson_plan.classroom_activities') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="lessonActivities" name="activities" rows="3" placeholder="{{ __('teacher.lesson_plan.classroom_activities') }}">{{ $plan['activities'] ?? '' }}</textarea>
                    </div>
                    <div class="teacher-form-row">
                        <label>{{ __('teacher.lesson_plan.homework') }} <span class="text-muted">({{ __('teacher.lesson_plan.optional') }})</span></label>
                        <textarea class="form-control" name="homework" rows="2">{{ $plan['homework'] ?? '' }}</textarea>
                    </div>
                    <div class="teacher-form-row">
                        <label>{{ __('teacher.lesson_plan.notes') }} <span class="text-muted">({{ __('teacher.lesson_plan.optional') }})</span></label>
                        <textarea class="form-control" name="notes" rows="2">{{ $plan['notes'] ?? '' }}</textarea>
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
                        <button type="submit" class="btn btn-outline-dark" name="submit_action" value="draft"><i class="fa-solid fa-floppy-disk me-1"></i>{{ __('teacher.lesson_plan.save_draft') }}</button>
                        <button type="submit" class="btn btn-navy" name="submit_action" value="submit"><i class="fa-solid fa-paper-plane me-1"></i>{{ __('teacher.lesson_plan.submit_approval') }}</button>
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
