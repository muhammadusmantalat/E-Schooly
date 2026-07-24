<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ur', 'fa']) ? 'rtl' : 'ltr' }}" class="auth-page">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('common.app_name'))</title>

    <style>
        html.auth-page,
        html.auth-page body.auth-layout {
            overflow-x: hidden;
            scrollbar-gutter: stable;
        }
        html.auth-page body.auth-layout .auth-split {
            display: flex;
            min-height: 100vh;
            min-height: 100dvh;
            overflow-x: clip;
            overflow-x: hidden;
        }
        html.auth-page body.auth-layout .auth-split__left,
        html.auth-page body.auth-layout .auth-split__right {
            overflow-x: clip;
            overflow-x: hidden;
        }
    </style>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css" rel="stylesheet">
    <link href="{{ asset('web/css/style.css') }}?v={{ filemtime(public_path('web/css/style.css')) }}" rel="stylesheet">

    @stack('styles')
</head>
<body class="auth-layout @yield('body_class')">
    <div class="auth-split">
        <div class="auth-split__left">
            @include('web.partials.auth.auth-sidebar-ambient')
            @yield('auth-sidebar')
        </div>
        <div class="auth-split__right">
            <div class="auth-split__form-panel">
                @yield('content')

                @hasSection('auth_footer')
                    @yield('auth_footer')
                @endif
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('web/js/app-toast.js') }}?v={{ @filemtime(public_path('web/js/app-toast.js')) ?: time() }}"></script>
    <script src="{{ asset('web/js/custom.js') }}?v={{ filemtime(public_path('web/js/custom.js')) }}"></script>

    @include('web.partials.flash-toasts')

    @stack('scripts')
</body>
</html>
