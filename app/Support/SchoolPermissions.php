<?php

namespace App\Support;

/**
 * School panel module permission map for sub-admins.
 */
class SchoolPermissions
{
    /** @return array<int, array{key: string, name: string, perms: array<int, string>}> */
    public static function modules(): array
    {
        return [
            ['key' => 'students', 'name' => 'Students', 'perms' => ['full', 'view', 'add_edit_delete']],
            ['key' => 'staff', 'name' => 'Staff', 'perms' => ['full', 'view', 'add_edit_delete']],
            ['key' => 'classes', 'name' => 'Classes', 'perms' => ['full', 'view', 'add_edit']],
            ['key' => 'attendance', 'name' => 'Attendance', 'perms' => ['full', 'view', 'add_edit']],
            ['key' => 'ledger', 'name' => 'Ledger', 'perms' => ['full', 'view']],
            ['key' => 'fees', 'name' => 'Fees / Finance', 'perms' => ['full', 'view', 'stats']],
            ['key' => 'reports', 'name' => 'Reports', 'perms' => ['full', 'view']],
            ['key' => 'exams', 'name' => 'Exams', 'perms' => ['full', 'view', 'add_edit_delete']],
            ['key' => 'timetable', 'name' => 'Timetable', 'perms' => ['full', 'view', 'add_edit_delete']],
            ['key' => 'transport', 'name' => 'Transport', 'perms' => ['full', 'view', 'add_edit_delete']],
            ['key' => 'chat', 'name' => 'Chat', 'perms' => ['full', 'view']],
            ['key' => 'announcements', 'name' => 'Announcements', 'perms' => ['full', 'view', 'add', 'delete']],
            ['key' => 'todos', 'name' => 'To-Do List', 'perms' => ['full', 'view', 'add_edit_delete']],
            ['key' => 'syllabus', 'name' => 'Syllabus', 'perms' => ['full', 'view', 'add_edit_delete']],
            ['key' => 'digital_library', 'name' => 'Digital Library', 'perms' => ['full', 'view', 'add_edit_delete']],
        ];
    }

    /**
     * Map school route name prefix → permission module key.
     *
     * @return array<string, string>
     */
    public static function routeModules(): array
    {
        return [
            'school.dashboard' => 'dashboard',
            'school.students' => 'students',
            'school.student-ids' => 'students',
            'school.families' => 'students',
            'school.staff' => 'staff',
            'school.staff-ids' => 'staff',
            'school.classes' => 'classes',
            'school.attendance' => 'attendance',
            'school.ledger' => 'ledger',
            'school.finance' => 'fees',
            'school.fees' => 'fees',
            'school.reports' => 'reports',
            'school.exams' => 'exams',
            'school.timetable' => 'timetable',
            'school.transport' => 'transport',
            'school.chat' => 'chat',
            'school.announcements' => 'announcements',
            'school.todos' => 'todos',
            'school.syllabus' => 'syllabus',
            'school.digital-library' => 'digital_library',
            // Settings (school info, sessions, sub-admins) — school owner only
            'school.settings' => 'settings',
        ];
    }

    public static function moduleForRoute(?string $routeName): ?string
    {
        if (! $routeName) {
            return null;
        }

        $map = self::routeModules();

        // Longest prefix match first
        $keys = array_keys($map);
        usort($keys, fn ($a, $b) => strlen($b) <=> strlen($a));

        foreach ($keys as $prefix) {
            if ($routeName === $prefix || str_starts_with($routeName, $prefix.'.') || str_starts_with($routeName, $prefix)) {
                return $map[$prefix];
            }
        }

        return null;
    }

    /**
     * Resolve required ability from HTTP method / route action.
     */
    public static function abilityForRequest(string $method, ?string $routeName = null): string
    {
        $method = strtoupper($method);

        if ($routeName && (str_ends_with($routeName, '.create') || str_ends_with($routeName, '.store'))) {
            return 'create';
        }

        if ($routeName && (str_ends_with($routeName, '.edit') || str_ends_with($routeName, '.update'))) {
            return 'edit';
        }

        if ($routeName && str_ends_with($routeName, '.destroy')) {
            return 'delete';
        }

        // Common write-style suffixes
        if ($routeName && preg_match('/\.(terminate|activate|reorder|give-money|take-money|import)$/', $routeName)) {
            return match (true) {
                str_ends_with($routeName, '.activate'), str_ends_with($routeName, '.reorder') => 'edit',
                default => 'create',
            };
        }

        return match ($method) {
            'POST' => 'create',
            'PUT', 'PATCH' => 'edit',
            'DELETE' => 'delete',
            default => 'view',
        };
    }

    /**
     * Path segment → module key (for frontend UI gating).
     *
     * @return array<string, string>
     */
    public static function pathModules(): array
    {
        return [
            'students' => 'students',
            'student-ids' => 'students',
            'families' => 'students',
            'staff' => 'staff',
            'staff-ids' => 'staff',
            'classes' => 'classes',
            'attendance' => 'attendance',
            'ledger' => 'ledger',
            'finance' => 'fees',
            'fees' => 'fees',
            'reports' => 'reports',
            'exams' => 'exams',
            'timetable' => 'timetable',
            'transport' => 'transport',
            'chat' => 'chat',
            'announcements' => 'announcements',
            'todos' => 'todos',
            'syllabus' => 'syllabus',
            'digital-library' => 'digital_library',
            'settings' => 'settings',
        ];
    }
}
