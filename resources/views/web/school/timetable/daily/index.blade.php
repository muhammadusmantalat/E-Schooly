@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-timetable.css') }}?v={{ @filemtime(public_path('web/css/admin-timetable.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $viewTabs = [
            ['key' => 'daily', 'route' => 'school.timetable.daily.index', 'label' => __('school.timetable.views.daily')],
            ['key' => 'weekly', 'route' => 'school.timetable.weekly.index', 'label' => __('school.timetable.views.weekly')],
            ['key' => 'monthly', 'route' => 'school.timetable.monthly.index', 'label' => __('school.timetable.views.monthly')],
        ];
    @endphp

    <div class="timetable-module-page school-module-page students-page">
        <div class="timetable-module-page__top school-reveal">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-timetable-print><i class="fa-solid fa-print me-1"></i>{{ __('school.timetable.print') }}</button>
        </div>

        @include('web.school.timetable.partials.view-tabs', ['tabs' => $viewTabs, 'active' => 'daily'])

        <form class="timetable-filter-bar school-reveal mb-3" method="GET" action="{{ route('school.timetable.daily.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label" for="filter_day">{{ __('school.timetable.day') }}</label>
                    <select class="form-select" id="filter_day" name="day">
                        @foreach ($days as $day)
                            <option value="{{ $day }}" @selected($day === $currentDay)>{{ $day }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="filter_class">{{ __('school.timetable.class') }}</label>
                    <select class="form-select" id="filter_class" name="class">
                        <option value="">{{ __('school.timetable.all_classes') }}</option>
                        @foreach (($schoolClasses ?? collect()) as $classOption)
                            <option value="{{ $classOption->id }}" @selected((string) ($filters['class'] ?? '') === (string) $classOption->id)>{{ $classOption->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-navy w-100">{{ __('school.exams.common.filter') }}</button>
                </div>
            </div>
        </form>

        <div class="timetable-form-card school-reveal">
            <h5 class="mb-3">{{ __('school.timetable.views.daily') }} — {{ $currentDay }}</h5>
            @forelse ($entries as $entry)
                <div class="timetable-daily-item timetable-daily-item--blue">
                    <div class="timetable-daily-item__time">{{ $entry['start'] }} – {{ $entry['end'] }}</div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">Class {{ $entry['class'] }}{{ $entry['section'] }} — {{ $entry['subject'] }}</div>
                        <div class="text-muted small">{{ $entry['teacher'] }} · {{ $entry['room'] }} · Period {{ $entry['period'] }}</div>
                    </div>
                    <span class="timetable-status-badge timetable-status-badge--{{ $entry['status'] }}">{{ __('school.timetable.status.' . $entry['status']) }}</span>
                </div>
            @empty
                <p class="text-muted mb-0">{{ __('school.timetable.no_entries') }}</p>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-timetable.js') }}?v={{ @filemtime(public_path('web/js/admin-timetable.js')) ?: time() }}"></script>
@endpush
