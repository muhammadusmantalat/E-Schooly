<?php

namespace App\Repositories;

use App\Contracts\Repositories\TeacherRepositoryInterface;
use App\Models\Attendance;
use App\Models\ClassSubjectAssignment;
use App\Models\LessonPlan;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TimetableEntry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class TeacherRepository extends BaseRepository implements TeacherRepositoryInterface
{
    public function __construct(Teacher $model)
    {
        parent::__construct($model);
    }

    public function findByEmail(string $email, array $columns = ['*']): ?Teacher
    {
        /** @var Teacher|null $teacher */
        $teacher = $this->model->newQuery()
            ->select($columns)
            ->where('email', $email)
            ->first();

        return $teacher;
    }

    public function findActiveByEmail(string $email): ?Teacher
    {
        /** @var Teacher|null $teacher */
        $teacher = $this->model->newQuery()
            ->select([
                'id',
                'name',
                'email',
                'password',
                'school_id',
                'branch_id',
                'staff_type',
                'status',
                'remember_token',
            ])
            ->where('email', $email)
            ->where('status', 'active')
            ->whereNotNull('school_id')
            ->first();

        return $teacher;
    }

    public function findWithSchoolAndBranch(int $id): ?Teacher
    {
        /** @var Teacher|null $teacher */
        $teacher = $this->model->newQuery()
            ->with([
                'school:id,name,email,logo,currency,country',
                'branch:id,school_id,name,city,status',
            ])
            ->find($id);

        return $teacher;
    }

    public function assignedClassIds(Teacher $teacher): array
    {
        $fromAssignments = ClassSubjectAssignment::query()
            ->where('school_id', $teacher->school_id)
            ->where('teacher_id', $teacher->id)
            ->pluck('school_class_id');

        $fromClassTeacher = $teacher->sectionsAsClassTeacher()
            ->pluck('school_class_id');

        return $fromAssignments
            ->merge($fromClassTeacher)
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    public function assignedSectionIds(Teacher $teacher): array
    {
        $fromAssignments = ClassSubjectAssignment::query()
            ->where('school_id', $teacher->school_id)
            ->where('teacher_id', $teacher->id)
            ->whereNotNull('section_id')
            ->pluck('section_id');

        $fromClassTeacher = $teacher->sectionsAsClassTeacher()->pluck('id');

        return $fromAssignments
            ->merge($fromClassTeacher)
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    public function studentsForTeacher(Teacher $teacher, ?string $search = null): Collection
    {
        $classIds = $this->assignedClassIds($teacher);
        $sectionIds = $this->assignedSectionIds($teacher);

        $query = Student::query()
            ->where('school_id', $teacher->school_id)
            ->with(['schoolClass:id,name', 'sectionModel:id,name', 'family:id,guardian_name,phone,family_code']);

        if ($classIds || $sectionIds) {
            $query->where(function (Builder $q) use ($classIds, $sectionIds) {
                if ($classIds) {
                    $q->orWhereIn('school_class_id', $classIds);
                }
                if ($sectionIds) {
                    $q->orWhereIn('section_id', $sectionIds);
                }
            });
        } else {
            $query->where('status', 'active');
        }

        if ($search) {
            $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $search).'%';
            $query->where(function (Builder $q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('roll_no', 'like', $term)
                    ->orWhere('guardian_name', 'like', $term);
            });
        }

        return $query->orderBy('name')->limit(500)->get();
    }

    public function classesForTeacher(Teacher $teacher): Collection
    {
        return ClassSubjectAssignment::query()
            ->where('school_id', $teacher->school_id)
            ->where('teacher_id', $teacher->id)
            ->with([
                'schoolClass:id,name',
                'section:id,name,school_class_id',
                'subject:id,name',
            ])
            ->get();
    }

    public function todayTimetable(Teacher $teacher): Collection
    {
        $day = strtolower(now()->englishDayOfWeek);

        return TimetableEntry::query()
            ->where('school_id', $teacher->school_id)
            ->where('teacher_id', $teacher->id)
            ->where('day_of_week', $day)
            ->where('status', 'active')
            ->with([
                'schoolClass:id,name',
                'section:id,name',
                'subject:id,name',
                'lessonPlans' => fn ($q) => $q->where('teacher_id', $teacher->id)->latest('plan_date')->limit(1),
            ])
            ->orderBy('period_number')
            ->orderBy('starts_at')
            ->get();
    }

    public function dashboardStats(Teacher $teacher): array
    {
        $students = $this->studentsForTeacher($teacher);
        $todayEntries = $this->todayTimetable($teacher);

        $classIds = $this->assignedClassIds($teacher);
        $sectionIds = $this->assignedSectionIds($teacher);

        $attendanceQuery = Attendance::query()
            ->where('school_id', $teacher->school_id)
            ->whereDate('attendance_date', today());

        if ($classIds || $sectionIds) {
            $attendanceQuery->where(function (Builder $q) use ($classIds, $sectionIds) {
                if ($classIds) {
                    $q->orWhereIn('school_class_id', $classIds);
                }
                if ($sectionIds) {
                    $q->orWhereIn('section_id', $sectionIds);
                }
            });
        }

        $todayAttendance = $attendanceQuery->get();
        $marked = $todayAttendance->count();
        $present = $todayAttendance->where('status', 'present')->count();
        $attendanceRate = $marked > 0 ? round(($present / $marked) * 100, 1) : 0.0;

        $pendingPlans = LessonPlan::query()
            ->where('school_id', $teacher->school_id)
            ->where('teacher_id', $teacher->id)
            ->whereIn('status', ['draft', 'published'])
            ->count();

        return [
            'total_students' => $students->where('status', 'active')->count(),
            'today_classes' => $todayEntries->count(),
            'attendance_rate' => $attendanceRate,
            'pending_tasks' => $pendingPlans,
        ];
    }
}
