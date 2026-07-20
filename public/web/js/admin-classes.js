/**
 * eSchooly — Classes list + modals (preview)
 */
(function ($) {
    'use strict';

    var msgs = window.classesMessages || {};
    var currency = 'AFN';

    function toast(title, message) {
        var $c = $('#classesToastContainer');
        if (!$c.length) $c = $('<div class="toast-container" id="classesToastContainer"></div>').appendTo('body');
        var $t = $('<div class="toast toast--success"><i class="fa-solid fa-circle-check toast__icon"></i><div class="toast__content"><div class="toast__title"></div><div class="toast__message"></div></div></div>');
        $t.find('.toast__title').text(title);
        $t.find('.toast__message').text(message || '');
        $c.append($t);
        setTimeout(function () { $t.fadeOut(300, function () { $(this).remove(); }); }, 4000);
    }

    function closeModal(id) {
        var el = document.getElementById(id);
        if (el && window.bootstrap) bootstrap.Modal.getOrCreateInstance(el).hide();
    }

    $('#classesSearch').on('input', function () {
        var q = ($(this).val() || '').toLowerCase().trim();
        $('#classesTable tbody tr').each(function () {
            var match = !q || String($(this).data('search')).indexOf(q) !== -1;
            $(this).toggle(match);
        });
    });

    $(document).on('click', '[data-class-delete]', function () {
        if (confirm('Delete this class section?')) {
            $(this).closest('tr').remove();
        }
    });

    $('#addClassConfirm').on('click', function () {
        var cls = $('#newClassName').val().trim();
        var sec = $('#newClassSection').val().trim();
        var fee = parseFloat($('#newClassFee').val()) || 0;
        if (!cls || !sec) {
            if (!cls) $('#newClassName').focus();
            else $('#newClassSection').focus();
            return;
        }
        var row = '<tr data-search="' + (cls + ' ' + sec + ' ' + fee + ' eschool').toLowerCase() + '">' +
            '<td><strong>' + cls + '</strong></td><td>' + sec + '</td><td>0</td>' +
            '<td>' + fee.toLocaleString() + ' ' + currency + '</td><td>eSchool</td>' +
            '<td class="text-end"><button type="button" class="students-table__action"><i class="fa-solid fa-pen"></i></button>' +
            '<button type="button" class="students-table__action students-table__action--danger" data-class-delete><i class="fa-solid fa-trash"></i></button></td></tr>';
        $('#classesTableBody').append(row);
        closeModal('addClassModal');
        $('#newClassName, #newClassSection, #newClassFee').val('');
        toast('Class', msgs.classAdded || 'Class added.');
    });

    $('#saveClassOrder').on('click', function () {
        closeModal('reorganizeModal');
        toast('Reorganize', msgs.saved || 'Order saved.');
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
