(function ($) {
    'use strict';

    $('[data-timetable-print]').on('click', function (e) {
        e.preventDefault();
        window.print();
    });
})(jQuery);
