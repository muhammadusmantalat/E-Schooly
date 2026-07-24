/**
 * Global toast helper — uses existing .toast / .toast-container styles from style.css
 */
(function (window, $) {
    'use strict';

    if (!$) return;

    var ICONS = {
        success: 'fa-circle-check',
        danger: 'fa-circle-exclamation',
        warning: 'fa-triangle-exclamation',
        info: 'fa-circle-info'
    };

    function ensureContainer() {
        var $c = $('#appToastContainer');
        if (!$c.length) {
            $c = $('<div class="toast-container" id="appToastContainer" aria-live="polite" aria-atomic="true"></div>');
            $('body').append($c);
        }
        return $c;
    }

    /**
     * @param {string} type success|danger|warning|info
     * @param {string} title
     * @param {string} [message]
     * @param {number} [duration=4000]
     */
    window.showAppToast = function (type, title, message, duration) {
        type = type || 'success';
        if (type === 'error') type = 'danger';

        var $c = ensureContainer();
        var icon = ICONS[type] || ICONS.info;
        var $t = $(
            '<div class="toast toast--' + type + ' show" role="status">' +
                '<i class="fa-solid ' + icon + ' toast__icon"></i>' +
                '<div class="toast__content">' +
                    '<div class="toast__title"></div>' +
                    '<div class="toast__message"></div>' +
                '</div>' +
            '</div>'
        );

        $t.find('.toast__title').text(title || '');
        $t.find('.toast__message').text(message || '');

        if (!message) {
            $t.find('.toast__message').hide();
        }

        $c.append($t);

        setTimeout(function () {
            $t.fadeOut(280, function () {
                $(this).remove();
            });
        }, duration || 4000);
    };

    window.showToast = window.showAppToast;
})(window, window.jQuery);
