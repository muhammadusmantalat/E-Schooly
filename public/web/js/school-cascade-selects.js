/**
 * Cascade class → section selects across school panel.
 * Use: class select with data-sections-map='{"Class 1":["A","B"]}'
 *      section select with data-selected="A" (optional)
 * Or: data-cascade-class / data-cascade-section attributes.
 */
(function ($) {
    'use strict';

    function fillSections($classSelect, $sectionSelect) {
        var map = {};
        try {
            map = JSON.parse($classSelect.attr('data-sections-map') || '{}') || {};
        } catch (e) {
            map = {};
        }

        var className = $classSelect.val() || '';
        var sections = map[className] || [];
        var selected = $sectionSelect.data('selected') || $sectionSelect.val() || '';
        var placeholder = $sectionSelect.find('option:first').text() || 'Select section';

        $sectionSelect.empty().append($('<option>', { value: '', text: placeholder }));
        sections.forEach(function (item) {
            var value = (item && typeof item === 'object') ? (item.id ?? item.value ?? '') : item;
            var text = (item && typeof item === 'object') ? (item.name ?? item.label ?? value) : item;
            $sectionSelect.append(
                $('<option>', {
                    value: value,
                    text: text,
                    selected: String(value) === String(selected)
                })
            );
        });

        if (!sections.length && selected) {
            $sectionSelect.append($('<option>', { value: selected, text: selected, selected: true }));
        }
    }

    function bindPair($classSelect, $sectionSelect) {
        if (!$classSelect.length || !$sectionSelect.length) return;

        fillSections($classSelect, $sectionSelect);

        $classSelect.on('change', function () {
            $sectionSelect.data('selected', '');
            fillSections($classSelect, $sectionSelect);
        });
    }

    window.SchoolCascadeSelects = {
        init: function () {
            // Student form (#class / #section)
            bindPair($('#class[data-sections-map]'), $('#section'));

            // Promote modal
            bindPair($('#promoteClass[data-sections-map]'), $('#promoteSection'));

            // Generic pairs
            $('[data-cascade-class]').each(function () {
                var $c = $(this);
                var target = $c.attr('data-cascade-class');
                var $s = (target && target !== 'true' && target !== '') ? $(target) : $();
                if (!$s.length) {
                    $s = $c.closest('form, .row, .modal-body, .exams-filter-bar, .timetable-filter-bar, div').find('[data-cascade-section]').first();
                }
                bindPair($c, $s);
            });

            // Timetable create/edit
            bindPair($('#timetableClass[data-sections-map]'), $('#timetableSection'));
        }
    };

    $(function () {
        window.SchoolCascadeSelects.init();
    });
})(jQuery);
