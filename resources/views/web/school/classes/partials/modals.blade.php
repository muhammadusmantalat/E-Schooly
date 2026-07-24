<form action="{{ route('school.classes.reorder') }}" method="POST" id="reorganizeForm">
    @csrf
    <div class="modal fade" id="reorganizeModal" tabindex="-1" aria-labelledby="reorganizeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header reorganize-modal__title-row">
                    <h5 class="modal-title" id="reorganizeModalLabel">{{ __('school.classes.reorganize') }}</h5>
                    <button type="submit" class="btn btn-navy btn-sm">{{ __('school.classes.save_order') }}</button>
                </div>
                <div class="modal-body pt-2">
                    <div class="reorganize-list" id="reorganizeList">
                        @forelse ($classes as $c)
                            <div class="reorganize-item" draggable="true" data-id="{{ $c->id }}">
                                <input type="hidden" name="order[]" value="{{ $c->id }}">
                                <span class="reorganize-item__handle"><i class="fa-solid fa-grip-vertical"></i></span>
                                <div class="reorganize-item__body">
                                    <strong>{{ $c->name }}</strong>
                                    <small>
                                        @if ($c->sections->isNotEmpty())
                                            {{ $c->sections->pluck('name')->join(', ') }}
                                        @else
                                            —
                                        @endif
                                    </small>
                                </div>
                                <span class="reorganize-item__count">{{ __('school.classes.students_count', ['count' => $c->students_count]) }}</span>
                            </div>
                        @empty
                            <p class="text-muted mb-0">{{ __('school.table.no_records') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
