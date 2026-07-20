(function ($) {
    'use strict';

    var messages = window.transportMessages || { saved: 'Saved (preview mode).' };

    function showToast(text) {
        var $container = $('#transportToastContainer');
        if (!$container.length) return;
        var id = 'transportToast' + Date.now();
        $container.append(
            '<div id="' + id + '" class="toast align-items-center text-bg-dark border-0" role="alert">' +
            '<div class="d-flex"><div class="toast-body">' + text + '</div>' +
            '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>'
        );
        var toast = bootstrap.Toast.getOrCreateInstance(document.getElementById(id));
        toast.show();
    }

    $('[data-transport-save]').on('click', function (e) {
        e.preventDefault();
        showToast(messages.saved);
    });

    $('[data-transport-upload]').on('click', function () {
        $(this).find('input[type="file"]').trigger('click');
    });

    $(document).on('click', '[data-add-point]', function () {
        var $table = $('#destinationPointsTable');
        var $row = $table.find('.transport-points-table__row').first().clone();
        $row.find('input').val('');
        $table.append($row);
    });

    $(document).on('click', '[data-remove-point]', function () {
        var $table = $('#destinationPointsTable');
        if ($table.find('.transport-points-table__row').length > 1) {
            $(this).closest('.transport-points-table__row').remove();
        }
    });

    $('[data-track-refresh]').on('click', function () {
        var now = new Date();
        var time = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        $('#trackingLastUpdated').text(time);
        showToast(messages.refreshed || 'Tracking refreshed.');
    });

    $('[data-transport-delete]').on('click', function () {
        if (window.confirm(messages.confirm_delete || 'Delete this record?')) {
            $(this).closest('tr').fadeOut(200, function () { $(this).remove(); });
        }
    });
})(jQuery);
