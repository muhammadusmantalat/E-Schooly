<label class="transport-upload-zone w-100 mb-0" data-transport-upload>
    <input type="file" class="d-none" accept=".png,.jpg,.jpeg,.pdf">
    <span class="transport-upload-zone__icon"><i class="fa-solid fa-cloud-arrow-up"></i></span>
    <span>{{ $hint ?? __('school.transport.vehicles.upload_hint') }}</span>
    <span class="btn btn-outline-secondary btn-sm">{{ $browse ?? __('school.transport.vehicles.browse_files') }}</span>
    <p class="transport-upload-zone__hint mb-0">{{ $types ?? __('school.transport.vehicles.upload_types') }}</p>
</label>
