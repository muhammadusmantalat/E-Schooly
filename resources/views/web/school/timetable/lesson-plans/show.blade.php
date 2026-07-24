@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-timetable.css') }}?v={{ @filemtime(public_path('web/css/admin-timetable.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="timetable-module-page school-module-page">
        <div class="timetable-form-card school-reveal">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <h4 class="mb-1">{{ $plan['topic'] }}</h4>
                    <p class="text-muted mb-0">{{ $plan['teacher'] }} · Class {{ $plan['class'] }} · {{ $plan['subject'] }} · {{ $plan['date'] }}</p>
                </div>
                <span class="timetable-status-badge timetable-status-badge--{{ str_replace('_', '-', $plan['status']) }}">{{ __('school.timetable.lesson_plans.status.' . $plan['status']) }}</span>
            </div>

            @if (!empty($plan['objectives']))
                <div class="timetable-lesson-meta mb-4">
                    <div class="timetable-lesson-meta__item"><div class="timetable-lesson-meta__label">{{ __('teacher.lesson_plan.objectives') }}</div><div>{{ $plan['objectives'] }}</div></div>
                    <div class="timetable-lesson-meta__item"><div class="timetable-lesson-meta__label">{{ __('teacher.lesson_plan.teaching_method') }}</div><div>{{ $plan['method'] ?? '—' }}</div></div>
                    <div class="timetable-lesson-meta__item"><div class="timetable-lesson-meta__label">{{ __('teacher.lesson_plan.classroom_activities') }}</div><div>{{ $plan['activities'] ?? '—' }}</div></div>
                </div>
            @endif

            @if (!empty($plan['admin_comment']))
                <div class="timetable-readonly-banner mb-4"><strong>{{ __('school.timetable.lesson_plans.admin_comment') }}:</strong> {{ $plan['admin_comment'] }}</div>
            @endif

            @if (in_array($plan['status'], ['submitted', 'under_review', 'changes_requested'], true))
                <form method="POST" action="{{ route('school.timetable.lesson-plans.approve', $planId) }}" class="mb-3">
                    @csrf
                    <label class="form-label fw-semibold">{{ __('school.timetable.lesson_plans.review_comment') }}</label>
                    <textarea class="form-control mb-3" name="comment" rows="3" placeholder="{{ __('school.timetable.lesson_plans.review_comment_placeholder') }}"></textarea>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-success"><i class="fa-solid fa-check me-1"></i>{{ __('school.timetable.lesson_plans.approve') }}</button>
                    </div>
                </form>

                <form method="POST" action="{{ route('school.timetable.lesson-plans.request-changes', $planId) }}" class="mb-3">
                    @csrf
                    <textarea class="form-control mb-2" name="comment" rows="2" required placeholder="{{ __('school.timetable.lesson_plans.review_comment_placeholder') }}"></textarea>
                    <button type="submit" class="btn btn-warning"><i class="fa-solid fa-pen me-1"></i>{{ __('school.timetable.lesson_plans.request_changes') }}</button>
                </form>

                <form method="POST" action="{{ route('school.timetable.lesson-plans.reject', $planId) }}">
                    @csrf
                    <textarea class="form-control mb-2" name="comment" rows="2" required placeholder="{{ __('school.timetable.lesson_plans.review_comment_placeholder') }}"></textarea>
                    <button type="submit" class="btn btn-danger"><i class="fa-solid fa-xmark me-1"></i>{{ __('school.timetable.lesson_plans.reject') }}</button>
                </form>
            @else
                <p class="text-muted small mb-0">{{ __('school.timetable.lesson_plans.final_record_note') }}</p>
            @endif
        </div>
    </div>
@endsection
