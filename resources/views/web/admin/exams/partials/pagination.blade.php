<div class="exams-pagination">
    <span>{{ __('admin.exams.showing_entries', ['from' => 1, 'to' => $total ?? 8, 'total' => $total ?? 8]) }}</span>
    <div class="exams-pagination__controls">
        <button type="button" class="exams-pagination__btn" aria-label="{{ __('common.pagination.previous') }}"><i class="fa-solid fa-chevron-left"></i></button>
        <button type="button" class="exams-pagination__btn is-active">1</button>
        <button type="button" class="exams-pagination__btn" aria-label="{{ __('common.pagination.next') }}"><i class="fa-solid fa-chevron-right"></i></button>
    </div>
</div>
