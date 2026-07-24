<form action="{{ route('school.staff.terminate', $staff) }}" method="POST" id="terminateStaffForm">
    @csrf
    <p class="text-muted mb-0">{{ __('school.students.terminate_confirm', ['name' => $staff->name]) }}</p>
</form>
