<?php

namespace App\Http\Controllers\Admin;

class ClassController extends AdminController
{
    public function index()
    {
        $classes = collect([
            ['id' => 1, 'class' => '8', 'section' => 'A', 'students' => 1, 'fee' => 1500, 'created_by' => 'eSchool'],
            ['id' => 2, 'class' => '8', 'section' => 'B', 'students' => 0, 'fee' => 7897, 'created_by' => 'eSchool'],
            ['id' => 3, 'class' => '9', 'section' => 'A', 'students' => 0, 'fee' => 1500, 'created_by' => 'eSchool'],
        ]);

        return $this->adminView('classes.index', [
            'pageTitle' => __('admin.menu.classes'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.classes')],
            ],
            'classes' => $classes,
        ]);
    }

    public function create()
    {
        return $this->adminView('classes.create', [
            'pageTitle' => __('admin.classes.add_class_title'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.menu.classes'), 'url' => route('admin.classes.index')],
                ['label' => __('admin.students.add_short')],
            ],
        ]);
    }
}
