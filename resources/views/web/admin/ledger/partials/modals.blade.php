@include('web.components.modal', [
    'id' => 'recordIncomeModal',
    'title' => __('admin.ledger.record_income_title'),
    'body' => '
        <div class="mb-3"><label class="form-label" for="incomeAmount">' . e(__('admin.ledger.amount')) . '</label><input type="number" class="form-control" id="incomeAmount" min="0"></div>
        <div class="mb-3"><label class="form-label" for="incomeReason">' . e(__('admin.ledger.reason')) . '</label><input type="text" class="form-control" id="incomeReason"></div>
        <div class="mb-0"><label class="form-label" for="incomePayment">' . e(__('admin.ledger.payment_type')) . '</label><select class="form-select" id="incomePayment"><option>Cash</option><option>Bank</option></select></div>
    ',
    'footer' => '<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button><button type="button" class="btn btn-navy" id="recordIncomeConfirm">' . e(__('admin.ledger.record_entry')) . '</button>',
])

@include('web.components.modal', [
    'id' => 'recordExpenseModal',
    'title' => __('admin.ledger.record_expense_title'),
    'body' => '
        <div class="mb-3"><label class="form-label" for="expenseAmount">' . e(__('admin.ledger.amount')) . '</label><input type="number" class="form-control" id="expenseAmount" min="0"></div>
        <div class="mb-0"><label class="form-label" for="expenseReason">' . e(__('admin.ledger.reason')) . '</label><input type="text" class="form-control" id="expenseReason"></div>
    ',
    'footer' => '<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button><button type="button" class="btn btn-navy" id="recordExpenseConfirm">' . e(__('admin.ledger.record_entry')) . '</button>',
])

<div class="toast-container" id="ledgerToastContainer" aria-live="polite"></div>
