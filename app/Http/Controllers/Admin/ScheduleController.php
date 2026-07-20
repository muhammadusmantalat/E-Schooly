<?php

namespace App\Http\Controllers\Admin;

class ScheduleController extends AdminController
{
    public function index()
    {
        return $this->adminView('schedule.index', [
            'pageTitle' => __('admin.schedule.title'),
            'breadcrumb' => [
                ['label' => __('admin.students.overview'), 'url' => route('admin.dashboard')],
                ['label' => __('admin.schedule.title')],
            ],
            'stats' => [
                'classes' => 42,
                'slots' => 186,
                'conflicts' => 3,
                'teachers' => 28,
            ],
            'days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
            'timeSlots' => ['08:00 AM', '09:00 AM', '10:00 AM', '11:00 AM'],
        ]);
    }
}
