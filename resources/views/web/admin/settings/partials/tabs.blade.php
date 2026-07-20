@php
    $activeTab = $activeTab ?? 'settings';
    $tabs = $tabs ?? ['overview', 'settings'];
    $tabLinks = [
        'overview' => ['label' => __('admin.settings_pages.overview'), 'url' => route('admin.dashboard')],
        'settings' => ['label' => __('admin.settings_pages.settings'), 'url' => route('admin.settings.index')],
        'school_info' => ['label' => __('admin.settings_pages.school_information'), 'url' => route('admin.settings.school-info')],
        'sessions' => ['label' => __('admin.settings_cards.sessions'), 'url' => route('admin.settings.sessions')],
        'sections' => ['label' => __('admin.settings_pages.sections'), 'url' => route('admin.settings.sessions.sections')],
        'students' => ['label' => __('admin.settings_pages.students'), 'url' => route('admin.settings.sessions.students')],
        'sub_admins' => ['label' => __('admin.settings_pages.sub_admins'), 'url' => route('admin.settings.sub-admins')],
    ];
@endphp

<nav class="settings-subnav admin-reveal" aria-label="Settings navigation">
    @foreach ($tabs as $tab)
        @if (isset($tabLinks[$tab]))
            <a href="{{ $tabLinks[$tab]['url'] }}"
               class="settings-subnav__link{{ $activeTab === $tab ? ' is-active' : '' }}">
                {{ $tabLinks[$tab]['label'] }}
            </a>
        @endif
    @endforeach
</nav>
