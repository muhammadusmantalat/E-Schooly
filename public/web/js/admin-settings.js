(function ($) {
    'use strict';
    var msgs = window.settingsMessages || {};
    $('[data-settings-card]').on('click', function () {
        var $t = $('<div class="toast toast--success"><i class="fa-solid fa-circle-check toast__icon"></i><div class="toast__content"><div class="toast__title">Settings</div><div class="toast__message"></div></div></div>');
        $t.find('.toast__message').text(msgs.opened || 'Opened (preview).');
        $('#settingsToastContainer').append($t);
        setTimeout(function () { $t.fadeOut(300, function () { $(this).remove(); }); }, 4000);
    });
})(jQuery);
