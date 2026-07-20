(function ($) {
    'use strict';
    var msgs = window.libraryMessages || {};

    $('#librarySearch').on('input', function () {
        var q = ($(this).val() || '').toLowerCase().trim();
        $('#libraryTable tbody tr').each(function () {
            $(this).toggle(!q || String($(this).data('search')).indexOf(q) !== -1);
        });
    });

    $('.library-access-tab').on('click', function () {
        $('.library-access-tab').removeClass('is-active');
        $(this).addClass('is-active');
    });

    $('#uploadResourceBtn').on('click', function () {
        var title = $('#resourceTitle').val().trim() || 'New Resource';
        var $t = $('<div class="toast toast--success"><i class="fa-solid fa-circle-check toast__icon"></i><div class="toast__content"><div class="toast__title">Library</div><div class="toast__message"></div></div></div>');
        $t.find('.toast__message').text(msgs.saved || 'Uploaded.');
        $('#libraryToastContainer').append($t);
        setTimeout(function () { $t.fadeOut(300, function () { $(this).remove(); }); }, 4000);
    });
})(jQuery);
