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
        var $btn = $(this);
        var $row = $btn.closest('tr');
        var status = $btn.data('att-status');
        $row.find('.teacher-att-btn').removeClass('is-active');
        $btn.addClass('is-active');
        $row.find('[data-att-input]').val(status);
        $row.find('[data-att-status-label]').text(status.charAt(0).toUpperCase() + status.slice(1));
    });

    $('#markAllPresent').on('click', function () {
        $('#teacherAttendanceTable tbody tr').each(function () {
            var $row = $(this);
            if (!$row.data('student-id')) return;
            $row.find('.teacher-att-btn').removeClass('is-active');
            $row.find('.teacher-att-btn--present').addClass('is-active');
            $row.find('[data-att-input]').val('present');
            $row.find('[data-att-status-label]').text('Present');
        });
        showToast(window.teacherMessages?.markedAll || 'Marked all as present. Click Save to persist.');
    });

    $('[data-teacher-save]').on('click', function (e) {
        var $form = $(this).closest('form');
        if ($form.length) {
            return; // real form submit buttons should not be intercepted
        }
        e.preventDefault();
        showToast(window.teacherMessages?.saved || 'Saved successfully (preview).');
    });

    // Session list cards (online classes)
    $('.teacher-session-filter').on('click', function () {
        $('.teacher-session-filter').removeClass('is-active');
        $(this).addClass('is-active');
        var filter = $(this).data('session-filter');
        $('.teacher-session-card, .teacher-session-item').each(function () {
            if (filter === 'all') {
                $(this).show();
                return;
            }
            var status = $(this).data('session-status');
            var show = filter === status || (filter === 'upcoming' && (status === 'tomorrow' || status === 'scheduled'));
            $(this).toggle(show);
        });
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

    $('.teacher-id-toggle__btn').on('click', function () {
        var side = $(this).data('id-side');
        $('.teacher-id-toggle__btn').removeClass('is-active');
        $(this).addClass('is-active');
        if (side === 'back') {
            $('#teacherIdFront').addClass('d-none');
            $('#teacherIdBack').removeClass('d-none');
        } else {
            $('#teacherIdBack').addClass('d-none');
            $('#teacherIdFront').removeClass('d-none');
        }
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

    function filterDiarySections($classSelect) {
        var classId = String($classSelect.val() || '');
        var target = $classSelect.data('section-target');
        var $section = target ? $(target) : $classSelect.closest('form').find('[data-diary-section-select]');
        if (!$section.length) return;
        $section.find('option[data-class-id]').each(function () {
            var match = !classId || String($(this).data('class-id')) === classId;
            $(this).prop('disabled', !match).toggle(match);
        });
        var selected = $section.find('option:selected');
        if (selected.data('class-id') && String(selected.data('class-id')) !== classId) {
            $section.val('');
        }
    }

    $(document).on('change', '[data-diary-class-select]', function () {
        filterDiarySections($(this));
    });
    $('[data-diary-class-select]').each(function () {
        filterDiarySections($(this));
    });

    $('#diaryFilterClass').on('change', function () {
        var classId = String($(this).val() || '');
        $('#diaryFilterSection option[data-class-id]').each(function () {
            var match = !classId || String($(this).data('class-id')) === classId;
            $(this).prop('disabled', !match).toggle(match);
        });
        var selected = $('#diaryFilterSection option:selected');
        if (selected.data('class-id') && String(selected.data('class-id')) !== classId) {
            $('#diaryFilterSection').val('');
        }
    }).trigger('change');

    $('#diaryStudentSearch').on('input', function () {
        var q = ($(this).val() || '').toLowerCase();
        $('#diaryStudentsTable tbody tr').each(function () {
            $(this).toggle(!q || $(this).text().toLowerCase().indexOf(q) !== -1);
        });
    });

    $('[data-diary-publish]').on('click', function () {
        var $form = $(this).closest('form');
        if ($form.length) {
            return;
        }
        var $assign = $('#assignDiaryForm');
        if ($assign.length) {
            $assign.trigger('submit');
        }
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

    $('#libraryMaterialsSearch').on('input', filterLibraryMaterials);
    $(document).on('click', '.teacher-library-tab[data-materials-tab]', function () {
        $('.teacher-library-tab[data-materials-tab]').removeClass('is-active');
        $(this).addClass('is-active');
        filterLibraryMaterials();
    });

    function filterLibraryMaterials() {
        var q = ($('#libraryMaterialsSearch').val() || '').toLowerCase().trim();
        var tab = $('.teacher-library-tab[data-materials-tab].is-active').data('materials-tab') || 'all';
        var now = Math.floor(Date.now() / 1000);
        $('#libraryMaterialsTable tbody tr[data-materials-row]').each(function () {
            var $r = $(this);
            var searchOk = !q || String($r.data('search')).indexOf(q) !== -1;
            var rowTab = String($r.data('tab') || '');
            var created = parseInt($r.data('created'), 10) || 0;
            var tabOk = tab === 'all'
                || (tab === 'recent' ? (now - created) < (14 * 24 * 3600) : rowTab === tab);
            $r.toggle(searchOk && tabOk);
        });
    }

    $('#share_class_id').on('change', function () {
        var classId = String($(this).val() || '');
        $('[data-share-student]').each(function () {
            var rowClass = String($(this).data('class-id') || '');
            var show = !classId || rowClass === classId;
            $(this).toggle(show);
            if (!show) {
                $(this).find('input[type="checkbox"]').prop('checked', false);
            } else {
                $(this).find('input[type="checkbox"]').prop('checked', true);
            }
        });
    });

    $(document).on('click', '[data-share-resource]', function () {
        var id = $(this).data('share-resource');
        $('#share_resource_id').val(String(id));
        $('html, body').animate({ scrollTop: $('#libraryShareForm').offset().top - 80 }, 300);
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
})(jQuery);
