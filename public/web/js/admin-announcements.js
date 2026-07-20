(function ($) {
    'use strict';

    var msgs = window.announcementMessages || {};

    $('#announcementSearch').on('input', function () {
        var q = ($(this).val() || '').toLowerCase().trim();
        $('#announcementsTable tbody tr').each(function () {
            var ok = !q || String($(this).data('search')).indexOf(q) !== -1;
            $(this).toggle(ok);
        });
    });

    $('#sendAnnouncementConfirm').on('click', function () {
        var title = $('#announcementTitle').val().trim();
        if (!title) return $('#announcementTitle').focus();
        var el = document.getElementById('sendAnnouncementModal');
        if (el && window.bootstrap) bootstrap.Modal.getOrCreateInstance(el).hide();
        var row = '<tr data-search="' + title.toLowerCase() + '"><td><input type="checkbox" class="form-check-input"></td>' +
            '<td class="fw-semibold">' + title + '</td><td>' + ($('#announcementType').val() || 'General') + '</td>' +
            '<td><span class="announcement-platform-badge announcement-platform-badge--app">App (0/0)</span></td>' +
            '<td class="text-truncate" style="max-width:220px">' + ($('#announcementDesc').val() || '') + '</td>' +
            '<td>' + new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) + '</td>' +
            '<td class="text-end"><button type="button" class="students-table__action"><i class="fa-solid fa-ellipsis-vertical"></i></button></td></tr>';
        $('#announcementsTable tbody').prepend(row);
        $('#announcementTitle, #announcementType, #announcementDesc').val('');
        var $c = $('#announcementToastContainer');
        var $t = $('<div class="toast toast--success"><i class="fa-solid fa-circle-check toast__icon"></i><div class="toast__content"><div class="toast__title">Announcement</div><div class="toast__message"></div></div></div>');
        $t.find('.toast__message').text(msgs.sent || 'Sent.');
        $c.append($t);
        setTimeout(function () { $t.fadeOut(300, function () { $(this).remove(); }); }, 4000);
    });
})(jQuery);
