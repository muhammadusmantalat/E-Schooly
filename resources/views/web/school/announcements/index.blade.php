@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-finance-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-finance-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $statCards = [
            ['label' => __('school.announcements.total_recipients'), 'value' => $stats['recipients'], 'icon' => 'fa-users', 'tone' => 'blue'],
            ['label' => __('school.announcements.emails_sent'), 'value' => $stats['emails'], 'icon' => 'fa-envelope', 'tone' => 'green'],
            ['label' => __('school.announcements.whatsapp_sent'), 'value' => $stats['whatsapp'], 'icon' => 'fa-comments', 'tone' => 'amber'],
        ];
    @endphp

    <div class="students-page finance-module-page school-module-page">
        <div class="finance-module-page__top school-reveal">
            @include('web.components.button', [
                'href' => '#sendAnnouncementModal',
                'text' => __('school.announcements.send'),
                'icon' => 'fa-plus',
                'variant' => 'navy',
            ])
        </div>

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'class' => 'school-reveal'])

        <div class="students-panel card card--flat school-reveal" data-delay="80">
            <div class="announcement-filters">
                <div class="announcement-filters__search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" id="announcementSearch" placeholder="{{ __('school.announcements.search_placeholder') }}">
                </div>
                <select class="form-select"><option>{{ __('school.announcements.all_types') }}</option></select>
                <select class="form-select"><option>{{ __('school.announcements.platforms') }}</option></select>
                <input type="date" class="form-control" placeholder="{{ __('school.announcements.start_date') }}">
                <input type="date" class="form-control" placeholder="{{ __('school.announcements.end_date') }}">
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table" id="announcementsTable">
                        <thead>
                            <tr>
                                <th style="width:40px"><input type="checkbox" class="form-check-input"></th>
                                <th>{{ __('school.announcements.title') }}</th>
                                <th>{{ __('school.announcements.type') }}</th>
                                <th>{{ __('school.table.status') }}</th>
                                <th>{{ __('school.announcements.description') }}</th>
                                <th>{{ __('school.announcements.created_date') }}</th>
                                <th class="text-end">{{ __('school.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($announcements as $item)
                                <tr class="school-table__row" style="--row-index: {{ $loop->index }};" data-search="{{ strtolower($item['title'].' '.$item['description'].' '.$item['type']) }}">
                                    <td><input type="checkbox" class="form-check-input"></td>
                                    <td class="fw-semibold">{{ $item['title'] }}</td>
                                    <td>{{ $item['type'] }}</td>
                                    <td>
                                        <span class="announcement-platform-badge announcement-platform-badge--app">{{ __('school.announcements.app') }} ({{ $item['app_status'] }})</span>
                                        <span class="announcement-platform-badge announcement-platform-badge--wa">{{ __('school.announcements.whatsapp') }} ({{ $item['whatsapp_status'] }})</span>
                                    </td>
                                    <td class="text-truncate" style="max-width:220px">{{ $item['description'] }}</td>
                                    <td>{{ $item['date'] }}</td>
                                    <td class="text-end"><button type="button" class="students-table__action"><i class="fa-solid fa-ellipsis-vertical"></i></button></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    @include('web.components.modal', [
        'id' => 'sendAnnouncementModal',
        'title' => __('school.announcements.send'),
        'body' => '
            <form action="' . route('school.announcements.store') . '" method="POST" id="sendAnnouncementForm">
                ' . csrf_field() . '
                <div class="mb-3"><label class="form-label" for="announcementTitle">' . e(__('school.announcements.title')) . '</label><input type="text" class="form-control" id="announcementTitle" name="title" required></div>
                <div class="mb-3"><label class="form-label" for="announcementType">' . e(__('school.announcements.type')) . '</label><input type="text" class="form-control" id="announcementType" name="type"></div>
                <div class="mb-0"><label class="form-label" for="announcementDesc">' . e(__('school.announcements.description')) . '</label><textarea class="form-control" id="announcementDesc" name="body" rows="3" required></textarea></div>
            </form>
        ',
        'footer' => '<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button><button type="submit" class="btn btn-navy" form="sendAnnouncementForm">' . e(__('school.announcements.send')) . '</button>',
    ])
    <div class="toast-container" id="announcementToastContainer" aria-live="polite"></div>
@endpush

@push('scripts')
    <script>window.announcementMessages = { sent: @json(__('school.announcements.sent_preview')) };</script>
    <script src="{{ asset('web/js/admin-announcements.js') }}?v={{ @filemtime(public_path('web/js/admin-announcements.js')) ?: time() }}"></script>
@endpush
