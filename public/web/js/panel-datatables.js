/**
 * Panel-wide DataTables: 10 rows/page + Sr. No. + sort arrows + correct info text.
 */
(function ($) {
    'use strict';

    if (typeof $.fn.DataTable === 'undefined') {
        return;
    }

    var LANG = window.panelDataTableLang || {};

    function headerCount($table) {
        return $table.find('thead tr').first().children('th, td').length;
    }

    function cleanEmptyRows($table) {
        $table.find('tbody tr').each(function () {
            var $tr = $(this);
            var $colspan = $tr.find('td[colspan]');
            if (!$colspan.length) {
                return;
            }

            // Keep real content rows (e.g. finance month bars). Only drop empty-state placeholders.
            if ($tr.find('.finance-month-row, .table-actions, form, a, button, img, input, .students-table__name, .students-table__avatar').length) {
                return;
            }

            $tr.remove();
        });
    }

    function shouldSkip($table) {
        if ($table.data('no-datatable') === true || $table.hasClass('no-datatable')) {
            return true;
        }
        if ($.fn.DataTable.isDataTable($table)) {
            return true;
        }
        if (!$table.find('thead').length || !$table.find('tbody').length) {
            return true;
        }
        return false;
    }

    function ensureSerialColumn($table) {
        if ($table.data('sr-ready') || $table.find('thead th.panel-dt-sr').length) {
            return;
        }

        var label = LANG.srNo || 'Sr. No.';
        $table.find('thead tr').first().prepend(
            $('<th/>', { class: 'panel-dt-sr', text: label })
        );

        $table.find('tbody tr').each(function () {
            $(this).prepend($('<td/>', { class: 'panel-dt-sr', text: '' }));
        });

        $table.attr('data-sr-ready', '1');
    }

    function actionColumnIndexes($table) {
        var indexes = [];
        $table.find('thead tr').first().children('th').each(function (i) {
            var text = ($(this).text() || '').toLowerCase();
            if ($(this).hasClass('panel-dt-sr')) {
                return;
            }
            if ($(this).hasClass('text-end') || text.indexOf('action') !== -1) {
                indexes.push(i);
            }
        });
        if (!indexes.length) {
            var last = headerCount($table) - 1;
            if (last > 0) {
                indexes.push(last);
            }
        }
        return indexes;
    }

    function bindExternalSearch($table, api) {
        var $panel = $table.closest('.students-tab-panel');
        var $scope = $panel.length
            ? $panel
            : $table.closest('.students-panel, .card, .school-module-page, .settings-module-page');

        var $inputs = $scope.find(
            '.students-toolbar__search input, #staffSearch, #studentsSearch, #subAdminsSearch, input[type="search"].form-control'
        ).filter(function () {
            return $(this).closest('.dataTables_filter').length === 0;
        });

        if (!$inputs.length) {
            return;
        }

        $inputs.off('.panelDt').on('input.panelDt keyup.panelDt', function () {
            api.search(this.value || '').draw();
        });
    }

    function initOne($table) {
        if (shouldSkip($table)) {
            return null;
        }

        cleanEmptyRows($table);
        ensureSerialColumn($table);

        var nonOrderable = actionColumnIndexes($table);
        // Sr. No. is always column 0
        if (nonOrderable.indexOf(0) === -1) {
            nonOrderable.unshift(0);
        }

        var api = $table.DataTable({
            pageLength: 10,
            lengthChange: false,
            searching: true,
            ordering: true,
            info: true,
            paging: true,
            pagingType: 'simple_numbers',
            autoWidth: false,
            deferRender: true,
            stateSave: false,
            order: [[1, 'asc']],
            columnDefs: [
                {
                    targets: 0,
                    orderable: false,
                    searchable: false,
                    className: 'panel-dt-sr',
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    },
                },
                { orderable: false, targets: nonOrderable.filter(function (i) { return i !== 0; }) },
                { searchable: false, targets: nonOrderable.filter(function (i) { return i !== 0; }) },
            ],
            language: {
                emptyTable: LANG.emptyTable || 'No records found.',
                zeroRecords: LANG.zeroRecords || 'No matching records found.',
                info: LANG.info || 'Showing _START_ to _END_ of _TOTAL_ entries',
                infoEmpty: LANG.infoEmpty || 'Showing 0 to 0 of 0 entries',
                infoFiltered: LANG.infoFiltered || '(filtered from _MAX_ total entries)',
                paginate: {
                    previous: LANG.previous || 'Previous',
                    next: LANG.next || 'Next',
                },
            },
            dom: 'rt<"panel-dt-footer"ip>',
            drawCallback: function (settings) {
                var apiLocal = this.api();
                var start = settings._iDisplayStart || 0;
                apiLocal.column(0, { page: 'current' }).nodes().each(function (cell, i) {
                    $(cell).html(start + i + 1);
                });

                // Ensure Previous/Next stay usable and styled consistently
                var $paginate = $(settings.nTableWrapper).find('.dataTables_paginate');
                $paginate.find('.paginate_button.previous, .paginate_button.next')
                    .attr('role', 'button')
                    .attr('href', '#');
            },
        });

        $table.addClass('js-datatable-ready');
        bindExternalSearch($table, api);
        $table.data('panelDt', api);

        return api;
    }

    function initAll(root) {
        var $root = root ? $(root) : $(document);
        var $tables = $root.find('table.js-datatable, .table-wrapper table, table.school-table, table.students-table');

        $tables = $tables.not('.settings-permissions-table').not('.no-datatable');

        $tables.each(function () {
            try {
                initOne($(this));
            } catch (e) {
                if (window.console && console.warn) {
                    console.warn('DataTable init skipped:', e);
                }
            }
        });
    }

    window.PanelDataTables = {
        init: initAll,
        initOne: initOne,
        get: function (el) {
            var $t = $(el);
            return $.fn.DataTable.isDataTable($t) ? $t.DataTable() : null;
        },
    };

    $(function () {
        initAll();
    });
})(jQuery);
