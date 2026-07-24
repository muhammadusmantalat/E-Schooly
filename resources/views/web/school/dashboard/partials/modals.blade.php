{{-- Dashboard modals: add/edit branch + add session --}}
<div class="modal fade" id="addBranchModal" tabindex="-1" aria-labelledby="addBranchModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('school.settings.branches.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="addBranchModalLabel">{{ __('school.settings.add_branch') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('common.buttons.close') }}"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label" for="add_branch_name">{{ __('school.branches.name') }}</label>
                    <input type="text" name="name" id="add_branch_name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="add_branch_city">{{ __('school.branches.city') }}</label>
                    <input type="text" name="city" id="add_branch_city" class="form-control" value="{{ old('city') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="add_branch_principal">{{ __('school.settings.principal') }}</label>
                    <input type="text" name="principal_name" id="add_branch_principal" class="form-control" value="{{ old('principal_name') }}">
                </div>
                <div class="mb-0">
                    <label class="form-label" for="add_branch_status">{{ __('school.settings.status') }}</label>
                    <select name="status" id="add_branch_status" class="form-select" required>
                        <option value="active" @selected(old('status', 'active') === 'active')>{{ __('school.branches.active') }}</option>
                        <option value="inactive" @selected(old('status') === 'inactive')>{{ __('school.branches.inactive') }}</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ __('common.buttons.cancel') }}</button>
                <button type="submit" class="btn btn-navy">{{ __('school.settings.add_branch') }}</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editBranchModal" tabindex="-1" aria-labelledby="editBranchModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="#" id="editBranchForm" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title" id="editBranchModalLabel">{{ __('school.settings.edit_branch') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('common.buttons.close') }}"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label" for="edit_branch_name">{{ __('school.branches.name') }}</label>
                    <input type="text" name="name" id="edit_branch_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="edit_branch_city">{{ __('school.branches.city') }}</label>
                    <input type="text" name="city" id="edit_branch_city" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="edit_branch_principal">{{ __('school.settings.principal') }}</label>
                    <input type="text" name="principal_name" id="edit_branch_principal" class="form-control">
                </div>
                <div class="mb-0">
                    <label class="form-label" for="edit_branch_status">{{ __('school.settings.status') }}</label>
                    <select name="status" id="edit_branch_status" class="form-select" required>
                        <option value="active">{{ __('school.branches.active') }}</option>
                        <option value="inactive">{{ __('school.branches.inactive') }}</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ __('common.buttons.cancel') }}</button>
                <button type="submit" class="btn btn-navy">{{ __('common.buttons.save') }}</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="addSessionModal" tabindex="-1" aria-labelledby="addSessionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('school.settings.sessions.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="addSessionModalLabel">{{ __('school.settings.add_session') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('common.buttons.close') }}"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label" for="session_title">{{ __('school.settings.session_title') }}</label>
                    <input type="text" name="title" id="session_title" class="form-control" value="{{ old('title') }}" placeholder="2026-2027" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="session_start">{{ __('school.settings.start_date') }}</label>
                        <input type="date" name="start_date" id="session_start" class="form-control" value="{{ old('start_date') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="session_end">{{ __('school.settings.end_date') }}</label>
                        <input type="date" name="end_date" id="session_end" class="form-control" value="{{ old('end_date') }}" required>
                    </div>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="is_active" id="session_is_active" value="1" class="form-check-input" @checked(old('is_active'))>
                    <label class="form-check-label" for="session_is_active">{{ __('school.settings.set_as_active') }}</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ __('common.buttons.cancel') }}</button>
                <button type="submit" class="btn btn-navy">{{ __('school.settings.add_session') }}</button>
            </div>
        </form>
    </div>
</div>
