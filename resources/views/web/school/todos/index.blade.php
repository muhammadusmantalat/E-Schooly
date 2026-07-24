@extends('web.layouts.school')

@push('styles')
    <link href="{{ asset('web/css/admin-students.css') }}?v={{ filemtime(public_path('web/css/admin-students.css')) }}" rel="stylesheet">
    <link href="{{ asset('web/css/admin-tools-modules.css') }}?v={{ @filemtime(public_path('web/css/admin-tools-modules.css')) ?: time() }}" rel="stylesheet">
@endpush

@section('content')
    <div class="students-page tools-module-page school-module-page">
        <div class="tools-module-page__top school-reveal">
            @include('web.components.button', [
                'href' => '#createTodoModal',
                'text' => __('school.todos.create'),
                'icon' => 'fa-plus',
                'variant' => 'navy',
            ])
        </div>

        <div class="students-panel card card--flat school-reveal" data-delay="60">
            <div class="students-panel__tabs" role="tablist">
                <button type="button" class="students-tab is-active" data-todo-tab="all">{{ __('school.todos.all_count', ['count' => $counts['all']]) }}</button>
                <button type="button" class="students-tab" data-todo-tab="pending">{{ __('school.todos.pending') }}</button>
                <button type="button" class="students-tab" data-todo-tab="completed">{{ __('school.todos.completed') }}</button>
            </div>
            <div class="students-toolbar">
                <div class="students-toolbar__search students-toolbar__search--wide">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" class="form-control" id="todoSearch" placeholder="{{ __('common.buttons.search') ?? 'Search...' }}">
                </div>
            </div>
            <div class="card__body p-0">
                <div class="table-wrapper border-0">
                    <table class="table table-hover mb-0 school-table" id="todosTable">
                        <thead>
                            <tr>
                                <th style="width:40px"><input type="checkbox" class="form-check-input"></th>
                                <th>{{ __('school.todos.content') }}</th>
                                <th>{{ __('school.todos.created_at') }}</th>
                                <th>{{ __('school.table.status') }}</th>
                                <th class="text-end">{{ __('school.table.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($todos as $todo)
                                <tr class="school-table__row" style="--row-index: {{ $loop->index }};" data-todo-status="{{ $todo['status'] }}" data-search="{{ strtolower($todo['content']) }}">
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
        'title' => __('school.todos.create_title'),
        'body' => '
            <form action="' . route('school.todos.store') . '" method="POST" id="createTodoForm">
                ' . csrf_field() . '
                <div class="mb-0"><label class="form-label" for="todoContent">' . e(__('school.todos.content')) . '</label><textarea class="form-control" id="todoContent" name="title" rows="4" placeholder="' . e(__('school.todos.content')) . '" required></textarea></div>
            </form>
        ',
        'footer' => '<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">' . e(__('common.buttons.cancel')) . '</button><button type="submit" class="btn btn-navy" form="createTodoForm">' . e(__('school.todos.create')) . '</button>',
    ])
    <div class="toast-container" id="todoToastContainer" aria-live="polite"></div>
@endpush

@push('scripts')
    <script>window.todoMessages = { saved: @json(__('school.todos.saved_preview')) };</script>
    <script src="{{ asset('web/js/admin-todos.js') }}?v={{ @filemtime(public_path('web/js/admin-todos.js')) ?: time() }}"></script>
@endpush
