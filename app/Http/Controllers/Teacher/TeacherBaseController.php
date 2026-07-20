<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;

abstract class TeacherBaseController extends Controller
{
    protected function teacherView(string $view, array $data = [])
    {
        return view("web.teacher.{$view}", array_merge([
            'pageTitle' => '',
            'breadcrumb' => [],
        ], $data));
    }

    protected function teacherBreadcrumb(array $extra = []): array
    {
        return array_merge([
            ['label' => __('teacher.breadcrumb.overview'), 'url' => route('teacher.dashboard')],
        ], $extra);
    }

    protected function teacherName(): string
    {
        return auth('teacher')->user()->name ?? 'Sir Ahmed';
    }
}
