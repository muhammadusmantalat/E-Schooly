(function ($) {
    'use strict';

    function filterFees() {
        var q = ($('#feesSearch').val() || '').toLowerCase().trim();
        var cls = ($('#feeClassFilter').val() || '').toLowerCase();
        $('#feesTable tbody tr').each(function () {
            var $r = $(this);
            var ok = (!q || String($r.data('search')).indexOf(q) !== -1) &&
                (!cls || String($r.data('class')).toLowerCase() === cls);
            $r.toggle(ok);
        });
    }

    $('#feesSearch, #feeClassFilter').on('input change', filterFees);

    $('#feesPrintListBtn').on('click', function (e) {
        e.preventDefault();
        var href = $('#feesTable tbody tr:visible a.students-table__action[href*="invoice/print"]').first().attr('href');
        if (href) {
            window.open(href, '_blank', 'noopener');
            return;
        }
        window.print();
    });

    var feeStatus = 'all';
    $('#feeFamiliesSearch').on('input', function () {
        var q = ($(this).val() || '').toLowerCase().trim();
        $('#feeFamiliesTable tbody tr').each(function () {
            var $r = $(this);
            var statusOk = feeStatus === 'all' || $r.data('status') === feeStatus;
            var searchOk = !q || String($r.data('search')).indexOf(q) !== -1;
            $r.toggle(statusOk && searchOk);
        });
    });

    $('[data-fee-status]').on('click', function () {
        $('[data-fee-status]').removeClass('is-active');
        $(this).addClass('is-active');
        feeStatus = $(this).data('fee-status');
        $('#feeFamiliesSearch').trigger('input');
    });
})(jQuery);
