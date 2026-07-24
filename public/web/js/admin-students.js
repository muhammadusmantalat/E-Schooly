/**
 * eSchooly — Students tabs + class filter (DataTables-aware)
 */
(function ($) {
    'use strict';

    if (!$('.students-page').length) return;

    var classFilterRegistered = false;

    function ensureClassFilter() {
        if (classFilterRegistered) return;
        $.fn.dataTable.ext.search.push(function (settings, data) {
            if (!settings.nTable || settings.nTable.id !== 'studentsTable') {
                return true;
            }
            var classVal = $('#filterClass').val() || '';
            if (!classVal) return true;
            var classCell = (data[4] || '').toString().trim();
            return classCell === classVal || classCell === ('Class ' + classVal);
        });
        classFilterRegistered = true;
    }

    function redrawStudents() {
        var api = window.PanelDataTables ? window.PanelDataTables.get('#studentsTable') : null;
        if (api) {
            ensureClassFilter();
            api.draw();
        }
    }

    $('#filterClass').on('change', redrawStudents);

    $(document).on('click', '[data-students-tab]', function () {
        var tab = $(this).data('students-tab');
        $('[data-students-tab]').removeClass('is-active').attr('aria-selected', 'false');
        $(this).addClass('is-active').attr('aria-selected', 'true');
        $('[data-students-panel]').attr('hidden', true).removeClass('is-active');
        $('[data-students-panel="' + tab + '"]').removeAttr('hidden').addClass('is-active');

        // Families table may need columns adjust when shown
        var $fam = $('[data-students-panel="families"] table');
        if (tab === 'families' && $fam.length && window.PanelDataTables) {
            var famApi = window.PanelDataTables.get($fam);
            if (famApi) {
                famApi.columns.adjust().draw(false);
            } else {
                window.PanelDataTables.initOne($fam);
            }
        }
    });
})(jQuery);
