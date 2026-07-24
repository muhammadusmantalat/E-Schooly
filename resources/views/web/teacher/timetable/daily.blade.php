@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-timetable.css') }}?v={{ @filemtime(public_path('web/css/admin-timetable.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $viewTabs = [
            ['key' => 'daily', 'route' => 'teacher.timetable.daily.index', 'label' => __('teacher.timetable.daily_view')],
            ['key' => 'weekly', 'route' => 'teacher.timetable.weekly.index', 'label' => __('teacher.timetable.weekly_view')],
            ['key' => 'monthly', 'route' => 'teacher.timetable.monthly.index', 'label' => __('teacher.timetable.monthly_view')],
        ];
        $statCards = [
            ['label' => __('teacher.timetable.assigned_classes'), 'value' => $stats['classes'], 'icon' => 'fa-chalkboard', 'tone' => 'blue'],
            ['label' => __('teacher.timetable.lesson_plans'), 'value' => $stats['lesson_plans'], 'icon' => 'fa-book-open-reader', 'tone' => 'green'],
            ['label' => __('teacher.timetable.pending_approval'), 'value' => $stats['pending_approval'], 'icon' => 'fa-clock', 'tone' => 'orange'],
        ];
    @endphp

    <div class="timetable-module-page school-module-page students-page teacher-module-page">
        <div class="alert alert-info school-reveal mb-3 py-2 small"><i class="fa-solid fa-eye me-1"></i>{{ __('teacher.timetable.view_only') }}</div>

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'columns' => 3, 'class' => 'school-reveal mb-3'])
        @include('web.teacher.timetable.partials.view-tabs', ['tabs' => $viewTabs, 'active' => 'daily'])

        <div class="timetable-filter-bar school-reveal mb-3">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">{{ __('teacher.timetable.select_day') }}</label>
                    <select class="form-select">
                        @foreach ($days as $day)
                            <option @selected($day === $currentDay)>{{ $day }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="timetable-form-card school-reveal">
            <h5 class="mb-3">{{ __('teacher.timetable.today_schedule') }} — {{ $currentDay }}</h5>
            @foreach ($entries as $entry)
                <div class="timetable-daily-item timetable-daily-item--{{ $entry['tone'] }}">
                    <div class="timetable-daily-item__time">{{ $entry['time'] }}</div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">Class {{ $entry['class'] }} — {{ $entry['subject'] }}</div>
                        <div class="text-muted small">{{ $entry['room'] }} · Period {{ $entry['period'] }}</div>
                        @if ($entry['lesson_status'])
                            <span class="timetable-status-badge timetable-status-badge--{{ str_replace('_', '-', $entry['lesson_status']) }} mt-2">{{ __('teacher.lesson_plan.status.' . $entry['lesson_status']) }}</span>
                        @endif
                    </div>
                    <div class="d-flex flex-column gap-2 align-items-end">
                        @if ($entry['lesson_plan_id'] && in_array($entry['lesson_status'], ['draft', 'rejected', 'changes_requested'], true))
                            <a href="{{ route('teacher.lesson-plan.edit', $entry['lesson_plan_id']) }}" class="btn btn-sm btn-outline-primary">{{ __('teacher.lesson_plan.edit') }}</a>
                        @elseif ($entry['lesson_plan_id'])
                            <a href="{{ route('teacher.lesson-plan.show', $entry['lesson_plan_id']) }}" class="btn btn-sm btn-outline-secondary">{{ __('teacher.lesson_plan.view') }}</a>
                        @else
                            <a href="{{ route('teacher.lesson-plan.create-from-slot', $entry['id']) }}" class="btn btn-sm btn-navy">{{ __('teacher.lesson_plan.create_for_lecture') }}</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-timetable.js') }}?v={{ @filemtime(public_path('web/js/admin-timetable.js')) ?: time() }}"></script>
@endpush
