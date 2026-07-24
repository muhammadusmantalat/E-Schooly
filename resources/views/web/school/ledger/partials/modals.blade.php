@include('web.components.modal', [
    'id' => 'recordIncomeModal',
    'title' => __('school.ledger.record_income_title'),
    'body' => '
        <form action="' . route('school.ledger.store') . '" method="POST" id="recordIncomeForm">
            ' . csrf_field() . '
            <input type="hidden" name="type" value="incoming">
            <div class="mb-3"><label class="form-label" for="incomeAmount">' . e(__('school.ledger.amount')) . '</label><input type="number" class="form-control" id="incomeAmount" name="amount" min="0" step="0.01" required></div>
            <div class="mb-3"><label class="form-label" for="incomeReason">' . e(__('school.ledger.reason')) . '</label><input type="text" class="form-control" id="incomeReason" name="reason"></div>
            <div class="mb-0"><label class="form-label" for="incomePayment">' . e(__('school.ledger.payment_type')) . '</label><select class="form-select" id="incomePayment" name="payment_type"><option value="cash">Cash</option><option value="bank">Bank</option><option value="fees">Fees</option><option value="salary">Salary</option><option value="utilities">Utilities</option><option value="maintenance">Maintenance</option></select></div>
        </form>
    ',
    'footer' => '<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button><button type="submit" class="btn btn-navy" form="recordIncomeForm">' . e(__('school.ledger.record_entry')) . '</button>',
])

@include('web.components.modal', [
    'id' => 'recordExpenseModal',
    'title' => __('school.ledger.record_expense_title'),
    'body' => '
        <form action="' . route('school.ledger.store') . '" method="POST" id="recordExpenseForm">
            ' . csrf_field() . '
            <input type="hidden" name="type" value="outgoing">
            <div class="mb-3"><label class="form-label" for="expenseAmount">' . e(__('school.ledger.amount')) . '</label><input type="number" class="form-control" id="expenseAmount" name="amount" min="0" step="0.01" required></div>
            <div class="mb-3"><label class="form-label" for="expenseReason">' . e(__('school.ledger.reason')) . '</label><input type="text" class="form-control" id="expenseReason" name="reason"></div>
            <div class="mb-0"><label class="form-label" for="expensePayment">' . e(__('school.ledger.payment_type')) . '</label><select class="form-select" id="expensePayment" name="payment_type"><option value="cash">Cash</option><option value="bank">Bank</option><option value="salary">Salary</option><option value="utilities">Utilities</option><option value="maintenance">Maintenance</option></select></div>
        </form>
    ',
    'footer' => '<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button><button type="submit" class="btn btn-navy" form="recordExpenseForm">' . e(__('school.ledger.record_entry')) . '</button>',
])

@include('web.components.modal', [
    'id' => 'viewLedgerModal',
    'title' => __('school.ledger.view_entry'),
    'body' => '
        <dl class="row mb-0" id="viewLedgerDetails">
            <dt class="col-sm-4">' . e(__('school.table.date')) . '</dt><dd class="col-sm-8" data-field="date">—</dd>
            <dt class="col-sm-4">' . e(__('school.ledger.amount')) . '</dt><dd class="col-sm-8" data-field="amount">—</dd>
            <dt class="col-sm-4">' . e(__('school.ledger.created_by')) . '</dt><dd class="col-sm-8" data-field="created_by">—</dd>
            <dt class="col-sm-4">' . e(__('school.ledger.payment_type')) . '</dt><dd class="col-sm-8" data-field="payment_type">—</dd>
            <dt class="col-sm-4">' . e(__('school.table.type')) . '</dt><dd class="col-sm-8" data-field="type">—</dd>
            <dt class="col-sm-4">' . e(__('school.ledger.reason')) . '</dt><dd class="col-sm-8" data-field="reason">—</dd>
            <dt class="col-sm-4">' . e(__('school.ledger.document')) . '</dt><dd class="col-sm-8" data-field="document">—</dd>
            <dt class="col-sm-4">' . e(__('school.ledger.note')) . '</dt><dd class="col-sm-8" data-field="note">—</dd>
        </dl>
    ',
    'footer' => '<button type="button" class="btn btn-navy" data-bs-dismiss="modal">' . e(__('common.buttons.close')) . '</button>',
])

@include('web.components.modal', [
    'id' => 'editLedgerModal',
    'title' => __('school.ledger.edit_entry'),
    'body' => '
        <form method="POST" id="editLedgerForm">
            ' . csrf_field() . '
            ' . method_field('PUT') . '
            <div class="mb-3">
                <label class="form-label" for="editLedgerType">' . e(__('school.table.type')) . '</label>
                <select class="form-select" id="editLedgerType" name="type" required>
                    <option value="incoming">' . e(__('school.ledger.incoming')) . '</option>
                    <option value="outgoing">' . e(__('school.ledger.outgoing')) . '</option>
                </select>
            </div>
            <div class="mb-3"><label class="form-label" for="editLedgerAmount">' . e(__('school.ledger.amount')) . '</label><input type="number" class="form-control" id="editLedgerAmount" name="amount" min="0.01" step="0.01" required></div>
            <div class="mb-3"><label class="form-label" for="editLedgerReason">' . e(__('school.ledger.reason')) . '</label><input type="text" class="form-control" id="editLedgerReason" name="reason"></div>
            <div class="mb-3"><label class="form-label" for="editLedgerPayment">' . e(__('school.ledger.payment_type')) . '</label><select class="form-select" id="editLedgerPayment" name="payment_type"><option value="cash">Cash</option><option value="bank">Bank</option><option value="fees">Fees</option><option value="salary">Salary</option><option value="utilities">Utilities</option><option value="maintenance">Maintenance</option></select></div>
            <div class="mb-0"><label class="form-label" for="editLedgerNote">' . e(__('school.ledger.note')) . '</label><textarea class="form-control" id="editLedgerNote" name="note" rows="2"></textarea></div>
        </form>
    ',
    'footer' => '<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button><button type="submit" class="btn btn-navy" form="editLedgerForm">' . e(__('common.buttons.save')) . '</button>',
])

<div class="toast-container" id="ledgerToastContainer" aria-live="polite"></div>
