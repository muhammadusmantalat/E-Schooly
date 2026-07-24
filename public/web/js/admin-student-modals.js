/**
 * eSchooly — Student detail modals (frontend preview)
 */
(function ($) {
    'use strict';

    var msgs = window.studentModalMessages || {};

    var Toast = {
        show: function (title, message, type) {
            type = type || 'success';
            var icons = { success: 'fa-circle-check', danger: 'fa-circle-xmark', info: 'fa-circle-info' };
            var $c = $('#studentToastContainer');
            if (!$c.length) {
                $c = $('<div class="toast-container" id="studentToastContainer"></div>').appendTo('body');
            }
            var $t = $('<div class="toast toast--' + type + '"><i class="fa-solid ' + (icons[type] || icons.info) + ' toast__icon"></i><div class="toast__content"><div class="toast__title"></div><div class="toast__message"></div></div></div>');
            $t.find('.toast__title').text(title);
            $t.find('.toast__message').text(message || '');
            $c.append($t);
            setTimeout(function () { $t.fadeOut(300, function () { $(this).remove(); }); }, 4000);
        }
    };

    var Modal = {
        close: function (id) {
            var el = document.getElementById(id);
            if (el && window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(el).hide();
            }
        }
    };

    var page = {
        $root: null,
        name: '',
        currency: 'AFN',
        adminName: 'Admin',

        init: function () {
            this.$root = $('#studentDetailPage');
            if (!this.$root.length) return;

            this.name = this.$root.data('student-name') || '';
            this.currency = this.$root.data('currency') || 'AFN';
            this.adminName = this.$root.data('admin-name') || 'Admin';

            this.bindActions();
            this.bindModals();
            this.bindReviewerToggle();
            this.bindRowActions();
            this.bindStar();
        },

        bindActions: function () {
            /* Modal open handled by Bootstrap data-bs-toggle on buttons */
        },

        bindModals: function () {
            var self = this;

            $('#terminateStudentConfirm').on('click', function () {
                Modal.close('terminateStudentModal');
                self.$root.find('.student-detail__chip--active, .student-detail__chip--inactive')
                    .removeClass('student-detail__chip--active').addClass('student-detail__chip--inactive').text('Inactive');
                Toast.show('Terminated', msgs.terminated || 'Student terminated (preview).', 'warning');
            });

            $('#changeFamilyConfirm').on('click', function () {
                Modal.close('changeFamilyModal');
                Toast.show('Family Updated', msgs.saved || 'Saved (preview).', 'success');
            });

            $('#whatsappConfirm').on('click', function () {
                var msg = $('#whatsappMessage').val().trim();
                if (!msg) { $('#whatsappMessage')[0].reportValidity?.() || $('#whatsappMessage').focus(); return; }
                Modal.close('whatsappModal');
                $('#whatsappMessage').val('');
                Toast.show('WhatsApp', msgs.messageSent || 'Message queued.', 'success');
            });

            $('#recordFineConfirm').on('click', function () {
                var amount = $('#fineAmount').val();
                if (!amount) { $('#fineAmount').focus(); return; }
                var reason = $('#fineReason').val() || 'N/A';
                self.appendFineRow(amount, reason, 'pending');
                Modal.close('recordFineModal');
                $('#fineAmount, #fineReason').val('');
                Toast.show('Fine Recorded', msgs.fineRecorded || 'Fine recorded.', 'success');
            });

            $('#recurringPaymentConfirm').on('click', function () {
                if (!$('#recurringName').val() || !$('#recurringAmount').val()) return;
                Modal.close('recurringPaymentModal');
                Toast.show('Recurring Payment', msgs.saved || 'Saved (preview).', 'success');
            });

            $('#addDocumentConfirm').on('click', function () {
                var name = $('#docName').val().trim();
                if (!name) { $('#docName').focus(); return; }
                self.appendDocumentRow(name);
                Modal.close('addDocumentModal');
                $('#docName').val('');
                $('#docFile').val('');
                Toast.show('Document', msgs.documentUploaded || 'Document uploaded.', 'success');
            });

            $('#issueCertificateConfirm').on('click', function () {
                if (!$('#certPurpose').val()) { $('#certPurpose').focus(); return; }
                self.appendCertificateRow($('#certPurpose').val());
                Modal.close('issueCertificateModal');
                Toast.show('Certificate', msgs.certificateIssued || 'Certificate issued.', 'success');
            });

            $('#addObservationConfirm').on('click', function () {
                Modal.close('addObservationModal');
                self.appendActivityRow('Observation added');
                Toast.show('Observation', msgs.observationCreated || 'Observation created.', 'success');
            });

            $('#promoteStudentConfirm').on('click', function () {
                var cls = $('#promoteClass').val();
                var sec = $('#promoteSection').val();
                self.$root.find('.student-detail__chip--class').text('Class ' + cls + ' · ' + sec);
                self.$root.find('.student-detail__card').eq(1).find('li').eq(0).find('strong').text(cls);
                self.$root.find('.student-detail__card').eq(1).find('li').eq(1).find('strong').text(sec);
                Modal.close('promoteStudentModal');
                Toast.show('Promoted', msgs.studentPromoted || 'Student promoted.', 'success');
            });

            $('#changeSectionConfirm').on('click', function () {
                var sec = $('#newSection').val();
                var cls = self.$root.find('.student-detail__card').eq(1).find('li').eq(0).find('strong').text();
                self.$root.find('.student-detail__chip--class').text('Class ' + cls + ' · ' + sec);
                self.$root.find('.student-detail__card').eq(1).find('li').eq(1).find('strong').text(sec);
                Modal.close('changeSectionModal');
                Toast.show('Section', msgs.sectionChanged || 'Section updated.', 'success');
            });

            $('#editAboutConfirm, #editFamilyConfirm').on('click', function () {
                var id = $(this).attr('id') === 'editAboutConfirm' ? 'editAboutModal' : 'editFamilyModal';
                Modal.close(id);
                Toast.show('Saved', msgs.saved || 'Saved (preview).', 'success');
            });
        },

        bindReviewerToggle: function () {
            $('input[name="reviewerType"]').on('change', function () {
                var isStaff = $('#reviewerStaff').is(':checked');
                $('#staffReviewerWrap').toggleClass('d-none', !isStaff);
                $('#customReviewerWrap').toggleClass('d-none', isStaff);
            });
        },

        bindRowActions: function () {
            $(document).on('click', '.student-detail__row-btn--danger', function () {
                var $row = $(this).closest('tr');
                if (confirm('Delete this record?')) {
                    $row.fadeOut(300, function () { $(this).remove(); });
                    Toast.show('Deleted', 'Record removed (preview).', 'info');
                }
            });

            $(document).on('click', '.student-detail__row-btn:not(.student-detail__row-btn--danger)', function () {
                Toast.show('Edit', 'Edit form would open here (preview).', 'info');
            });
        },

        bindStar: function () {
            $('.student-detail__star-input').on('change', function () {
                var $icon = $(this).siblings('.student-detail__star-box').find('i');
                if (this.checked) {
                    $icon.removeClass('fa-regular').addClass('fa-solid');
                    Toast.show('Star Student', 'Marked as star student.', 'success');
                } else {
                    $icon.removeClass('fa-solid').addClass('fa-regular');
                }
            });
        },

        appendFineRow: function (amount, reason, status) {
            var $tbody = $('.students-tab-panel[data-students-panel="fines"] tbody');
            $tbody.find('.student-detail__empty').closest('tr').remove();
            var statusBadge = status === 'paid'
                ? '<span class="badge rounded-pill bg-success-subtle text-success-emphasis">Paid</span>'
                : '<span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">Pending</span>';
            var now = new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
            $tbody.append(
                '<tr class="school-table__row">' +
                '<td class="fw-semibold">' + parseInt(amount, 10).toLocaleString() + ' ' + this.currency + '</td>' +
                '<td>' + reason + '</td>' +
                '<td>' + this.adminName + '</td>' +
                '<td>' + now + '</td>' +
                '<td>' + statusBadge + '</td>' +
                '<td><div class="student-detail__row-actions">' +
                '<button type="button" class="student-detail__row-btn"><i class="fa-solid fa-pen"></i></button>' +
                '<button type="button" class="student-detail__row-btn student-detail__row-btn--danger"><i class="fa-solid fa-trash"></i></button>' +
                '</div></td></tr>'
            );
        },

        appendDocumentRow: function (name) {
            var $tbody = $('.students-tab-panel[data-students-panel="documents"] tbody');
            $tbody.find('.student-detail__empty').closest('tr').remove();
            var now = new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
            $tbody.append(
                '<tr class="school-table__row"><td class="fw-semibold">' + name + '</td><td>' + now + '</td>' +
                '<td><div class="student-detail__row-actions">' +
                '<button type="button" class="student-detail__row-btn"><i class="fa-solid fa-eye"></i></button>' +
                '<button type="button" class="student-detail__row-btn student-detail__row-btn--danger"><i class="fa-solid fa-trash"></i></button>' +
                '</div></td></tr>'
            );
        },

        appendCertificateRow: function (name) {
            var $tbody = $('.students-tab-panel[data-students-panel="certificates"] tbody');
            $tbody.find('.student-detail__empty').closest('tr').remove();
            var now = new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
            $tbody.append(
                '<tr class="school-table__row"><td class="fw-semibold">' + name + '</td><td>' + now + '</td>' +
                '<td><div class="student-detail__row-actions">' +
                '<button type="button" class="student-detail__row-btn"><i class="fa-solid fa-eye"></i></button>' +
                '<button type="button" class="student-detail__row-btn student-detail__row-btn--danger"><i class="fa-solid fa-trash"></i></button>' +
                '</div></td></tr>'
            );
        },

        appendActivityRow: function (action) {
            var $tbody = $('.students-tab-panel[data-students-panel="activities"] tbody');
            $tbody.find('.student-detail__empty').closest('tr').remove();
            var now = new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
            $tbody.append(
                '<tr class="school-table__row"><td>' + action + '</td><td>' + this.adminName + '</td><td>' + now + '</td></tr>'
            );
        }
    };

    $(document).ready(function () {
        page.init();
    });

})(jQuery);
