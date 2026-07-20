<?php

namespace App\Http\Controllers\Admin;

class FamilyController extends AdminController
{
    public function create()
    {
        return $this->adminView('families.create', [
            'pageTitle' => __('admin.families.add_title'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.families.title'), 'url' => route('admin.students.index')],
                ['label' => __('admin.students.add_short')],
            ],
        ]);
    }
}
