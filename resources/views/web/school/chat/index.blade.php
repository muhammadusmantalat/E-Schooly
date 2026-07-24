@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-finance-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-finance-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="chat-page students-page school-module-page school-reveal">
        <div class="chat-layout">
            <aside class="chat-sidebar">
                <div class="chat-sidebar__head">
                    <h2 class="chat-sidebar__title">{{ __('school.menu.chat') }}</h2>
                    <div class="chat-sidebar__search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" class="form-control" id="chatSearch" placeholder="{{ __('school.chat.search_placeholder') }}">
                    </div>
                </div>
                <div class="chat-contacts" id="chatContacts">
                    @foreach ($contacts as $contact)
                        <button type="button" class="chat-contact {{ $contact['active'] ? 'is-active' : '' }}" data-chat-id="{{ $contact['id'] }}" data-chat-name="{{ $contact['name'] }}" data-chat-phone="{{ $contact['phone'] }}">
                            <span class="chat-contact__avatar">{{ $contact['initial'] }}</span>
                            <span class="chat-contact__body">
                                <span class="chat-contact__name">{{ $contact['name'] }}</span>
                                <span class="chat-contact__preview">{{ $contact['preview'] }}</span>
                            </span>
                            <span class="chat-contact__time">{{ $contact['time'] }}</span>
                        </button>
                    @endforeach
                </div>
            </aside>
            <section class="chat-window">
                <div class="chat-window__head">
                    <h3 class="chat-window__name" id="chatActiveName">{{ $activeContact['name'] }}</h3>
                    <span class="chat-window__phone" id="chatActivePhone">{{ $activeContact['phone'] }}</span>
                </div>
                <div class="chat-messages">
                    <div class="chat-date-sep">{{ __('school.chat.today') }}</div>
                    <div class="chat-bubble-card">
                        <span class="chat-bubble-card__tag">{{ __('school.chat.management') }}</span>
                        <span class="chat-bubble-card__announce">{{ __('school.chat.announcement') }} - Student Certificate - 04/07/2024</span>
                        <div class="chat-bubble-card__title">{{ __('school.chat.certificate_ready') }}</div>
                        <p class="chat-bubble-card__text">Your student certificate is ready for collection at the school office.</p>
                    </div>
                </div>
                <div class="chat-compose">
                    <textarea class="chat-compose__input" rows="1" placeholder="{{ __('school.chat.select_student') }}"></textarea>
                    <div class="chat-compose__actions">
                        <button type="button" class="chat-compose__btn"><i class="fa-solid fa-paperclip"></i></button>
                        <button type="button" class="chat-compose__btn chat-compose__btn--send"><i class="fa-solid fa-paper-plane"></i></button>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('web/js/admin-chat.js') }}?v={{ @filemtime(public_path('web/js/admin-chat.js')) ?: time() }}"></script>
@endpush
