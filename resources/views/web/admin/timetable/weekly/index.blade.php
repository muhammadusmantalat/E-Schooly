@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-timetable.css') }}?v={{ @filemtime(public_path('web/css/admin-timetable.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $viewTabs = [
            ['key' => 'daily', 'route' => 'admin.timetable.daily.index', 'label' => __('admin.timetable.views.daily')],
            ['key' => 'weekly', 'route' => 'admin.timetable.weekly.index', 'label' => __('admin.timetable.views.weekly')],
            ['key' => 'monthly', 'route' => 'admin.timetable.monthly.index', 'label' => __('admin.timetable.views.monthly')],
        ];
    @endphp

    <div class="timetable-module-page admin-module-page students-page">
        <div class="timetable-module-page__top admin-reveal">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-timetable-print><i class="fa-solid fa-print me-1"></i>{{ __('admin.timetable.print') }}</button>
            <button type="button" class="btn btn-outline-secondary btn-sm" data-timetable-export><i class="fa-solid fa-download me-1"></i>{{ __('admin.timetable.export') }}</button>
        </div>

        @include('web.admin.timetable.partials.view-tabs', ['tabs' => $viewTabs, 'active' => 'weekly'])

        <div class="timetable-form-card admin-reveal">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">{{ __('admin.timetable.views.weekly') }}</h5>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary">Prev</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary">Next</button>
                </div>
            </div>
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
    <script src="{{ asset('web/js/admin-timetable.js') }}?v={{ @filemtime(public_path('web/js/admin-timetable.js')) ?: time() }}"></script>
@endpush
