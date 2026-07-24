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
        $weekDays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    @endphp

    <div class="timetable-module-page school-module-page teacher-module-page">
        <div class="alert alert-info school-reveal mb-3 py-2 small"><i class="fa-solid fa-eye me-1"></i>{{ __('teacher.timetable.view_only') }}</div>
        @include('web.teacher.timetable.partials.view-tabs', ['tabs' => $viewTabs, 'active' => 'monthly'])

        <div class="timetable-form-card school-reveal">
            <h5 class="mb-3">{{ __('teacher.timetable.monthly_view') }} — {{ $monthLabel }}</h5>
            <div class="timetable-month-grid">
                @foreach ($weekDays as $wd)
                    <div class="timetable-month-grid__head">{{ $wd }}</div>
                @endforeach
                @for ($i = 1; $i <= 28; $i++)
                    @php $dayData = collect($calendar)->firstWhere('date', '2026-03-' . str_pad((string) min($i + 1, 31), 2, '0', STR_PAD_LEFT)); @endphp
                    <div class="timetable-month-grid__day {{ $dayData ? 'is-active' : '' }}">
                        <strong>{{ $i }}</strong>
                        @if ($dayData)
                            <div class="timetable-month-grid__count">{{ $dayData['classes'] }} {{ __('teacher.timetable.classes') }}</div>
                            @if (!$dayData['has_plan'])
                                <div class="text-warning small">{{ __('teacher.timetable.plan_missing') }}</div>
                            @endif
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
