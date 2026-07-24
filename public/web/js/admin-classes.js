/**
 * Classes list — search + reorganize drag (form submit, no AJAX CRUD)
 */
(function ($) {
    'use strict';

    $('#classesSearch').on('input', function () {
        var q = ($(this).val() || '').toLowerCase().trim();
        $('#classesTable tbody tr[data-search]').each(function () {
            var match = !q || String($(this).attr('data-search') || '').indexOf(q) !== -1;
            $(this).toggle(match);
        });
    });

    var dragItem = null;
    var $list = $('#reorganizeList');

    $list.on('dragstart', '.reorganize-item', function () {
        dragItem = this;
        $(this).addClass('is-dragging');
    });

    $list.on('dragend', '.reorganize-item', function () {
        $(this).removeClass('is-dragging');
        dragItem = null;
    });

    $list.on('dragover', '.reorganize-item', function (e) {
        e.preventDefault();
        if (!dragItem || dragItem === this) return;
        var rect = this.getBoundingClientRect();
        var after = e.originalEvent.clientY > rect.top + rect.height / 2;
        if (after) $(this).after(dragItem);
        else $(this).before(dragItem);
    });
})(jQuery);
