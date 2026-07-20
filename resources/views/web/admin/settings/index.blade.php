@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-tools-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-tools-modules.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-settings-pages.css') }}?v={{ @filemtime(public_path('web/css/admin-settings-pages.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="settings-module-page students-page admin-module-page admin-reveal">
        @include('web.admin.settings.partials.tabs', [
            'activeTab' => 'settings',
            'tabs' => ['overview', 'settings'],
        ])

        <div class="settings-cards">
            <a href="{{ route('admin.settings.school-info') }}" class="settings-card">
                <span class="settings-card__icon settings-card__icon--blue"><i class="fa-solid fa-graduation-cap"></i></span>
                <span class="settings-card__title">{{ __('admin.settings_cards.school_info') }}</span>
            </a>
            <a href="{{ route('admin.settings.sessions') }}" class="settings-card">
                <span class="settings-card__icon settings-card__icon--teal"><i class="fa-solid fa-clock"></i></span>
                <span class="settings-card__title">{{ __('admin.settings_cards.sessions') }}</span>
            </a>
            <a href="{{ route('admin.settings.sub-admins') }}" class="settings-card">
                <span class="settings-card__icon settings-card__icon--navy"><i class="fa-solid fa-user-shield"></i></span>
                <span class="settings-card__title">{{ __('admin.settings_cards.sub_admins') }}</span>
            </a>
            <button type="button" class="settings-card border-0 text-start" data-settings-card="funds">
                <span class="settings-card__icon settings-card__icon--cyan"><i class="fa-solid fa-chart-line"></i></span>
                <span class="settings-card__title">{{ __('admin.settings_cards.funds') }}</span>
            </button>
            <button type="button" class="settings-card border-0 text-start" data-settings-card="activity">
                <span class="settings-card__icon settings-card__icon--indigo"><i class="fa-solid fa-bolt"></i></span>
                <span class="settings-card__title">{{ __('admin.settings_cards.activity_log') }}</span>
            </button>
        </div>
    </div>
    <div class="toast-container" id="settingsToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.settingsMessages = { opened: @json(__('admin.settings_cards.opened_preview')) };</script>
    <script src="{{ asset('web/js/admin-settings.js') }}?v={{ @filemtime(public_path('web/js/admin-settings.js')) ?: time() }}"></script>
@endpush
