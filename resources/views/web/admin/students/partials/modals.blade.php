@php
    $familyName = $student->guardian_name ? $student->guardian_name.' Family' : $student->name.' Family';
    $familyOptions = $familyOptions ?? collect([$familyName, 'Imran Rehman Family', 'Ali Ahmad Family', 'Hassan Family']);
@endphp

{{-- Terminate Student --}}
@include('web.components.modal', [
    'id' => 'terminateStudentModal',
    'title' => __('admin.students.terminate_title'),
    'body' => '
        <p class="text-muted mb-3" id="terminateStudentText">' . e(__('admin.students.terminate_confirm', ['name' => $student->name])) . '</p>
        <div class="mb-0">
            <label class="form-label" for="terminationDate">' . e(__('admin.students.termination_date')) . '</label>
            <input type="date" class="form-control" id="terminationDate" value="' . e(now()->format('Y-m-d')) . '">
        </div>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-warning text-white" id="terminateStudentConfirm">' . e(__('admin.students.terminate')) . '</button>
    ',
])

{{-- Change Family --}}
@include('web.components.modal', [
    'id' => 'changeFamilyModal',
    'title' => __('admin.students.change_family_title'),
    'body' => '
        <div class="mb-3">
            <label class="form-label">' . e(__('admin.students.current_family')) . '</label>
            <input type="text" class="form-control" id="currentFamily" value="' . e($familyName) . '" readonly>
        </div>
        <div class="mb-0">
            <label class="form-label" for="newFamily">' . e(__('admin.students.select_new_family')) . '</label>
            <select class="form-select" id="newFamily">
                ' . $familyOptions->map(fn ($f) => '<option value="' . e($f) . '">' . e($f) . '</option>')->join('') . '
            </select>
        </div>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="changeFamilyConfirm">' . e(__('admin.students.update_family')) . '</button>
    ',
])

{{-- Send WhatsApp --}}
@include('web.components.modal', [
    'id' => 'whatsappModal',
    'title' => __('admin.students.whatsapp_title'),
    'body' => '
        <p class="text-muted small mb-3" id="whatsappIntro">' . e(__('admin.students.whatsapp_intro', ['name' => $student->name, 'phone' => '—'])) . '</p>
        <div class="mb-0">
            <label class="form-label" for="whatsappMessage">' . e(__('admin.students.message')) . '</label>
            <textarea class="form-control" id="whatsappMessage" rows="4" placeholder="' . e(__('admin.students.message')) . '"></textarea>
        </div>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-success" id="whatsappConfirm"><i class="fa-brands fa-whatsapp me-2"></i>' . e(__('admin.students.send_message')) . '</button>
    ',
])

{{-- Record Fine --}}
@include('web.components.modal', [
    'id' => 'recordFineModal',
    'title' => __('admin.students.record_fine_title'),
    'body' => '
        <div class="mb-3">
            <label class="form-label" for="fineAmount">' . e(__('admin.students.enter_amount')) . '</label>
            <input type="number" class="form-control" id="fineAmount" min="0" step="1" placeholder="0">
        </div>
        <div class="mb-0">
            <label class="form-label" for="fineReason">' . e(__('admin.students.enter_reason')) . '</label>
            <input type="text" class="form-control" id="fineReason" placeholder="' . e(__('admin.students.reason')) . '">
        </div>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="recordFineConfirm">' . e(__('admin.students.record_fine')) . '</button>
    ',
])

{{-- Add Recurring Payment --}}
@include('web.components.modal', [
    'id' => 'recurringPaymentModal',
    'title' => __('admin.students.recurring_title'),
    'body' => '
        <div class="mb-3">
            <label class="form-label" for="recurringName">' . e(__('admin.students.payment_name')) . '</label>
            <input type="text" class="form-control" id="recurringName" placeholder="' . e(__('admin.students.payment_name')) . '">
        </div>
        <div class="mb-3">
            <label class="form-label" for="recurringAmount">' . e(__('admin.students.monthly_amount')) . '</label>
            <input type="number" class="form-control" id="recurringAmount" min="0" placeholder="0">
        </div>
        <div class="mb-3">
            <label class="form-label" for="recurringDay">' . e(__('admin.students.day_of_month')) . '</label>
            <input type="number" class="form-control" id="recurringDay" min="1" max="28" value="1">
        </div>
        <p class="text-muted small mb-0">' . e(__('admin.students.recurring_hint')) . '</p>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="recurringPaymentConfirm">' . e(__('admin.students.add_recurring')) . '</button>
    ',
])

