(function ($) {
    'use strict';
    var msgs = window.todoMessages || {};
    var tab = 'all';

    function filter() {
        var q = ($('#todoSearch').val() || '').toLowerCase().trim();
        $('#todosTable tbody tr').each(function () {
            var $r = $(this);
            var okTab = tab === 'all' || $r.data('todo-status') === tab;
            var okSearch = !q || String($r.data('search')).indexOf(q) !== -1;
            $r.toggle(okTab && okSearch);
        });
    }

    $('[data-todo-tab]').on('click', function () {
        $('[data-todo-tab]').removeClass('is-active');
        $(this).addClass('is-active');
        tab = $(this).data('todo-tab');
        filter();
    });
    $('#todoSearch').on('input', filter);

    $('#createTodoConfirm').on('click', function () {
        var content = $('#todoContent').val().trim();
        if (!content) return $('#todoContent').focus();
        var date = new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
        $('#todosTable tbody').prepend(
            '<tr data-todo-status="pending" data-search="' + content.toLowerCase() + '">' +
            '<td><input type="checkbox" class="form-check-input"></td>' +
            '<td class="fw-semibold">' + content + '</td><td>' + date + '</td>' +
            '<td><span class="todo-badge--pending">Pending</span></td>' +
            '<td class="text-end"><button type="button" class="students-table__action"><i class="fa-solid fa-ellipsis-vertical"></i></button></td></tr>'
        );
        var el = document.getElementById('createTodoModal');
        if (el && window.bootstrap) bootstrap.Modal.getOrCreateInstance(el).hide();
        $('#todoContent').val('');
        var $t = $('<div class="toast toast--success"><i class="fa-solid fa-circle-check toast__icon"></i><div class="toast__content"><div class="toast__title">Todo</div><div class="toast__message"></div></div></div>');
        $t.find('.toast__message').text(msgs.saved || 'Created.');
        $('#todoToastContainer').append($t);
        setTimeout(function () { $t.fadeOut(300, function () { $(this).remove(); }); }, 4000);
    });
})(jQuery);
