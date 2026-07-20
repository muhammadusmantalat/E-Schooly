(function ($) {
    'use strict';

    var msgs = window.ledgerMessages || {};
    var activeTab = 'all';

    function toast(title, msg) {
        var $c = $('#ledgerToastContainer');
        var $t = $('<div class="toast toast--success"><i class="fa-solid fa-circle-check toast__icon"></i><div class="toast__content"><div class="toast__title"></div><div class="toast__message"></div></div></div>');
        $t.find('.toast__title').text(title);
        $t.find('.toast__message').text(msg || '');
        $c.append($t);
        setTimeout(function () { $t.fadeOut(300, function () { $(this).remove(); }); }, 4000);
    }

    function closeModal(id) {
        var el = document.getElementById(id);
        if (el && window.bootstrap) bootstrap.Modal.getOrCreateInstance(el).hide();
    }

    function filterRows() {
        var q = ($('#ledgerSearch').val() || '').toLowerCase().trim();
        $('#ledgerTable tbody tr').each(function () {
            var $r = $(this);
            var tabOk = activeTab === 'all' || $r.data('ledger-type') === activeTab;
            var searchOk = !q || String($r.data('search')).indexOf(q) !== -1;
            $r.toggle(tabOk && searchOk);
        });
    }

    $('[data-ledger-tab]').on('click', function () {
        $('[data-ledger-tab]').removeClass('is-active');
        $(this).addClass('is-active');
        activeTab = $(this).data('ledger-tab');
        filterRows();
    });

    $('#ledgerSearch').on('input', filterRows);

    function appendRow(type, amount, reason) {
        var now = new Date().toLocaleString('en-GB', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
        var row = '<tr data-ledger-type="' + type + '" data-search="' + (now + ' ' + amount + ' eschool ' + reason).toLowerCase() + '">' +
            '<td>' + now + '</td><td class="fw-semibold">' + amount + ' AFN</td><td>eSchool</td>' +
            '<td><span class="ledger-payment-badge">Cash</span></td>' +
            '<td><span class="ledger-type--' + type + '">' + (type === 'incoming' ? 'Incoming' : 'Outgoing') + '</span></td>' +
            '<td>' + reason + '</td><td>No Document</td><td class="text-end"><button type="button" class="students-table__action"><i class="fa-solid fa-ellipsis-vertical"></i></button></td></tr>';
        $('#ledgerTable tbody').prepend(row);
    }

    $('#recordIncomeConfirm').on('click', function () {
        var amt = parseFloat($('#incomeAmount').val()) || 0;
        if (!amt) return $('#incomeAmount').focus();
        appendRow('incoming', amt, $('#incomeReason').val() || 'Income');
        closeModal('recordIncomeModal');
        $('#incomeAmount, #incomeReason').val('');
        toast('Ledger', msgs.saved);
    });

    $('#recordExpenseConfirm').on('click', function () {
        var amt = parseFloat($('#expenseAmount').val()) || 0;
        if (!amt) return $('#expenseAmount').focus();
        appendRow('outgoing', amt, $('#expenseReason').val() || 'Expense');
        closeModal('recordExpenseModal');
        $('#expenseAmount, #expenseReason').val('');
        toast('Ledger', msgs.saved);
    });
})(jQuery);
