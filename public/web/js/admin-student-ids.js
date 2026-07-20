(function ($) {
    'use strict';
    $('#studentIdSearch').on('input', function () {
        var q = ($(this).val() || '').toLowerCase().trim();
        $('#studentIdTable tbody tr').each(function () {
            $(this).toggle(!q || String($(this).data('search')).indexOf(q) !== -1);
        });
    });
    $('#studentIdTable tbody tr').on('click', function () {
        $('#studentIdTable tbody tr').removeClass('table-active');
        $(this).addClass('table-active');
        $('#idPreviewName').text($(this).data('student-name'));
        $('#idPreviewInitial').text($(this).data('student-initial'));
        $('#idPreviewClass').text('Class ' + $(this).data('student-class'));
    });
})(jQuery);
