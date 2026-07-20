@extends('web.layouts.admin')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-tools-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-tools-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="students-page tools-module-page admin-module-page">
        <div class="tools-module-page__top admin-reveal">
            @include('web.components.button', [
                'href' => '#createTodoModal',
                'text' => __('admin.todos.create'),
                'icon' => 'fa-plus',
                'variant' => 'navy',
            ])
        </div>

        <div class="students-panel card card--flat admin-reveal" data-delay="60">
            <div class="students-panel__tabs" role="tablist">
                <button type="button" class="students-tab is-active" data-todo-tab="all">{{ __('admin.todos.all_count', ['count' => $counts['all']]) }}</button>
                <button type="button" class="students-tab" data-todo-tab="pending">{{ __('admin.todos.pending') }}</button>
                <button type="button" class="students-tab" data-todo-tab="completed">{{ __('admin.todos.completed') }}</button>
            </div>
            <div class="students-toolbar">
                <div class="students-toolbar__search students-toolbar__search--wide">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" id="todoSearch" placeholder="{{ __('common.buttons.search') ?? 'Search...' }}">
                </div>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 admin-table" id="todosTable">
                        <thead>
                            <tr>
                                <th style="width:40px"><input type="checkbox" class="form-check-input"></th>
                                <th>{{ __('admin.todos.content') }}</th>
                                <th>{{ __('admin.todos.created_at') }}</th>
                                <th>{{ __('admin.table.status') }}</th>
                                <th class="text-end">{{ __('admin.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($todos as $todo)
                                <tr class="admin-table__row" style="--row-index: {{ $loop->index }};" data-todo-status="{{ $todo['status'] }}" data-search="{{ strtolower($todo['content']) }}">
                                    <td><input type="checkbox" class="form-check-input"></td>
                                    <td class="fw-semibold">{{ $todo['content'] }}</td>
                                    <td>{{ $todo['created_at'] }}</td>
                                    <td>
                                        <span class="todo-badge--{{ $todo['status'] }}">{{ ucfirst($todo['status']) }}</span>
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="students-table__action"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    @include('web.components.modal', [
        'id' => 'createTodoModal',
        'title' => __('admin.todos.create_title'),
        'body' => '<div class="mb-0"><label class="form-label" for="todoContent">' . e(__('admin.todos.content')) . '</label><textarea class="form-control" id="todoContent" rows="4" placeholder="' . e(__('admin.todos.content')) . '"></textarea></div>',
        'footer' => '<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button><button type="button" class="btn btn-navy" id="createTodoConfirm">' . e(__('admin.todos.create')) . '</button>',
    ])
    <div class="toast-container" id="todoToastContainer" aria-live="polite"></div>
@endpush

@push('scripts')
    <script>window.todoMessages = { saved: @json(__('admin.todos.saved_preview')) };</script>
    <script src="{{ asset('web/js/admin-todos.js') }}?v={{ @filemtime(public_path('web/js/admin-todos.js')) ?: time() }}"></script>
@endpush
