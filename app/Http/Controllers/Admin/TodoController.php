<?php

namespace App\Http\Controllers\Admin;

class TodoController extends AdminController
{
    public function index()
    {
        return $this->adminView('todos.index', [
            'pageTitle' => __('admin.todos.title'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.todos.title')],
            ],
            'todos' => collect([
                ['id' => 1, 'content' => 'eeee', 'created_at' => '27 Feb 2024', 'status' => 'pending'],
            ]),
            'counts' => ['all' => 1, 'pending' => 1, 'completed' => 0],
        ]);
    }
}
