/**
 * Add/Edit Class form — manage sections list, normal form submit
 */
(function ($) {
    'use strict';

    if (!$('#addClassForm').length) return;

    var $list = $('#sectionsList');
    var emptyText = $list.data('empty') || 'No sections added';

    function ensureEmptyState() {
        if ($list.find('.class-section-item').length) {
            $list.find('#noSectionsMsg').remove();
            return;
        }
        if (!$list.find('#noSectionsMsg').length) {
            $list.html('<p class="text-muted mb-0" id="noSectionsMsg">' + emptyText + '</p>');
        }
    }

    function addSection(name) {
        name = (name || '').trim();
        if (!name) return false;

        var exists = false;
        $list.find('input[name="sections[]"]').each(function () {
            if (String($(this).val()).toLowerCase() === name.toLowerCase()) {
                exists = true;
            }
        });
        if (exists) return false;

        $list.find('#noSectionsMsg').remove();
        $list.append(
            '<div class="class-section-item">' +
            '<strong>Section ' + $('<div>').text(name).html() + '</strong>' +
            '<input type="hidden" name="sections[]" value="' + $('<div>').text(name).html() + '">' +
            '<button type="button" class="btn btn-sm btn-outline-danger" data-remove-section>' +
            '<i class="fa-solid fa-xmark"></i></button></div>'
        );
        return true;
    }

    $('#addSectionBtn').on('click', function () {
        var $input = $('#sectionNameInput');
        if (!addSection($input.val())) {
            $input.focus();
            return;
        }
        $input.val('').focus();
    });

    $('#sectionNameInput').on('keydown', function (e) {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        $('#addSectionBtn').trigger('click');
    });

    $(document).on('click', '[data-remove-section]', function () {
        $(this).closest('.class-section-item').remove();
        ensureEmptyState();
    });
})(jQuery);
