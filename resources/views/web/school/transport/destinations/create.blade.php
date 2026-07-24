@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-transport.css') }}?v={{ @filemtime(public_path('web/css/admin-transport.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="transport-form-page">
        <form class="school-module-page" method="POST" action="{{ route('school.transport.destinations.store') }}" novalidate>
            @csrf
            <div class="transport-form-card school-reveal">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('school.transport.destinations.route') }} <span class="text-danger">*</span></label>
                        <select name="transport_route_id" class="form-select @error('transport_route_id') is-invalid @enderror">
                            <option value="">{{ __('school.transport.destinations.select_route') }}</option>
                            @foreach ($routeOptions as $r)
                                <option value="{{ $r['id'] }}" @selected(old('transport_route_id') == $r['id'])>{{ $r['label'] }}</option>
                            @endforeach
                        </select>
                        @error('transport_route_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <h6 class="fw-bold mb-3">{{ __('school.transport.destinations.points_title') }}</h6>
                <div class="transport-points-table">
                    <div class="transport-points-table__head">
                        <span>{{ __('school.transport.destinations.point') }}</span>
                        <span>{{ __('school.transport.destinations.pickup_time') }}</span>
                        <span>{{ __('school.transport.destinations.drop_time') }}</span>
                        <span>{{ __('school.transport.destinations.monthly_fee') }}</span>
                        <span></span>
                    </div>
                    <div id="destinationPointsTable">
                        <div class="transport-points-table__row">
                            <input type="text" name="points[0][name]" class="form-control form-control-sm" placeholder="{{ __('school.transport.destinations.point') }}">
                            <input type="time" name="points[0][pickup_time]" class="form-control form-control-sm">
                            <input type="time" name="points[0][drop_time]" class="form-control form-control-sm">
                            <input type="number" name="points[0][fee]" class="form-control form-control-sm" placeholder="0">
                            <button type="button" class="transport-table-actions__btn transport-table-actions__btn--danger" data-remove-point><i class="fa-solid fa-trash"></i></button>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-outline-secondary btn-sm transport-add-more" data-add-point>
                    <i class="fa-solid fa-plus me-1"></i>{{ __('school.transport.destinations.add_more') }}
                </button>

                @include('web.school.transport.partials.form-actions', [
                    'cancelUrl' => route('school.transport.destinations.index'),
                    'saveLabel' => __('school.transport.destinations.save_btn'),
                ])
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-transport.js') }}?v={{ @filemtime(public_path('web/js/admin-transport.js')) ?: time() }}"></script>
@endpush
