<div class="timetable-table-actions">
    <a href="{{ route('admin.timetable.edit', $entryId ?? 1) }}" class="timetable-table-actions__btn" title="{{ __('common.buttons.edit') }}"><i class="fa-solid fa-pen"></i></a>
    <button type="button" class="timetable-table-actions__btn" title="{{ __('admin.timetable.publish') }}" data-timetable-publish><i class="fa-solid fa-paper-plane"></i></button>
    <button type="button" class="timetable-table-actions__btn timetable-table-actions__btn--danger" data-timetable-delete title="{{ __('common.buttons.delete') }}"><i class="fa-solid fa-trash"></i></button>
</div>