{{-- Add Document --}}
@include('web.components.modal', [
    'id' => 'addDocumentModal',
    'title' => __('admin.students.add_document'),
    'body' => '
        <div class="mb-3">
            <label class="form-label" for="docName">' . e(__('admin.students.document_name')) . '</label>
            <input type="text" class="form-control" id="docName" required>
        </div>
        <label class="student-modal__upload" for="docFile">
            <input type="file" id="docFile" class="d-none" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
            <i class="fa-regular fa-image fa-2x mb-2"></i>
            <span>' . e(__('admin.students.upload_file')) . '</span>
        </label>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="addDocumentConfirm">' . e(__('admin.students.upload_document')) . '</button>
    ',
])

{{-- Issue Certificate --}}
@include('web.components.modal', [
    'id' => 'issueCertificateModal',
    'title' => __('admin.students.issue_certificate_title'),
    'size' => 'lg',
    'body' => '
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label" for="certPurpose">' . e(__('admin.students.purpose')) . '</label>
                <input type="text" class="form-control" id="certPurpose">
            </div>
            <div class="col-12">
                <label class="form-label" for="certDescription">' . e(__('admin.students.description')) . '</label>
                <textarea class="form-control" id="certDescription" rows="2"></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="certIssuedOn">' . e(__('admin.students.issued_on')) . '</label>
                <input type="date" class="form-control" id="certIssuedOn" value="' . e(now()->format('Y-m-d')) . '">
            </div>
            <div class="col-md-6"></div>
            <div class="col-md-6">
                <label class="form-label" for="certName1">' . e(__('admin.students.signatory_name', ['n' => 1])) . '</label>
                <input type="text" class="form-control" id="certName1">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="certDesig1">' . e(__('admin.students.signatory_designation', ['n' => 1])) . '</label>
                <input type="text" class="form-control" id="certDesig1">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="certName2">' . e(__('admin.students.signatory_name', ['n' => 2])) . '</label>
                <input type="text" class="form-control" id="certName2">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="certDesig2">' . e(__('admin.students.signatory_designation', ['n' => 2])) . '</label>
                <input type="text" class="form-control" id="certDesig2">
            </div>
        </div>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="issueCertificateConfirm">' . e(__('admin.students.issue_certificate')) . '</button>
    ',
])

{{-- Add Observation --}}
@include('web.components.modal', [
    'id' => 'addObservationModal',
    'title' => __('admin.students.observation_title'),
    'size' => 'lg',
    'body' => '
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="observationDate">' . e(__('admin.students.observation_date')) . '</label>
                <input type="date" class="form-control" id="observationDate" value="' . e(now()->format('Y-m-d')) . '">
            </div>
            <div class="col-12">
                <label class="form-label d-block">' . e(__('admin.students.reviewer_type')) . '</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="reviewerType" id="reviewerStaff" value="staff" checked>
                    <label class="form-check-label" for="reviewerStaff">' . e(__('admin.students.select_staff')) . '</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="reviewerType" id="reviewerCustom" value="custom">
                    <label class="form-check-label" for="reviewerCustom">' . e(__('admin.students.custom_reviewer')) . '</label>
                </div>
            </div>
            <div class="col-12" id="staffReviewerWrap">
                <label class="form-label" for="staffReviewer">' . e(__('admin.students.staff_reviewer')) . '</label>
                <select class="form-select" id="staffReviewer">
                    <option value="">—</option>
                    <option value="1">Mr. Ahmed Khan</option>
                    <option value="2">Ms. Sara Ali</option>
                    <option value="3">Mr. Imran Rehman</option>
                </select>
            </div>
            <div class="col-12 d-none" id="customReviewerWrap">
                <label class="form-label" for="customReviewer">' . e(__('admin.students.custom_reviewer')) . '</label>
                <input type="text" class="form-control" id="customReviewer">
            </div>
            <div class="col-12">
                <label class="form-label">' . e(__('admin.students.observation_title')) . '</label>
                <p class="text-muted small mb-0">' . e(__('admin.students.observation_questions_note')) . '</p>
            </div>
            <div class="col-12">
                <label class="form-label" for="observationNotes">' . e(__('admin.students.additional_notes')) . '</label>
                <textarea class="form-control" id="observationNotes" rows="3" placeholder="' . e(__('admin.students.additional_notes')) . '"></textarea>
            </div>
        </div>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="addObservationConfirm">' . e(__('admin.students.create_observation')) . '</button>
    ',
])

