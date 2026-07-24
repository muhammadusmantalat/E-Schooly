<div class="timetable-form-actions">
    <a href="{{ $cancelUrl ?? url()->previous() }}" class="btn btn-outline-secondary">{{ __('common.buttons.cancel') }}</a>
    @if (!empty($showDraft))
        <button type="button" class="btn btn-outline-secondary" data-timetable-save data-save-mode="draft">{{ __('school.timetable.save_draft') }}</button>
    @endif
    <button type="button" class="btn btn-navy" data-timetable-save data-save-mode="save">
        @if (!empty($saveIcon))
            <i class="fa-solid {{ $saveIcon }} me-1"></i>
        @endif
        {{ $saveLabel ?? __('common.buttons.save') }}
    </button>
</div>
