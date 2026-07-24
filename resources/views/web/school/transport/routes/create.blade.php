@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-transport.css') }}?v={{ @filemtime(public_path('web/css/admin-transport.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="transport-form-page">
        <form class="school-module-page" method="POST" action="{{ route('school.transport.routes.store') }}" novalidate>
            @csrf
            <div class="transport-form-card school-reveal">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">{{ __('school.transport.routes.route_name') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="{{ __('school.transport.routes.route_name') }}">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('school.transport.routes.vehicle_number') }}</label>
                        <select name="transport_vehicle_id" class="form-select">
                            <option value="">{{ __('school.transport.routes.select_vehicle') }}</option>
                            @foreach ($vehicleOptions as $v)
                                <option value="{{ $v['id'] }}" @selected(old('transport_vehicle_id') == $v['id'])>{{ $v['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Driver</label>
                        <select name="transport_driver_id" class="form-select">
                            <option value="">Select Driver</option>
                            @foreach ($driverOptions as $d)
                                <option value="{{ $d['id'] }}" @selected(old('transport_driver_id') == $d['id'])>{{ $d['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Departure Time</label>
                        <input type="time" name="departure_time" class="form-control" value="{{ old('departure_time') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Return Time</label>
                        <input type="time" name="return_time" class="form-control" value="{{ old('return_time') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Monthly Fee</label>
                        <input type="number" name="monthly_fee" class="form-control" min="0" step="0.01" value="{{ old('monthly_fee') }}" placeholder="0.00">
                    </div>
                </div>
                @include('web.school.transport.partials.form-actions', [
                    'cancelUrl' => route('school.transport.routes.index'),
                    'saveLabel' => __('school.transport.routes.save_btn'),
                ])
            </div>
        </form>
    </div>
@endsection
