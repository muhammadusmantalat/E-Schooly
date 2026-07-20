(function ($) {
    'use strict';

    var messages = window.examsMessages || { saved: 'Saved (preview mode).' };

    function showToast(text) {
        var $container = $('#examsToastContainer');
        if (!$container.length) return;
        var id = 'examsToast' + Date.now();
        $container.append(
            '<div id="' + id + '" class="toast align-items-center text-bg-dark border-0" role="alert">' +
            '<div class="d-flex"><div class="toast-body">' + text + '</div>' +
            '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>'
        );
        var toast = bootstrap.Toast.getOrCreateInstance(document.getElementById(id));
        toast.show();
    }

    $('[data-exams-save]').on('click', function (e) {
        e.preventDefault();
        showToast(messages.saved);
    });

    $('[data-exams-upload]').on('click', function () {
        $(this).find('input[type="file"]').trigger('click');
    });

    $('[data-exams-import]').on('click', function (e) {
        e.preventDefault();
        showToast(messages.imported || messages.saved);
    });

    $('[data-exams-generate]').on('click', function (e) {
        e.preventDefault();
        showToast(messages.generated || messages.saved);
    });

    $('[data-exams-delete]').on('click', function () {
        if (window.confirm(messages.confirm_delete || 'Delete this record?')) {
            $(this).closest('tr').fadeOut(200, function () { $(this).remove(); });
        }
    });
})(jQuery);
