@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ @filemtime(public_path('web/css/admin-student-form.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="student-form-page">
        <form method="POST" action="{{ route('admin.schools.update', $school) }}" class="student-form school-module-page">
            @csrf
            @method('PUT')
            <div class="student-form__card school-reveal">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                    <h3 class="student-form__card-title mb-0">{{ __('admin.schools.details') }}</h3>
                    <button type="submit" class="btn btn-navy">{{ __('common.buttons.save') }}</button>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="name">{{ __('admin.table.name') }}</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $school->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="email">{{ __('admin.table.email') }}</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $school->email) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="phone">{{ __('admin.table.phone') }}</label>
                        <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $school->phone) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="country">{{ __('admin.table.country') }}</label>
                        <select name="country" id="country" class="form-select" required>
                            <option value="AF" @selected(old('country', $school->country) === 'AF')>Afghanistan</option>
                            <option value="PK" @selected(old('country', $school->country) === 'PK')>Pakistan</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="currency">Currency</label>
                        <select name="currency" id="currency" class="form-select" required>
                            <option value="AFN" @selected(old('currency', $school->currency) === 'AFN')>AFN</option>
                            <option value="PKR" @selected(old('currency', $school->currency) === 'PKR')>PKR</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="address">Address</label>
                        <textarea name="address" id="address" rows="2" class="form-control">{{ old('address', $school->address) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="plan_id">{{ __('admin.schools.plan') }}</label>
                        <select name="plan_id" id="plan_id" class="form-select">
                            <option value="">—</option>
                            @foreach ($plans as $plan)
                                <option value="{{ $plan->id }}" @selected(old('plan_id', $school->subscription?->plan_id) == $plan->id)>{{ $plan->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="subscription_status">{{ __('admin.schools.subscription_status') }}</label>
                        <select name="subscription_status" id="subscription_status" class="form-select">
                            @foreach (['active', 'expired', 'cancelled'] as $status)
                                <option value="{{ $status }}" @selected(old('subscription_status', $school->subscription?->status) === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
