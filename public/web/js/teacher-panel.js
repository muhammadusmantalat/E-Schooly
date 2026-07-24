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

    // Tabs with data-teacher-tab: switch panels without preview toast
    $(document).on('click', '.teacher-subnav__link[data-teacher-tab]', function (e) {
        e.preventDefault();
        var tab = $(this).data('teacher-tab');
        $(this).addClass('is-active').siblings('.teacher-subnav__link').removeClass('is-active');
        $('[data-teacher-panel]').addClass('d-none');
        $('[data-teacher-panel="' + tab + '"]').removeClass('d-none');
        if (window.history && window.history.replaceState) {
            var url = new URL(window.location.href);
            url.searchParams.set('tab', tab);
            window.history.replaceState({}, '', url.toString());
        }
    });

    $(document).on('click', '.teacher-module-page .btn:has(.fa-download), .teacher-module-page .btn:has(.fa-file-export)', function (e) {
        if ($(this).closest('form').length || $(this).attr('href') || $(this).is('[data-bs-toggle]') || $(this).data('skipPreview') !== undefined) return;
        e.preventDefault();
        showToast(MSG.exported || 'Export started (preview mode).');
    });

    $(document).on('click', '.teacher-module-page .btn:has(.fa-filter)', function (e) {
        if ($(this).closest('form').length || $(this).attr('href') || $(this).data('skipPreview') !== undefined) return;
        e.preventDefault();
        showToast(MSG.filtered || 'Filters applied (preview mode).');
    });

    $(document).on('click', '.teacher-module-page .btn-outline-danger, .teacher-module-page .btn:has(.fa-trash)', function (e) {
        if ($(this).closest('form').length || $(this).data('diary-publish') !== undefined || $(this).is('[data-teacher-delete]') || $(this).is('[data-delete-confirm]')) return;
        e.preventDefault();
        showToast(MSG.deleted || 'Item removed (preview mode).');
    });

    // Only catch inert ellipsis buttons (not Bootstrap dropdowns)
    $(document).on('click', '.teacher-module-page .btn:has(.fa-ellipsis-vertical)', function (e) {
        if ($(this).is('[data-bs-toggle="dropdown"]') || $(this).closest('.dropdown').length) {
            return;
        }
        e.preventDefault();
        showToast(MSG.actionMenu || 'More actions coming soon (preview mode).');
    });

    $(document).on('click', '.dash-header__icon[title]:not([data-bs-toggle])', function () {
        showToast(MSG.country || 'Country settings (preview mode).');
    });

    $(function () {
        initHeaderDropdowns();
        var tab = new URLSearchParams(window.location.search).get('tab');
        if (tab) {
            $('.teacher-subnav__link[data-teacher-tab="' + tab + '"]').trigger('click');
        }
    });
})(jQuery);
