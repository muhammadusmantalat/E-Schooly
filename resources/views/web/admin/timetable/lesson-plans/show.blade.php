@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-timetable.css') }}?v={{ @filemtime(public_path('web/css/admin-timetable.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="timetable-module-page admin-module-page">
        <div class="timetable-form-card admin-reveal">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <h4 class="mb-1">{{ $plan['topic'] }}</h4>
                    <p class="text-muted mb-0">{{ $plan['teacher'] }} · Class {{ $plan['class'] }} · {{ $plan['subject'] }} · {{ $plan['date'] }}</p>
                </div>
                <span class="timetable-status-badge timetable-status-badge--{{ str_replace('_', '-', $plan['status']) }}">{{ __('admin.timetable.lesson_plans.status.' . $plan['status']) }}</span>
            </div>

            @php
                $workflow = ['draft', 'submitted', 'under_review', 'approved'];
                $statusIndex = array_search($plan['status'], ['draft', 'submitted', 'under_review', 'approved', 'rejected', 'changes_requested'], true);
            @endphp
            <div class="timetable-workflow">
                @foreach (['draft', 'submitted', 'under_review', 'approved'] as $i => $step)
                    <span class="timetable-workflow__step {{ $plan['status'] === $step ? 'is-active' : ($i < ($statusIndex ?: 0) ? 'is-done' : '') }}">{{ __('admin.timetable.lesson_plans.workflow.' . $step) }}</span>
                @endforeach
            </div>

            <div class="timetable-lesson-meta mb-4">
                <div class="timetable-lesson-meta__item"><div class="timetable-lesson-meta__label">{{ __('admin.timetable.lesson_plans.chapter') }}</div><div>{{ $plan['chapter'] }}</div></div>
                <div class="timetable-lesson-meta__item"><div class="timetable-lesson-meta__label">{{ __('admin.timetable.lesson_plans.submitted_at') }}</div><div>{{ $plan['submitted_at'] ?? '—' }}</div></div>
            </div>

            @if (!empty($plan['objectives']))
                <div class="timetable-lesson-meta mb-4">
                    <div class="timetable-lesson-meta__item"><div class="timetable-lesson-meta__label">{{ __('teacher.lesson_plan.objectives') }}</div><div>{{ $plan['objectives'] }}</div></div>
                    <div class="timetable-lesson-meta__item"><div class="timetable-lesson-meta__label">{{ __('teacher.lesson_plan.teaching_method') }}</div><div>{{ $plan['method'] ?? '—' }}</div></div>
                    <div class="timetable-lesson-meta__item"><div class="timetable-lesson-meta__label">{{ __('teacher.lesson_plan.classroom_activities') }}</div><div>{{ $plan['activities'] ?? '—' }}</div></div>
                </div>
            @endif

            @if (!empty($plan['admin_comment']))
                <div class="timetable-readonly-banner mb-4"><strong>{{ __('admin.timetable.lesson_plans.admin_comment') }}:</strong> {{ $plan['admin_comment'] }}</div>
            @endif

            <div class="mb-3">
                <label class="form-label fw-semibold">{{ __('admin.timetable.lesson_plans.review_comment') }}</label>
                <textarea class="form-control" rows="3" id="adminReviewComment" placeholder="{{ __('admin.timetable.lesson_plans.review_comment_placeholder') }}"></textarea>
            </div>

            @if (in_array($plan['status'], ['submitted', 'under_review', 'changes_requested'], true))
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-success" data-admin-approve><i class="fa-solid fa-check me-1"></i>{{ __('admin.timetable.lesson_plans.approve') }}</button>
                    <button type="button" class="btn btn-warning" data-admin-request-changes><i class="fa-solid fa-pen me-1"></i>{{ __('admin.timetable.lesson_plans.request_changes') }}</button>
                    <button type="button" class="btn btn-danger" data-admin-reject data-require-comment="1"><i class="fa-solid fa-xmark me-1"></i>{{ __('admin.timetable.lesson_plans.reject') }}</button>
                </div>
            @else
                <p class="text-muted small mb-0">{{ __('admin.timetable.lesson_plans.final_record_note') }}</p>
            @endif
        </div>
    </div>
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="timetableToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.timetableMessages = { approved: @json(__('admin.timetable.lesson_plans.approved_preview')), rejected: @json(__('admin.timetable.lesson_plans.rejected_preview')), changes_requested: @json(__('admin.timetable.lesson_plans.changes_requested_preview')), comment_required: @json(__('admin.timetable.lesson_plans.comment_required')) };</script>
    <script src="{{ asset('web/js/admin-timetable.js') }}?v={{ @filemtime(public_path('web/js/admin-timetable.js')) ?: time() }}"></script>
@endpush
