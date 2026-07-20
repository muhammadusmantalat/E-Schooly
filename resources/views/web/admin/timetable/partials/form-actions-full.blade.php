<div class="timetable-form-actions">
    <a href="{{ $cancelUrl ?? route('admin.timetable.manage.index') }}" class="btn btn-outline-secondary">{{ __('common.buttons.cancel') }}</a>
    <button type="button" class="btn btn-outline-secondary" data-timetable-save data-save-mode="draft">{{ __('admin.timetable.save_draft') }}</button>
    <button type="button" class="btn btn-navy" data-timetable-save data-save-mode="save">
        @if (!empty($saveIcon))
            <i class="fa-solid {{ $saveIcon }} me-1"></i>
        @endif
        {{ $saveLabel ?? __('admin.timetable.add_entry') }}
    </button>
</div>
