(function ($) {
    'use strict';

    if (!$('body.teacher-panel').length) return;

    var MSG = window.teacherMessages || {};

    function showToast(message, title) {
        var $container = $('#teacherToastContainer');
        if (!$container.length) {
            $container = $('<div class="toast-container" id="teacherToastContainer" aria-live="polite"></div>');
            $('body').append($container);
        }
        var $t = $('<div class="toast toast--success"><i class="fa-solid fa-circle-check toast__icon"></i><div class="toast__content"><div class="toast__title"></div><div class="toast__message"></div></div></div>');
        $t.find('.toast__title').text(title || MSG.title || 'Teacher');
        $t.find('.toast__message').text(message);
        $container.append($t);
        setTimeout(function () { $t.fadeOut(300, function () { $(this).remove(); }); }, 3500);
    }

    function initHeaderDropdowns() {
        document.querySelectorAll('.app-header--dashboard [data-bs-toggle="dropdown"]').forEach(function (el) {
            if (bootstrap.Dropdown.getInstance(el)) return;
            new bootstrap.Dropdown(el, { popperConfig: { strategy: 'fixed' } });
        });
    }

    $(document).on('click', '.teacher-subnav__link', function (e) {
        var href = $(this).attr('href');
        if (!href || href === '#') {
            e.preventDefault();
            $(this).addClass('is-active').siblings('.teacher-subnav__link').removeClass('is-active');
            showToast(MSG.tabSwitched || 'Tab switched (preview mode).');
        }
    });

    $(document).on('click', '.teacher-module-page .btn:has(.fa-download), .teacher-module-page .btn:has(.fa-file-export)', function (e) {
        if ($(this).closest('form').length || $(this).attr('href')) return;
        e.preventDefault();
        showToast(MSG.exported || 'Export started (preview mode).');
    });

    $(document).on('click', '.teacher-module-page .btn:has(.fa-filter)', function (e) {
        if ($(this).closest('form').length) return;
        e.preventDefault();
        showToast(MSG.filtered || 'Filters applied (preview mode).');
    });

    $(document).on('click', '.teacher-module-page .btn-outline-danger, .teacher-module-page .btn:has(.fa-trash)', function (e) {
        if ($(this).closest('form').length || $(this).data('diary-publish') !== undefined || $(this).is('[data-teacher-delete]')) return;
        e.preventDefault();
        showToast(MSG.deleted || 'Item removed (preview mode).');
    });

    $(document).on('click', '.teacher-module-page .btn:has(.fa-ellipsis-vertical)', function (e) {
        e.preventDefault();
        showToast(MSG.actionMenu || 'More actions coming soon (preview mode).');
    });

    $(document).on('click', '.dash-header__icon[title]:not([data-bs-toggle])', function () {
        showToast(MSG.country || 'Country settings (preview mode).');
    });

    $(document).on('click', '.app-header--dashboard .dropdown-item:not(.dropdown-item-text)', function () {
        var $item = $(this);
        if ($item.is('span') || $item.attr('href') || $item.closest('form').length) return;
        showToast(MSG.saved || 'Updated (preview mode).');
    });

    $(document).on('click', '#resultDetailModal .btn-dark', function () {
        window.location.href = '/teacher/result/create';
    });

    $(document).on('click', '#resultDetailModal .btn-danger', function () {
        showToast(MSG.pdfDownload || MSG.exported || 'PDF download started (preview mode).');
    });

    $(document).on('click', '.teacher-module-page .btn-outline-secondary.btn-sm', function () {
        var text = ($(this).text() || '').toLowerCase();
        if (text.indexOf('prev') !== -1 || text.indexOf('next') !== -1) {
            showToast(MSG.pagination || 'Pagination (preview mode).');
        }
    });

    $(document).on('click', 'a[href="#"]', function (e) {
        if ($(this).hasClass('teacher-subnav__link') || $(this).hasClass('teacher-session-filter') || $(this).hasClass('teacher-quick-action')) {
            e.preventDefault();
            if ($(this).hasClass('teacher-quick-action')) {
                showToast(MSG.saved || 'Action completed (preview mode).');
            }
        }
    });

    $(function () {
        initHeaderDropdowns();
    });
})(jQuery);
