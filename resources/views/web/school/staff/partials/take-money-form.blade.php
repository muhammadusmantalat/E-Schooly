<form action="{{ route('school.staff.take-money', $staff) }}" method="POST" id="takeMoneyForm">
    @csrf
    <div class="mb-3">
        <label class="form-label" for="takeAmount">{{ __('school.staff.amount') }}</label>
        <input type="number" class="form-control" id="takeAmount" name="amount" min="0.01" step="0.01" required placeholder="{{ __('school.staff.amount') }}">
    </div>
    <div class="mb-0">
        <label class="form-label" for="takeReason">{{ __('school.staff.reason') }}</label>
        <input type="text" class="form-control" id="takeReason" name="reason" placeholder="{{ __('school.staff.reason') }}">
    </div>
</form>
