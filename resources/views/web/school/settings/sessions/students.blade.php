@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-settings-pages.css') }}?v={{ @filemtime(public_path('web/css/admin-settings-pages.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="settings-module-page school-module-page">
        <div class="settings-page__top school-reveal">
            <button type="button" class="settings-btn-outline--pass" id="markAllPass">{{ __('school.settings_pages.mark_all_pass') }}</button>
            <button type="button" class="settings-btn-outline--fail" id="markAllFail">{{ __('school.settings_pages.mark_all_fail') }}</button>
            @include('web.components.button', [
                'href' => route('school.settings.sessions.sections'),
                'text' => __('school.settings_pages.done'),
                'variant' => 'navy',
            ])
        </div>

        @include('web.school.settings.partials.tabs', [
            'activeTab' => 'students',
            'tabs' => ['overview', 'settings', 'sessions', 'sections', 'students'],
        ])

        <div class="settings-context-bar school-reveal">
            {{ __('school.settings_pages.session_context', [
                'class' => $context['class'],
                'section' => $context['section'],
                'date' => $context['date'],
            ]) }}
        </div>

        <div class="settings-mini-stats school-reveal">
            @php
                $miniStats = [
                    ['label' => __('school.settings_pages.total_students'), 'value' => $stats['total'], 'icon' => 'fa-user-graduate', 'tone' => 'default'],
                    ['label' => __('school.settings_pages.passed'), 'value' => $stats['passed'], 'icon' => 'fa-user-check', 'tone' => 'blue'],
                    ['label' => __('school.settings_pages.failed'), 'value' => $stats['failed'], 'icon' => 'fa-user-xmark', 'tone' => 'green'],
                    ['label' => __('school.settings_pages.pending'), 'value' => $stats['pending'], 'icon' => 'fa-user-clock', 'tone' => 'orange'],
                ];
            @endphp
            @foreach ($miniStats as $stat)
                <div class="settings-mini-stat settings-mini-stat--{{ $stat['tone'] }}">
                    <div>
                        <div class="settings-mini-stat__value" data-counter="{{ $stat['value'] }}">0</div>
                        <div class="settings-mini-stat__label">{{ $stat['label'] }}</div>
                    </div>
                    <span class="settings-mini-stat__icon"><i class="fa-solid {{ $stat['icon'] }}"></i></span>
                </div>
            @endforeach
        </div>

        <div class="students-panel card card--flat school-reveal" data-delay="80">
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0" id="sessionStudentsTable">
                        <thead>
                            <tr>
                                <th>{{ __('school.students.roll_no') }}</th>
                                <th>{{ __('school.table.name') }}</th>
                                <th>{{ __('school.settings.email') }}</th>
                                <th>{{ __('school.settings.phone') }}</th>
                                <th class="text-end"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $student)
                                <tr data-status="{{ $student['status'] }}">
                                    <td>{{ $student['roll'] }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="students-table__avatar">{{ $student['initial'] }}</span>
                                            <span>{{ $student['name'] }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $student['email'] }}</td>
                                    <td>{{ $student['phone'] }}</td>
                                    <td class="text-end">
                                        <div class="settings-action-group justify-content-end">
                                            <button type="button" class="settings-status-btn settings-status-btn--pass{{ $student['status'] === 'pass' ? ' is-active' : '' }}" data-student-pass>
                                                {{ __('school.settings_pages.pass') }}
                                            </button>
                                            <button type="button" class="settings-status-btn settings-status-btn--fail{{ $student['status'] === 'fail' ? ' is-active' : '' }}" data-student-fail>
                                                {{ __('school.settings_pages.fail') }}
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="toast-container" id="settingsToastContainer" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>window.settingsPageMessages = { saved: @json(__('school.settings_pages.saved_preview')) };</script>
    <script src="{{ asset('web/js/admin-settings-pages.js') }}?v={{ @filemtime(public_path('web/js/admin-settings-pages.js')) ?: time() }}"></script>
@endpush
