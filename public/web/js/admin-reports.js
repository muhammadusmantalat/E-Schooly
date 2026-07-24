(function ($) {
    'use strict';

    function filterStudentRows() {
        var q = ($('#reportStudentSearch').val() || '').toLowerCase().trim();
        var cls = ($('#reportClassFilter').val() || '').toLowerCase();
        var section = ($('#reportSectionFilter').val() || '').toLowerCase();
        $('#reportStudentsTable tbody tr').each(function () {
            var $r = $(this);
            if (! $r.data('search')) {
                return;
            }
            var ok = (!q || String($r.data('search')).indexOf(q) !== -1)
                && (!cls || String($r.data('class')).toLowerCase() === cls)
                && (!section || String($r.data('section')).toLowerCase() === section);
            $r.toggle(ok);
        });
    }

    $('#reportStudentSearch').on('input', filterStudentRows);
    $('#reportClassFilter, #reportSectionFilter').on('change', filterStudentRows);

    $('#reportFamilySearch').on('input', function () {
        var q = ($(this).val() || '').toLowerCase().trim();
        $('#reportFamiliesTable tbody tr').each(function () {
            var $r = $(this);
            if (! $r.data('search')) {
                return;
            }
            $r.toggle(!q || String($r.data('search')).indexOf(q) !== -1);
        });
    });

    // Keep download links synced with current form filters
    function syncDownloadLink(formSelector, linkSelector) {
        var $form = $(formSelector);
        var $link = $(linkSelector);
        if (! $form.length || ! $link.length) {
            return;
        }
        var base = $link.attr('href').split('?')[0];
        var params = $form.serialize();
        $link.attr('href', params ? (base + '?' + params) : base);
    }

    $('#studentReportFilterForm').on('change input', 'input, select', function () {
        syncDownloadLink('#studentReportFilterForm', '#downloadStudentPdf');
    });
    $('#familyReportFilterForm').on('change input', 'input, select', function () {
        syncDownloadLink('#familyReportFilterForm', '#downloadFamilyPdf');
    });
})(jQuery);
