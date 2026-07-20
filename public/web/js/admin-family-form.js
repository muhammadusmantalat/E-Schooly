/**
 * eSchooly — Add Family form (preview)
 */
(function ($) {
    'use strict';

    var msgs = window.familyFormMessages || {};

    function toast(title, message) {
        var $c = $('#familyToastContainer');
        if (!$c.length) $c = $('<div class="toast-container" id="familyToastContainer"></div>').appendTo('body');
        var $t = $('<div class="toast toast--success"><i class="fa-solid fa-circle-check toast__icon"></i><div class="toast__content"><div class="toast__title"></div><div class="toast__message"></div></div></div>');
        $t.find('.toast__title').text(title);
        $t.find('.toast__message').text(message || '');
        $c.append($t);
        setTimeout(function () { $t.fadeOut(300, function () { $(this).remove(); }); }, 4000);
    }

    $('#familyPhotoInput').on('change', function () {
        var file = this.files && this.files[0];
        if (!file) return;
        var reader = new FileReader();
        reader.onload = function (e) {
            $('#familyPhotoPreview').attr('src', e.target.result).prop('hidden', false);
            $('#familyPhotoPlaceholder').hide();
        };
        reader.readAsDataURL(file);
    });

    $('#familyFormSubmit').on('click', function () {
        toast('Family', msgs.saved || 'Family added (preview).');
    });
})(jQuery);
