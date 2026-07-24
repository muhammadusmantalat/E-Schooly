<?php

namespace App\Services\Teacher;

use App\Contracts\Repositories\TeacherRepositoryInterface;
use App\Models\ExamResult;
use App\Models\Teacher;
use Illuminate\Support\Collection;

class TeacherDashboardService
{
    private const AVATAR_TONES = ['blue', 'green', 'orange', 'red', 'violet'];

    public function __construct(
        private readonly TeacherRepositoryInterface $teacherRepository,
    ) {}

    public function indexData(Teacher $teacher): array
    {
        $stats = $this->teacherRepository->dashboardStats($teacher);
        $allStudents = $this->teacherRepository->studentsForTeacher($teacher)->where('status', 'active');
        $students = $allStudents->take(5);
        $classLabel = $this->primaryClassLabel($teacher);
        $performanceMap = $this->performanceByStudent($teacher, $students->pluck('id')->all());

        return [
            'teacher' => [
                'name' => $teacher->name,
                'class_label' => __('teacher.dashboard.class_of', ['class' => $classLabel]),
            ],
            'stats' => $stats,
            'students' => $this->mapDashboardStudents($students, $performanceMap),
            'studentsShown' => $students->count(),
            'studentsTotal' => $allStudents->count(),
        ];
    }

    private function primaryClassLabel(Teacher $teacher): string
    {
        $assignments = $this->teacherRepository->classesForTeacher($teacher);

        if ($assignments->isNotEmpty()) {
            $first = $assignments->first();
            $class = $first->schoolClass?->name ?? '—';
            $section = $first->section?->name;

            return $section ? "{$class}{$section}" : $class;
        }

        return $teacher->class_teacher ?: '—';
    }

    /**
     * @param  list<int>  $studentIds
     * @return array<int, array{pct: float, grade: string}>
     */
    private function performanceByStudent(Teacher $teacher, array $studentIds): array
    {
        if ($studentIds === []) {
            return [];
        }

        $results = ExamResult::query()
            ->whereIn('student_id', $studentIds)
            ->where('status', '!=', 'pending')
            ->whereHas('exam', function ($q) use ($teacher) {
                $q->where('school_id', $teacher->school_id)
                    ->where(function ($inner) use ($teacher) {
                        $inner->where('teacher_id', $teacher->id)->orWhereNull('teacher_id');
                    });
            })
            ->with('exam:id,total_marks')
            ->get()
            ->groupBy('student_id');

        $map = [];
        foreach ($results as $studentId => $group) {
            $obtained = $group->sum('marks_obtained');
            $total = $group->sum(fn ($r) => $r->exam?->total_marks ?? 100);
            $pct = $total > 0 ? round(($obtained / $total) * 100, 1) : 0.0;
            $map[(int) $studentId] = [
                'pct' => $pct,
                'grade' => $this->gradeFromPercentage($pct),
            ];
        }

        return $map;
    }

    private function mapDashboardStudents(Collection $students, array $performanceMap): Collection
    {
        return $students->values()->map(function ($student, int $index) use ($performanceMap) {
            $perf = $performanceMap[$student->id] ?? ['pct' => 0.0, 'grade' => '—'];
            $pct = (float) $perf['pct'];

            return [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->family?->email ?? '—',
                'grade' => $perf['grade'],
                'performance' => $pct,
                'status' => $pct > 0 && $pct < 40 ? 'at_risk' : ($student->status === 'active' ? 'good' : 'at_risk'),
                'avatar_tone' => self::AVATAR_TONES[$index % count(self::AVATAR_TONES)],
            ];
        });
    }

    private function gradeFromPercentage(float $pct): string
    {
        return match (true) {
            $pct <= 0 => '—',
            $pct >= 90 => 'A+',
            $pct >= 80 => 'A',
            $pct >= 70 => 'B+',
            $pct >= 60 => 'B',
            $pct >= 50 => 'C+',
            $pct >= 33 => 'C',
            default => 'F',
        };
    }
}
