@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ @filemtime(public_path('web/css/admin-student-form.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="student-form-page">
        <form method="POST" action="{{ route('admin.schools.store') }}" class="student-form school-module-page">
            @csrf
            <div class="student-form__card school-reveal">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                    <h3 class="student-form__card-title mb-0">{{ __('admin.schools.details') }}</h3>
                    <button type="submit" class="btn btn-navy">{{ __('admin.schools.create') }}</button>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="name">{{ __('admin.table.name') }}</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="email">{{ __('admin.table.email') }}</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="phone">{{ __('admin.table.phone') }}</label>
                        <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="country">{{ __('admin.table.country') }}</label>
                        <select name="country" id="country" class="form-select" required>
                            <option value="AF" @selected(old('country', 'AF') === 'AF')>Afghanistan</option>
                            <option value="PK" @selected(old('country') === 'PK')>Pakistan</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="currency">Currency</label>
                        <select name="currency" id="currency" class="form-select" required>
                            <option value="AFN" @selected(old('currency', 'AFN') === 'AFN')>AFN</option>
                            <option value="PKR" @selected(old('currency') === 'PKR')>PKR</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="address">Address</label>
                        <textarea name="address" id="address" rows="2" class="form-control">{{ old('address') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="plan_id">{{ __('admin.schools.plan') }}</label>
                        <select name="plan_id" id="plan_id" class="form-select">
                            <option value="">—</option>
                            @foreach ($plans as $plan)
                                <option value="{{ $plan->id }}" @selected(old('plan_id') == $plan->id)>{{ $plan->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="student-form__card school-reveal" data-delay="80">
                <h3 class="student-form__card-title mb-4">{{ __('admin.schools.owner') }}</h3>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="owner_name">{{ __('admin.schools.owner_name') }}</label>
                        <input type="text" name="owner_name" id="owner_name" class="form-control" value="{{ old('owner_name') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="owner_email">{{ __('admin.schools.owner_email') }}</label>
                        <input type="email" name="owner_email" id="owner_email" class="form-control" value="{{ old('owner_email') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="owner_password">{{ __('admin.schools.owner_password') }}</label>
                        <input type="password" name="owner_password" id="owner_password" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="owner_password_confirmation">{{ __('admin.schools.owner_password_confirmation') }}</label>
                        <input type="password" name="owner_password_confirmation" id="owner_password_confirmation" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="branch_name">{{ __('admin.schools.branch_name') }}</label>
                        <input type="text" name="branch_name" id="branch_name" class="form-control" value="{{ old('branch_name', 'Main Campus') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="branch_city">{{ __('admin.schools.branch_city') }}</label>
                        <input type="text" name="branch_city" id="branch_city" class="form-control" value="{{ old('branch_city') }}">
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
