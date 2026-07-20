@include('web.components.modal', [
    'id' => 'giveMoneyModal',
    'title' => __('admin.staff.give_money_title'),
    'body' => '
        <div class="mb-3">
            <label class="form-label" for="giveAmount">' . e(__('admin.staff.amount')) . '</label>
            <input type="number" class="form-control" id="giveAmount" min="0" placeholder="' . e(__('admin.staff.amount')) . '">
        </div>
        <div class="mb-3">
            <label class="form-label" for="giveReason">' . e(__('admin.staff.reason')) . '</label>
            <input type="text" class="form-control" id="giveReason" placeholder="' . e(__('admin.staff.reason')) . '">
        </div>
        <label class="staff-modal__upload">
            <input type="file" class="d-none" id="giveAttachment">
            <i class="fa-regular fa-image"></i>
            <span>' . e(__('admin.staff.attachment_optional')) . '</span>
        </label>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="giveMoneyConfirm">' . e(__('admin.staff.record_payment')) . '</button>
    ',
])

@include('web.components.modal', [
    'id' => 'takeMoneyModal',
    'title' => __('admin.staff.take_money_title'),
    'body' => '
        <div class="mb-3">
            <label class="form-label" for="takeAmount">' . e(__('admin.staff.amount')) . '</label>
            <input type="number" class="form-control" id="takeAmount" min="0" placeholder="' . e(__('admin.staff.amount')) . '">
        </div>
        <div class="mb-0">
            <label class="form-label" for="takeReason">' . e(__('admin.staff.reason')) . '</label>
            <input type="text" class="form-control" id="takeReason" placeholder="' . e(__('admin.staff.reason')) . '">
        </div>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="takeMoneyConfirm">' . e(__('admin.staff.record_withdrawal')) . '</button>
    ',
])

@include('web.components.modal', [
    'id' => 'terminateStaffModal',
    'title' => __('admin.staff.terminate'),
    'body' => '<p class="text-muted mb-0">' . e(__('admin.students.terminate_confirm', ['name' => $staff->name])) . '</p>',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-warning text-white" id="terminateStaffConfirm">' . e(__('admin.staff.terminate')) . '</button>
    ',
])

<div class="toast-container" id="staffDetailToastContainer" aria-live="polite"></div>
