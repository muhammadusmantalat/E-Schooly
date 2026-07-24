@if (($total ?? 0) > 0)
    <div class="exams-pagination">
        <span>{{ __('school.exams.showing_entries', ['from' => 1, 'to' => $total, 'total' => $total]) }}</span>
    </div>
@endif
