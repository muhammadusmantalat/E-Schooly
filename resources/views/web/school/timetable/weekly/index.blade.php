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
        $sectionMap = collect($sectionsByClassId ?? [])->mapWithKeys(function ($sections, $classId) {
            return [(string) $classId => collect($sections)->map(fn ($s) => ['id' => $s['id'], 'name' => $s['name']])->values()->all()];
        });
    @endphp

    <div class="timetable-module-page school-module-page students-page">
        <div class="timetable-module-page__top school-reveal">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-timetable-print><i class="fa-solid fa-print me-1"></i>{{ __('school.timetable.print') }}</button>
        </div>

        @include('web.school.timetable.partials.view-tabs', ['tabs' => $viewTabs, 'active' => 'weekly'])

        <form class="timetable-filter-bar school-reveal mb-3" method="GET" action="{{ route('school.timetable.weekly.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">{{ __('school.timetable.class') }}</label>
                    <select class="form-select" name="class" data-cascade-class data-sections-map='@json($sectionMap)'>
                        <option value="">{{ __('school.timetable.all_classes') }}</option>
                        @foreach (($schoolClasses ?? collect()) as $classOption)
                            <option value="{{ $classOption->id }}" @selected((string) ($filters['class'] ?? '') === (string) $classOption->id)>{{ $classOption->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('school.timetable.section') }}</label>
                    <select class="form-select" name="section" data-cascade-section data-selected="{{ $filters['section'] ?? '' }}">
                        <option value="">{{ __('school.timetable.all_sections') }}</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-navy w-100">{{ __('school.exams.common.filter') }}</button>
                </div>
            </div>
        </form>

        <div class="timetable-form-card school-reveal">
            <h5 class="mb-3">{{ __('school.timetable.views.weekly') }}</h5>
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
                                <div class="timetable-week-grid__cell-meta">{{ $cell['class'] }}<br>{{ $cell['teacher'] }}<br>{{ $cell['room'] }}</div>
                            @endif
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/school-cascade-selects.js') }}?v={{ @filemtime(public_path('web/js/school-cascade-selects.js')) ?: time() }}"></script>
    <script src="{{ asset('web/js/admin-timetable.js') }}?v={{ @filemtime(public_path('web/js/admin-timetable.js')) ?: time() }}"></script>
@endpush
