@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-transport.css') }}?v={{ @filemtime(public_path('web/css/admin-transport.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="transport-form-page">
        <form class="admin-module-page" novalidate>
            <div class="transport-form-card admin-reveal">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('admin.transport.destinations.route') }} <span class="text-danger">*</span></label>
                        <select class="form-select">
                            <option value="">{{ __('admin.transport.destinations.select_route') }}</option>
                            @foreach ($routes as $route)
                                <option>{{ $route['name'] }} — {{ $route['start'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <h6 class="fw-bold mb-3">{{ __('admin.transport.destinations.points_title') }}</h6>
                <div class="transport-points-table">
                    <div class="transport-points-table__head">
                        <span>{{ __('admin.transport.destinations.point') }}</span>
                        <span>{{ __('admin.transport.destinations.pickup_time') }}</span>
                        <span>{{ __('admin.transport.destinations.drop_time') }}</span>
                        <span>{{ __('admin.transport.destinations.monthly_fee') }}</span>
                        <span></span>
                    </div>
                    <div id="destinationPointsTable">
                        <div class="transport-points-table__row">
                            <input type="text" class="form-control form-control-sm" placeholder="{{ __('admin.transport.destinations.point') }}">
                            <input type="time" class="form-control form-control-sm">
                            <input type="time" class="form-control form-control-sm">
                            <input type="number" class="form-control form-control-sm" placeholder="0">
                            <button type="button" class="transport-table-actions__btn transport-table-actions__btn--danger" data-remove-point><i class="fa-solid fa-trash"></i></button>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-outline-secondary btn-sm transport-add-more" data-add-point>
                    <i class="fa-solid fa-plus me-1"></i>{{ __('admin.transport.destinations.add_more') }}
                </button>

                @include('web.admin.transport.partials.form-actions', [
                    'cancelUrl' => route('admin.transport.destinations.index'),
                    'saveLabel' => __('admin.transport.destinations.save_btn'),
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
