<div class="exams-upload-zone" data-exams-upload>
    <input type="file" class="d-none" name="file" id="exam_import_file" accept=".csv,.txt" required>
    <span class="exams-upload-zone__icon"><i class="fa-solid fa-cloud-arrow-up"></i></span>
    <div class="fw-semibold">{{ __('school.exams.import.upload_hint') }}</div>
    <button type="button" class="btn btn-sm btn-outline-primary">{{ __('school.exams.import.browse_files') }}</button>
    <p class="exams-upload-zone__hint mb-0" id="examImportFileName">{{ __('school.exams.import.upload_types') }}</p>
</div>
