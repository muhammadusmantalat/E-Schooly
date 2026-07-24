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

    function formatAmount(value) {
        var n = Number(value) || 0;
        return n.toLocaleString(undefined, { maximumFractionDigits: 0 });
    }

    function initYearlyCharts() {
        $('[data-ledger-chart]').each(function () {
            var $chart = $(this);
            var currency = $chart.data('currency') || '';
            var $tooltip = $chart.find('.ledger-dot-chart__tooltip');

            // Stagger point animation delays from DB point count
            $chart.find('.ledger-dot-chart__point').each(function (i) {
                this.style.transitionDelay = (0.12 + (i * 0.07)) + 's';
            });

            requestAnimationFrame(function () {
                $chart.addClass('is-drawn');
            });

            $chart.on('mouseenter', '.ledger-dot-chart__point', function (e) {
                var el = e.currentTarget;
                var label = el.getAttribute('data-label') || '';
                var value = el.getAttribute('data-value') || '0';
                var svg = el.ownerSVGElement;
                if (!svg) return;

                var rect = el.getBoundingClientRect();
                var host = $chart[0].getBoundingClientRect();
                $tooltip
                    .text(label + ': ' + formatAmount(value) + (currency ? ' ' + currency : ''))
                    .prop('hidden', false)
                    .css({
                        left: (rect.left - host.left + rect.width / 2) + 'px',
                        top: (rect.top - host.top) + 'px'
                    });
            });

            $chart.on('mouseleave', '.ledger-dot-chart__point', function () {
                $tooltip.prop('hidden', true);
            });
        });
    }

    // Keep year selects in sync when either changes
    $('.ledger-year-select').on('change', function () {
        var year = $(this).val();
        $('.ledger-year-select').not(this).val(year);
    });

    if (window.ledgerFlash) {
        toast('Ledger', window.ledgerFlash);
    }

    $(document).on('click', '[data-ledger-view]', function () {
        var $btn = $(this);
        var $modal = $('#viewLedgerModal');
        $modal.find('[data-field="date"]').text($btn.data('date') || '—');
        $modal.find('[data-field="amount"]').text($btn.data('amount') || '—');
        $modal.find('[data-field="created_by"]').text($btn.data('created-by') || '—');
        $modal.find('[data-field="payment_type"]').text($btn.data('payment-type') || '—');
        $modal.find('[data-field="type"]').text($btn.data('type') || '—');
        $modal.find('[data-field="reason"]').text($btn.data('reason') || '—');
        $modal.find('[data-field="document"]').text($btn.data('document') || '—');
        $modal.find('[data-field="note"]').text($btn.data('note') || '—');
        bootstrap.Modal.getOrCreateInstance($modal[0]).show();
    });

    $(document).on('click', '[data-ledger-edit]', function () {
        var $btn = $(this);
        var $form = $('#editLedgerForm');
        $form.attr('action', $btn.data('update-url'));
        $('#editLedgerType').val($btn.data('type') || 'incoming');
        $('#editLedgerAmount').val($btn.data('amount') || '');
        $('#editLedgerReason').val($btn.data('reason') || '');
        $('#editLedgerPayment').val($btn.data('payment-type') || 'cash');
        $('#editLedgerNote').val($btn.data('note') || '');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('editLedgerModal')).show();
    });

    initYearlyCharts();
})(jQuery);
