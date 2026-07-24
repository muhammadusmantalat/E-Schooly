<form action="{{ route('school.staff.give-money', $staff) }}" method="POST" enctype="multipart/form-data" id="giveMoneyForm">
    @csrf
    <div class="mb-3">
        <label class="form-label" for="giveAmount">{{ __('school.staff.amount') }}</label>
        <input type="number" class="form-control" id="giveAmount" name="amount" min="0.01" step="0.01" required placeholder="{{ __('school.staff.amount') }}">
    </div>
    <div class="mb-3">
        <label class="form-label" for="giveReason">{{ __('school.staff.reason') }}</label>
        <input type="text" class="form-control" id="giveReason" name="reason" placeholder="{{ __('school.staff.reason') }}">
    </div>
    <label class="staff-modal__upload">
        <input type="file" class="d-none" id="giveAttachment" name="attachment" accept="image/*,.pdf">
        <i class="fa-regular fa-image"></i>
        <span>{{ __('school.staff.attachment_optional') }}</span>
    </label>
</form>
