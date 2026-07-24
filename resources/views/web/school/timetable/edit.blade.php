@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-timetable.css') }}?v={{ @filemtime(public_path('web/css/admin-timetable.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="timetable-form-page">
        <form class="school-module-page" id="timetableEntryForm" method="POST" action="{{ route('school.timetable.update', $entry['id']) }}" novalidate>
            @csrf
            @method('PUT')
            <div class="timetable-form-card school-reveal">
                <h5 class="mb-1">{{ __('school.timetable.edit.title') }}</h5>
                <p class="text-muted small mb-4">{{ $entry['subject'] }} — Class {{ $entry['class'] }}{{ $entry['section'] }} · {{ $entry['day'] }}</p>
                @include('web.school.timetable.partials.validation-box')
                @include('web.school.timetable.partials.entry-form-fields', ['entry' => $entry])
                @include('web.school.timetable.partials.form-actions-full', ['saveLabel' => __('school.timetable.update_entry')])
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/school-cascade-selects.js') }}?v={{ @filemtime(public_path('web/js/school-cascade-selects.js')) ?: time() }}"></script>
@endpush
