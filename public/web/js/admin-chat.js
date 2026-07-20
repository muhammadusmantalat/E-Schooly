(function ($) {
    'use strict';

    $('#chatSearch').on('input', function () {
        var q = ($(this).val() || '').toLowerCase().trim();
        $('.chat-contact').each(function () {
            var name = String($(this).data('chat-name')).toLowerCase();
            $(this).toggle(!q || name.indexOf(q) !== -1);
        });
    });

    $('.chat-contact').on('click', function () {
        $('.chat-contact').removeClass('is-active');
        $(this).addClass('is-active');
        $('#chatActiveName').text($(this).data('chat-name'));
        $('#chatActivePhone').text($(this).data('chat-phone'));
    });
})(jQuery);
