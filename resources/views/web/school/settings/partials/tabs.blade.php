@php
    $activeTab = $activeTab ?? 'settings';
    $tabs = $tabs ?? ['overview', 'settings'];
    $tabLinks = [
        'overview' => ['label' => __('school.settings_pages.overview'), 'url' => route('school.dashboard')],
        'settings' => ['label' => __('school.settings_pages.settings'), 'url' => route('school.settings.index')],
        'school_info' => ['label' => __('school.settings_pages.school_information'), 'url' => route('school.settings.school-info')],
        'sessions' => ['label' => __('school.settings_cards.sessions'), 'url' => route('school.settings.sessions')],
        'sections' => ['label' => __('school.settings_pages.sections'), 'url' => route('school.settings.sessions.sections')],
        'students' => ['label' => __('school.settings_pages.students'), 'url' => route('school.settings.sessions.students')],
        'sub_admins' => ['label' => __('school.settings_pages.sub_admins'), 'url' => route('school.settings.sub-admins')],
    ];
@endphp

<nav class="settings-subnav school-reveal" aria-label="Settings navigation">
    @foreach ($tabs as $tab)
        @if (isset($tabLinks[$tab]))
            <a href="{{ $tabLinks[$tab]['url'] }}"
               class="settings-subnav__link{{ $activeTab === $tab ? ' is-active' : '' }}">
                {{ $tabLinks[$tab]['label'] }}
            </a>
        @endif
    @endforeach
</nav>
