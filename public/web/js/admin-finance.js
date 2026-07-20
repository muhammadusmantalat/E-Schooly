(function ($) {
    'use strict';

    $('[data-finance-tab]').on('click', function () {
        var tab = $(this).data('finance-tab');
        $('[data-finance-tab]').removeClass('is-active');
        $(this).addClass('is-active');
        $('[data-finance-panel]').addClass('d-none');
        $('[data-finance-panel="' + tab + '"]').removeClass('d-none');
    });
})(jQuery);
