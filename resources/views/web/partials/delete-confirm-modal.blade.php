{{-- Global delete confirmation modal (school panel) --}}
<div class="modal fade delete-confirm-modal" id="globalDeleteConfirmModal" tabindex="-1" aria-labelledby="globalDeleteConfirmLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content delete-confirm-modal__content">
            <div class="modal-header delete-confirm-modal__header">
                <h5 class="modal-title" id="globalDeleteConfirmLabel">{{ __('common.messages.confirmation') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('common.buttons.close') }}"></button>
            </div>
            <div class="modal-body delete-confirm-modal__body">
                <div class="delete-confirm-modal__icon" aria-hidden="true">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <p class="delete-confirm-modal__message" id="globalDeleteConfirmMessage">
                    {{ __('common.messages.confirm_delete') }}
                </p>
                <p class="delete-confirm-modal__hint">{{ __('common.messages.delete_warning') }}</p>
            </div>
            <div class="modal-footer delete-confirm-modal__footer">
                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">{{ __('common.buttons.cancel') }}</button>
                <button type="button" class="btn btn-danger px-4" id="globalDeleteConfirmBtn">
                    {{ __('common.buttons.delete') }}
                </button>
            </div>
        </div>
    </div>
</div>

<form id="globalDeleteConfirmForm" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
