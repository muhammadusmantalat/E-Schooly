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
                    <div class="col-md-6">
                        <label class="form-label">{{ __('admin.transport.drivers.name') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="{{ __('admin.transport.drivers.name') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('admin.transport.drivers.vehicle_number') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="{{ __('admin.transport.drivers.vehicle_number') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">{{ __('admin.transport.drivers.address') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" rows="3" placeholder="{{ __('admin.transport.drivers.address') }}"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('admin.transport.drivers.phone') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="{{ __('admin.transport.drivers.phone') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('admin.transport.drivers.licence') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="{{ __('admin.transport.drivers.licence') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label d-block mb-2">{{ __('admin.transport.drivers.driver_type') }} <span class="text-danger">*</span></label>
                        <div class="transport-radio-row">
                            <label class="transport-radio-box"><input type="radio" name="driver_type" value="employee" checked class="form-check-input m-0"> {{ __('admin.transport.drivers.employee') }}</label>
                            <label class="transport-radio-box"><input type="radio" name="driver_type" value="contract" class="form-check-input m-0"> {{ __('admin.transport.drivers.contract') }}</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">{{ __('admin.transport.drivers.attachment') }}</label>
                        <p class="transport-form-help mb-2">{{ __('admin.transport.drivers.attachment_hint') }}</p>
                        @include('web.admin.transport.partials.file-upload', [
                            'hint' => __('admin.transport.drivers.upload_drop'),
                            'types' => __('admin.transport.drivers.upload_types'),
                        ])
                    </div>
                </div>
                @include('web.admin.transport.partials.form-actions', [
                    'cancelUrl' => route('admin.transport.drivers.index'),
                    'saveLabel' => __('admin.transport.drivers.save_btn'),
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
