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

        @include('web.admin.timetable.partials.view-tabs', ['tabs' => $viewTabs, 'active' => 'daily'])

        <div class="timetable-filter-bar admin-reveal mb-3">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">{{ __('admin.timetable.day') }}</label>
                    <select class="form-select">
                        @foreach ($days as $day)
                            <option @selected($day === $currentDay)>{{ $day }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('admin.timetable.class') }}</label>
                    <select class="form-select"><option>All Classes</option></select>
                </div>
            </div>
        </div>

        <div class="timetable-form-card admin-reveal">
            <h5 class="mb-3">{{ __('admin.timetable.views.daily') }} — {{ $currentDay }}</h5>
            @forelse ($entries as $entry)
                <div class="timetable-daily-item timetable-daily-item--blue">
                    <div class="timetable-daily-item__time">{{ $entry['start'] }} – {{ $entry['end'] }}</div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">Class {{ $entry['class'] }}{{ $entry['section'] }} — {{ $entry['subject'] }}</div>
                        <div class="text-muted small">{{ $entry['teacher'] }} · {{ $entry['room'] }} · Period {{ $entry['period'] }}</div>
                    </div>
                    <span class="timetable-status-badge timetable-status-badge--{{ $entry['status'] }}">{{ __('admin.timetable.status.' . $entry['status']) }}</span>
                </div>
            @empty
                <p class="text-muted mb-0">{{ __('admin.timetable.no_entries') }}</p>
            @endforelse
        </div>
    </div>
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="timetableToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-timetable.js') }}?v={{ @filemtime(public_path('web/js/admin-timetable.js')) ?: time() }}"></script>
@endpush
