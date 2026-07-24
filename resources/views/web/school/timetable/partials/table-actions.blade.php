<div class="table-actions timetable-table-actions">
    @if (!empty($entryId))
        <a href="{{ route('school.timetable.edit', $entryId) }}" class="table-action table-action--edit timetable-table-actions__btn" title="{{ __('common.buttons.edit') }}">
            <i class="fa-solid fa-pen-to-square"></i>
        </a>
        @if (($status ?? 'draft') === 'draft')
            <form method="POST" action="{{ route('school.timetable.publish', $entryId) }}" class="d-inline">
                @csrf
                <button type="submit" class="table-action timetable-table-actions__btn border-0 bg-transparent" title="{{ __('school.timetable.publish') }}">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
        @endif
        <button type="button"
            class="table-action table-action--delete timetable-table-actions__btn timetable-table-actions__btn--danger"
            data-delete-confirm
            data-delete-url="{{ route('school.timetable.destroy', $entryId) }}"
            title="{{ __('common.buttons.delete') }}">
            <i class="fa-solid fa-trash-can"></i>
        </button>
    @endif
</div>
