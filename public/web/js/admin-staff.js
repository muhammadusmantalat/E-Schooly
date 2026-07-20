/**
 * eSchooly — Staff list (search + tabs)
 */
(function ($) {
    'use strict';

    var $table = $('#staffTable');
    if (!$table.length) return;

    var $rows = $table.find('tbody tr[data-search]');
    var activeTab = 'teachers';

    function filterRows() {
        var q = ($('#staffSearch').val() || '').toLowerCase().trim();
        $rows.each(function () {
            var $row = $(this);
            var role = $row.data('staff-role');
            var tabMatch = activeTab === 'teachers' ? role === 'teacher' : role !== 'teacher';
            var searchMatch = !q || String($row.data('search')).indexOf(q) !== -1;
            $row.toggle(tabMatch && searchMatch);
        });
    }

    $('[data-staff-tab]').on('click', function () {
        $('[data-staff-tab]').removeClass('is-active').attr('aria-selected', 'false');
        $(this).addClass('is-active').attr('aria-selected', 'true');
        activeTab = $(this).data('staff-tab');
        filterRows();
    });

    $('#staffSearch').on('input', filterRows);
    filterRows();
})(jQuery);
