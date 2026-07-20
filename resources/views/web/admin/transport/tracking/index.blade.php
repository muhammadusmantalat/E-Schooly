@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-transport.css') }}?v={{ @filemtime(public_path('web/css/admin-transport.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="transport-module-page admin-module-page students-page">
        <div class="transport-form-card admin-reveal mb-4">
            <label class="form-label mb-2" for="trackingVehicleSelect">{{ __('admin.transport.tracking.vehicle_number') }}</label>
            <div class="transport-tracking-select">
                <select class="form-select" id="trackingVehicleSelect">
                    @foreach ($vehicles as $vehicle)
                        <option value="{{ $vehicle['number'] }}" @selected($vehicle['number'] === 'VAN-1234')>{{ $vehicle['number'] }} ({{ $vehicle['type'] }})</option>
                    @endforeach
                </select>
                <button type="button" class="btn btn-navy transport-track-btn" data-transport-save>
                    <i class="fa-solid fa-magnifying-glass me-1"></i>{{ __('admin.transport.tracking.track_btn') }}
                </button>
            </div>
        </div>

        <div class="transport-tracking-card admin-reveal" data-delay="80">
            <div class="transport-tracking-card__head">
                <div>
                    <h5 class="mb-1">{{ __('admin.transport.tracking.live_tracking') }}</h5>
                    <span class="transport-live-badge">{{ __('admin.transport.tracking.live') }}</span>
                </div>
                <div class="d-flex align-items-center gap-2 small text-muted">
                    <span>{{ __('admin.transport.tracking.last_updated') }}: <strong id="trackingLastUpdated">{{ $tracking['last_updated'] }}</strong></span>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-track-refresh><i class="fa-solid fa-rotate"></i></button>
                </div>
            </div>

            <div class="transport-map-placeholder">
                <div class="transport-map-placeholder__route"></div>
                <div class="transport-map-popup">
                    <strong>{{ __('admin.transport.tracking.current_location') }}:</strong><br>
                    {{ $tracking['location'] }}
                </div>
                <div class="transport-map-placeholder__inner">
                    <i class="fa-solid fa-map-location-dot fa-3x mb-3 opacity-50"></i>
                    <p class="mb-0">{{ $tracking['vehicle'] }}</p>
                </div>
            </div>

            <div class="transport-status-grid">
                <div class="transport-status-item">
                    <div class="transport-status-item__icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="transport-status-item__label">{{ __('admin.transport.tracking.current_location') }}</div>
                    <div class="transport-status-item__value">{{ $tracking['location'] }}</div>
                    <a href="#" class="small">{{ __('admin.transport.tracking.view_on_map') }}</a>
                </div>
                <div class="transport-status-item">
                    <div class="transport-status-item__icon"><i class="fa-solid fa-gauge-high"></i></div>
                    <div class="transport-status-item__label">{{ __('admin.transport.tracking.speed') }}</div>
                    <div class="transport-status-item__value">{{ $tracking['speed'] }}</div>
                </div>
                <div class="transport-status-item">
                    <div class="transport-status-item__icon"><i class="fa-solid fa-clock"></i></div>
                    <div class="transport-status-item__label">{{ __('admin.transport.tracking.eta') }}</div>
                    <div class="transport-status-item__value">{{ $tracking['eta'] }}</div>
                    <div class="transport-status-item__sub">{{ __('admin.transport.tracking.mins_away', ['mins' => $tracking['eta_mins']]) }}</div>
                </div>
                <div class="transport-status-item">
                    <div class="transport-status-item__icon"><i class="fa-solid fa-route"></i></div>
                    <div class="transport-status-item__label">{{ __('admin.transport.tracking.route') }}</div>
                    <div class="transport-status-item__value">{{ $tracking['route'] }}</div>
                    <a href="#" class="small">{{ __('admin.transport.tracking.view_route') }} <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                </div>
                <div class="transport-status-item">
                    <div class="transport-status-item__icon"><i class="fa-solid fa-user"></i></div>
                    <div class="transport-status-item__label">{{ __('admin.transport.tracking.driver') }}</div>
                    <div class="transport-status-item__value">{{ $tracking['driver'] }}</div>
                    <div class="transport-status-item__sub">{{ $tracking['driver_phone'] }}</div>
                    <a href="#" class="small">{{ __('admin.transport.tracking.view_details') }}</a>
                </div>
            </div>

            <div class="transport-info-banner">
                <span><i class="fa-solid fa-circle-info me-2"></i>{{ __('admin.transport.tracking.auto_update') }}</span>
                <button type="button" class="btn-close btn-close-sm" aria-label="{{ __('common.buttons.close') }}"></button>
            </div>
        </div>
    </div>
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="transportToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.transportMessages = { saved: @json(__('admin.transport.saved_preview')), refreshed: @json(__('admin.transport.saved_preview')) };</script>
    <script src="{{ asset('web/js/admin-transport.js') }}?v={{ @filemtime(public_path('web/js/admin-transport.js')) ?: time() }}"></script>
@endpush
