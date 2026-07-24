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
    @endphp

    <div class="timetable-module-page school-module-page teacher-module-page">
        <div class="alert alert-info school-reveal mb-3 py-2 small"><i class="fa-solid fa-eye me-1"></i>{{ __('teacher.timetable.view_only') }}</div>
        @include('web.teacher.timetable.partials.view-tabs', ['tabs' => $viewTabs, 'active' => 'weekly'])

        <div class="timetable-form-card school-reveal">
            <h5 class="mb-3">{{ __('teacher.timetable.weekly_view') }}</h5>
            <div class="timetable-week-grid">
                <div class="timetable-week-grid__head"></div>
                @foreach ($days as $day)
                    <div class="timetable-week-grid__head">{{ $day }}</div>
                @endforeach
                @foreach ($timeSlots as $slot)
                    <div class="timetable-week-grid__head">{{ $slot }}</div>
                    @foreach ($days as $day)
                        @php $cell = $grid[$day][$slot] ?? null; @endphp
                        <div class="timetable-week-grid__cell {{ $cell ? 'is-filled' : '' }}">
                            @if ($cell)
                                <div class="timetable-week-grid__cell-title">{{ $cell['subject'] }}</div>
                                <div class="timetable-week-grid__cell-meta">{{ $cell['class'] }} · {{ $cell['room'] }}</div>
                                @if (empty($cell['lesson_status']))
                                    <a href="{{ route('teacher.lesson-plan.create-from-slot', $cell['slot_id']) }}" class="small d-inline-block mt-2">{{ __('teacher.lesson_plan.create_for_lecture') }}</a>
                                @else
                                    <span class="timetable-status-badge timetable-status-badge--{{ str_replace('_', '-', $cell['lesson_status']) }} mt-2">{{ __('teacher.lesson_plan.status.' . $cell['lesson_status']) }}</span>
                                @endif
                            @endif
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-timetable.js') }}?v={{ @filemtime(public_path('web/js/admin-timetable.js')) ?: time() }}"></script>
@endpush
