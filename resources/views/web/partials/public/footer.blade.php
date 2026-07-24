<footer class="landing-footer">
    <div class="container text-center">
        <div class="landing-footer__logo">
            <i class="fa-solid fa-diamond"></i>
        </div>
        <div class="d-flex flex-wrap justify-content-center gap-3 mb-3">
            <a href="{{ route('privacy') }}" class="text-decoration-none text-muted small">{{ __('public.footer.privacy') }}</a>
            <a href="{{ route('terms') }}" class="text-decoration-none text-muted small">{{ __('public.footer.terms') }}</a>
            <a href="{{ route('contact') }}" class="text-decoration-none text-muted small">{{ __('public.footer.contact') }}</a>
        </div>
        <p class="landing-footer__copyright">{{ __('public.footer.copyright') }}</p>
        <p class="landing-footer__credit">
            {{ __('public.footer.made_by') }}
            <strong>{{ __('public.footer.made_by_brand') }}</strong>
        </p>
    </div>
</footer>
