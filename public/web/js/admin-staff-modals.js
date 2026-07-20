/**
 * eSchooly — Staff detail modals (preview)
 */
(function ($) {
    'use strict';

    var msgs = window.staffModalMessages || {};
    var currency = $('#staffDetailPage').data('currency') || 'AFN';

    function toast(title, message) {
        var $c = $('#staffDetailToastContainer');
        if (!$c.length) $c = $('<div class="toast-container" id="staffDetailToastContainer"></div>').appendTo('body');
        var $t = $('<div class="toast toast--success"><i class="fa-solid fa-circle-check toast__icon"></i><div class="toast__content"><div class="toast__title"></div><div class="toast__message"></div></div></div>');
        $t.find('.toast__title').text(title);
        $t.find('.toast__message').text(message || '');
        $c.append($t);
        setTimeout(function () { $t.fadeOut(300, function () { $(this).remove(); }); }, 4000);
    }

    function closeModal(id) {
        var el = document.getElementById(id);
        if (el && window.bootstrap) bootstrap.Modal.getOrCreateInstance(el).hide();
    }

    function appendTransaction(amount, reason, type) {
        var $tbody = $('#staffTransactionsTable tbody');
        var row = '<tr><td>eSchool</td><td><span class="staff-detail__amount staff-detail__amount--success">' +
            amount + ' ' + currency + '</span></td><td>' + reason + '</td><td>' + type + '</td><td>No Document</td></tr>';
        $tbody.prepend(row);
    }

    $('[data-staff-detail-tab]').on('click', function () {
        var tab = $(this).data('staff-detail-tab');
        $('[data-staff-detail-tab]').removeClass('is-active');
        $(this).addClass('is-active');
        $('[data-staff-detail-panel]').addClass('d-none');
        $('[data-staff-detail-panel="' + tab + '"]').removeClass('d-none');
    });

    $('#giveMoneyConfirm').on('click', function () {
        var amount = parseFloat($('#giveAmount').val()) || 0;
        if (!amount) { $('#giveAmount').focus(); return; }
        var reason = $('#giveReason').val() || 'Payment';
        appendTransaction(amount, reason, 'Transaction');
        closeModal('giveMoneyModal');
        $('#giveAmount, #giveReason, #giveAttachment').val('');
        toast('Payment', msgs.paymentRecorded || 'Payment recorded.');
    });

    $('#takeMoneyConfirm').on('click', function () {
        var amount = parseFloat($('#takeAmount').val()) || 0;
        if (!amount) { $('#takeAmount').focus(); return; }
        var reason = $('#takeReason').val() || 'Withdrawal';
        appendTransaction('-' + amount, reason, 'Withdrawal');
        closeModal('takeMoneyModal');
        $('#takeAmount, #takeReason').val('');
        toast('Withdrawal', msgs.paymentRecorded || 'Recorded.');
    });

    $('#terminateStaffConfirm').on('click', function () {
        closeModal('terminateStaffModal');
        toast('Staff', msgs.saved || 'Saved (preview).');
    });
})(jQuery);
