@php
    $familyName = $student->guardian_name ?: ($student->name.' Family');
    $familyList = collect($familyOptions ?? [])->filter()->values();
    if ($familyName && ! $familyList->contains($familyName)) {
        $familyList = $familyList->prepend($familyName);
    }
    $teacherList = collect($teachers ?? []);
    $classList = collect($classes ?? []);
    $sectionsMap = $sectionsByClass ?? collect();
    $promoteSections = collect($sectionsMap[$student->class] ?? $sections ?? []);
@endphp

{{-- Terminate Student --}}
@include('web.components.modal', [
    'id' => 'terminateStudentModal',
    'title' => __('school.students.terminate_title'),
    'body' => '
        <p class="text-muted mb-3" id="terminateStudentText">' . e(__('school.students.terminate_confirm', ['name' => $student->name])) . '</p>
        <div class="mb-0">
            <label class="form-label" for="terminationDate">' . e(__('school.students.termination_date')) . '</label>
            <input type="date" class="form-control" id="terminationDate" value="' . e(now()->format('Y-m-d')) . '">
        </div>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-warning text-white" id="terminateStudentConfirm">' . e(__('school.students.terminate')) . '</button>
    ',
])

{{-- Change Family --}}
@include('web.components.modal', [
    'id' => 'changeFamilyModal',
    'title' => __('school.students.change_family_title'),
    'body' => '
        <div class="mb-3">
            <label class="form-label">' . e(__('school.students.current_family')) . '</label>
            <input type="text" class="form-control" id="currentFamily" value="' . e($familyName) . '" readonly>
        </div>
        <div class="mb-0">
            <label class="form-label" for="newFamily">' . e(__('school.students.select_new_family')) . '</label>
            <select class="form-select" id="newFamily">
                ' . $familyList->map(fn ($f) => '<option value="' . e($f) . '">' . e($f) . '</option>')->join('') . '
            </select>
        </div>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="changeFamilyConfirm">' . e(__('school.students.update_family')) . '</button>
    ',
])

{{-- Send WhatsApp --}}
@include('web.components.modal', [
    'id' => 'whatsappModal',
    'title' => __('school.students.whatsapp_title'),
    'body' => '
        <p class="text-muted small mb-3" id="whatsappIntro">' . e(__('school.students.whatsapp_intro', ['name' => $student->name, 'phone' => '—'])) . '</p>
        <div class="mb-0">
            <label class="form-label" for="whatsappMessage">' . e(__('school.students.message')) . '</label>
            <textarea class="form-control" id="whatsappMessage" rows="4" placeholder="' . e(__('school.students.message')) . '"></textarea>
        </div>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-success" id="whatsappConfirm"><i class="fa-brands fa-whatsapp me-2"></i>' . e(__('school.students.send_message')) . '</button>
    ',
])

{{-- Record Fine --}}
@include('web.components.modal', [
    'id' => 'recordFineModal',
    'title' => __('school.students.record_fine_title'),
    'body' => '
        <div class="mb-3">
            <label class="form-label" for="fineAmount">' . e(__('school.students.enter_amount')) . '</label>
            <input type="number" class="form-control" id="fineAmount" min="0" step="1" placeholder="0">
        </div>
        <div class="mb-0">
            <label class="form-label" for="fineReason">' . e(__('school.students.enter_reason')) . '</label>
            <input type="text" class="form-control" id="fineReason" placeholder="' . e(__('school.students.reason')) . '">
        </div>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="recordFineConfirm">' . e(__('school.students.record_fine')) . '</button>
    ',
])

{{-- Add Recurring Payment --}}
@include('web.components.modal', [
    'id' => 'recurringPaymentModal',
    'title' => __('school.students.recurring_title'),
    'body' => '
        <div class="mb-3">
            <label class="form-label" for="recurringName">' . e(__('school.students.payment_name')) . '</label>
            <input type="text" class="form-control" id="recurringName" placeholder="' . e(__('school.students.payment_name')) . '">
        </div>
        <div class="mb-3">
            <label class="form-label" for="recurringAmount">' . e(__('school.students.monthly_amount')) . '</label>
            <input type="number" class="form-control" id="recurringAmount" min="0" placeholder="0">
        </div>
        <div class="mb-3">
            <label class="form-label" for="recurringDay">' . e(__('school.students.day_of_month')) . '</label>
            <input type="number" class="form-control" id="recurringDay" min="1" max="28" value="1">
        </div>
        <p class="text-muted small mb-0">' . e(__('school.students.recurring_hint')) . '</p>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="recurringPaymentConfirm">' . e(__('school.students.add_recurring')) . '</button>
    ',
])

