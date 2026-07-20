/**
 * eSchooly — Students list page interactions
 */
(function ($) {
    'use strict';

    if (!$('.students-page').length) return;

    var $classFilter = $('#filterClass');

    function filterPanel($panel) {
        var query = ($panel.find('.students-toolbar__search input').val() || '').toLowerCase();
        var classVal = $panel.closest('.students-panel').find('#filterClass').val() || $classFilter.val() || '';

        $panel.find('tbody tr').each(function () {
            var $row = $(this);
            if ($row.find('td[colspan]').length) return;
            var text = $row.text().toLowerCase();
            var matchSearch = !query || text.indexOf(query) !== -1;
            var classCell = $row.find('td').eq(4).text().trim();
            var matchClass = !classVal || classCell === classVal;
            $row.toggle(matchSearch && matchClass);
        });
    }

    $classFilter.on('change', function () {
        filterPanel($('.students-tab-panel.is-active'));
    });

    $('.students-toolbar__search input').on('input', function () {
        filterPanel($(this).closest('.students-tab-panel'));
    });

    $('.students-toolbar__btn .fa-sliders, .students-toolbar__btn[title]').on('click', function () {
        var $panel = $(this).closest('.students-tab-panel');
        var visible = $panel.find('tbody tr:visible').not('[colspan]').length;
        if ($(this).find('.fa-ellipsis-vertical').length) {
            alert('Export and bulk actions — coming soon.');
            return;
        }
        alert('Showing ' + visible + ' filtered records.');
    });

})(jQuery);
