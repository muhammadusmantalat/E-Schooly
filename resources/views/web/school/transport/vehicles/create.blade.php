@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-transport.css') }}?v={{ @filemtime(public_path('web/css/admin-transport.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="transport-form-page">
        <form class="school-module-page" method="POST" action="{{ route('school.transport.vehicles.store') }}" novalidate>
            @csrf
            <div class="transport-form-card school-reveal">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">{{ __('school.transport.vehicles.vehicle_number') }} <span class="text-danger">*</span></label>
                        <input type="text" name="plate_number" class="form-control @error('plate_number') is-invalid @enderror" value="{{ old('plate_number') }}" placeholder="{{ __('school.transport.vehicles.vehicle_number') }}">
                        @error('plate_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('school.transport.vehicles.bus_code') }}</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="{{ __('school.transport.vehicles.bus_code') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('school.transport.vehicles.vehicle_type') }}</label>
                        <select name="model" class="form-select">
                            <option value="">{{ __('school.transport.vehicles.vehicle_type') }}</option>
                            <option value="School Bus" @selected(old('model') === 'School Bus')>School Bus</option>
                            <option value="School Van" @selected(old('model') === 'School Van')>School Van</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('school.transport.vehicles.seats') }} <span class="text-danger">*</span></label>
                        <input type="number" name="capacity" class="form-control @error('capacity') is-invalid @enderror" min="1" value="{{ old('capacity') }}" placeholder="{{ __('school.transport.vehicles.seats') }}">
                        @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                @include('web.school.transport.partials.form-actions', [
                    'cancelUrl' => route('school.transport.vehicles.index'),
                    'saveLabel' => __('school.transport.vehicles.save_btn'),
                    'saveIcon' => 'fa-floppy-disk',
                ])
            </div>
        </form>
    </div>
@endsection
