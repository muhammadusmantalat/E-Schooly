/**
 * Global delete confirmation modal
 * Usage: [data-delete-confirm] data-delete-url="..." data-delete-message="..."
 */
(function ($, window) {
    'use strict';

    var $modal = $('#globalDeleteConfirmModal');
    var $form = $('#globalDeleteConfirmForm');
    var $message = $('#globalDeleteConfirmMessage');
    var pendingUrl = null;
    var defaultTitle = $('#globalDeleteConfirmLabel').text() || 'Confirmation';

    if (!$modal.length || !$form.length) return;

    function openConfirm(url, message) {
        pendingUrl = url;
        $message.text(message || 'Are you sure you want to delete this record?');
        $('#globalDeleteConfirmLabel').text(defaultTitle);
        $form.attr('action', url);
        bootstrap.Modal.getOrCreateInstance($modal[0]).show();
    }

    $(document).on('click', '[data-delete-confirm]', function (e) {
        e.preventDefault();
        var $el = $(this);
        var url = $el.attr('data-delete-url') || $el.attr('href');
        if (!url) return;
        openConfirm(url, $el.attr('data-delete-message'));
    });

    $('#globalDeleteConfirmBtn').on('click', function () {
        if (!pendingUrl) return;
        $form.attr('action', pendingUrl);
        var modal = bootstrap.Modal.getInstance($modal[0]);
        if (modal) modal.hide();
        $form.trigger('submit');
    });
})(window.jQuery, window);
