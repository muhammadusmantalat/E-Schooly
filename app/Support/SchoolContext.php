<?php

namespace App\Support;

use App\Models\Admin;
use App\Models\School;
use App\Models\Teacher;
use Illuminate\Support\Facades\Auth;

class SchoolContext
{
    public static function admin(): ?Admin
    {
        /** @var Admin|null $admin */
        $admin = Auth::guard('school')->user();

        return $admin;
    }

    public static function teacher(): ?Teacher
    {
        /** @var Teacher|null $teacher */
        $teacher = Auth::guard('teacher')->user();

        return $teacher;
    }

    public static function schoolId(): ?int
    {
        return self::admin()?->school_id ?? self::teacher()?->school_id;
    }

    public static function school(): ?School
    {
        $admin = self::admin();
        if ($admin) {
            return $admin->relationLoaded('school') ? $admin->school : $admin->school()->first();
        }

        $teacher = self::teacher();
        if ($teacher) {
            return $teacher->relationLoaded('school') ? $teacher->school : $teacher->school()->first();
        }

        return null;
    }

    public static function requireSchoolId(): int
    {
        $id = self::schoolId();
        abort_unless($id, 403);

        return (int) $id;
    }
}
