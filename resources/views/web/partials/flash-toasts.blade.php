{{-- Flash session / validation errors as toasts (requires jQuery + app-toast.js) --}}
<div class="toast-container" id="appToastContainer" aria-live="polite" aria-atomic="true"></div>

@php
    $toastPayload = [];

    if (session('success')) {
        $toastPayload[] = [
            'type' => 'success',
            'title' => __('common.toasts.success'),
            'message' => session('success'),
        ];
    }

    if (session('status') && session('status') !== session('success')) {
        $toastPayload[] = [
            'type' => 'success',
            'title' => __('common.toasts.success'),
            'message' => session('status'),
        ];
    }

    if (session('error')) {
        $toastPayload[] = [
            'type' => 'danger',
            'title' => __('common.toasts.error'),
            'message' => session('error'),
        ];
    }

    if (session('warning')) {
        $toastPayload[] = [
            'type' => 'warning',
            'title' => __('common.toasts.warning'),
            'message' => session('warning'),
        ];
    }

    if (isset($errors) && $errors->any()) {
        foreach ($errors->all() as $error) {
            $toastPayload[] = [
                'type' => 'danger',
                'title' => __('common.toasts.error'),
                'message' => $error,
            ];
        }
    }
@endphp

@if (count($toastPayload))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var items = @json($toastPayload);
            if (typeof window.showAppToast !== 'function') return;
            items.forEach(function (item, index) {
                setTimeout(function () {
                    window.showAppToast(item.type, item.title, item.message);
                }, index * 180);
            });
        });
    </script>
@endif
