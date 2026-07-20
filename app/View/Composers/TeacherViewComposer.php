<?php

namespace App\View\Composers;

use Illuminate\View\View;

class TeacherViewComposer
{
    public function compose(View $view): void
    {
        $teacher = auth('teacher')->user();

        $view->with([
            'teacherUser' => $teacher,
            'currentAcademicYear' => '2025–2026',
            'academicYears' => ['2025–2026', '2024–2025'],
            'currentPlan' => __('teacher.panel.subtitle'),
        ]);
    }
}
