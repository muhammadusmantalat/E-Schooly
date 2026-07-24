<div class="table-actions transport-table-actions">
    @if (!empty($editUrl))
    <a href="{{ $editUrl }}" class="table-action table-action--edit transport-table-actions__btn" title="{{ __('common.buttons.edit') }}">
        <i class="fa-solid fa-pen-to-square"></i>
    </a>
    @endif
    @if (!empty($deleteUrl))
    <form action="{{ $deleteUrl }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('common.messages.confirm_delete') }}')">
        @csrf
        @method('DELETE')
        <button type="submit" class="table-action table-action--delete transport-table-actions__btn transport-table-actions__btn--danger" title="{{ __('common.buttons.delete') }}">
            <i class="fa-solid fa-trash-can"></i>
        </button>
    </form>
    @endif
</div>
