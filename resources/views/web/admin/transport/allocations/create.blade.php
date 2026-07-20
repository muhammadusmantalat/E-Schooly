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
                        <label class="form-label">{{ __('admin.transport.allocations.vehicle_number') }} <span class="text-danger">*</span></label>
                        <select class="form-select">
                            <option value="">{{ __('admin.transport.allocations.select_vehicle') }}</option>
                            @foreach ($vehicles as $vehicle)
                                <option>{{ $vehicle['number'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.transport.allocations.route') }} <span class="text-danger">*</span></label>
                        <select class="form-select">
                            <option value="">{{ __('admin.transport.allocations.select_route') }}</option>
                            @foreach ($routes as $route)
                                <option>{{ $route['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('admin.transport.allocations.point') }} <span class="text-danger">*</span></label>
                        <select class="form-select">
                            <option value="">{{ __('admin.transport.allocations.select_point') }}</option>
                            @foreach ($points as $point)
                                <option>{{ $point['route'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">{{ __('admin.transport.allocations.student_reg') }} <span class="text-danger">*</span></label>
                        <div class="transport-search-field">
                            <input type="search" class="form-control" placeholder="{{ __('admin.transport.allocations.search_student') }}">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <p class="transport-form-help">{{ __('admin.transport.allocations.student_hint') }}</p>
                    </div>
                </div>
                @include('web.admin.transport.partials.form-actions', [
                    'cancelUrl' => route('admin.transport.allocations.index'),
                    'saveLabel' => __('admin.transport.allocations.save_btn'),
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