{{-- Promote Student --}}
@include('web.components.modal', [
    'id' => 'promoteStudentModal',
    'title' => __('admin.students.promote_title'),
    'body' => '
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="promoteClass">' . e(__('admin.table.class')) . '</label>
                <select class="form-select" id="promoteClass">
                    ' . collect(range(1, 12))->map(fn ($n) => '<option value="' . $n . '"' . ($student->class == $n ? ' selected' : '') . '>Class ' . $n . '</option>')->join('') . '
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="promoteSection">' . e(__('admin.table.section')) . '</label>
                <select class="form-select" id="promoteSection">
                    <option value="A"' . ($student->section === 'A' ? ' selected' : '') . '>A</option>
                    <option value="B"' . ($student->section === 'B' ? ' selected' : '') . '>B</option>
                    <option value="C"' . ($student->section === 'C' ? ' selected' : '') . '>C</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label" for="promotionFee">' . e(__('admin.students.promotion_fee')) . '</label>
                <input type="number" class="form-control" id="promotionFee" min="0" placeholder="0">
            </div>
        </div>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="promoteStudentConfirm">' . e(__('admin.students.promote_student')) . '</button>
    ',
])

{{-- Change Section --}}
@include('web.components.modal', [
    'id' => 'changeSectionModal',
    'title' => __('admin.students.change_section_title'),
    'body' => '
        <div class="mb-0">
            <label class="form-label" for="newSection">' . e(__('admin.students.new_section')) . '</label>
            <select class="form-select" id="newSection">
                <option value="A"' . ($student->section === 'A' ? ' selected' : '') . '>A</option>
                <option value="B"' . ($student->section === 'B' ? ' selected' : '') . '>B</option>
                <option value="C"' . ($student->section === 'C' ? ' selected' : '') . '>C</option>
            </select>
        </div>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="changeSectionConfirm">' . e(__('admin.students.change_section')) . '</button>
    ',
])

{{-- Edit About --}}
@include('web.components.modal', [
    'id' => 'editAboutModal',
    'title' => __('admin.students.edit_about'),
    'body' => '
        <form id="editAboutForm" class="row g-3">
            <div class="col-md-6"><label class="form-label">' . e(__('admin.students.roll_no')) . '</label><input type="text" class="form-control" name="roll_no" value="' . e($student->roll_no) . '"></div>
            <div class="col-md-6"><label class="form-label">' . e(__('admin.students.name')) . '</label><input type="text" class="form-control" name="name" value="' . e($student->name) . '"></div>
            <div class="col-md-6"><label class="form-label">' . e(__('admin.students.guardian')) . '</label><input type="text" class="form-control" name="guardian" value="' . e($student->guardian_name) . '"></div>
            <div class="col-md-6"><label class="form-label">' . e(__('admin.students.religion')) . '</label><input type="text" class="form-control" name="religion" value="' . e($student->religion) . '"></div>
            <div class="col-md-6"><label class="form-label">' . e(__('admin.students.gender')) . '</label><select class="form-select" name="gender"><option value="male"' . ($student->gender === 'male' ? ' selected' : '') . '>' . e(__('admin.students.gender_male')) . '</option><option value="female"' . ($student->gender === 'female' ? ' selected' : '') . '>' . e(__('admin.students.gender_female')) . '</option></select></div>
            <div class="col-md-6"><label class="form-label">' . e(__('admin.students.dob')) . '</label><input type="date" class="form-control" name="dob" value="' . e($student->date_of_birth?->format('Y-m-d')) . '"></div>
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
    'title' => __('admin.students.edit_family'),
    'body' => '
        <form id="editFamilyForm" class="row g-3">
            <div class="col-12"><label class="form-label">' . e(__('admin.students.guardian')) . '</label><input type="text" class="form-control" name="guardian" value="' . e($student->guardian_name) . '"></div>
            <div class="col-md-6"><label class="form-label">' . e(__('admin.students.phone')) . '</label><input type="text" class="form-control" name="phone" placeholder="+93 ..."></div>
            <div class="col-md-6"><label class="form-label">' . e(__('admin.students.whatsapp')) . '</label><input type="text" class="form-control" name="whatsapp"></div>
            <div class="col-12"><label class="form-label">' . e(__('admin.students.email')) . '</label><input type="email" class="form-control" name="email"></div>
            <div class="col-12"><label class="form-label">' . e(__('admin.students.address')) . '</label><input type="text" class="form-control" name="address" value="' . e($student->branch?->city) . '"></div>
            <div class="col-12"><label class="form-label">' . e(__('admin.students.cnic')) . '</label><input type="text" class="form-control" name="cnic" value="' . e($student->cnic) . '"></div>
        </form>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="editFamilyConfirm">' . e(__('common.buttons.save')) . '</button>
    ',
])

<div class="toast-container" id="studentToastContainer" aria-live="polite"></div>
