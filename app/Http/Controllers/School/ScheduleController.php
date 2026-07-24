<?php

namespace App\Http\Controllers\School;

class ScheduleController extends SchoolController
{
    public function index()
    {
        return $this->schoolView('schedule.index', [
            'pageTitle' => __('school.schedule.title'),
            'breadcrumb' => [
                ['label' => __('school.students.overview'), 'url' => route('school.dashboard')],
                ['label' => __('school.schedule.title')],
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
