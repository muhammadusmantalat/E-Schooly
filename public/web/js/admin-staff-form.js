/**
 * eSchooly — Add Staff form (preview)
 */
(function ($) {
    'use strict';

    var msgs = window.staffFormMessages || {};

    function toast(title, message) {
        var $c = $('#staffToastContainer');
        if (!$c.length) $c = $('<div class="toast-container" id="staffToastContainer"></div>').appendTo('body');
        var $t = $('<div class="toast toast--success"><i class="fa-solid fa-circle-check toast__icon"></i><div class="toast__content"><div class="toast__title"></div><div class="toast__message"></div></div></div>');
        $t.find('.toast__title').text(title);
        $t.find('.toast__message').text(message || '');
        $c.append($t);
        setTimeout(function () { $t.fadeOut(300, function () { $(this).remove(); }); }, 4000);
    }

    $('#staffPhotoInput').on('change', function () {
        var file = this.files && this.files[0];
        if (!file) return;
        var reader = new FileReader();
        reader.onload = function (e) {
            $('#staffPhotoPreview').attr('src', e.target.result).prop('hidden', false);
            $('#staffPhotoPlaceholder').hide();
        };
        reader.readAsDataURL(file);
    });

    $('#staffFormSubmit').on('click', function () {
        toast('Staff', msgs.saved || 'Saved (preview).');
    });
})(jQuery);
