/**
 * Staff detail — tabs only (modals use normal form submit)
 */
(function ($) {
    'use strict';

    if (!$('#staffDetailPage').length) return;

    $('[data-staff-detail-tab]').on('click', function () {
        var tab = $(this).data('staff-detail-tab');
        $('[data-staff-detail-tab]').removeClass('is-active');
        $(this).addClass('is-active');
        $('[data-staff-detail-panel]').addClass('d-none');
        $('[data-staff-detail-panel="' + tab + '"]').removeClass('d-none');
    });
})(jQuery);
