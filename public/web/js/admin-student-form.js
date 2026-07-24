/**
 * Student form — photo/docs preview only (normal form submit, no AJAX)
 */
(function ($) {
    'use strict';

    var StudentForm = {
        docIndex: 1,

        init: function () {
            if (!$('#studentForm').length) return;
            this.photoPreview();
            this.documents();
        },

        photoPreview: function () {
            var $input = $('#photoInput');
            var $preview = $('#photoPreview');
            var $wrap = $('.student-form__photo');
            var $placeholder = $('#photoPlaceholder');

            $input.on('change', function () {
                var file = this.files && this.files[0];
                if (!file) return;

                if (!file.type.match(/^image\//)) {
                    if (window.showAppToast) {
                        window.showAppToast('danger', 'Error', 'Please select a valid image file.');
                    }
                    $input.val('');
                    return;
                }

                var reader = new FileReader();
                reader.onload = function (e) {
                    $preview.attr('src', e.target.result).prop('hidden', false);
                    $placeholder.prop('hidden', true);
                    $wrap.addClass('has-preview');
                };
                reader.readAsDataURL(file);
            });
        },

        documents: function () {
            var self = this;

            $('#addDocumentRow').on('click', function () {
                var index = self.docIndex++;
                var html =
                    '<div class="student-form__doc-row" data-doc-row>' +
                    '<div class="mb-2">' +
                    '<label class="form-label">Document Name</label>' +
                    '<input type="text" name="documents[' + index + '][name]" class="form-control" placeholder="Document Name">' +
                    '</div>' +
                    '<div class="student-form__doc-upload">' +
                    '<input type="file" name="documents[' + index + '][file]" id="docFile' + index + '" class="student-form__doc-input" accept=".pdf,.jpeg,.jpg,.png,.doc,.docx">' +
                    '<label for="docFile' + index + '" class="student-form__doc-label">' +
                    '<i class="fa-regular fa-file"></i><span>Upload Document (Optional)</span></label>' +
                    '<button type="button" class="student-form__doc-remove" data-remove-doc aria-label="Remove">' +
                    '<i class="fa-solid fa-xmark"></i></button></div></div>';

                $('#documentRows').append(html);
            });

            $(document).on('change', '.student-form__doc-input', function () {
                var $label = $(this).siblings('.student-form__doc-label');
                var file = this.files && this.files[0];
                if (file) {
                    $label.addClass('has-file').find('span').text(file.name);
                    $(this).closest('.student-form__doc-upload').find('[data-remove-doc]').prop('hidden', false);
                }
            });

            $(document).on('click', '[data-remove-doc]', function () {
                var $row = $(this).closest('[data-doc-row]');
                if ($('#documentRows [data-doc-row]').length <= 1) {
                    $row.find('input[type="text"]').val('');
                    $row.find('input[type="file"]').val('');
                    $row.find('.student-form__doc-label').removeClass('has-file').find('span').text('Upload Document (Optional)');
                    $(this).prop('hidden', true);
                    return;
                }
                $row.remove();
            });
        }
    };

    $(function () {
        StudentForm.init();
    });
})(jQuery);
