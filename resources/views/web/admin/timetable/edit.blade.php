@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-timetable.css') }}?v={{ @filemtime(public_path('web/css/admin-timetable.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="timetable-form-page">
        <form class="admin-module-page" id="timetableEntryForm" novalidate>
            <div class="timetable-form-card admin-reveal">
                <h5 class="mb-1">{{ __('admin.timetable.edit.title') }}</h5>
                <p class="text-muted small mb-4">{{ $entry['subject'] }} — Class {{ $entry['class'] }}{{ $entry['section'] }} · {{ $entry['day'] }}</p>
                @include('web.admin.timetable.partials.validation-box')
                @include('web.admin.timetable.partials.entry-form-fields', ['entry' => $entry])
                @include('web.admin.timetable.partials.form-actions-full', ['saveLabel' => __('admin.timetable.update_entry')])
            </div>
        </form>
    </div>
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="timetableToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.timetableMessages = {
        saved: @json(__('admin.timetable.saved_preview')),
        draft_saved: @json(__('admin.timetable.draft_saved_preview')),
        validation: {
            title: @json(__('admin.timetable.validation.title')),
            teacher: @json(__('admin.timetable.validation.teacher')),
            room: @json(__('admin.timetable.validation.room')),
            class_section: @json(__('admin.timetable.validation.class_section')),
            timeslot: @json(__('admin.timetable.validation.timeslot')),
            blocked: @json(__('admin.timetable.validation.blocked')),
        }
    };</script>
    <script src="{{ asset('web/js/admin-timetable.js') }}?v={{ @filemtime(public_path('web/js/admin-timetable.js')) ?: time() }}"></script>
@endpush
