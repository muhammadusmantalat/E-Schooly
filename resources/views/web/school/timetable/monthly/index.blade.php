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
        $calendarByDate = collect($calendar)->keyBy('date');
        $monthStart = \Illuminate\Support\Carbon::parse($monthLabel)->startOfMonth();
        $monthEnd = $monthStart->copy()->endOfMonth();
        $cursor = $monthStart->copy()->startOfWeek();
        $endGrid = $monthEnd->copy()->endOfWeek();
    @endphp

    <div class="timetable-module-page school-module-page students-page">
        <div class="timetable-module-page__top school-reveal">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-timetable-print><i class="fa-solid fa-print me-1"></i>{{ __('school.timetable.print') }}</button>
        </div>

        @include('web.school.timetable.partials.view-tabs', ['tabs' => $viewTabs, 'active' => 'monthly'])

        <form class="timetable-filter-bar school-reveal mb-3" method="GET" action="{{ route('school.timetable.monthly.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">{{ __('school.timetable.class') }}</label>
                    <select class="form-select" name="class">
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
            <h5 class="mb-3">{{ __('school.timetable.views.monthly') }} — {{ $monthLabel }}</h5>
            <div class="timetable-month-grid mb-2">
                @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $wd)
                    <div class="timetable-month-grid__head">{{ $wd }}</div>
                @endforeach
                @while ($cursor->lte($endGrid))
                    @php
                        $dateKey = $cursor->toDateString();
                        $dayData = $calendarByDate->get($dateKey);
                        $inMonth = $cursor->month === $monthStart->month;
                    @endphp
                    <div class="timetable-month-grid__day {{ $dayData ? 'is-active' : '' }} {{ $inMonth ? '' : 'text-muted opacity-50' }}">
                        <strong>{{ $cursor->day }}</strong>
                        @if ($dayData)
                            <div class="timetable-month-grid__count">{{ $dayData['slots'] }} {{ __('school.timetable.slots') }}</div>
                        @endif
                    </div>
                    @php $cursor->addDay(); @endphp
                @endwhile
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-timetable.js') }}?v={{ @filemtime(public_path('web/js/admin-timetable.js')) ?: time() }}"></script>
@endpush
