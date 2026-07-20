(function ($) {
    'use strict';

    var MSG = window.teacherMessages || {};

    function showToast(message) {
        var $container = $('#teacherToastContainer');
        if (!$container.length) return;
        var $t = $('<div class="toast toast--success"><i class="fa-solid fa-circle-check toast__icon"></i><div class="toast__content"><div class="toast__title"></div><div class="toast__message"></div></div></div>');
        $t.find('.toast__title').text(MSG.title || 'Teacher');
        $t.find('.toast__message').text(message);
        $container.append($t);
        setTimeout(function () { $t.fadeOut(300, function () { $(this).remove(); }); }, 3500);
    }

    $('#chatSearch').on('input', function () {
        var q = ($(this).val() || '').toLowerCase().trim();
        $('.chat-contact').each(function () {
            var name = String($(this).data('chat-name')).toLowerCase();
            $(this).toggle(!q || name.indexOf(q) !== -1);
        });
    });

    $('.chat-contact').on('click', function () {
        $('.chat-contact').removeClass('is-active');
        $(this).addClass('is-active');
        $('#chatActiveName').text($(this).data('chat-name'));
        $('#chatActivePhone').text($(this).data('chat-phone'));
    });

    $('.teacher-ai-thread').on('click', function (e) {
        if ($(e.target).closest('.teacher-ai-thread__delete').length) return;
        $('.teacher-ai-thread').removeClass('is-active');
        $(this).addClass('is-active');
        $('#aiChatTitle').text($(this).find('.teacher-ai-thread__title').text());
    });

    $('.teacher-ai-thread__delete').on('click', function (e) {
        e.stopPropagation();
        var $thread = $(this).closest('.teacher-ai-thread');
        if ($('#aiChatThreads .teacher-ai-thread').length <= 1) {
            showToast(MSG.chatRemain || 'At least one chat must remain (preview).');
            return;
        }
        if ($thread.hasClass('is-active')) {
            $('#aiChatThreads .teacher-ai-thread').not($thread).first().addClass('is-active');
            $('#aiChatTitle').text($('#aiChatThreads .teacher-ai-thread.is-active .teacher-ai-thread__title').text());
        }
        $thread.remove();
    });

    $('#aiNewChat').on('click', function () {
        var id = Date.now();
        var title = MSG.newChat || 'New Chat';
        var $item = $('<div class="teacher-ai-thread is-active" data-thread-id="' + id + '">' +
            '<span class="teacher-ai-thread__icon"><i class="fa-regular fa-comment-dots"></i></span>' +
            '<span class="teacher-ai-thread__title">' + title + '</span>' +
            '<button type="button" class="teacher-ai-thread__delete"><i class="fa-regular fa-trash-can"></i></button>' +
            '</div>');
        $('.teacher-ai-thread').removeClass('is-active');
        $('#aiChatThreads').prepend($item);
        $('#aiChatTitle').text(title);
        $('#aiChatMessages').html('<div class="teacher-ai-empty" id="aiChatEmpty"><i class="fa-regular fa-comment-dots"></i><p>' + (MSG.noMessages || 'No messages yet. Start the conversation!') + '</p></div>');
    });

    function appendAiMessage(text, role) {
        $('#aiChatEmpty').remove();
        var cls = role === 'user' ? 'teacher-ai-msg teacher-ai-msg--user' : 'teacher-ai-msg teacher-ai-msg--bot';
        $('#aiChatMessages').append('<div class="' + cls + '"><div class="teacher-ai-msg__bubble">' + $('<div>').text(text).html() + '</div></div>');
        var $msgs = $('#aiChatMessages');
        $msgs.scrollTop($msgs[0].scrollHeight);
    }

    function sendAiMessage() {
        var text = ($('#aiChatInput').val() || '').trim();
        if (!text) return;
        appendAiMessage(text, 'user');
        $('#aiChatInput').val('');
        setTimeout(function () {
            appendAiMessage(MSG.aiReply || 'This is a preview response from AI assistant. Full integration coming soon.', 'bot');
        }, 600);
    }

    $('#aiChatSend').on('click', sendAiMessage);
    $('#aiChatInput').on('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            sendAiMessage();
        }
    });
})(jQuery);