{{-- Add Document --}}
@include('web.components.modal', [
    'id' => 'addDocumentModal',
    'title' => __('school.students.add_document'),
    'body' => '
        <div class="mb-3">
            <label class="form-label" for="docName">' . e(__('school.students.document_name')) . '</label>
            <input type="text" class="form-control" id="docName" required>
        </div>
        <label class="student-modal__upload" for="docFile">
            <input type="file" id="docFile" class="d-none" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
            <i class="fa-regular fa-image fa-2x mb-2"></i>
            <span>' . e(__('school.students.upload_file')) . '</span>
        </label>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="addDocumentConfirm">' . e(__('school.students.upload_document')) . '</button>
    ',
])

{{-- Issue Certificate --}}
@include('web.components.modal', [
    'id' => 'issueCertificateModal',
    'title' => __('school.students.issue_certificate_title'),
    'size' => 'lg',
    'body' => '
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label" for="certPurpose">' . e(__('school.students.purpose')) . '</label>
                <input type="text" class="form-control" id="certPurpose">
            </div>
            <div class="col-12">
                <label class="form-label" for="certDescription">' . e(__('school.students.description')) . '</label>
                <textarea class="form-control" id="certDescription" rows="2"></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="certIssuedOn">' . e(__('school.students.issued_on')) . '</label>
                <input type="date" class="form-control" id="certIssuedOn" value="' . e(now()->format('Y-m-d')) . '">
            </div>
            <div class="col-md-6"></div>
            <div class="col-md-6">
                <label class="form-label" for="certName1">' . e(__('school.students.signatory_name', ['n' => 1])) . '</label>
                <input type="text" class="form-control" id="certName1">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="certDesig1">' . e(__('school.students.signatory_designation', ['n' => 1])) . '</label>
                <input type="text" class="form-control" id="certDesig1">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="certName2">' . e(__('school.students.signatory_name', ['n' => 2])) . '</label>
                <input type="text" class="form-control" id="certName2">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="certDesig2">' . e(__('school.students.signatory_designation', ['n' => 2])) . '</label>
                <input type="text" class="form-control" id="certDesig2">
            </div>
        </div>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="issueCertificateConfirm">' . e(__('school.students.issue_certificate')) . '</button>
    ',
])

{{-- Add Observation --}}
@include('web.components.modal', [
    'id' => 'addObservationModal',
    'title' => __('school.students.observation_title'),
    'size' => 'lg',
    'body' => '
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="observationDate">' . e(__('school.students.observation_date')) . '</label>
                <input type="date" class="form-control" id="observationDate" value="' . e(now()->format('Y-m-d')) . '">
            </div>
            <div class="col-12">
                <label class="form-label d-block">' . e(__('school.students.reviewer_type')) . '</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="reviewerType" id="reviewerStaff" value="staff" checked>
                    <label class="form-check-label" for="reviewerStaff">' . e(__('school.students.select_staff')) . '</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="reviewerType" id="reviewerCustom" value="custom">
                    <label class="form-check-label" for="reviewerCustom">' . e(__('school.students.custom_reviewer')) . '</label>
                </div>
            </div>
            <div class="col-12" id="staffReviewerWrap">
                <label class="form-label" for="staffReviewer">' . e(__('school.students.staff_reviewer')) . '</label>
                <select class="form-select" id="staffReviewer">
                    <option value="">—</option>
                    ' . $teacherList->map(fn ($t) => '<option value="' . e($t->id) . '">' . e($t->name) . '</option>')->join('') . '
                </select>
            </div>
            <div class="col-12 d-none" id="customReviewerWrap">
                <label class="form-label" for="customReviewer">' . e(__('school.students.custom_reviewer')) . '</label>
                <input type="text" class="form-control" id="customReviewer">
            </div>
            <div class="col-12">
                <label class="form-label">' . e(__('school.students.observation_title')) . '</label>
                <p class="text-muted small mb-0">' . e(__('school.students.observation_questions_note')) . '</p>
            </div>
            <div class="col-12">
                <label class="form-label" for="observationNotes">' . e(__('school.students.additional_notes')) . '</label>
                <textarea class="form-control" id="observationNotes" rows="3" placeholder="' . e(__('school.students.additional_notes')) . '"></textarea>
            </div>
        </div>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="addObservationConfirm">' . e(__('school.students.create_observation')) . '</button>
    ',
])

