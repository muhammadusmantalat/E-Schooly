(function ($) {
    'use strict';

    var msgs = window.settingsPageMessages || {};

    function showToast(message, title) {
        var $container = $('#settingsToastContainer');
        if (!$container.length) return;

        var $toast = $('<div class="toast toast--success"><i class="fa-solid fa-circle-check toast__icon"></i><div class="toast__content"><div class="toast__title"></div><div class="toast__message"></div></div></div>');
        $toast.find('.toast__title').text(title || 'Settings');
        $toast.find('.toast__message').text(message);
        $container.append($toast);
        setTimeout(function () {
            $toast.fadeOut(300, function () { $(this).remove(); });
        }, 4000);
    }

    function animateCounters() {
        $('[data-counter]').each(function () {
            var $el = $(this);
            var target = parseInt($el.data('counter'), 10) || 0;
            if (target === 0) {
                $el.text('0');
                return;
            }
            var current = 0;
            var step = Math.max(1, Math.ceil(target / 30));
            var timer = setInterval(function () {
                current += step;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                $el.text(current);
            }, 30);
        });
    }

    $('[data-settings-save]').on('click', function () {
        // Forms now submit to the server; keep for any leftover preview buttons.
    });

    $('#resetGrades').on('click', function () {
        var defaults = { 'A+': 90, 'A': 80, 'B': 70, 'C': 60, 'D': 50, 'F': 0 };
        $('#gradeRulesBody tr').each(function () {
            var grade = $(this).find('td:first strong').text().trim();
            if (defaults[grade] !== undefined) {
                $(this).find('.grade-min-input').val(defaults[grade]);
            }
        });
    });

    $('#editSessionModal').on('show.bs.modal', function (e) {
        var btn = $(e.relatedTarget);
        if (!btn.length) return;
        $('#editSessionForm').attr('action', btn.data('action'));
        $('#edit_session_title').val(btn.data('title') || '');
        $('#edit_session_start').val(btn.data('start') || '');
        $('#edit_session_end').val(btn.data('end') || '');
    });

    $('#confirmPromoteBtn').on('click', function () {
        var confirmModal = bootstrap.Modal.getInstance(document.getElementById('confirmPromotionModal'));
        if (confirmModal) confirmModal.hide();

        setTimeout(function () {
            var completeModal = new bootstrap.Modal(document.getElementById('promotionCompleteModal'));
            completeModal.show();
        }, 350);
    });

    $('#sessionsSearch, #sessionsStatusFilter').on('input change', function () {
        var query = ($('#sessionsSearch').val() || '').toLowerCase();
        var statusFilter = $('#sessionsStatusFilter').val();

        $('#sessionsTable tbody tr').each(function () {
            var $row = $(this);
            var text = $row.text().toLowerCase();
            var matchQuery = !query || text.indexOf(query) !== -1;
            var matchStatus = !statusFilter || $row.data('status') === statusFilter;
            $row.toggle(matchQuery && matchStatus);
        });
    });

    $('#subAdminsSearch').on('input', function () {
        var query = ($(this).val() || '').toLowerCase();
        $('#subAdminsTable tbody tr').each(function () {
            var text = $(this).text().toLowerCase();
            $(this).toggle(!query || text.indexOf(query) !== -1);
        });
    });

    $(document).on('click', '[data-student-pass]', function () {
        var $row = $(this).closest('tr');
        $row.attr('data-status', 'pass');
        $row.find('[data-student-pass]').addClass('is-active');
        $row.find('[data-student-fail]').removeClass('is-active');
    });

    $(document).on('click', '[data-student-fail]', function () {
        var $row = $(this).closest('tr');
        $row.attr('data-status', 'fail');
        $row.find('[data-student-fail]').addClass('is-active');
        $row.find('[data-student-pass]').removeClass('is-active');
    });

    $('#markAllPass').on('click', function () {
        $('#sessionStudentsTable tbody tr').each(function () {
            $(this).attr('data-status', 'pass');
            $(this).find('[data-student-pass]').addClass('is-active');
            $(this).find('[data-student-fail]').removeClass('is-active');
        });
    });

    $('#markAllFail').on('click', function () {
        $('#sessionStudentsTable tbody tr').each(function () {
            $(this).attr('data-status', 'fail');
            $(this).find('[data-student-fail]').addClass('is-active');
            $(this).find('[data-student-pass]').removeClass('is-active');
        });
    });

    $('#photoUploadTrigger').on('click', function () {
        $('#subAdminPhoto').trigger('click');
    });

    $(document).on('change', '.perm-full', function () {
        var $row = $(this).closest('tr');
        var checked = $(this).is(':checked');
        $row.find('input[type="checkbox"]').not(this).prop('checked', checked);
    });

    $(function () {
        animateCounters();
    });
})(jQuery);
