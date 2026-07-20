<div class="exams-form-actions">
    <a href="{{ $cancelUrl ?? url()->previous() }}" class="btn btn-outline-secondary">{{ __('common.buttons.cancel') }}</a>
    <button type="button" class="btn btn-navy" data-exams-save>
        @if (!empty($saveIcon))
            <i class="fa-solid {{ $saveIcon }} me-1"></i>
        @endif
        {{ $saveLabel ?? __('common.buttons.save') }}
    </button>
</div>
