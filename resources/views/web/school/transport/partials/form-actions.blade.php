<div class="transport-form-actions">
    <a href="{{ $cancelUrl ?? url()->previous() }}" class="btn btn-outline-secondary">{{ __('common.buttons.cancel') }}</a>
    <button type="submit" class="btn btn-navy">
        @if (!empty($saveIcon))
            <i class="fa-solid {{ $saveIcon }} me-1"></i>
        @endif
        {{ $saveLabel ?? __('common.buttons.save') }}
    </button>
</div>
