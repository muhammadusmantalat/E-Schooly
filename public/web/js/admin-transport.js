(function ($) {
    'use strict';

    $('[data-transport-upload]').on('click', function () {
        $(this).find('input[type="file"]').trigger('click');
    });

    $(document).on('click', '[data-add-point]', function () {
        var $table = $('#destinationPointsTable');
        var idx = $table.find('.transport-points-table__row').length;
        var $row = $table.find('.transport-points-table__row').first().clone();
        $row.find('input').val('');
        $row.find('input').each(function () {
            var name = $(this).attr('name');
            if (name) {
                $(this).attr('name', name.replace(/\[\d+\]/, '[' + idx + ']'));
            }
        });
        $table.append($row);
    });

    $(document).on('click', '[data-remove-point]', function () {
        var $table = $('#destinationPointsTable');
        if ($table.find('.transport-points-table__row').length > 1) {
            $(this).closest('.transport-points-table__row').remove();
        }
    });

    $('[data-track-refresh]').on('click', function () {
        var now = new Date();
        var time = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        $('#trackingLastUpdated').text(time);
    });
})(jQuery);
