(function ($) {
    'use strict';

    var msgs = window.reportMessages || {};

    function filterTable($table, $search, extra) {
        var q = ($search.val() || '').toLowerCase().trim();
        $table.find('tbody tr').each(function () {
            var $r = $(this);
            var ok = !q || String($r.data('search')).indexOf(q) !== -1;
            if (extra && extra.class) {
                ok = ok && (!extra.class || String($r.data('class')) === extra.class);
            }
            $r.toggle(ok);
        });
    }

    $('#reportStudentSearch').on('input', function () {
        filterTable($('#reportStudentsTable'), $(this), { class: $('#reportClassFilter').val() || '' });
    });

    $('#reportClassFilter').on('change', function () {
        $('#reportStudentSearch').trigger('input');
    });

    $('#reportFamilySearch').on('input', function () {
        filterTable($('#reportFamiliesTable'), $(this));
    });

    function toast(msg) {
        alert(msg);
    }

    $('#downloadStudentPdf, #downloadFamilyPdf').on('click', function () {
        toast(msgs.downloaded || 'PDF download started (preview).');
    });
})(jQuery);
