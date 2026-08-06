@extends('web.layouts.auth')

@section('body_class', 'register-page register-page--country')
@section('title', __('auth.register.step_country') . ' — ' . __('common.app_name'))

@section('auth-sidebar')
    @include('web.partials.auth.register-sidebar-country')
@endsection

@section('content')
    @include('web.partials.auth.register-stepper', ['currentStep' => 2])

    <div class="register-form-card register-form-enter">
        <h2 class="register-form-card__title">{{ __('auth.register.select_country_title') }}</h2>
        <p class="register-form-card__subtitle">{{ __('auth.register.select_country_subtitle_step') }}</p>

        <form method="POST" action="{{ route('register.step-two.store') }}" id="register-country-form" class="register-form">
            @csrf
            <input type="hidden" name="currency" id="register_currency" value="{{ old('currency', 'AFN') }}">

            <div class="register-country-list">
                <label class="register-country-option {{ old('country', 'AF') === 'AF' ? 'is-selected' : '' }}">
                    <input type="radio"
                           name="country"
                           value="AF"
                           data-currency="AFN"
                           {{ old('country', 'AF') === 'AF' ? 'checked' : '' }}
                           required>
                    @include('web.components.flag', ['code' => 'af', 'class' => 'register-country-option__flag'])
                    <span class="register-country-option__info">
                        <strong>{{ __('auth.register.afghanistan') }}</strong>
                        <small>{{ __('auth.register.currency_afn') }}</small>
                    </span>
                    <span class="register-country-option__radio" aria-hidden="true"></span>
                </label>

                <!-- <label class="register-country-option {{ old('country') === 'PK' ? 'is-selected' : '' }}">
                    <input type="radio"
                           name="country"
                           value="PK"
                           data-currency="PKR"
                           {{ old('country') === 'PK' ? 'checked' : '' }}
                           required>
                    @include('web.components.flag', ['code' => 'pk', 'class' => 'register-country-option__flag'])
                    <span class="register-country-option__info">
                        <strong>{{ __('auth.register.pakistan') }}</strong>
                        <small>{{ __('auth.register.currency_pkr') }}</small>
                    </span>
                    <span class="register-country-option__radio" aria-hidden="true"></span>
                </label> -->
            </div>

            @error('country')
                <div class="register-field__error mb-3">{{ $message }}</div>
            @enderror
            @error('currency')
                <div class="register-field__error mb-3">{{ $message }}</div>
            @enderror

            <div class="register-info-banner register-reveal" data-animate="fade-up" data-delay="200">
                <i class="fa-solid fa-circle-info"></i>
                <span>{{ __('auth.register.currency_auto_note') }}</span>
            </div>

            <button type="submit" class="btn btn-register-primary w-100 btn-magnetic">
                <span class="btn-shimmer"></span>
                {{ __('auth.register.continue') }}
                <i class="fa-solid fa-arrow-right ms-2 btn-arrow-slide"></i>
            </button>
        </form>
    </div>
@endsection

@section('auth_footer')
    <div class="register-security register-reveal" data-animate="fade-up" data-delay="600">
        <i class="fa-solid fa-lock"></i>
        <span>{{ __('auth.register.security_note') }}</span>
    </div>
@endsection

@push('scripts')
<script>
    (function ($) {
        function syncCountry() {
            var $selected = $('input[name="country"]:checked');
            var currency = $selected.data('currency') || 'AFN';

            $('#register_currency').val(currency);
            $('.register-country-option').removeClass('is-selected');
            $selected.closest('.register-country-option').addClass('is-selected');
        }

        $(document).on('change', 'input[name="country"]', syncCountry);
        syncCountry();
    })(jQuery);
</script>
@endpush
