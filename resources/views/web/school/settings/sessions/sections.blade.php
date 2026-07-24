@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-settings-pages.css') }}?v={{ @filemtime(public_path('web/css/admin-settings-pages.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="settings-module-page school-module-page">
        <div class="settings-page__top school-reveal">
            @include('web.components.button', [
                'href' => '#confirmPromotionModal',
                'text' => __('school.settings_pages.promote_prep'),
                'variant' => 'navy',
            ])
        </div>

        @include('web.school.settings.partials.tabs', [
            'activeTab' => 'sections',
            'tabs' => ['overview', 'settings', 'sessions', 'sections'],
        ])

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
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('school.students.class') }}</th>
                                <th>{{ __('school.settings_pages.sections') }}</th>
                                <th>{{ __('school.settings_pages.students') }}</th>
                                <th>{{ __('school.settings_pages.results') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sections as $section)
                                <tr>
                                    <td>{{ $section['class'] ?? '—' }}</td>
                                    <td>
                                        <a href="{{ route('school.settings.sessions.students', ['section' => $section['id']]) }}" class="fw-semibold text-decoration-none">
                                            {{ $section['name'] }}
                                        </a>
                                    </td>
                                    <td>{{ $section['students'] }}</td>
                                    <td>
                                        <div class="settings-progress">
                                            <div class="settings-progress__bar">
                                                <div class="settings-progress__fill{{ $section['results'] === 0 ? ' settings-progress__fill--empty' : '' }}"
                                                     style="width:{{ $section['results'] }}%"></div>
                                            </div>
                                            <span class="settings-progress__pct">{{ $section['results'] }}%</span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-4 text-muted">{{ __('school.dashboard.no_data') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    @include('web.components.modal', [
        'id' => 'confirmPromotionModal',
        'title' => __('school.settings_pages.confirm_promotion'),
        'size' => 'md',
        'body' => '<p class="mb-0">' . __('school.settings_pages.confirm_promotion_text', ['from' => 'Nursery', 'to' => 'Prep']) . '</p>',
        'footer' => '
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . __('common.buttons.cancel') . '</button>
            <button type="button" class="btn btn-dark" id="confirmPromoteBtn">' . __('school.settings_pages.confirm_promote') . '</button>
        ',
    ])

    @include('web.components.modal', [
        'id' => 'promotionCompleteModal',
        'title' => __('school.settings_pages.promotion_complete'),
        'size' => 'md',
        'body' => '<p class="mb-0">' . __('school.settings_pages.promotion_complete_text', ['from' => 'Nursery', 'to' => 'Prep']) . '</p>',
        'footer' => '<button type="button" class="btn btn-dark w-100" data-bs-dismiss="modal">' . __('school.settings_pages.finish') . '</button>',
    ])
@endpush

@push('scripts')
    <script src="{{ asset('web/js/admin-settings-pages.js') }}?v={{ @filemtime(public_path('web/js/admin-settings-pages.js')) ?: time() }}"></script>
@endpush
