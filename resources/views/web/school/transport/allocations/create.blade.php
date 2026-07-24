@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-transport.css') }}?v={{ @filemtime(public_path('web/css/admin-transport.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="transport-form-page">
        <form class="school-module-page" method="POST" action="{{ route('school.transport.allocations.store') }}" novalidate>
            @csrf
            <div class="transport-form-card school-reveal">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">{{ __('school.transport.allocations.route') }} <span class="text-danger">*</span></label>
                        <select name="transport_route_id" class="form-select @error('transport_route_id') is-invalid @enderror">
                            <option value="">{{ __('school.transport.allocations.select_route') }}</option>
                            @foreach ($routeOptions as $r)
                                <option value="{{ $r['id'] }}" @selected(old('transport_route_id') == $r['id'])>{{ $r['label'] }}</option>
                            @endforeach
                        </select>
                        @error('transport_route_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('school.transport.allocations.point') }}</label>
                        <select name="transport_destination_id" class="form-select">
                            <option value="">{{ __('school.transport.allocations.select_point') }}</option>
                            @foreach ($destinationOptions as $d)
                                <option value="{{ $d['id'] }}" @selected(old('transport_destination_id') == $d['id'])>{{ $d['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('school.transport.allocations.student_reg') }} <span class="text-danger">*</span></label>
                        <select name="student_id" class="form-select @error('student_id') is-invalid @enderror">
                            <option value="">{{ __('school.transport.allocations.search_student') }}</option>
                            @foreach ($studentOptions as $s)
                                <option value="{{ $s['id'] }}" @selected(old('student_id') == $s['id'])>{{ $s['label'] }}</option>
                            @endforeach
                        </select>
                        @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                @include('web.school.transport.partials.form-actions', [
                    'cancelUrl' => route('school.transport.allocations.index'),
                    'saveLabel' => __('school.transport.allocations.save_btn'),
                ])
            </div>
        </form>
    </div>
@endsection
