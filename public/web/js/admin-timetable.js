(function ($) {
    'use strict';

    var messages = window.timetableMessages || { saved: 'Saved (preview mode).' };

    function showToast(text) {
        var $container = $('#timetableToastContainer');
        if (!$container.length) return;
        var id = 'timetableToast' + Date.now();
        $container.append(
            '<div id="' + id + '" class="toast align-items-center text-bg-dark border-0" role="alert">' +
            '<div class="d-flex"><div class="toast-body">' + text + '</div>' +
            '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>'
        );
        bootstrap.Toast.getOrCreateInstance(document.getElementById(id)).show();
    }

    function hideValidation() {
        $('#timetableValidationBox').addClass('d-none');
        $('#timetableValidationList').empty();
    }

    function showValidation(errors) {
        var $box = $('#timetableValidationBox');
        var $list = $('#timetableValidationList');
        if (!$box.length || !errors.length) return;
        $list.empty();
        errors.forEach(function (msg) {
            $list.append('<li>' + msg + '</li>');
        });
        $box.removeClass('d-none');
        $box[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function detectTimetableConflicts() {
        var v = messages.validation || {};
        var errors = [];
        var teacher = ($('#timetableTeacher').val() || '').trim();
        var day = ($('#timetableDay').val() || '').trim();
        var start = ($('#timetableStart').val() || '').trim();
        var end = ($('#timetableEnd').val() || '').trim();
        var room = ($('#timetableRoom').val() || '').trim();
        var cls = ($('#timetableClass').val() || '').trim();
        var section = ($('#timetableSection').val() || '').trim();
        var period = ($('#timetablePeriod').val() || '').trim();

        if (teacher === 'Sara Ahmed' && day === 'Monday' && start === '08:00') {
            errors.push(v.teacher || 'Teacher is already assigned at this time.');
        }
        if (room === 'Room 204' && day === 'Monday' && start >= '08:00' && start < '09:00') {
            errors.push(v.room || 'Room is already booked for this time slot.');
        }
        if (cls === '8' && section === 'A' && day === 'Wednesday' && period === '3') {
            errors.push(v.class_section || 'Class section already has a subject at this period.');
        }
        if (start && end && start >= end) {
            errors.push(v.timeslot || 'End time must be after start time.');
        }

        return errors;
    }

    function handleTimetableSave(e, mode) {
        e.preventDefault();
        hideValidation();

        var errors = detectTimetableConflicts();
        if (errors.length) {
            showValidation(errors);
            showToast((messages.validation && messages.validation.blocked) || 'Assignment blocked due to conflicts.');
            return;
        }

        showToast(mode === 'draft' ? (messages.draft_saved || messages.saved) : messages.saved);
    }

    $('#timetableEntryForm').on('input change', 'select, input', hideValidation);

    $('#timetableEntryForm [data-timetable-save]').on('click', function (e) {
        handleTimetableSave(e, $(this).data('save-mode') || 'save');
    });

    $('[data-timetable-save]').not('#timetableEntryForm [data-timetable-save]').on('click', function (e) {
        e.preventDefault();
        showToast(messages.saved);
    });

    $('[data-timetable-publish]').on('click', function (e) {
        e.preventDefault();
        showToast(messages.published || messages.saved);
    });

    $('[data-timetable-delete]').on('click', function () {
        if (window.confirm(messages.confirm_delete || 'Delete this entry?')) {
            $(this).closest('tr').fadeOut(200, function () { $(this).remove(); });
        }
    });

    $('[data-lesson-submit]').on('click', function (e) {
        e.preventDefault();
        hideValidation();

        var $form = $('#lessonPlanForm');
        if ($form.length) {
            if ($form.data('slot-blocked')) {
                showValidation([$form.data('blocked-message') || (messages.validation && messages.validation.already_exists) || 'This lecture already has a lesson plan.']);
                showToast((messages.validation && messages.validation.blocked) || 'Please fix the issue before submitting.');
                return;
            }

            var v = messages.validation || {};
            var errors = [];
            if (!($('#lessonChapter').val() || '').trim()) errors.push(v.required || 'Chapter is required.');
            if (!($('#lessonTopic').val() || '').trim()) errors.push(v.required || 'Topic is required.');
            if (!($('#lessonObjectives').val() || '').trim()) errors.push(v.required || 'Learning objectives are required.');
            if (errors.length) {
                showValidation(errors);
                showToast((messages.validation && messages.validation.blocked) || 'Please complete required fields.');
                return;
            }
        }

        showToast(messages.submitted || 'Lesson plan submitted for approval.');
    });

    $('#lessonPlanForm').on('input change', 'input, textarea', hideValidation);

    $('[data-lesson-draft]').on('click', function (e) {
        e.preventDefault();
        showToast(messages.draft_saved || messages.saved);
    });

    $('[data-admin-approve]').on('click', function (e) {
        e.preventDefault();
        showToast(messages.approved || 'Lesson plan approved.');
    });

    $('[data-admin-reject]').on('click', function (e) {
        e.preventDefault();
        var comment = $('#adminReviewComment').val();
        if (!comment && $(this).data('require-comment')) {
            showToast(messages.comment_required || 'Please add a comment.');
            return;
        }
        showToast(messages.rejected || 'Lesson plan rejected.');
    });

    $('[data-admin-request-changes]').on('click', function (e) {
        e.preventDefault();
        var comment = $('#adminReviewComment').val();
        if (!comment) {
            showToast(messages.comment_required || 'Please add comments for requested changes.');
            return;
        }
        showToast(messages.changes_requested || 'Changes requested from teacher.');
    });

    $('[data-timetable-print]').on('click', function (e) {
        e.preventDefault();
        window.print();
    });

    $('[data-timetable-export]').on('click', function (e) {
        e.preventDefault();
        showToast(messages.exported || 'Timetable export started (preview mode).');
    });
})(jQuery);
