@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-timetable.css') }}?v={{ @filemtime(public_path('web/css/admin-timetable.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-module-page school-module-page">
        <div class="teacher-plan-detail school-reveal">
            <div class="teacher-plan-detail__head">
                <div>
                    <h2 class="h4 mb-1">{{ $plan['topic'] }}</h2>
                    <p class="text-muted mb-0">Class {{ $plan['class'] }} · {{ $plan['subject'] }} · {{ $plan['date'] }}</p>
                </div>
                <span class="timetable-status-badge timetable-status-badge--{{ str_replace('_', '-', $plan['status']) }}">{{ __('teacher.lesson_plan.status.' . $plan['status']) }}</span>
            </div>

            @if (!empty($plan['admin_comment']))
                <div class="timetable-readonly-banner mb-4"><strong>{{ __('teacher.lesson_plan.admin_feedback') }}:</strong> {{ $plan['admin_comment'] }}</div>
            @endif

            @if ($plan['status'] === 'approved')
                <div class="timetable-alert timetable-alert--success mb-4">{{ __('teacher.lesson_plan.approved_final') }}</div>
            @endif

            <div class="timetable-workflow mb-4">
                @foreach (['draft', 'submitted', 'under_review', 'approved'] as $step)
                    <span class="timetable-workflow__step {{ $plan['status'] === $step ? 'is-active' : '' }}">{{ __('teacher.lesson_plan.workflow.' . $step) }}</span>
                @endforeach
            </div>

            <div class="teacher-plan-section">
                <h3><i class="fa-solid fa-book text-primary"></i>{{ __('teacher.lesson_plan.chapter') }}</h3>
                <p class="mb-0">{{ $plan['chapter'] }}</p>
            </div>

            <div class="teacher-plan-section">
                <h3><i class="fa-solid fa-bullseye text-success"></i>{{ __('teacher.lesson_plan.objectives') }}</h3>
                <p class="mb-0">{{ $plan['objectives'] }}</p>
            </div>

            <div class="teacher-plan-section">
                <h3><i class="fa-solid fa-chalkboard-user text-warning"></i>{{ __('teacher.lesson_plan.teaching_method') }}</h3>
                <p class="mb-0">{{ $plan['method'] }}</p>
            </div>

            <div class="teacher-plan-section">
                <h3><i class="fa-solid fa-person-chalkboard text-success"></i>{{ __('teacher.lesson_plan.classroom_activities') }}</h3>
                <p class="mb-0">{{ $plan['activities'] }}</p>
            </div>

            @if (!empty($plan['homework']))
                <div class="teacher-plan-section">
                    <h3><i class="fa-solid fa-house text-primary"></i>{{ __('teacher.lesson_plan.homework') }}</h3>
                    <p class="mb-0">{{ $plan['homework'] }}</p>
                </div>
            @endif

            @if (!empty($plan['notes']))
                <div class="teacher-plan-section">
                    <h3><i class="fa-solid fa-note-sticky text-secondary"></i>{{ __('teacher.lesson_plan.notes') }}</h3>
                    <p class="mb-0">{{ $plan['notes'] }}</p>
                </div>
            @endif

            @if (!empty($plan['files']))
                <div class="teacher-plan-section">
                    <h3><i class="fa-solid fa-folder text-warning"></i>{{ __('teacher.lesson_plan.attachments') }}</h3>
                    @foreach ($plan['files'] as $file)
                        <div class="teacher-plan-file">
                            <div class="teacher-plan-file__info"><i class="fa-solid fa-file-pdf text-danger"></i><span>{{ $file }}</span></div>
                            <button type="button" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-download me-1"></i>{{ __('teacher.lesson_plan.download_file') }}</button>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="teacher-plan-actions">
                @if ($editable)
                    <a href="{{ route('teacher.lesson-plan.edit', $plan['id']) }}" class="btn btn-outline-dark"><i class="fa-solid fa-pen me-1"></i>{{ __('teacher.lesson_plan.edit') }}</a>
                    <button type="button" class="btn btn-navy" data-lesson-submit><i class="fa-solid fa-paper-plane me-1"></i>{{ __('teacher.lesson_plan.resubmit') }}</button>
                @endif
                <a href="{{ route('teacher.lesson-plan.index') }}" class="btn btn-outline-secondary">{{ __('teacher.lesson_plan.back_list') }}</a>
            </div>
        </div>
    </div>
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="timetableToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.timetableMessages = { submitted: @json(__('teacher.lesson_plan.submitted_preview')) };</script>
    <script src="{{ asset('web/js/admin-timetable.js') }}?v={{ @filemtime(public_path('web/js/admin-timetable.js')) ?: time() }}"></script>
@endpush
