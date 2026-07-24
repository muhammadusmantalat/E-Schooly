@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-student-form.css') }}?v={{ filemtime(public_path('web/css/admin-student-form.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-transport.css') }}?v={{ @filemtime(public_path('web/css/admin-transport.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="transport-form-page">
        <form class="school-module-page" novalidate>
            <div class="transport-form-card school-reveal">
                <div class="row g-4">
                    <div class="col-12">
                        <label class="form-label">{{ __('school.transport.settings.driver_mobile') }}</label>
                        <select class="form-select">
                            <option>{{ __('school.transport.settings.visible') }}</option>
                            <option>Visible</option>
                            <option>Invisible</option>
                        </select>
                        <p class="transport-form-help">{{ __('school.transport.settings.driver_mobile_hint') }}</p>
                    </div>
                    <div class="col-12">
                        <label class="form-label d-block mb-2">{{ __('school.transport.settings.distance_type') }}</label>
                        <div class="transport-radio-row">
                            <label class="transport-radio-box"><input type="radio" name="distance_type" value="miles" checked class="form-check-input m-0"> {{ __('school.transport.settings.miles') }}</label>
                            <label class="transport-radio-box"><input type="radio" name="distance_type" value="km" class="form-check-input m-0"> {{ __('school.transport.settings.km') }}</label>
                        </div>
                        <p class="transport-form-help">{{ __('school.transport.settings.distance_hint') }}</p>
                    </div>
                    <div class="col-12">
                        <label class="form-label">{{ __('school.transport.settings.fee_type') }}</label>
                        <select class="form-select">
                            <option>{{ __('school.transport.settings.fixed_fee') }}</option>
                            <option>{{ __('school.transport.settings.monthly') }}</option>
                            <option>{{ __('school.transport.settings.quarterly') }}</option>
                        </select>
                        <p class="transport-form-help">{{ __('school.transport.settings.fee_hint') }}</p>
                    </div>
                </div>
                @include('web.school.transport.partials.form-actions', [
                    'cancelUrl' => route('school.transport.settings.index'),
                    'saveLabel' => __('school.transport.settings.save_btn'),
                ])
            </div>
        </form>
    </div>
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="transportToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.transportMessages = { saved: @json(__('school.transport.saved_preview')) };</script>
    <script src="{{ asset('web/js/admin-transport.js') }}?v={{ @filemtime(public_path('web/js/admin-transport.js')) ?: time() }}"></script>
@endpush
