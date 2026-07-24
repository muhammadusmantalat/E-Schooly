<div class="timetable-view-tabs school-reveal mb-3">
    @foreach ($tabs as $tab)
        <a href="{{ route($tab['route']) }}"
           class="timetable-view-tabs__link {{ ($active ?? '') === $tab['key'] ? 'is-active' : '' }}">
            {{ $tab['label'] }}
        </a>
    @endforeach
</div>
