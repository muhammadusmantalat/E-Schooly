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
        $weekDays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    @endphp

    <div class="timetable-module-page admin-module-page students-page">
        <div class="timetable-module-page__top admin-reveal">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-timetable-print><i class="fa-solid fa-print me-1"></i>{{ __('admin.timetable.print') }}</button>
            <button type="button" class="btn btn-outline-secondary btn-sm" data-timetable-export><i class="fa-solid fa-download me-1"></i>{{ __('admin.timetable.export') }}</button>
        </div>

        @include('web.admin.timetable.partials.view-tabs', ['tabs' => $viewTabs, 'active' => 'monthly'])

        <div class="timetable-form-card admin-reveal">
            <h5 class="mb-3">{{ __('admin.timetable.views.monthly') }} — {{ $monthLabel }}</h5>
            <div class="timetable-month-grid mb-2">
                @foreach ($weekDays as $wd)
                    <div class="timetable-month-grid__head">{{ $wd }}</div>
                @endforeach
                @for ($i = 1; $i <= 28; $i++)
                    @php $dayData = collect($calendar)->firstWhere('date', '2026-03-' . str_pad((string)(min($i + 1, 31)), 2, '0', STR_PAD_LEFT)); @endphp
                    <div class="timetable-month-grid__day {{ $dayData ? 'is-active' : '' }}">
                        <strong>{{ $i }}</strong>
                        @if ($dayData)
                            <div class="timetable-month-grid__count">{{ $dayData['slots'] }} {{ __('admin.timetable.slots') }}</div>
                        @endif
                    </div>
                @endfor
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-timetable.js') }}?v={{ @filemtime(public_path('web/js/admin-timetable.js')) ?: time() }}"></script>
@endpush
