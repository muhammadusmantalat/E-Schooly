(function ($) {
    'use strict';
    $('#staffIdSearch').on('input', function () {
        var q = ($(this).val() || '').toLowerCase().trim();
        $('#staffIdTable tbody tr').each(function () {
            $(this).toggle(!q || String($(this).data('search')).indexOf(q) !== -1);
        });
    });
    $('#staffIdTable tbody tr').on('click', function () {
        $('#staffIdTable tbody tr').removeClass('table-active');
        $(this).addClass('table-active');
        $('#staffPreviewName').text($(this).data('staff-name'));
        $('#staffPreviewInitial').text($(this).data('staff-initial'));
        $('#staffPreviewRole').text($(this).data('staff-role') + ' · ' + $(this).data('staff-dept'));
        $('#staffPreviewEmp').text($(this).data('staff-emp'));
    });
})(jQuery);
