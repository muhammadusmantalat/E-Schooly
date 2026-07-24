@php
    $panelKey = $panel ?? 'admin';
    $panelLabel = $panelKey === 'teacher'
        ? __('teacher.panel.subtitle')
        : __('school.panel.subtitle');
@endphp

<footer class="panel-footer" aria-label="{{ __('common.footer.aria') }}">
    <div class="panel-footer__inner">
        <p class="panel-footer__copyright">
            {{ __('common.footer.copyright', ['year' => date('Y'), 'app' => __('common.app_name')]) }}
        </p>

        <nav class="panel-footer__links" aria-label="{{ __('common.footer.links_aria') }}">
            <a href="#">{{ __('common.footer.help') }}</a>
            <span class="panel-footer__divider" aria-hidden="true">&middot;</span>
            <a href="#">{{ __('common.footer.support') }}</a>
            <span class="panel-footer__divider" aria-hidden="true">&middot;</span>
            <a href="#">{{ __('common.footer.privacy') }}</a>
        </nav>

        <span class="panel-footer__badge">
            <i class="fa-solid {{ $panelKey === 'teacher' ? 'fa-chalkboard-user' : 'fa-school' }}" aria-hidden="true"></i>
            {{ $panelLabel }}
        </span>
    </div>
</footer>
