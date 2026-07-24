(function ($) {
    'use strict';

    $('[data-exams-upload]').on('click', function (e) {
        if ($(e.target).is('input[type="file"]')) {
            return;
        }
        $(this).find('input[type="file"]').trigger('click');
    });

    $('[data-exams-upload] input[type="file"]').on('change', function () {
        var name = this.files && this.files[0] ? this.files[0].name : '';
        var $hint = $('#examImportFileName');
        if ($hint.length && name) {
            $hint.text(name);
        }
    });

    // Exam report: keep Print URL in sync with current filters without waiting for submit
    function syncExamReportPrintLink() {
        var $btn = $('#examReportPrintBtn');
        if (! $btn.length) {
            return;
        }
        var base = $btn.attr('href').split('?')[0];
        var params = [];
        var studentId = $('#examReportStudent').val();
        var examId = $('#examReportExam').val();
        if (studentId) {
            params.push('student_id=' + encodeURIComponent(studentId));
        }
        if (examId) {
            params.push('exam_id=' + encodeURIComponent(examId));
        }
        $btn.attr('href', params.length ? (base + '?' + params.join('&')) : base);
    }

    $('#examReportStudent, #examReportExam').on('change', syncExamReportPrintLink);
})(jQuery);