{{-- Promote Student --}}
@include('web.components.modal', [
    'id' => 'promoteStudentModal',
    'title' => __('school.students.promote_title'),
    'body' => '
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="promoteClass">' . e(__('school.table.class')) . '</label>
                <select class="form-select" id="promoteClass" data-sections-map=\'' . e(json_encode($sectionsMap instanceof \Illuminate\Support\Collection ? $sectionsMap->toArray() : (array) $sectionsMap)) . '\'>
                    <option value="">' . e(__('school.students.select_class')) . '</option>
                    ' . $classList->map(fn ($n) => '<option value="' . e($n) . '"' . ((string) $student->class === (string) $n ? ' selected' : '') . '>' . e($n) . '</option>')->join('') . '
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="promoteSection">' . e(__('school.table.section')) . '</label>
                <select class="form-select" id="promoteSection" data-selected="' . e($student->section) . '">
                    <option value="">' . e(__('school.students.select_section')) . '</option>
                    ' . $promoteSections->map(fn ($n) => '<option value="' . e($n) . '"' . ((string) $student->section === (string) $n ? ' selected' : '') . '>' . e($n) . '</option>')->join('') . '
                </select>
            </div>
            <div class="col-12">
                <label class="form-label" for="promotionFee">' . e(__('school.students.promotion_fee')) . '</label>
                <input type="number" class="form-control" id="promotionFee" min="0" placeholder="0">
            </div>
        </div>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="promoteStudentConfirm">' . e(__('school.students.promote_student')) . '</button>
    ',
])

{{-- Change Section --}}
@include('web.components.modal', [
    'id' => 'changeSectionModal',
    'title' => __('school.students.change_section_title'),
    'body' => '
        <div class="mb-0">
            <label class="form-label" for="newSection">' . e(__('school.students.new_section')) . '</label>
            <select class="form-select" id="newSection">
                <option value="A"' . ($student->section === 'A' ? ' selected' : '') . '>A</option>
                <option value="B"' . ($student->section === 'B' ? ' selected' : '') . '>B</option>
                <option value="C"' . ($student->section === 'C' ? ' selected' : '') . '>C</option>
            </select>
        </div>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="changeSectionConfirm">' . e(__('school.students.change_section')) . '</button>
    ',
])

{{-- Edit About --}}
@include('web.components.modal', [
    'id' => 'editAboutModal',
    'title' => __('school.students.edit_about'),
    'body' => '
        <form id="editAboutForm" class="row g-3">
            <div class="col-md-6"><label class="form-label">' . e(__('school.students.roll_no')) . '</label><input type="text" class="form-control" name="roll_no" value="' . e($student->roll_no) . '"></div>
            <div class="col-md-6"><label class="form-label">' . e(__('school.students.name')) . '</label><input type="text" class="form-control" name="name" value="' . e($student->name) . '"></div>
            <div class="col-md-6"><label class="form-label">' . e(__('school.students.guardian')) . '</label><input type="text" class="form-control" name="guardian" value="' . e($student->guardian_name) . '"></div>
            <div class="col-md-6"><label class="form-label">' . e(__('school.students.religion')) . '</label><input type="text" class="form-control" name="religion" value="' . e($student->religion) . '"></div>
            <div class="col-md-6"><label class="form-label">' . e(__('school.students.gender')) . '</label><select class="form-select" name="gender"><option value="male"' . ($student->gender === 'male' ? ' selected' : '') . '>' . e(__('school.students.gender_male')) . '</option><option value="female"' . ($student->gender === 'female' ? ' selected' : '') . '>' . e(__('school.students.gender_female')) . '</option></select></div>
            <div class="col-md-6"><label class="form-label">' . e(__('school.students.dob')) . '</label><input type="date" class="form-control" name="dob" value="' . e($student->date_of_birth?->format('Y-m-d')) . '"></div>
        </form>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="editAboutConfirm">' . e(__('common.buttons.save')) . '</button>
    ',
])

{{-- Edit Family --}}
@include('web.components.modal', [
    'id' => 'editFamilyModal',
    'title' => __('school.students.edit_family'),
    'body' => '
        <form id="editFamilyForm" class="row g-3">
            <div class="col-12"><label class="form-label">' . e(__('school.students.guardian')) . '</label><input type="text" class="form-control" name="guardian" value="' . e($student->guardian_name) . '"></div>
            <div class="col-md-6"><label class="form-label">' . e(__('school.students.phone')) . '</label><input type="text" class="form-control" name="phone" placeholder="+93 ..."></div>
            <div class="col-md-6"><label class="form-label">' . e(__('school.students.whatsapp')) . '</label><input type="text" class="form-control" name="whatsapp"></div>
            <div class="col-12"><label class="form-label">' . e(__('school.students.email')) . '</label><input type="email" class="form-control" name="email"></div>
            <div class="col-12"><label class="form-label">' . e(__('school.students.address')) . '</label><input type="text" class="form-control" name="address" value="' . e($student->branch?->city) . '"></div>
            <div class="col-12"><label class="form-label">' . e(__('school.students.cnic')) . '</label><input type="text" class="form-control" name="cnic" value="' . e($student->cnic) . '"></div>
        </form>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="editFamilyConfirm">' . e(__('common.buttons.save')) . '</button>
    ',
])

<div class="toast-container" id="studentToastContainer" aria-live="polite"></div>
