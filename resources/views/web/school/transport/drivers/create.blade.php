@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-transport.css') }}?v={{ @filemtime(public_path('web/css/admin-transport.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="transport-form-page">
        <form class="school-module-page" method="POST" action="{{ route('school.transport.drivers.store') }}" novalidate>
            @csrf
            <div class="transport-form-card school-reveal">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('school.transport.drivers.name') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="{{ __('school.transport.drivers.name') }}">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('school.transport.drivers.vehicle_number') }}</label>
                        <select name="transport_vehicle_id" class="form-select">
                            <option value="">{{ __('school.transport.drivers.vehicle_number') }}</option>
                            @foreach ($vehicleOptions as $v)
                                <option value="{{ $v['id'] }}" @selected(old('transport_vehicle_id') == $v['id'])>{{ $v['number'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('school.transport.drivers.phone') }}</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="{{ __('school.transport.drivers.phone') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('school.transport.drivers.licence') }}</label>
                        <input type="text" name="license_number" class="form-control" value="{{ old('license_number') }}" placeholder="{{ __('school.transport.drivers.licence') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label d-block mb-2">{{ __('school.transport.drivers.driver_type') }}</label>
                        <div class="transport-radio-row">
                            <label class="transport-radio-box"><input type="radio" name="driver_type" value="employee" @checked(old('driver_type', 'employee') === 'employee') class="form-check-input m-0"> {{ __('school.transport.drivers.employee') }}</label>
                            <label class="transport-radio-box"><input type="radio" name="driver_type" value="contract" @checked(old('driver_type') === 'contract') class="form-check-input m-0"> {{ __('school.transport.drivers.contract') }}</label>
                        </div>
                    </div>
                </div>
                @include('web.school.transport.partials.form-actions', [
                    'cancelUrl' => route('school.transport.drivers.index'),
                    'saveLabel' => __('school.transport.drivers.save_btn'),
                    'saveIcon' => 'fa-floppy-disk',
                ])
            </div>
        </form>
    </div>
@endsection
