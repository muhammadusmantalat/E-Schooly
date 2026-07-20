(function ($) {
    'use strict';

    function showToast(message) {
        var $container = $('#teacherToastContainer');
        if (!$container.length) return;
        var $t = $('<div class="toast toast--success"><i class="fa-solid fa-circle-check toast__icon"></i><div class="toast__content"><div class="toast__title"></div><div class="toast__message"></div></div></div>');
        $t.find('.toast__title').text((window.teacherMessages && window.teacherMessages.title) || 'Teacher');
        $t.find('.toast__message').text(message);
        $container.append($t);
        setTimeout(function () { $t.fadeOut(300, function () { $(this).remove(); }); }, 3500);
    }

    $('[data-counter]').each(function () {
        var $el = $(this);
        var target = parseInt($el.data('counter'), 10) || 0;
        if (!target) { $el.text('0'); return; }
        var current = 0;
        var step = Math.max(1, Math.ceil(target / 30));
        var timer = setInterval(function () {
            current += step;
            if (current >= target) { current = target; clearInterval(timer); }
            $el.text(current);
        }, 30);
    });

    $(document).on('click', '.teacher-att-btn', function () {
        var $row = $(this).closest('tr');
        $row.find('.teacher-att-btn').removeClass('is-active');
        $(this).addClass('is-active');
        showToast(window.teacherMessages?.saved || 'Attendance updated (preview).');
    });

    $('#markAllPresent').on('click', function () {
        showToast(window.teacherMessages?.markedAll || 'Marked all as present (preview).');
    });

    $('[data-teacher-save]').on('click', function () {
        showToast(window.teacherMessages?.saved || 'Saved successfully (preview).');
    });

    $('#teacherStudentsSearch').on('input', function () {
        var q = ($(this).val() || '').toLowerCase();
        $('#teacherStudentsTable tbody tr').each(function () {
            $(this).toggle(!q || $(this).text().toLowerCase().indexOf(q) !== -1);
        });
    });

    $('#teacherClassesSearch').on('input', function () {
        var q = ($(this).val() || '').toLowerCase();
        $('#teacherClassesTable tbody tr').each(function () {
            $(this).toggle(!q || $(this).text().toLowerCase().indexOf(q) !== -1);
        });
    });

    $('.teacher-session-filter').on('click', function () {
        $('.teacher-session-filter').removeClass('is-active');
        $(this).addClass('is-active');
        var filter = $(this).data('session-filter');
        $('.teacher-session-item').each(function () {
            if (filter === 'all') {
                $(this).show();
                return;
            }
            var status = $(this).data('session-status');
            var show = filter === status || (filter === 'upcoming' && (status === 'tomorrow' || status === 'scheduled'));
            $(this).toggle(show);
        });
    });

    $('.teacher-id-toggle__btn').on('click', function () {
        $('.teacher-id-toggle__btn').removeClass('is-active');
        $(this).addClass('is-active');
    });

    $('.teacher-share-pill').on('click', function () {
        $(this).siblings().removeClass('is-active');
        $(this).addClass('is-active');
    });

    $('#resultDetailModal').on('show.bs.modal', function (e) {
        var $btn = $(e.relatedTarget);
        var name = $btn.data('result-name') || '';
        $('#resultModalName').text(name);
        $('#resultModalInitial').text(name.charAt(0) || '?');
        $('#resultModalSubject').text($btn.data('result-subject') || '—');
        $('#resultModalMarks').text($btn.data('result-marks') || '—');
        $('#resultModalGrade').text($btn.data('result-grade') || '—');
        $('#resultModalRemarks').text($btn.data('result-remarks') || '—');
    });

    $('input[name="gradeMode"]').on('change', function () {
        var isManual = $('#gradeManual').is(':checked');
        $('#gradeManualSelect').prop('disabled', !isManual);
        $('.teacher-grade-options .form-check').first().find('select').prop('disabled', isManual);
    });

    $('.teacher-diary-row').on('click', function (e) {
        if ($(e.target).closest('button, a').length) return;
        var href = $(this).data('href');
        if (href) window.location.href = href;
    });

    $('#diaryClearFilters').on('click', function () {
        $('#diaryFilterClass, #diaryFilterSection').val('');
        $('#diaryFilterDate').val('');
    });

    $('#diaryStudentSearch').on('input', function () {
        var q = ($(this).val() || '').toLowerCase();
        $('#diaryStudentsTable tbody tr').each(function () {
            $(this).toggle(!q || $(this).text().toLowerCase().indexOf(q) !== -1);
        });
    });

    $('[data-diary-publish]').on('click', function () {
        showToast(window.teacherMessages?.diaryPublished || 'Diary published (preview mode).');
        var modal = bootstrap.Modal.getInstance(document.getElementById('assignDiaryModal'));
        if (modal) modal.hide();
    });

    $('.teacher-rich-editor__btn').on('click', function () {
        var cmd = $(this).data('cmd');
        if (cmd) document.execCommand(cmd, false, null);
    });

    $('[data-teacher-delete]').on('click', function () {
        showToast(window.teacherMessages?.deleted || 'Deleted (preview mode).');
    });

    $('[data-teacher-complete]').on('click', function () {
        showToast(window.teacherMessages?.completed || 'Marked as completed (preview mode).');
    });

    $('[data-teacher-download]').on('click', function () {
        showToast(window.teacherMessages?.downloaded || 'Download started (preview mode).');
    });

    $('[data-chapter-toggle]').on('click', function () {
        $(this).closest('.teacher-chapter-card').toggleClass('is-open');
    });

    $('.teacher-library-search-tag').on('click', function () {
        var tag = $(this).data('library-tag');
        $('.teacher-library-search-tag').removeClass('is-active');
        $(this).addClass('is-active');
        $('.teacher-library-result').each(function () {
            var itemTag = $(this).data('library-item');
            $(this).toggle(!tag || tag === 'all' || itemTag === tag);
        });
    });

    $('#libraryGlobalSearch').on('input', function () {
        var q = ($(this).val() || '').toLowerCase();
        $('.teacher-library-result').each(function () {
            $(this).toggle(!q || $(this).text().toLowerCase().indexOf(q) !== -1);
        });
    });

    $('.teacher-library-tab').on('click', function () {
        $(this).addClass('is-active').siblings().removeClass('is-active');
    });
})(jQuery);
