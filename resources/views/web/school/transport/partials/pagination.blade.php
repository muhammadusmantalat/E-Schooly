<div class="transport-pagination">
    <span>{{ __('school.transport.showing_entries', ['from' => 1, 'to' => $total ?? 8, 'total' => $total ?? 8]) }}</span>
    <div class="transport-pagination__controls">
        <button type="button" class="transport-pagination__btn" aria-label="{{ __('common.pagination.previous') }}"><i class="fa-solid fa-chevron-left"></i></button>
        <button type="button" class="transport-pagination__btn is-active">1</button>
        <button type="button" class="transport-pagination__btn" aria-label="{{ __('common.pagination.next') }}"><i class="fa-solid fa-chevron-right"></i></button>
    </div>
</div>
