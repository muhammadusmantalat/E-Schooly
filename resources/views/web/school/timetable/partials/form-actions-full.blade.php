<div class="timetable-form-actions">
    <a href="{{ $cancelUrl ?? route('school.timetable.manage.index') }}" class="btn btn-outline-secondary">{{ __('common.buttons.cancel') }}</a>
    <button type="submit" name="status" value="inactive" class="btn btn-outline-secondary">{{ __('school.timetable.save_draft') }}</button>
    <button type="submit" name="status" value="active" class="btn btn-navy">
        @if (!empty($saveIcon))
            <i class="fa-solid {{ $saveIcon }} me-1"></i>
        @endif
        {{ $saveLabel ?? __('school.timetable.add_entry') }}
    </button>
</div>
