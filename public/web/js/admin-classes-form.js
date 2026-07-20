(function ($) {
    'use strict';

    var msgs = window.classFormMessages || {};
    var sections = [];

    function renderSections() {
        var $list = $('#sectionsList');
        if (!sections.length) {
            $list.html('<p class="text-muted mb-0" id="noSectionsMsg">' + ($('#noSectionsMsg').text() || 'No sections added') + '</p>');
            return;
        }
        $list.empty();
        sections.forEach(function (name, i) {
            $list.append(
                '<div class="class-section-item"><strong>Section ' + name + '</strong>' +
                '<button type="button" class="btn btn-sm btn-outline-danger" data-remove-section="' + i + '"><i class="fa-solid fa-xmark"></i></button></div>'
            );
        });
    }

    $('#addSectionBtn').on('click', function () {
        var name = $('#sectionNameInput').val().trim();
        if (!name) return $('#sectionNameInput').focus();
        sections.push(name);
        $('#sectionNameInput').val('');
        renderSections();
    });

    $(document).on('click', '[data-remove-section]', function () {
        sections.splice(parseInt($(this).data('remove-section'), 10), 1);
        renderSections();
    });

    $('#createClassBtn').on('click', function () {
        if (!$('#classNameInput').val().trim()) return $('#classNameInput').focus();
        var $c = $('#classFormToastContainer');
        var $t = $('<div class="toast toast--success"><i class="fa-solid fa-circle-check toast__icon"></i><div class="toast__content"><div class="toast__title">Class</div><div class="toast__message"></div></div></div>');
        $t.find('.toast__message').text(msgs.saved || 'Saved.');
        $c.append($t);
        setTimeout(function () { $t.fadeOut(300, function () { $(this).remove(); }); }, 4000);
    });
})(jQuery);
