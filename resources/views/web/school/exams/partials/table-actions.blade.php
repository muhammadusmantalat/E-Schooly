<div class="table-actions exams-table-actions">
    @if (!empty($editUrl))
        <a href="{{ $editUrl }}" class="table-action table-action--edit exams-table-actions__btn" title="{{ __('common.buttons.edit') }}">
            <i class="fa-solid fa-pen-to-square"></i>
        </a>
    @endif
    @if (!empty($deleteUrl))
        <button type="button"
            class="table-action table-action--delete exams-table-actions__btn exams-table-actions__btn--danger"
            data-delete-confirm
            data-delete-url="{{ $deleteUrl }}"
            title="{{ __('common.buttons.delete') }}">
            <i class="fa-solid fa-trash-can"></i>
        </button>
    @endif
</div>
