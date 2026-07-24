<div id="timetableValidationBox" class="timetable-validation-box d-none" role="alert">
    <div class="d-flex align-items-start gap-2">
        <i class="fa-solid fa-circle-exclamation mt-1"></i>
        <div class="flex-grow-1">
            <h6 class="mb-2">{{ $validationTitle ?? __('school.timetable.validation.title') }}</h6>
            <ul id="timetableValidationList" class="mb-0 ps-3"></ul>
        </div>
    </div>
</div>
