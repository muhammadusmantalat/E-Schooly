<?php

namespace App\Contracts\Repositories;

use App\Models\Teacher;
use Illuminate\Database\Eloquent\Collection;

interface TeacherRepositoryInterface extends BaseRepositoryInterface
{
    public function findByEmail(string $email, array $columns = ['*']): ?Teacher;

    public function findActiveByEmail(string $email): ?Teacher;

    public function findWithSchoolAndBranch(int $id): ?Teacher;

    public function assignedClassIds(Teacher $teacher): array;

    public function assignedSectionIds(Teacher $teacher): array;

    public function studentsForTeacher(Teacher $teacher, ?string $search = null): Collection;

    public function classesForTeacher(Teacher $teacher): Collection;

    public function todayTimetable(Teacher $teacher): Collection;

    public function dashboardStats(Teacher $teacher): array;
}
