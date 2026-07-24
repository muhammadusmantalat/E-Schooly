/**
 * Staff form — photo preview only (normal form submit, no AJAX)
 */
(function ($) {
    'use strict';

    $('#staffPhotoInput').on('change', function () {
        var file = this.files && this.files[0];
        if (!file) return;

        if (!file.type.match(/^image\//)) {
            if (window.showAppToast) {
                window.showAppToast('danger', 'Error', 'Please select a valid image file.');
            }
            $(this).val('');
            return;
        }

        var reader = new FileReader();
        reader.onload = function (e) {
            $('#staffPhotoPreview').attr('src', e.target.result).prop('hidden', false);
            $('#staffPhotoPlaceholder').prop('hidden', true);
            $('.student-form__photo').addClass('has-preview');
        };
        reader.readAsDataURL(file);
    });
})(jQuery);
