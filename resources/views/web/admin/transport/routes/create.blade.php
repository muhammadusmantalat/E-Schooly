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
                        <label class="form-label">{{ __('admin.transport.routes.vehicle_number') }} <span class="text-danger">*</span></label>
                        <select class="form-select">
                            <option value="">{{ __('admin.transport.routes.select_vehicle') }}</option>
                            @foreach ($vehicles as $vehicle)
                                <option>{{ $vehicle['number'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.transport.routes.start_place') }} <span class="text-danger">*</span></label>
                        <select class="form-select">
                            <option value="">{{ __('admin.transport.routes.select_start') }}</option>
                            @foreach ($places as $place)
                                <option>{{ $place }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.transport.routes.stop_place') }} <span class="text-danger">*</span></label>
                        <select class="form-select">
                            <option value="">{{ __('admin.transport.routes.select_stop') }}</option>
                            @foreach ($places as $place)
                                <option>{{ $place }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @include('web.admin.transport.partials.form-actions', [
                    'cancelUrl' => route('admin.transport.routes.index'),
                    'saveLabel' => __('admin.transport.routes.save_btn'),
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
