/**
 * eSchooly — Staff list tabs + search (DataTables-aware)
 */
(function ($) {
    'use strict';

    var $table = $('#staffTable');
    if (!$table.length) return;

    var activeTab = 'all';
    var filterRegistered = false;

    function ensureFilter() {
        if (filterRegistered) return;
        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
            if (!settings.nTable || settings.nTable.id !== 'staffTable') {
                return true;
            }
            var row = settings.aoData[dataIndex] && settings.aoData[dataIndex].nTr;
            if (!row) return true;
            var role = String($(row).attr('data-staff-role') || '').toLowerCase();
            if (activeTab === 'teachers') {
                return role === 'teacher';
            }
            if (activeTab === 'other') {
                return role !== 'teacher';
            }
            return true;
        });
        filterRegistered = true;
    }

    function redraw() {
        var api = window.PanelDataTables ? window.PanelDataTables.get($table) : null;
        if (api) {
            ensureFilter();
            api.draw();
            return;
        }
        // Fallback before DT ready
        var q = ($('#staffSearch').val() || '').toLowerCase().trim();
        $table.find('tbody tr[data-search]').each(function () {
            var $row = $(this);
            var role = String($row.attr('data-staff-role') || '').toLowerCase();
            var tabMatch = activeTab === 'all'
                || (activeTab === 'teachers' && role === 'teacher')
                || (activeTab === 'other' && role !== 'teacher');
            var searchMatch = !q || String($row.attr('data-search') || '').indexOf(q) !== -1;
            $row.toggle(tabMatch && searchMatch);
        });
    }

    $('[data-staff-tab]').on('click', function () {
        $('[data-staff-tab]').removeClass('is-active').attr('aria-selected', 'false');
        $(this).addClass('is-active').attr('aria-selected', 'true');
        activeTab = $(this).data('staff-tab');
        redraw();
    });

    $(function () {
        setTimeout(redraw, 0);
    });
})(jQuery);
