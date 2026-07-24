<?php

namespace App\View\Composers;

use App\Models\AcademicSession;
use Illuminate\View\View;

class TeacherViewComposer
{
    public function compose(View $view): void
    {
        $teacher = auth('teacher')->user();
        $sessions = collect();

        if ($teacher?->school_id) {
            $sessions = AcademicSession::query()
                ->where('school_id', $teacher->school_id)
                ->orderByDesc('is_active')
                ->orderByDesc('start_date')
                ->get();
        }

        $activeSession = $sessions->firstWhere('is_active', true) ?? $sessions->first();

        $view->with([
            'teacherUser' => $teacher,
            'currentAcademicYear' => $activeSession?->title,
            'academicYears' => $sessions->pluck('title')->all(),
            'currentPlan' => __('teacher.panel.subtitle'),
        ]);
    }
}
