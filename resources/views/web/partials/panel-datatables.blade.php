@php
    $dtEmpty = __('school.table.no_records');
@endphp
<script>
    window.panelDataTableLang = {
        emptyTable: @json($dtEmpty),
        zeroRecords: @json($dtEmpty),
        // Use DataTables tokens only — do NOT map Laravel :to before :total (breaks "total" → "tal")
        info: 'Showing _START_ to _END_ of _TOTAL_ entries',
        infoEmpty: 'Showing 0 to 0 of 0 entries',
        infoFiltered: '(filtered from _MAX_ total entries)',
        previous: @json(__('common.pagination.previous')),
        next: @json(__('common.pagination.next')),
        srNo: @json(__('school.table.sr_no')),
    };
</script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="{{ asset('web/js/panel-datatables.js') }}?v={{ @filemtime(public_path('web/js/panel-datatables.js')) ?: time() }}"></script>
