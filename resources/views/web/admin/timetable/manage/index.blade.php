@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-timetable.css') }}?v={{ @filemtime(public_path('web/css/admin-timetable.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="timetable-module-page admin-module-page students-page">
        <div class="timetable-module-page__top admin-reveal">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-timetable-export><i class="fa-solid fa-download me-1"></i>{{ __('admin.timetable.export') }}</button>
            <button type="button" class="btn btn-outline-secondary btn-sm" data-timetable-print><i class="fa-solid fa-print me-1"></i>{{ __('admin.timetable.print') }}</button>
            @include('web.components.button', ['href' => route('admin.timetable.create'), 'text' => __('admin.timetable.create.title'), 'icon' => 'fa-plus', 'variant' => 'navy'])
        </div>

        @php
            $statCards = [
                ['label' => __('admin.timetable.stats.slots'), 'value' => $stats['slots'], 'icon' => 'fa-calendar-check', 'tone' => 'blue'],
                ['label' => __('admin.timetable.stats.published'), 'value' => $stats['published'], 'icon' => 'fa-circle-check', 'tone' => 'green'],
                ['label' => __('admin.timetable.stats.draft'), 'value' => $stats['draft'], 'icon' => 'fa-file-lines', 'tone' => 'orange'],
            ];
        @endphp
        @include('web.components.students-stat-cards', ['cards' => $statCards, 'columns' => 3, 'class' => 'admin-reveal mb-4'])

        <div class="timetable-filter-bar admin-reveal mb-3">
            <div class="row g-3 align-items-end">
                <div class="col-md-3"><label class="form-label">{{ __('admin.timetable.class') }}</label><select class="form-select"><option value="">{{ __('admin.timetable.all_classes') }}</option><option>Class 8</option></select></div>
                <div class="col-md-3"><label class="form-label">{{ __('admin.timetable.section') }}</label><select class="form-select"><option value="">{{ __('admin.timetable.all_sections') }}</option><option>A</option></select></div>
                <div class="col-md-3"><label class="form-label">{{ __('admin.timetable.teacher') }}</label><select class="form-select"><option value="">{{ __('admin.timetable.all_teachers') }}</option><option>Sara Ahmed</option></select></div>
                <div class="col-md-3"><label class="form-label">{{ __('admin.timetable.search') }}</label><input type="search" class="form-control" placeholder="{{ __('admin.timetable.search') }}"></div>
            </div>
        </div>

        <div class="students-panel card card--flat admin-reveal" data-delay="60">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>{{ __('admin.timetable.teacher') }}</th>
                                <th>{{ __('admin.timetable.class') }}</th>
                                <th>{{ __('admin.timetable.section') }}</th>
                                <th>{{ __('admin.timetable.subject') }}</th>
                                <th>{{ __('admin.timetable.day') }}</th>
                                <th>{{ __('admin.timetable.period') }}</th>
                                <th>{{ __('admin.timetable.time') }}</th>
                                <th>{{ __('admin.timetable.room') }}</th>
                                <th>{{ __('admin.table.status') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($entries as $entry)
                                <tr>
                                    <td class="fw-semibold">{{ $entry['teacher'] }}</td>
                                    <td>{{ $entry['class'] }}</td>
                                    <td>{{ $entry['section'] }}</td>
                                    <td>{{ $entry['subject'] }}</td>
                                    <td>{{ $entry['day'] }}</td>
                                    <td>{{ $entry['period'] }}</td>
                                    <td>{{ $entry['start'] }} – {{ $entry['end'] }}</td>
                                    <td>{{ $entry['room'] }}</td>
                                    <td><span class="timetable-status-badge timetable-status-badge--{{ $entry['status'] }}">{{ __('admin.timetable.status.' . $entry['status']) }}</span></td>
                                    <td class="text-end">@include('web.admin.timetable.partials.table-actions', ['entryId' => $entry['id']])</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="timetableToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.timetableMessages = { saved: @json(__('admin.timetable.saved_preview')), published: @json(__('admin.timetable.published_preview')), exported: @json(__('admin.timetable.exported_preview')), confirm_delete: @json(__('common.messages.confirm_delete')) };</script>
    <script src="{{ asset('web/js/admin-timetable.js') }}?v={{ @filemtime(public_path('web/js/admin-timetable.js')) ?: time() }}"></script>
@endpush
