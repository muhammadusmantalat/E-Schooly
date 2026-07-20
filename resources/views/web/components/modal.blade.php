@php
    $id = $id ?? 'esModal';
    $title = $title ?? '';
    $size = $size ?? '';
    $footer = $footer ?? null;

    $dialogClass = 'modal-dialog';
    if ($size) {
        $dialogClass .= ' modal-' . $size;
    }
@endphp

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true">
    <div class="{{ $dialogClass }}">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="{{ $id }}Label">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('common.buttons.close') }}"></button>
            </div>

            <div class="modal-body">
                {!! $body ?? $slot ?? '' !!}
            </div>

            @if ($footer)
                <div class="modal-footer">
                    {!! $footer !!}
                </div>
            @endif
        </div>
    </div>
</div>
