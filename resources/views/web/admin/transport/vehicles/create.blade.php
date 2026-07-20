@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-transport.css') }}?v={{ @filemtime(public_path('web/css/admin-transport.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="transport-form-page">
        <form class="admin-module-page" novalidate>
            <div class="transport-form-card admin-reveal">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.transport.vehicles.bus_code') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="{{ __('admin.transport.vehicles.bus_code') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.transport.vehicles.vehicle_number') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="{{ __('admin.transport.vehicles.vehicle_number') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.transport.vehicles.registration_number') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="{{ __('admin.transport.vehicles.registration_number') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.transport.vehicles.seats') }} <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" min="1" placeholder="{{ __('admin.transport.vehicles.seats') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.transport.vehicles.max_allowed') }} <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" min="1" placeholder="{{ __('admin.transport.vehicles.max_allowed') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.transport.vehicles.vehicle_type') }} <span class="text-danger">*</span></label>
                        <select class="form-select"><option value="">{{ __('admin.transport.vehicles.vehicle_type') }}</option><option>School Bus</option><option>School Van</option></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.transport.vehicles.fuel_type') }} <span class="text-danger">*</span></label>
                        <select class="form-select"><option value="">{{ __('admin.transport.vehicles.fuel_type') }}</option><option>Petrol</option><option>Diesel</option><option>CNG</option></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.transport.vehicles.insurance_date') }} <span class="text-danger">*</span></label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.transport.vehicles.attachment') }}</label>
                        @include('web.admin.transport.partials.file-upload')
                    </div>
                </div>
                @include('web.admin.transport.partials.form-actions', [
                    'cancelUrl' => route('admin.transport.vehicles.index'),
                    'saveLabel' => __('admin.transport.vehicles.save_btn'),
                    'saveIcon' => 'fa-floppy-disk',
                ])
            </div>
        </form>
    </div>
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="transportToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.transportMessages = { saved: @json(__('admin.transport.saved_preview')) };</script>
    <script src="{{ asset('web/js/admin-transport.js') }}?v={{ @filemtime(public_path('web/js/admin-transport.js')) ?: time() }}"></script>
@endpush
