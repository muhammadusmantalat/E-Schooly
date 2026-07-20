(function ($) {
    'use strict';
    var unitNo = 4;
    $('#addSyllabusUnit').on('click', function () {
        var n = String(unitNo++).padStart(2, '0');
        $('#syllabusUnitsList').append(
            '<div class="syllabus-unit"><span class="syllabus-unit__no">' + n + '</span>' +
            '<div class="syllabus-unit__body"><div class="syllabus-unit__name">New Unit</div>' +
            '<div class="syllabus-unit__meta">0 lessons · TBD</div></div>' +
            '<span class="syllabus-unit__status syllabus-unit__status--scheduled">Scheduled</span>' +
            '<i class="fa-solid fa-grip-vertical text-muted"></i></div>'
        );
    });
})(jQuery);
