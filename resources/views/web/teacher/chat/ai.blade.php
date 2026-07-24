@extends('web.layouts.teacher')

@push('styles')
    <link href="{{ asset('web/css/teacher-modules.css') }}?v={{ @filemtime(public_path('web/css/teacher-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="teacher-ai-chat students-page school-module-page school-reveal">
        <div class="teacher-ai-chat__crumb">
            <i class="fa-solid fa-wand-magic-sparkles text-success"></i>
            <span>{{ __('teacher.chat.ai_title') }}</span>
            <i class="fa-solid fa-chevron-right mx-2 text-muted small"></i>
            <span class="text-muted">{{ __('teacher.chat.new_chat') }}</span>
        </div>

        <div class="teacher-ai-chat__layout">
            <aside class="teacher-ai-chat__sidebar">
                <button type="button" class="teacher-ai-chat__new-btn" id="aiNewChat">
                    <i class="fa-solid fa-plus me-2"></i>{{ __('teacher.chat.new_chat') }}
                </button>
                <div class="teacher-ai-chat__threads" id="aiChatThreads">
                    @foreach ($threads as $thread)
                        <div class="teacher-ai-thread {{ $thread['active'] ? 'is-active' : '' }}" data-thread-id="{{ $thread['id'] }}">
                            <span class="teacher-ai-thread__icon"><i class="fa-regular fa-comment-dots"></i></span>
                            <span class="teacher-ai-thread__title">{{ $thread['title'] }}</span>
                            <button type="button" class="teacher-ai-thread__delete" title="{{ __('teacher.chat.delete_chat') }}"><i class="fa-regular fa-trash-can"></i></button>
                        </div>
                    @endforeach
                </div>
            </aside>

            <section class="teacher-ai-chat__window">
                <div class="teacher-ai-chat__head">
                    <h3 id="aiChatTitle">{{ __('teacher.chat.new_chat') }}</h3>
                </div>
                <div class="teacher-ai-chat__messages" id="aiChatMessages">
                    <div class="teacher-ai-empty" id="aiChatEmpty">
                        <i class="fa-regular fa-comment-dots"></i>
                        <p>{{ __('teacher.chat.no_messages') }}</p>
                    </div>
                </div>
                <div class="teacher-ai-chat__compose">
                    <input type="text" class="form-control" id="aiChatInput" placeholder="{{ __('teacher.chat.type_message') }}">
                    <button type="button" class="teacher-ai-chat__send" id="aiChatSend"><i class="fa-solid fa-paper-plane"></i></button>
                </div>
            </section>
        </div>
    </div>
    <div class="toast-container" id="teacherToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/teacher-chat.js') }}?v={{ @filemtime(public_path('web/js/teacher-chat.js')) ?: time() }}"></script>
@endpush
