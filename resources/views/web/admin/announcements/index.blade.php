@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-finance-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-finance-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $statCards = [
            ['label' => __('admin.announcements.total_recipients'), 'value' => $stats['recipients'], 'icon' => 'fa-users', 'tone' => 'blue'],
            ['label' => __('admin.announcements.emails_sent'), 'value' => $stats['emails'], 'icon' => 'fa-envelope', 'tone' => 'green'],
            ['label' => __('admin.announcements.whatsapp_sent'), 'value' => $stats['whatsapp'], 'icon' => 'fa-comments', 'tone' => 'amber'],
        ];
    @endphp

    <div class="students-page finance-module-page admin-module-page">
        <div class="finance-module-page__top admin-reveal">
            @include('web.components.button', [
                'href' => '#sendAnnouncementModal',
                'text' => __('admin.announcements.send'),
                'icon' => 'fa-plus',
                'variant' => 'navy',
            ])
        </div>

        @include('web.components.students-stat-cards', ['cards' => $statCards, 'class' => 'admin-reveal'])

        <div class="students-panel card card--flat admin-reveal" data-delay="80">
            <div class="announcement-filters">
                <div class="announcement-filters__search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" id="announcementSearch" placeholder="{{ __('admin.announcements.search_placeholder') }}">
                </div>
                <select class="form-select"><option>{{ __('admin.announcements.all_types') }}</option></select>
                <select class="form-select"><option>{{ __('admin.announcements.platforms') }}</option></select>
                <input type="date" class="form-control" placeholder="{{ __('admin.announcements.start_date') }}">
                <input type="date" class="form-control" placeholder="{{ __('admin.announcements.end_date') }}">
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 admin-table" id="announcementsTable">
                        <thead>
                            <tr>
                                <th style="width:40px"><input type="checkbox" class="form-check-input"></th>
                                <th>{{ __('admin.announcements.title') }}</th>
                                <th>{{ __('admin.announcements.type') }}</th>
                                <th>{{ __('admin.table.status') }}</th>
                                <th>{{ __('admin.announcements.description') }}</th>
                                <th>{{ __('admin.announcements.created_date') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($announcements as $item)
                                <tr class="admin-table__row" style="--row-index: {{ $loop->index }};" data-search="{{ strtolower($item['title'].' '.$item['description'].' '.$item['type']) }}">
                                    <td><input type="checkbox" class="form-check-input"></td>
                                    <td class="fw-semibold">{{ $item['title'] }}</td>
                                    <td>{{ $item['type'] }}</td>
                                    <td>
                                        <span class="announcement-platform-badge announcement-platform-badge--app">{{ __('admin.announcements.app') }} ({{ $item['app_status'] }})</span>
                                        <span class="announcement-platform-badge announcement-platform-badge--wa">{{ __('admin.announcements.whatsapp') }} ({{ $item['whatsapp_status'] }})</span>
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
        'title' => __('admin.announcements.send'),
        'body' => '
            <div class="mb-3"><label class="form-label">' . e(__('admin.announcements.title')) . '</label><input type="text" class="form-control" id="announcementTitle"></div>
            <div class="mb-3"><label class="form-label">' . e(__('admin.announcements.type')) . '</label><input type="text" class="form-control" id="announcementType"></div>
            <div class="mb-0"><label class="form-label">' . e(__('admin.announcements.description')) . '</label><textarea class="form-control" id="announcementDesc" rows="3"></textarea></div>
        ',
        'footer' => '<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button><button type="button" class="btn btn-navy" id="sendAnnouncementConfirm">' . e(__('admin.announcements.send')) . '</button>',
    ])
    <div class="toast-container" id="announcementToastContainer" aria-live="polite"></div>
@endpush

@push('scripts')
    <script>window.announcementMessages = { sent: @json(__('admin.announcements.sent_preview')) };</script>
    <script src="{{ asset('web/js/admin-announcements.js') }}?v={{ @filemtime(public_path('web/js/admin-announcements.js')) ?: time() }}"></script>
@endpush
