<div class="modal fade" id="reorganizeModal" tabindex="-1" aria-labelledby="reorganizeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header reorganize-modal__title-row">
                <h5 class="modal-title" id="reorganizeModalLabel">{{ __('admin.classes.reorganize') }}</h5>
                <button type="button" class="btn btn-navy btn-sm" id="saveClassOrder">{{ __('admin.classes.save_order') }}</button>
            </div>
            <div class="modal-body pt-2">
                <div class="reorganize-list" id="reorganizeList">
                    @foreach ($classes as $c)
                        <div class="reorganize-item" draggable="true" data-id="{{ $c['id'] }}">
                            <span class="reorganize-item__handle"><i class="fa-solid fa-grip-vertical"></i></span>
                            <div class="reorganize-item__body">
                                <strong>{{ $c['class'] }}</strong>
                                <small>Section {{ $c['section'] }}</small>
                            </div>
                            <span class="reorganize-item__count">{{ __('admin.classes.students_count', ['count' => $c['students']]) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@include('web.components.modal', [
    'id' => 'addClassModal',
    'title' => __('admin.classes.add_class_title'),
    'body' => '
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label" for="newClassName">' . e(__('admin.classes.class_name')) . '</label>
                <input type="text" class="form-control" id="newClassName" placeholder="8">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="newClassSection">' . e(__('admin.table.section')) . '</label>
                <input type="text" class="form-control" id="newClassSection" placeholder="A">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="newClassFee">' . e(__('admin.classes.fee')) . '</label>
                <input type="number" class="form-control" id="newClassFee" min="0" placeholder="0">
            </div>
        </div>
    ',
    'footer' => '
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button>
        <button type="button" class="btn btn-navy" id="addClassConfirm">' . e(__('admin.modules.add_class')) . '</button>
    ',
])

<div class="toast-container" id="classesToastContainer" aria-live="polite"></div>
