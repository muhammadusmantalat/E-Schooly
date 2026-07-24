@php
    $menuItems = [
        ['route' => 'admin.dashboard', 'label' => __('admin.menu.dashboard'), 'icon' => 'fa-gauge-high', 'pattern' => 'admin.dashboard'],
        ['route' => 'admin.schools.index', 'label' => __('admin.menu.schools'), 'icon' => 'fa-school', 'pattern' => 'admin.schools.*'],
        ['route' => 'admin.branches.index', 'label' => __('admin.menu.branches'), 'icon' => 'fa-building', 'pattern' => 'admin.branches.*'],
        ['route' => 'admin.plans.index', 'label' => __('admin.menu.plans'), 'icon' => 'fa-crown', 'pattern' => 'admin.plans.*'],
        ['route' => 'admin.reviews.index', 'label' => __('admin.menu.reviews'), 'icon' => 'fa-star', 'pattern' => 'admin.reviews.*'],
        ['route' => 'admin.pages.edit', 'params' => ['slug' => 'privacy-policy'], 'label' => __('admin.menu.privacy'), 'icon' => 'fa-shield-halved', 'pattern' => 'admin.pages.*', 'match_slug' => 'privacy-policy'],
        ['route' => 'admin.pages.edit', 'params' => ['slug' => 'terms-and-conditions'], 'label' => __('admin.menu.terms'), 'icon' => 'fa-file-contract', 'pattern' => 'admin.pages.*', 'match_slug' => 'terms-and-conditions'],
        ['route' => 'admin.contacts.index', 'label' => __('admin.menu.contacts'), 'icon' => 'fa-envelope', 'pattern' => 'admin.contacts.*'],
    ];
@endphp

<aside class="sidebar" id="adminSidebar">
    <div class="sidebar__brand">
        <span class="sidebar__logo d-inline-flex align-items-center justify-content-center">
            <i class="fa-solid fa-shield-halved"></i>
        </span>
        <div>
            <div class="sidebar__brand-text">{{ __('common.app_name') }}</div>
            <div class="sidebar__brand-sub">{{ __('admin.panel.subtitle') }}</div>
        </div>
    </div>

    <nav class="sidebar__nav">
        @foreach ($menuItems as $item)
            @php
                $active = Route::is($item['pattern']);
                if ($active && !empty($item['match_slug'])) {
                    $active = request()->route('slug') === $item['match_slug'];
                }
            @endphp
            <a href="{{ route($item['route'], $item['params'] ?? []) }}"
               class="sidebar__link {{ $active ? 'active' : '' }}">
                <i class="fa-solid {{ $item['icon'] }} sidebar__icon"></i>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>
</aside>
