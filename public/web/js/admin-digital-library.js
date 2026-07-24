(function ($) {
    'use strict';

    $('#libraryFileInput').on('change', function () {
        var name = this.files && this.files[0] ? this.files[0].name : null;
        $('#libraryFileLabel').text(name || (window.libraryMessages && window.libraryMessages.drag) || 'Drag & drop files here or click to browse');
    });

    $('.library-access-tab').on('click', function () {
        $('.library-access-tab').removeClass('is-active');
        $(this).addClass('is-active');
        $(this).find('input[type="radio"]').prop('checked', true);
    });

    $('#editResourceModal').on('show.bs.modal', function (e) {
        var btn = $(e.relatedTarget);
        if (!btn.length) return;

        $('#editResourceForm').attr('action', btn.data('action'));
        $('#edit_title').val(btn.data('title') || '');
        $('#edit_description').val(btn.data('description') || '');
        $('#edit_category').val(String(btn.data('category') || ''));
        $('#edit_class').val(String(btn.data('class') || ''));
        $('#edit_subject').val(String(btn.data('subject') || ''));
        $('#edit_status').val(btn.data('status') || 'published');
        $('#edit_allow_download').prop('checked', String(btn.data('allow-download')) === '1');

        var access = btn.data('access') || 'public';
        var mapped = access === 'teachers' ? 'teacher_only' : (access === 'students' ? 'class_only' : 'all_students');
        $('#edit_access').val(access === 'teachers' ? 'teachers' : (access === 'students' ? 'students' : 'public'));
    });
})(jQuery);
