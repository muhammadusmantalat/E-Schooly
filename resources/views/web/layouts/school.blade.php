<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ur', 'fa']) ? 'rtl' : 'ltr' }}" class="admin-page">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $pageTitle ?? __('school.dashboard.title')) — {{ __('common.app_name') }}</title>

    <style>
        html.admin-page,
        html.admin-page body.school-panel {
            overflow-x: hidden;
            scrollbar-gutter: stable;
        }
        html.admin-page body.school-panel.modal-open {
            padding-right: 0 !important;
            overflow: hidden;
        }
        html.admin-page body.school-panel .app-layout,
        html.admin-page body.school-panel .app-main,
        html.admin-page body.school-panel .app-content {
            overflow-x: clip;
            overflow-x: hidden;
            max-width: 100%;
        }
    </style>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('web/css/style.css') }}?v={{ filemtime(public_path('web/css/style.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ @filemtime(public_path('web/css/admin-students.css')) ?: time() }}" rel="stylesheet">
    <link href="{{ asset('web/css/panel-premium.css') }}?v={{ @filemtime(public_path('web/css/panel-premium.css')) ?: time() }}" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="{{ asset('web/css/panel-datatables.css') }}?v={{ @filemtime(public_path('web/css/panel-datatables.css')) ?: time() }}" rel="stylesheet">

    @stack('styles')
</head>
<body class="school-panel theme-light{{ !empty($hideSidebar) ? ' school-panel--no-sidebar' : '' }}" data-theme="light" data-school-owner="{{ !empty($isSchoolOwner) ? '1' : '0' }}">
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="app-layout">
        @unless(!empty($hideSidebar))
            @include('web.partials.school.sidebar')
        @endunless

        <div class="app-main">
            @include('web.partials.school.header-dashboard')

            <main class="app-content">
                @if (empty($hidePageHead) && (!empty($pageTitle) || !empty($breadcrumb)))
                    @include('web.partials.school.page-head')
                @endif

                @yield('content')
            </main>

            @include('web.partials.panel-footer', ['panel' => 'admin'])
        </div>
    </div>

    @stack('modals')

    @include('web.partials.delete-confirm-modal')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('web/js/app-toast.js') }}?v={{ @filemtime(public_path('web/js/app-toast.js')) ?: time() }}"></script>
    <script src="{{ asset('web/js/delete-confirm.js') }}?v={{ @filemtime(public_path('web/js/delete-confirm.js')) ?: time() }}"></script>
    <script src="{{ asset('web/js/school-cascade-selects.js') }}?v={{ @filemtime(public_path('web/js/school-cascade-selects.js')) ?: time() }}"></script>
    <script src="{{ asset('web/js/custom.js') }}?v={{ filemtime(public_path('web/js/custom.js')) }}"></script>
    <script>window.schoolPermUi = @json($schoolPermUi ?? ['isOwner' => true, 'modules' => [], 'pathModules' => []]);</script>
    <script src="{{ asset('web/js/school-permissions.js') }}?v={{ @filemtime(public_path('web/js/school-permissions.js')) ?: time() }}"></script>
    @include('web.partials.panel-datatables')

    @include('web.partials.flash-toasts')

    @stack('scripts')
</body>
</html>
