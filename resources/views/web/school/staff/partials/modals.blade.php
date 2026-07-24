@include('web.components.modal', [
    'id' => 'giveMoneyModal',
    'title' => __('school.staff.give_money_title'),
    'body' => view('web.school.staff.partials.give-money-form', ['staff' => $staff])->render(),
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="submit" form="giveMoneyForm" class="btn btn-navy">' . e(__('school.staff.record_payment')) . '</button>
    ',
])

@include('web.components.modal', [
    'id' => 'takeMoneyModal',
    'title' => __('school.staff.take_money_title'),
    'body' => view('web.school.staff.partials.take-money-form', ['staff' => $staff])->render(),
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="submit" form="takeMoneyForm" class="btn btn-navy">' . e(__('school.staff.record_withdrawal')) . '</button>
    ',
])

@include('web.components.modal', [
    'id' => 'terminateStaffModal',
    'title' => __('school.staff.terminate'),
    'body' => view('web.school.staff.partials.terminate-form', ['staff' => $staff])->render(),
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="submit" form="terminateStaffForm" class="btn btn-warning text-white">' . e(__('school.staff.terminate')) . '</button>
    ',
])
