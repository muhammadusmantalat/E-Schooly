<?php

namespace App\Http\Controllers\School;

use App\Models\Todo;
use App\Services\School\TodoService;
use App\Support\SchoolContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TodoController extends SchoolController
{
    public function __construct(protected TodoService $todoService)
    {
    }

    public function index(Request $request)
    {
        $data = $this->todoService->indexData(
            SchoolContext::requireSchoolId(),
            $request->query('q')
        );

        return $this->schoolView('todos.index', array_merge([
            'pageTitle' => __('school.todos.title'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.todos.title')],
            ],
        ], $data));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $this->todoService->store(SchoolContext::requireSchoolId(), $data);

        return redirect()
            ->route('school.todos.index')
            ->with('success', __('school.todos.saved_preview'));
    }

    public function update(Request $request, Todo $todo): RedirectResponse
    {
        abort_unless((int) $todo->school_id === SchoolContext::requireSchoolId(), 403);

        $data = $request->validate([
            'status' => ['required', 'in:pending,in_progress,completed'],
        ]);

        $this->todoService->updateStatus($todo, $data['status']);

        return redirect()
            ->route('school.todos.index')
            ->with('success', __('school.todos.saved_preview'));
    }

    public function destroy(Todo $todo): RedirectResponse
    {
        abort_unless((int) $todo->school_id === SchoolContext::requireSchoolId(), 403);

        $this->todoService->delete($todo);

        return redirect()
            ->route('school.todos.index')
            ->with('success', __('school.todos.saved_preview'));
    }
}
