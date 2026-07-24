@extends('web.layouts.school')

@section('content')
    @include('web.school.partials.dashboard-home')
@endsection

@push('modals')
    @schoolOwner
        @include('web.school.dashboard.partials.modals')
    @endschoolOwner
@endpush

@push('scripts')
<script>
(function () {
    var editModal = document.getElementById('editBranchModal');
    if (editModal) {
        editModal.addEventListener('show.bs.modal', function (event) {
            var btn = event.relatedTarget;
            if (!btn) return;
            var form = document.getElementById('editBranchForm');
            form.action = btn.getAttribute('data-action');
            document.getElementById('edit_branch_name').value = btn.getAttribute('data-name') || '';
            document.getElementById('edit_branch_city').value = btn.getAttribute('data-city') || '';
            document.getElementById('edit_branch_principal').value = btn.getAttribute('data-principal') || '';
            document.getElementById('edit_branch_status').value = btn.getAttribute('data-status') || 'active';
        });
    }

    var logoInput = document.getElementById('dashboard-logo');
    var logoPreview = document.querySelector('label[for="dashboard-logo"]');
    if (logoInput && logoPreview) {
        logoInput.addEventListener('change', function () {
            var file = this.files && this.files[0];
            if (!file) return;
            var url = URL.createObjectURL(file);
            logoPreview.style.backgroundImage = 'url(' + url + ')';
            logoPreview.style.backgroundSize = 'cover';
            logoPreview.style.backgroundPosition = 'center';
            var icon = logoPreview.querySelector('i');
            if (icon) icon.style.display = 'none';
        });
    }
})();
</script>
@endpush
